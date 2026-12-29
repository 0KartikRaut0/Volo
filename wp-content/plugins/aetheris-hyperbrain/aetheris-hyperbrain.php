<?php
/**
 * Plugin Name: Aetheris AI Hyper-Brain
 * Description: Advanced Gemini 1.5 LLM integration, linked to Aetheris Control Center.
 * Version: 2.0.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_HyperBrain {
    public function __construct() {
        // Link to the Centralized Query Filter
        add_filter('aetheris_ai_query_response', array($this, 'get_llm_response'), 10, 2);
    }

    public function get_llm_response($response, $query) {
        // Fetch API Key from the Centralized Control Center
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
        $api_res = wp_remote_post($url, [
            'headers' => ['Content-Type' => 'application/json'], 
            'body' => $body, 
            'timeout' => 15
        ]);

        if (is_wp_error($api_res)) return $response;

        $data = json_decode(wp_remote_retrieve_body($api_res), true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $clean = trim(str_replace(['```json', '```'], '', $text));
        $result = json_decode($clean, true);

        return $result ? $result : $response;
    }
}

new Aetheris_AI_HyperBrain();
