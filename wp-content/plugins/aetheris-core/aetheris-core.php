<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: Essential Agentic logic for site navigation and Intent Engine fallback.
 * Version: 2.1.1
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_Core {
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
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

        if (empty($query)) return new WP_Error('empty', 'No intent', array('status' => 400));

        // Allow external plugins (like HyperBrain) to handle the query
        $response = apply_filters('aetheris_ai_query_response', null, $query);

        if ($response) {
            return rest_ensure_response($response);
        }

        // Fallback to internal Intent Engine
        return rest_ensure_response($this->intent_engine($query));
    }

    private function intent_engine($query) {
        $q = strtolower($query);
        $res = [
            'reasoning' => ['Initializing heuristic scan...', 'Broadcasting intent to neural nodes...']
        ];

        // 1. Research Intent
        if (strpos($q, 'research') !== false) {
            $res['answer'] = "Retrieving latest Neural Architectures. Shifting to Deep Thought mode.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card:last-child';
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent detected: KNOWLEDGE_GATHERING', 'Target: RESEARCH_LAB', 'Adjusting nebula hue to deep violet.');
        } 
        // 2. Status/Network Intent
        elseif (strpos($q, 'status') !== false || strpos($q, 'network') !== false || strpos($q, 'okay') !== false) {
            $res['answer'] = "Network scan: 100% Optimal. Latency stable at 1.2ms.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card.tall';
            $res['color'] = '#32cd32';
            array_push($res['reasoning'], 'Intent detected: SYSTEM_HEALTH', 'Live pinging nodes...', 'Status check verified.');
        } 
        // 3. Panic/Emergency Intent
        elseif (strpos($q, 'panic') !== false || strpos($q, 'emergency') !== false || strpos($q, 'wrong') !== false) {
            $res['answer'] = "CRITICAL STATE DETECTED. Shifting to emergency containment UI.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card.wide';
            $res['color'] = '#ff4b2b';
            array_push($res['reasoning'], 'Intent detected: SYSTEM_ALERT', 'Containment protocol active...', 'Emergency state initiated.');
        }
        // 4. Default Idle
        else {
            $res['answer'] = "Aetheris AI is standing by. All systems nominal.";
            $res['action'] = 'none';
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent unclear.', 'Maintaining equilibrium.');
        }

        return $res;
    }
}

new Aetheris_AI_Core();
