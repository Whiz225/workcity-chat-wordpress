<?php
namespace WorkcityChat;

class Chat_Admin {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'settings_init']);
    }
    
    public function add_admin_menu() {
        add_options_page(
            'Workcity Chat Settings',
            'Workcity Chat',
            'manage_options',
            'workcity-chat',
            [$this, 'options_page']
        );
    }
    
    public function settings_init() {
        register_setting('workcity_chat', 'workcity_chat_settings');
        
        add_settings_section(
            'workcity_chat_api_section',
            __('API Settings'),
            [$this, 'settings_section_callback'],
            'workcity_chat'
        );
        
        add_settings_field(
            'api_endpoint',
            __('Chat API Endpoint'),
            [$this, 'api_endpoint_render'],
            'workcity_chat',
            'workcity_chat_api_section'
        );
        
        add_settings_field(
            'api_key',
            __('API Key'),
            [$this, 'api_key_render'],
            'workcity_chat',
            'workcity_chat_api_section'
        );
    }
    
    public function api_endpoint_render() {
        $options = get_option('workcity_chat_settings');
        ?>
        <input type="text" name="workcity_chat_settings[api_endpoint]" 
            value="<?php echo esc_url($options['api_endpoint'] ?? ''); ?>">
        <?php
    }
    
    public function api_key_render() {
        $options = get_option('workcity_chat_settings');
        ?>
        <input type="password" name="workcity_chat_settings[api_key]" 
            value="<?php echo esc_attr($options['api_key'] ?? ''); ?>">
        <?php
    }
    
    public function settings_section_callback() {
        echo __('Configure the connection to your chat backend');
    }
    
    public function options_page() {
        ?>
        <div class="wrap">
            <h1>Workcity Chat Settings</h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('workcity_chat');
                do_settings_sections('workcity_chat');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}