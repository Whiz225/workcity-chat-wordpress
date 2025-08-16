<?php
namespace WorkcityChat;

class Chat_API {
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }
    
    public function register_routes() {
        register_rest_route('workcity-chat/v1', '/sessions', [
            'methods' => 'GET',
            'callback' => [$this, 'get_sessions'],
            'permission_callback' => [$this, 'check_permission']
        ]);
        
        register_rest_route('workcity-chat/v1', '/sessions', [
            'methods' => 'POST',
            'callback' => [$this, 'create_session'],
            'permission_callback' => [$this, 'check_permission']
        ]);
        
        register_rest_route('workcity-chat/v1', '/messages', [
            'methods' => 'POST',
            'callback' => [$this, 'send_message'],
            'permission_callback' => [$this, 'check_permission']
        ]);
    }
    
    public function check_permission($request) {
        return is_user_logged_in();
    }
    
    public function get_sessions($request) {
        $user_id = get_current_user_id();
        
        $args = [
            'post_type' => 'chat_session',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => '_participants',
                    'value' => $user_id,
                    'compare' => 'LIKE'
                ]
            ]
        ];
        
        $sessions = get_posts($args);
        $formatted = [];
        
        foreach ($sessions as $session) {
            $participants = get_post_meta($session->ID, '_participants', true);
            $last_message = get_post_meta($session->ID, '_last_message', true);
            
            $formatted[] = [
                'id' => $session->ID,
                'title' => $session->post_title,
                'participants' => $participants,
                'last_message' => $last_message,
                'unread_count' => (int) get_post_meta($session->ID, '_unread_count', true)
            ];
        }
        
        return rest_ensure_response($formatted);
    }
    
    public function create_session($request) {
        $params = $request->get_json_params();
        $user_id = get_current_user_id();
        
        if (empty($params['participants'])) {
            return new \WP_Error('missing_participants', 'Participants are required', ['status' => 400]);
        }
        
        $participants = array_unique(array_merge([$user_id], $params['participants']));
        
        $session_id = Chat_Session::create_session($user_id, $participants, [
            '_last_message' => '',
            '_unread_count' => 0
        ]);
        
        if (!$session_id) {
            return new \WP_Error('create_failed', 'Failed to create session', ['status' => 500]);
        }
        
        return rest_ensure_response([
            'id' => $session_id,
            'participants' => $participants
        ]);
    }
    
    public function send_message($request) {
        $params = $request->get_json_params();
        $user_id = get_current_user_id();
        
        if (empty($params['session_id']) || empty($params['content'])) {
            return new \WP_Error('invalid_data', 'Session ID and content are required', ['status' => 400]);
        }
        
        // Create message post
        $message_id = wp_insert_post([
            'post_type' => 'chat_message',
            'post_status' => 'publish',
            'post_author' => $user_id,
            'post_content' => wp_kses_post($params['content']),
            'post_parent' => $params['session_id']
        ]);
        
        if (!$message_id) {
            return new \WP_Error('message_failed', 'Failed to send message', ['status' => 500]);
        }
        
        // Update session metadata
        update_post_meta($params['session_id'], '_last_message', [
            'content' => $params['content'],
            'sender' => $user_id,
            'time' => current_time('mysql')
        ]);
        
        // Increment unread count for other participants
        $participants = get_post_meta($params['session_id'], '_participants', true);
        foreach ($participants as $participant) {
            if ($participant != $user_id) {
                $count = (int) get_post_meta($params['session_id'], '_unread_count', true);
                update_post_meta($params['session_id'], '_unread_count', $count + 1);
            }
        }
        
        // TODO: Implement real-time notifications
        
        return rest_ensure_response([
            'success' => true,
            'message_id' => $message_id
        ]);
    }
}