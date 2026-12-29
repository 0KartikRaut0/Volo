<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: Essential Agentic logic for site navigation and Intent Engine fallback.
 * Version: 2.2.0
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

        // Portfolio
        if (strpos($q, 'portfolio') !== false || strpos($q, 'work') !== false || strpos($q, 'project') !== false) {
            $res['answer'] = "Opening portfolio archive…";
            $res['action'] = 'navigate';
            $res['url'] = home_url('/portfolio/');
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent: PORTFOLIO', 'Routing to /portfolio/');
        }
        // About
        elseif (strpos($q, 'about') !== false || strpos($q, 'who') !== false) {
            $res['answer'] = "Loading mission and team profile…";
            $res['action'] = 'navigate';
            $res['url'] = home_url('/about/');
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent: ABOUT', 'Routing to /about/');
        }
        // Pricing
        elseif (strpos($q, 'price') !== false || strpos($q, 'pricing') !== false || strpos($q, 'cost') !== false) {
            $res['answer'] = "Displaying pricing matrices…";
            $res['action'] = 'navigate';
            $res['url'] = home_url('/pricing/');
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent: PRICING', 'Routing to /pricing/');
        }
        // 1. Software Intent (Redirect to Page)
        elseif (strpos($q, 'software') !== false || strpos($q, 'app') !== false) {
            $res['answer'] = "Redirecting to our Neural Software infrastructure...";
            $res['action'] = 'navigate';
            $res['url'] = site_url('/software/');
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent detected: SOFTWARE_CORE', 'Routing to /software/');
        } 
        // 2. Services Intent (Redirect to Page)
        elseif (strpos($q, 'service') !== false || strpos($q, 'solution') !== false) {
            $res['answer'] = "Opening Web Services portal...";
            $res['action'] = 'navigate';
            $res['url'] = site_url('/services/');
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent detected: WEB_SERVICES', 'Routing to /services/');
        }
        // 3. Contact Intent (Redirect to Page)
        elseif (strpos($q, 'contact') !== false || strpos($q, 'hire') !== false || strpos($q, 'talk') !== false) {
            $res['answer'] = "Initializing communication uplink...";
            $res['action'] = 'navigate';
            $res['url'] = site_url('/contact/');
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent detected: COMMUNICATIONS', 'Routing to /contact/');
        }
        // 4. Status/Network Intent (Local Scroll)
        elseif (strpos($q, 'status') !== false || strpos($q, 'network') !== false || strpos($q, 'okay') !== false) {
            $res['answer'] = "Network scan: 100% Optimal. Latency stable at 1.2ms.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card.tall';
            $res['color'] = '#32cd32';
            array_push($res['reasoning'], 'Intent detected: SYSTEM_HEALTH', 'Live pinging nodes...', 'Status check verified.');
        } 
        // 5. Research Intent (Local Scroll)
        elseif (strpos($q, 'research') !== false || strpos($q, 'lab') !== false) {
            $res['answer'] = "Retrieving latest Neural Architectures for 2027...";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card:last-child';
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent detected: KNOWLEDGE_GATHERING', 'Target: RESEARCH_LAB');
        }
        // 6. Panic/Emergency Intent
        elseif (strpos($q, 'panic') !== false || strpos($q, 'emergency') !== false || strpos($q, 'wrong') !== false) {
            $res['answer'] = "CRITICAL STATE DETECTED. Shifting to emergency containment UI.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card.wide';
            $res['color'] = '#ff4b2b';
            array_push($res['reasoning'], 'Intent detected: SYSTEM_ALERT', 'Containment protocol active...');
        }
        // 7. Default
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
