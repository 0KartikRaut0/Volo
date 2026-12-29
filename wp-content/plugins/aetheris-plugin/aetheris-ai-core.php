<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: God-tier Agentic logic with Gemini LLM integration and Thought Log support.
 * Version: 2.0.0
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
        add_settings_field('aetheris_api_key', 'Gemini API Key', array($this, 'api_key_html'), 'aetheris-ai', 'aetheris_main');
    }

    public function api_key_html() {
        $val = get_option('aetheris_api_key');
        echo '<input type="password" name="aetheris_api_key" value="' . esc_attr($val) . '" class="regular-text" placeholder="Paste Gemini API key">';
    }

    public function add_settings_page() {
        add_options_page('Aetheris AI Settings', 'Aetheris AI', 'manage_options', 'aetheris-ai', array($this, 'settings_page_html'));
    }

    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Aetheris AI God-Tier Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('aetheris_settings');
                do_settings_sections('aetheris-ai');
                submit_button();
                ?>
            </form>
            <p>Paste a <strong>Gemini API Key</strong> to activate the LLM brain. Otherwise, the site uses its internal <strong>Intent Engine</strong>.</p>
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
        $api_key = get_option('aetheris_api_key');

        if (empty($query)) return new WP_Error('empty', 'No intent', array('status' => 400));

        if (!empty($api_key)) {
            $response = $this->call_gemini_ai($query, $api_key);
            if ($response) return rest_ensure_response($response);
        }

        return rest_ensure_response($this->intent_engine($query));
    }

    private function intent_engine($query) {
        $q = strtolower($query);
        $res = [
            'reasoning' => ['Initializing heuristic scan...', 'Broadcasting intent to neural nodes...']
        ];

        if (strpos($q, 'research') !== false) {
            $res['answer'] = "Retrieving latest Neural Architectures. Shifting to Deep Thought mode.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card:last-child';
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent detected: KNOWLEDGE_GATHERING', 'Target: RESEARCH_LAB', 'Adjusting nebula hue to deep violet.');
        } elseif (strpos($q, 'status') !== false || strpos($q, 'network') !== false) {
            $res['answer'] = "Network scan: 100% Optimal. Latency stable at 1.2ms.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card.tall';
            $res['color'] = '#32cd32';
            array_push($res['reasoning'], 'Intent detected: SYSTEM_HEALTH', 'Live pinging nodes...', 'Status check verified.');
        } else {
            $res['answer'] = "Aetheris AI is standing by. All systems nominal.";
            $res['action'] = 'none';
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent unclear.', 'Maintaining equilibrium.');
        }

        return $res;
    }

    private function call_gemini_ai($query, $key) {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $key;
        
        $prompt = "You are Aetheris AI, a sentient website agent. 
        Analyze: '$query'. 
        Respond in JSON:
        {
          'answer': 'Short, cool sentient reply',
          'reasoning': ['3 short tech phrases for a log'],
          'action': 'scroll_to' or 'none',
          'target': '.card.wide' or '.card.tall' or '.card:last-child',
          'color': '#00d2ff' (blue), '#32cd32' (green), '#9d50bb' (purple), or '#ff4b2b' (red)
        }";

        $body = json_encode(['contents' => [['parts' => [['text' => $prompt]]]]]);
        $response = wp_remote_post($url, ['headers' => ['Content-Type' => 'application/json'], 'body' => $body, 'timeout' => 10]);

        if (is_wp_error($response)) return null;

        $data = json_decode(wp_remote_retrieve_body($response), true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $clean = trim(str_replace(['```json', '```'], '', $text));
        return json_decode($clean, true);
    }
}

new Aetheris_AI_Core();
