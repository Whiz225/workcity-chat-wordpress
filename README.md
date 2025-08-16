# Workcity Chat WordPress Plugin

[![WordPress](https://img.shields.io/badge/WordPress-6.0+-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

WordPress integration for Workcity's real-time chat system, providing both widget and shortcode implementations for seamless integration into any WordPress site.

## Features

- **Real-time Messaging**: AJAX-powered chat interface
- **Custom Post Types**:
  - `chat_session` for conversation management
  - `chat_message` for individual messages
- **Multiple Integration Options**:
  - Shortcode (`[workcity_chat]`)
  - WordPress Widget
  - Direct template inclusion
- **Role-Based Access**: Leverages WordPress roles and capabilities
- **Admin Dashboard**: Configuration panel for API settings
- **Responsive Design**: Works on all device sizes

## Tech Stack

**Core:**

- WordPress 6.0+
- PHP 7.4+
- MySQL 5.6+

**Frontend:**

- jQuery (WordPress bundled)
- Custom CSS with responsive design
- AJAX for real-time updates

**Backend:**

- WordPress REST API
- Custom WP_Ajax handlers
- WordPress Settings API

## Installation

### Prerequisites

- WordPress 6.0+ installed
- PHP 7.4+ enabled
- MySQL 5.6+ database

### Installation Steps

1. **Clone the repository**:
   ```bash
   git clone https://github.com/yourusername/workcity-chat-wordpress.git
   ```
2. **Install the plugin**:
   -Upload the workcity-chat-wordpress folder to /wp-content/plugins/
   -OR install via WordPress admin (Upload ZIP)

3. **Activate the plugin**:
   -Navigate to WordPress Admin → Plugins
   -Activate "Workcity Chat"

4. **Configure settings**:
   -Go to Settings → Workcity Chat
   -Enter your API credentials
   -Save changes

## Project Structure

-workcity-chat-wordpress/
-├── includes/ # Core plugin functionality
-│ ├── Chat_Admin.php # Admin settings interface
-│ ├── Chat_API.php # REST API endpoints
-│ ├── Chat_Session.php # Custom post type definitions
-│ └── Chat_Widget.php # Frontend UI implementation
-├── assets/ # Static assets
-│ ├── css/ # Stylesheets
-│ │ └── chat-widget.css # Main styles
-│ └── js/ # JavaScript
-│ └── chat-widget.js # Client-side logic
-├── templates/ # View templates
-│ └── chat-widget.php # Default chat interface
-├── readme.txt # WordPress.org description
-└── workcity-chat.php # Main plugin file

Challenges & Solutions

1. Real-time Communication
   -Challenge: Implementing real-time updates within WordPress constraints

   ## Solution:

   ```php

   ```

## AJAX polling implementation

add_action('wp_ajax_workcity_chat_get_updates', [$this, 'get_updates']);
add_action('wp_ajax_nopriv_workcity_chat_get_updates', [$this, 'auth_failed']);

## JavaScript polling

setInterval(function() {
$.post(ajaxurl, {
action: 'workcity_chat_get_updates',
session_id: currentSession
});
}, 5000);

````
2. Data Modeling
-Challenge: Efficient message storage and retrieval
## Solution:
```php
 ## Custom post type with optimized meta
register_post_type('chat_message', [
  'show_in_rest' => true,
  'supports' => ['custom-fields']
]);

 ## Message meta structure
update_post_meta($message_id, '_message_data', [
  'sender' => get_current_user_id(),
  'timestamp' => time(),
  'content' => sanitize_text_field($content)
]);
3. Security Implementation
-Challenge: Secure user authentication
## Solution:
```php
## Permission checking
public function check_permission($request) {
  if (!is_user_logged_in()) {
    return new WP_Error('rest_forbidden', __('You must be logged in.'), [
      'status' => 401
    ]);
  }
  return true;
}

## Nonce verification
add_action('wp_ajax_workcity_chat_send_message', function() {
  check_ajax_referer('workcity_chat_nonce', 'security');
  ## Process message
});
````

##B Development
Building Assets

```bash
# Install dependencies
npm install

# Build for production
npm run build
```
