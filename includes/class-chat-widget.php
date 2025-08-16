<?php
namespace WorkcityChat;

class Chat_Widget {
    public function __construct() {
        // Register shortcode
        add_shortcode('workcity_chat', [$this, 'render_shortcode']);
        
        // Register widget
        add_action('widgets_init', function() {
            register_widget('WorkcityChat\Chat_Widget_Class');
        });
        
        // AJAX handlers
        add_action('wp_ajax_workcity_chat_send_message', [$this, 'ajax_send_message']);
        add_action('wp_ajax_nopriv_workcity_chat_send_message', [$this, 'ajax_no_permission']);
    }
    
    public function render_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<div class="workcity-chat-notice">Please log in to use the chat</div>';
        }
        
        ob_start();
        include WORKCITY_CHAT_PLUGIN_DIR . 'templates/chat-widget.php';
        return ob_get_clean();
    }
    
    public function ajax_send_message() {
        check_ajax_referer('wp_rest', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error('Unauthorized', 401);
        }
        
        $session_id = absint($_POST['session_id']);
        $content = sanitize_text_field($_POST['content']);
        
        $response = wp_remote_post(rest_url('workcity-chat/v1/messages'), [
            'headers' => [
                'X-WP-Nonce' => wp_create_nonce('wp_rest'),
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode([
                'session_id' => $session_id,
                'content' => $content
            ])
        ]);
        
        if (is_wp_error($response)) {
            wp_send_json_error($response->get_error_message(), 500);
        }
        
        wp_send_json_success();
    }
    
    public function ajax_no_permission() {
        wp_send_json_error('Unauthorized', 401);
    }
}

class Chat_Widget_Class extends \WP_Widget {
    public function __construct() {
        parent::__construct(
            'workcity_chat_widget',
            __('Workcity Chat Widget'),
            ['description' => __('Displays the chat widget')]
        );
    }
    
    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        echo do_shortcode('[workcity_chat]');
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Chat');
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>"
                name="<?php echo $this->get_field_name('title'); ?>" type="text"
                value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}