<?php
namespace WorkcityChat;

class Chat_Session {
    public static function register() {
        register_post_type('chat_session', [
            'labels' => [
                'name' => __('Chat Sessions'),
                'singular_name' => __('Chat Session'),
                'add_new_item' => __('Add New Chat Session'),
                'edit_item' => __('Edit Chat Session'),
                'view_item' => __('View Chat Session'),
            ],
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'supports' => ['title', 'custom-fields'],
            'capability_type' => 'post',
            'capabilities' => [
                'create_posts' => 'do_not_allow', // Disable creating new from admin
            ],
            'map_meta_cap' => true,
        ]);
    }
    
    public static function create_session($user_id, $participants, $meta = []) {
        $post_id = wp_insert_post([
            'post_title' => 'Chat Session ' . time(),
            'post_type' => 'chat_session',
            'post_status' => 'publish',
            'post_author' => $user_id
        ]);
        
        if ($post_id) {
            update_post_meta($post_id, '_participants', $participants);
            
            foreach ($meta as $key => $value) {
                update_post_meta($post_id, $key, $value);
            }
            
            return $post_id;
        }
        
        return false;
    }
}