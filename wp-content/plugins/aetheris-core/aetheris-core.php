<?php
/**
 * Plugin Name: Aetheris AI Core
 * Description: Essential Agentic logic for site navigation and Intent Engine fallback.
 * Version: 2.4.1
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

/**
 * Ensure REST/JS always receive a complete payload.
 *
 * @param array<string, mixed>|mixed $response Raw.
 * @return array<string, mixed>
 */
function aetheris_sanitize_ai_response( $response ) {
    if ( ! is_array( $response ) ) {
        $response = array();
    }
    if ( empty( $response['answer'] ) || ! is_string( $response['answer'] ) ) {
        $response['answer'] = __( 'Sorry — I could not answer that. Try pricing, services, our work, or contact.', 'aetheris' );
    }
    if ( empty( $response['action'] ) ) {
        $response['action'] = 'none';
    }
    if ( empty( $response['color'] ) ) {
        $response['color'] = '#00d2ff';
    }
    if ( empty( $response['reasoning'] ) || ! is_array( $response['reasoning'] ) ) {
        $response['reasoning'] = array( __( 'Processing complete.', 'aetheris' ) );
    }
    return $response;
}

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

        register_rest_route( 'aetheris/v1', '/contact', array(
            'methods'             => 'POST',
            'callback'            => array( $this, 'handle_contact' ),
            'permission_callback' => '__return_true',
        ) );
    }

    public function handle_contact( $request ) {
        $nonce = $request->get_header( 'X-WP-Nonce' );
        if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
            return new WP_Error( 'forbidden', 'Invalid nonce', array( 'status' => 403 ) );
        }

        $params  = $request->get_json_params();
        $name    = isset( $params['name'] ) ? sanitize_text_field( $params['name'] ) : '';
        $email   = isset( $params['email'] ) ? sanitize_email( $params['email'] ) : '';
        $company = isset( $params['company'] ) ? sanitize_text_field( $params['company'] ) : '';
        $budget  = isset( $params['budget'] ) ? sanitize_text_field( $params['budget'] ) : '';
        $message = isset( $params['message'] ) ? sanitize_textarea_field( $params['message'] ) : '';

        if ( ! $name || ! $email || ! is_email( $email ) || ! $message ) {
            return new WP_Error( 'invalid', 'Name, valid email, and message are required.', array( 'status' => 400 ) );
        }

        $to      = get_option( 'admin_email' );
        $subject = sprintf( '[Aetheris] Project inquiry from %s', $name );
        $body    = "Name: {$name}\nEmail: {$email}\nCompany: {$company}\nBudget: {$budget}\n\n{$message}";
        $headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

        $sent = wp_mail( $to, $subject, $body, $headers );
        if ( ! $sent ) {
            return new WP_Error( 'mail_failed', 'Could not send message. Try email directly.', array( 'status' => 500 ) );
        }

        return rest_ensure_response( array( 'ok' => true, 'message' => 'Thanks — we will reply within one business day.' ) );
    }

    public function handle_query($request) {
        $params = $request->get_json_params();
        $query = isset($params['query']) ? sanitize_text_field($params['query']) : '';

        if (empty($query)) return new WP_Error('empty', 'No intent', array('status' => 400));

        // Allow external plugins (like HyperBrain) to handle the query
        $response = apply_filters('aetheris_ai_query_response', null, $query);

        if ( is_array( $response ) && ! empty( $response['answer'] ) ) {
            return rest_ensure_response( aetheris_sanitize_ai_response( $response ) );
        }

        return rest_ensure_response( aetheris_sanitize_ai_response( $this->intent_engine( $query ) ) );
    }

    private function intent_engine($query) {
        $q = strtolower($query);
        $res = [
            'reasoning' => ['Initializing heuristic scan...', 'Broadcasting intent to neural nodes...']
        ];

        // Client work (quotes & case studies page)
        if ( strpos( $q, 'client' ) !== false && ( strpos( $q, 'work' ) !== false || strpos( $q, 'said' ) !== false ) ) {
            $res['answer'] = 'Loading client stories and testimonials…';
            $res['action'] = 'navigate';
            $res['url'] = home_url( '/work/' );
            $res['color'] = '#9d50bb';
            array_push( $res['reasoning'], 'Intent: CLIENT_WORK', 'Routing to /work/' );
        }
        // Portfolio archive
        elseif ( strpos( $q, 'portfolio' ) !== false || ( strpos( $q, 'project' ) !== false && strpos( $q, 'client' ) === false ) ) {
            $res['answer'] = 'Opening portfolio project archive…';
            $res['action'] = 'navigate';
            $res['url'] = home_url( '/portfolio/' );
            $res['color'] = '#9d50bb';
            array_push( $res['reasoning'], 'Intent: PORTFOLIO_ARCHIVE', 'Routing to /portfolio/' );
        }
        elseif ( strpos( $q, 'work' ) !== false || strpos( $q, 'project' ) !== false ) {
            $res['answer'] = 'Opening client work…';
            $res['action'] = 'navigate';
            $res['url'] = home_url( '/work/' );
            $res['color'] = '#9d50bb';
            array_push( $res['reasoning'], 'Intent: PORTFOLIO', 'Routing to work or archive' );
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
        elseif ( strpos( $q, 'contact' ) !== false || strpos( $q, 'hire' ) !== false || strpos( $q, 'talk' ) !== false || strpos( $q, 'book' ) !== false || strpos( $q, 'call' ) !== false ) {
            $res['answer'] = "Initializing communication uplink...";
            $res['action'] = 'navigate';
            $res['url'] = site_url('/contact/');
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent detected: COMMUNICATIONS', 'Routing to /contact/');
        }
        // 4. Delivery / track record (home scroll)
        elseif (strpos($q, 'delivery') !== false || strpos($q, 'projects') !== false || strpos($q, 'clients') !== false) {
            $res['answer'] = "Highlighting our delivery track record on the home page.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card-delivery';
            $res['color'] = '#32cd32';
            array_push($res['reasoning'], 'Intent: DELIVERY_STATS', 'Surfacing case metrics');
        }
        // 5. Portfolio highlight on home
        elseif (strpos($q, 'case') !== false || strpos($q, 'example') !== false) {
            $res['answer'] = "Showing selected client work.";
            $res['action'] = 'scroll_to';
            $res['target'] = '.card-portfolio';
            $res['color'] = '#9d50bb';
            array_push($res['reasoning'], 'Intent: CASE_STUDIES', 'Home portfolio card');
        }
        // 6. Panic/Emergency Intent (support)
        elseif (strpos($q, 'panic') !== false || strpos($q, 'emergency') !== false || strpos($q, 'wrong') !== false) {
            $res['answer'] = "Routing you to contact — our team can help immediately.";
            $res['action'] = 'navigate';
            $res['url'] = home_url('/contact/');
            $res['color'] = '#ff4b2b';
            array_push($res['reasoning'], 'Intent: URGENT_SUPPORT', 'Contact escalation');
        }
        // 7. Default — site knowledge plugin lists real topics when active
        else {
            if ( class_exists( 'Aetheris_Knowledge_Resolver' ) ) {
                return Aetheris_Knowledge_Resolver::help_fallback();
            }
            $res['answer'] = 'Ask about pricing, services, software, our work, or contact — or say "open contact" to reach us.';
            $res['action'] = 'none';
            $res['color'] = '#00d2ff';
            array_push($res['reasoning'], 'Intent unclear.', 'Keyword hints only.' );
        }

        return $res;
    }
}

new Aetheris_AI_Core();
