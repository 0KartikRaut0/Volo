<?php
/**
 * Plugin Name: Aetheris AI Hyper-Brain
 * Description: Advanced Gemini LLM integration, linked to Aetheris Control Center.
 * Version: 2.2.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_AI_HyperBrain {
    public function __construct() {
        add_filter('aetheris_ai_query_response', array($this, 'get_llm_response'), 10, 2);
    }

    public function get_llm_response($response, $query) {
        if ($response) {
            return $response;
        }

        $key = get_option('aetheris_gemini_key');
        if (empty($key)) {
            return $response;
        }

        $site_name = get_bloginfo('name');
        $context   = '';
        if (function_exists('aetheris_ai_get_knowledge_context')) {
            $context = aetheris_ai_get_knowledge_context($query);
        }

        $context_block = $context
            ? "SITE CONTEXT (only use facts from here):\n" . $context . "\n\n"
            : '';

        $prompt = "You are the AI assistant for the website \"{$site_name}\".
{$context_block}Visitor question: \"{$query}\"

Answer helpfully using ONLY the site context when provided. If the context does not contain the answer, say you are not sure and suggest they visit Contact or ask about pricing, services, or work.
Respond ONLY with valid JSON (no markdown):
{
  \"answer\": \"Clear reply in 1-4 sentences for the visitor\",
  \"reasoning\": [\"short status line 1\", \"short status line 2\"],
  \"action\": \"none\" or \"navigate\" or \"scroll_to\",
  \"url\": \"full page URL when action is navigate, else empty string\",
  \"target\": \"CSS selector when action is scroll_to, else empty string\",
  \"color\": \"#00d2ff\" or \"#32cd32\" or \"#9d50bb\" or \"#ff4b2b\"
}

Use navigate only when the user wants to go somewhere; use none for informational answers.";

        $body = json_encode(['contents' => [['parts' => [['text' => $prompt]]]]]);
        $models = array('gemini-2.0-flash', 'gemini-1.5-flash-latest', 'gemini-1.5-flash');

        foreach ($models as $model) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . rawurlencode($key);
            $api_res = wp_remote_post($url, [
                'headers' => ['Content-Type' => 'application/json'],
                'body' => $body,
                'timeout' => 12
            ]);

            if (is_wp_error($api_res)) {
                continue;
            }

            $code = (int) wp_remote_retrieve_response_code($api_res);
            if ($code < 200 || $code >= 300) {
                continue;
            }

            $data = json_decode(wp_remote_retrieve_body($api_res), true);
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            if ($text === '') {
                continue;
            }

            $clean = trim(str_replace(['```json', '```'], '', $text));
            $result = json_decode($clean, true);

            if (!is_array($result) || empty($result['answer'])) {
                continue;
            }

            if (empty($result['action'])) {
                $result['action'] = 'none';
            }
            if ($result['action'] === 'navigate' && empty($result['url'])) {
                $result['action'] = 'none';
            }
            if ($result['action'] === 'scroll_to' && empty($result['target'])) {
                $result['action'] = 'none';
            }

            return $result;
        }

        return $response;
    }
}

new Aetheris_AI_HyperBrain();