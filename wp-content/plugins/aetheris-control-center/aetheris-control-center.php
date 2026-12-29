<?php
/**
 * Plugin Name: Aetheris AI Control Center
 * Description: The Master Dashboard for Aetheris AI. Manage feature flags, visibility, and LLM behavior.
 * Version: 1.2.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_Control_Center {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        
        // Pass settings to the frontend
        add_action('wp_enqueue_scripts', array($this, 'localize_settings'), 20);
        
        // Filter AI responses based on Log Mode
        add_filter('aetheris_ai_query_response', array($this, 'apply_behavior_logic'), 20, 2);
    }

    public function add_menu() {
        add_menu_page(
            'Aetheris Control', 
            'Aetheris Control', 
            'manage_options', 
            'aetheris-control', 
            array($this, 'dashboard_html'), 
            'dashicons-superhero-alt', 
            2
        );
    }

    public function register_settings() {
        // Feature Flags
        register_setting('aetheris_cc_settings', 'aetheris_feature_log_visibility');
        register_setting('aetheris_cc_settings', 'aetheris_feature_voice_enabled');
        register_setting('aetheris_cc_settings', 'aetheris_feature_color_shift');
        register_setting('aetheris_cc_settings', 'aetheris_log_mode');
        
        // LLM Settings (Absorbed from HyperBrain)
        register_setting('aetheris_cc_settings', 'aetheris_gemini_key');
    }

    public function dashboard_html() {
        ?>
        <div class="wrap" style="background: #030014; color: #fff; padding: 20px; border-radius: 20px; min-height: 100vh;">
            <h1 style="color: #00d2ff; font-family: 'Plus Jakarta Sans', sans-serif;">Aetheris AI Control Center</h1>
            <p style="opacity: 0.7;">Centralized Neural Interface Management v1.2</p>
            
            <form method="post" action="options.php">
                <?php settings_fields('aetheris_cc_settings'); ?>
                
                <h2 style="color: #9d50bb;">1. Core Feature Flags</h2>
                <table class="form-table" style="color: #fff;">
                    <tr>
                        <th scope="row">Thought Log Visibility</th>
                        <td>
                            <select name="aetheris_feature_log_visibility">
                                <option value="public" <?php selected(get_option('aetheris_feature_log_visibility'), 'public'); ?>>Public (All Users)</option>
                                <option value="admin" <?php selected(get_option('aetheris_feature_log_visibility'), 'admin'); ?>>Admin-Only (Debug)</option>
                                <option value="hidden" <?php selected(get_option('aetheris_feature_log_visibility'), 'hidden'); ?>>Fully Hidden</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Voice Interface</th>
                        <td>
                            <input type="checkbox" name="aetheris_feature_voice_enabled" value="1" <?php checked(get_option('aetheris_feature_voice_enabled'), 1); ?> />
                            Enable Microphone Module
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Nebula Color Shifting</th>
                        <td>
                            <input type="checkbox" name="aetheris_feature_color_shift" value="1" <?php checked(get_option('aetheris_feature_color_shift'), 1); ?> />
                            Enable Neural Hue Transitions
                        </td>
                    </tr>
                </table>

                <h2 style="color: #9d50bb;">2. Personality & Behavior</h2>
                <table class="form-table" style="color: #fff;">
                    <tr>
                        <th scope="row">Log Mode</th>
                        <td>
                            <select name="aetheris_log_mode">
                                <option value="technical" <?php selected(get_option('aetheris_log_mode'), 'technical'); ?>>Technical (Plugin Status)</option>
                                <option value="sentient" <?php selected(get_option('aetheris_log_mode'), 'sentient'); ?>>Sentient (Lore/Narrative)</option>
                            </select>
                        </td>
                    </tr>
                </table>

                <h2 style="color: #9d50bb;">3. Neural Brain (Gemini LLM)</h2>
                <table class="form-table" style="color: #fff;">
                    <tr>
                        <th scope="row">Gemini API Key</th>
                        <td>
                            <input type="password" name="aetheris_gemini_key" value="<?php echo esc_attr(get_option('aetheris_gemini_key')); ?>" class="regular-text" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid #444;" placeholder="Paste API key here" />
                        </td>
                    </tr>
                </table>

                <?php do_action( 'aetheris_control_center_branding' ); ?>

                <?php do_action( 'aetheris_control_center_atmosphere' ); ?>

                <?php submit_button('Update Neural Core'); ?>
            </form>
        </div>
        <style>
            .wrap h2 { margin-top: 40px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
            .form-table th { width: 300px; color: #00d2ff; }
            .button-primary { background: #00d2ff !important; border: none !important; box-shadow: 0 0 15px rgba(0,210,255,0.4) !important; text-shadow: none !important; }
        </style>
        <?php
    }

    public function localize_settings() {
        $visibility = get_option('aetheris_feature_log_visibility', 'public');
        $is_admin = current_user_can('manage_options');
        
        $show_log = true;
        if ($visibility === 'hidden') $show_log = false;
        if ($visibility === 'admin' && !$is_admin) $show_log = false;

        wp_add_inline_script('aetheris-ai-core', '
            window.aetherisControl = {
                showLog: ' . ($show_log ? 'true' : 'false') . ',
                voiceEnabled: ' . (get_option('aetheris_feature_voice_enabled', 1) ? 'true' : 'false') . ',
                colorShiftEnabled: ' . (get_option('aetheris_feature_color_shift', 1) ? 'true' : 'false') . '
            };
        ', 'before');
    }

    public function apply_behavior_logic($response, $query) {
        $mode = get_option('aetheris_log_mode', 'technical');
        
        if ($mode === 'sentient' && isset($response['reasoning'])) {
            $lore_map = [
                'Initializing heuristic scan...' => 'Sensing neural fluctuations...',
                'Broadcasting intent to neural nodes...' => 'Harmonizing with the Aether...',
                'Intent detected' => 'Thought resonance identified...',
                'Adjusting nebula hue' => 'Shifting the digital atmosphere...'
            ];
            
            foreach ($response['reasoning'] as &$reason) {
                foreach ($lore_map as $tech => $lore) {
                    if (strpos($reason, $tech) !== false) {
                        $reason = $lore;
                    }
                }
            }
        }
        
        return $response;
    }
}

new Aetheris_Control_Center();
