<?php
/**
 * Plugin Name: Aetheris AI Hyper-Brain
 * Description: Advanced Gemini 1.5 LLM integration for Aetheris AI Core.
 * Version: 1.0.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_HyperBrain {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_filter('aetheris_ai_query_response', array($this, 'get_llm_response'), 10, 2);
    }

    public function register_settings() {
        register_setting('aetheris_hb_settings', 'aetheris_gemini_key');
    }

    public function add_settings_page() {
        add_options_page('Hyper-Brain AI', 'Hyper-Brain AI', 'manage_options', 'aetheris-hyperbrain', array($this, 'settings_page_html'));
    }

    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Aetheris Hyper-Brain AI</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('aetheris_hb_settings');
                ?>
                <table class="form-table">
                    <tr valign="top">
                    <th scope="row">Gemini API Key</th>
                    <td><input type="password" name="aetheris_gemini_key" value="<?php echo esc_attr(get_option('aetheris_gemini_key')); ?>" class="regular-text" placeholder="Paste Gemini API key" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
            <p>Connects Aetheris AI to a live Gemini 1.5 Flash brain.</p>
        </div>
        <?php
    }

    public function get_llm_response($response, $query) {
        $key = get_option('aetheris_gemini_key');
        if (empty($key)) return $response;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $key;
        
        $prompt = "You are Aetheris AI, a sentient website agent. 
        Analyze: '$query'. 
        Respond ONLY in JSON:
        {
          \"answer\": \"Short, cool sentient reply\",
          \"reasoning\": [\"3 short tech phrases for a log\"],
          \"action\": \"scroll_to\" or \"none\",
          \"target\": \".card.wide\" or \".card.tall\" or \".card:last-child\",
          \"color\": \"#00d2ff\" (blue), \"#32cd32\" (green), \"#9d50bb\" (purple), or \"#ff4b2b\" (red)
        }";

        $body = json_encode(['contents' => [['parts' => [['text' => $prompt]]]]]);
        $api_res = wp_remote_post($url, ['headers' => ['Content-Type' => 'application/json'], 'body' => $body, 'timeout' => 10]);

        if (is_wp_error($api_res)) return $response;

        $data = json_decode(wp_remote_retrieve_body($api_res), true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $clean = trim(str_replace(['```json', '```'], '', $text));
        $result = json_decode($clean, true);

        return $result ? $result : $response;
    }
}

new Aetheris_AI_HyperBrain();
