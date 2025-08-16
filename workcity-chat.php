<?php
/**
 * Plugin Name: Workcity Chat
 * Description: Real-time chat integration for WordPress
 * Version: 1.0.0
 * Author: Your Name
 */

defined('ABSPATH') || exit;

// Define constants
define('WORKCITY_CHAT_VERSION', '1.0.0');
define('WORKCITY_CHAT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WORKCITY_CHAT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Autoload classes
spl_autoload_register(function($class) {
    $prefix = 'WorkcityChat\\';
    $base_dir = WORKCITY_CHAT_PLUGIN_DIR . 'includes/';
    
    if (strpos($class, $prefix) === 0) {
        $relative_class = substr($class, strlen($prefix));
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require $file;
        }
    }
});

// Initialize plugin
add_action('plugins_loaded', function() {
    // Register custom post type
    WorkcityChat\Chat_Session::register();
    
    // Initialize API
    new WorkcityChat\Chat_API();
    
    // Initialize widget
    new WorkcityChat\Chat_Widget();
    
    // Initialize admin
    if (is_admin()) {
        new WorkcityChat\Chat_Admin();
    }
    
    // Enqueue assets
    add_action('wp_enqueue_scripts', function() {
        wp_enqueue_style(
            'workcity-chat-css',
            WORKCITY_CHAT_PLUGIN_URL . 'assets/css/chat-widget.css',
            [],
            WORKCITY_CHAT_VERSION
        );
        
        wp_enqueue_script(
            'workcity-chat-js',
            WORKCITY_CHAT_PLUGIN_URL . 'assets/js/chat-widget.js',
            ['jquery'],
            WORKCITY_CHAT_VERSION,
            true
        );
        
        wp_localize_script('workcity-chat-js', 'workcityChat', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'api_url' => rest_url('workcity-chat/v1'),
            'nonce' => wp_create_nonce('wp_rest')
        ]);
    });
});

// Activation hook
register_activation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});