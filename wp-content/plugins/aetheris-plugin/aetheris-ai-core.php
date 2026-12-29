<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: High-end Agentic logic for AI-driven navigation and site state control.
 * Version: 1.1.1
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_Core {
    
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function register_settings() {
        register_setting('aetheris_settings', 'aetheris_api_key');
        add_settings_section('aetheris_main', 'API Configuration', null, 'aetheris-ai');
        add_settings_field('aetheris_api_key', 'OpenAI/Gemini API Key', array($this, 'api_key_html'), 'aetheris-ai', 'aetheris_main');
    }

    public function api_key_html() {
        $val = get_option('aetheris_api_key');
        echo '<input type="password" name="aetheris_api_key" value="' . esc_attr($val) . '" class="regular-text">';
    }

    public function add_settings_page() {
        add_options_page('Aetheris AI Settings', 'Aetheris AI', 'manage_options', 'aetheris-ai', array($this, 'settings_page_html'));
    }

    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Aetheris AI Core Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('aetheris_settings');
                do_settings_sections('aetheris-ai');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function register_routes() {
        register_rest_route('aetheris/v1', '/query', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_query'),
            'permission_callback' => '__return_true'
        ));
    }

    public function handle_query($request) {
        $params = $request->get_json_params();
        $query = isset($params['query']) ? sanitize_text_field($params['query']) : '';

        if (empty($query)) {
            return new WP_Error('empty_query', 'Empty intent received', array('status' => 400));
        }

        $response = $this->refined_intent_engine($query);
        return rest_ensure_response($response);
    }

    private function refined_intent_engine($query) {
        $q = strtolower($query);
        
        // Define Intents (Matching the card classes in index.html)
        $intents = [
            'solutions' => ['service', 'solution', 'help', 'product', 'offer', 'do', 'emergency', 'panic', 'wrong'],
            'status'    => ['status', 'uptime', 'health', 'network', 'latenc', 'optimal', 'okay', 'working'],
            'research'  => ['research', 'paper', 'neural', 'future', 'architecture', 'learn', 'lab']
        ];

        foreach ($intents as $intent => $keywords) {
            foreach ($keywords as $key) {
                if (strpos($q, $key) !== false) {
                    return $this->get_intent_response($intent, $q);
                }
            }
        }

        return [
            'answer' => "System is idling in low-power state. Awaiting specific directive...",
            'action' => 'none',
            'color'  => '#00d2ff'
        ];
    }

    private function get_intent_response($intent, $query) {
        // Multi-intent detection for emergency
        if (strpos($query, 'wrong') !== false || strpos($query, 'panic') !== false || strpos($query, 'emergency') !== false) {
            return [
                'answer' => "CRITICAL STATE DETECTED. Shifting to emergency containment UI.",
                'action' => 'scroll_to',
                'target' => '.card.wide', // Focusing on Solutions
                'color'  => '#ff4b2b'
            ];
        }

        $responses = [
            'solutions' => [
                'answer' => "Accessing Neural Solution matrices. Navigating to Intelligence Core...",
                'action' => 'scroll_to',
                'target' => '.card.wide',
                'color'  => '#00d2ff'
            ],
            'status' => [
                'answer' => "Network scan complete. Latency at 1.2ms. All nodes OPTIMAL.",
                'action' => 'scroll_to',
                'target' => '.card.tall',
                'color'  => '#32cd32'
            ],
            'research' => [
                'answer' => "Retrieving latest Neural Architectures for 2027...",
                'action' => 'scroll_to',
                'target' => '.card:last-child',
                'color'  => '#9d50bb'
            ]
        ];

        return $responses[$intent];
    }
}

new Aetheris_AI_Core();
