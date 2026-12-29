<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: High-end Agentic logic for AI-driven navigation and site state control.
 * Version: 1.1.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_Core {
    
    // API Configuration (Ready for Gemini/OpenAI)
    private $api_key = ''; // Add your key here
    private $model = 'gemini-1.5-flash'; 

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
        $query = sanitize_text_field($params['query']);
        $context = isset($params['context']) ? sanitize_text_field($params['context']) : 'home';

        if (empty($query)) {
            return new WP_Error('empty_query', 'Empty intent received', array('status' => 400));
        }

        // 1. If API Key is set, try real LLM. Otherwise, use Refined Mock Logic.
        $this->api_key = get_option('aetheris_api_key');
        
        if (!empty($this->api_key)) {
            $response = $this->call_real_ai($query, $context);
        } else {
            $response = $this->refined_intent_engine($query);
        }

        return rest_ensure_response($response);
    }

    /**
     * The Refined Intent Engine
     * Uses fuzzy matching and keyword weighting to simulate agentic behavior.
     */
    private function refined_intent_engine($query) {
        $q = strtolower($query);
        
        // Define Intents
        $intents = [
            'solutions' => ['service', 'solution', 'help', 'product', 'offer', 'do'],
            'status'    => ['status', 'uptime', 'health', 'network', 'latenc', 'optimal'],
            'research'  => ['research', 'paper', 'neural', 'future', 'architecture', 'learn'],
            'models'    => ['model', 'active', 'ai', 'agent', 'many'],
            'contact'   => ['contact', 'hire', 'talk', 'human', 'email', 'reach'],
            'emergency' => ['panic', 'error', 'wrong', 'fail', 'stop']
        ];

        foreach ($intents as $intent => $keywords) {
            foreach ($keywords as $key) {
                if (strpos($q, $key) !== false) {
                    return $this->get_intent_response($intent);
                }
            }
        }

        // Default "Neural Drift" Response
        return [
            'answer' => "System is idling in low-power state. Awaiting specific directive...",
            'action' => 'change_state',
            'state'  => 'idle',
            'color'  => '#00d2ff'
        ];
    }

    private function get_intent_response($intent) {
        $responses = [
            'solutions' => [
                'answer' => "Accessing Neural Solution matrices. Navigating to Intelligence Core...",
                'action' => 'scroll_to',
                'target' => '.card.wide',
                'state'  => 'active',
                'color'  => '#00d2ff'
            ],
            'status' => [
                'answer' => "Network scan complete. Latency at 1.2ms. All nodes OPTIMAL.",
                'action' => 'scroll_to',
                'target' => '.card.tall',
                'state'  => 'scanning',
                'color'  => '#32cd32'
            ],
            'research' => [
                'answer' => "Retrieving latest Neural Architectures for 2027...",
                'action' => 'scroll_to',
                'target' => '.card:last-child',
                'state'  => 'deep_thought',
                'color'  => '#9d50bb'
            ],
            'emergency' => [
                'answer' => "CRITICAL STATE DETECTED. Shifting to emergency containment UI.",
                'action' => 'change_state',
                'state'  => 'alert',
                'color'  => '#ff4b2b'
            ]
        ];

        return $responses[$intent] ?? $responses['solutions'];
    }

    /**
     * Placeholder for real LLM Call
     */
    private function call_real_ai($query, $context) {
        // Here you would implement the curl request to OpenAI/Gemini
        // and return the structured JSON.
        return [
            'answer' => "Real AI connected. Processing: " . $query,
            'action' => 'none'
        ];
    }
}

new Aetheris_AI_Core();
