<?php
/**
 * Plugin Name: Aetheris AI Control Center
 * Description: Manage visitor experience, AI assistant, and site appearance for the Aetheris theme.
 * Version: 1.3.0
 * Author: AI Assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Control_Center {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'localize_settings' ), 20 );
		add_filter( 'aetheris_ai_query_response', array( $this, 'apply_behavior_logic' ), 20, 2 );
	}

	public function add_menu() {
		add_menu_page(
			'Aetheris Control',
			'Aetheris Control',
			'manage_options',
			'aetheris-control',
			array( $this, 'dashboard_html' ),
			'dashicons-admin-customizer',
			2
		);
	}

	public function register_settings() {
		register_setting(
			'aetheris_cc_settings',
			'aetheris_feature_log_visibility',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_log_visibility' ),
				'default'           => 'public',
			)
		);
		register_setting(
			'aetheris_cc_settings',
			'aetheris_feature_voice_enabled',
			array(
				'type'    => 'boolean',
				'default' => true,
			)
		);
		register_setting(
			'aetheris_cc_settings',
			'aetheris_feature_color_shift',
			array(
				'type'    => 'boolean',
				'default' => true,
			)
		);
		register_setting(
			'aetheris_cc_settings',
			'aetheris_log_mode',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_log_mode' ),
				'default'           => 'technical',
			)
		);
		register_setting(
			'aetheris_cc_settings',
			'aetheris_gemini_key',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
	}

	public function sanitize_log_visibility( $value ) {
		$allowed = array( 'public', 'admin', 'hidden' );
		return in_array( $value, $allowed, true ) ? $value : 'public';
	}

	public function sanitize_log_mode( $value ) {
		$allowed = array( 'technical', 'sentient' );
		return in_array( $value, $allowed, true ) ? $value : 'technical';
	}

	public function dashboard_html() {
		if ( function_exists( 'aetheris_cc_render_dashboard' ) ) {
			aetheris_cc_render_dashboard();
			return;
		}
		$this->dashboard_html_fallback();
	}

	/** Minimal fallback if theme UI is missing. */
	private function dashboard_html_fallback() {
		?>
		<div class="wrap">
			<h1>Aetheris Control</h1>
			<p>Activate the <strong>Aetheris AI</strong> theme to use the full control panel.</p>
		</div>
		<?php
	}

	public function localize_settings() {
		$visibility = get_option( 'aetheris_feature_log_visibility', 'public' );
		$is_admin   = current_user_can( 'manage_options' );

		$show_log = true;
		if ( 'hidden' === $visibility ) {
			$show_log = false;
		}
		if ( 'admin' === $visibility && ! $is_admin ) {
			$show_log = false;
		}

		wp_add_inline_script(
			'aetheris-ai-core',
			'window.aetherisControl = {
				showLog: ' . ( $show_log ? 'true' : 'false' ) . ',
				voiceEnabled: ' . ( get_option( 'aetheris_feature_voice_enabled', 1 ) ? 'true' : 'false' ) . ',
				colorShiftEnabled: ' . ( get_option( 'aetheris_feature_color_shift', 1 ) ? 'true' : 'false' ) . '
			};',
			'before'
		);
	}

	public function apply_behavior_logic( $response, $query ) {
		$mode = get_option( 'aetheris_log_mode', 'technical' );

		if ( 'sentient' === $mode && isset( $response['reasoning'] ) ) {
			$lore_map = array(
				'Initializing heuristic scan...'        => 'Sensing neural fluctuations...',
				'Broadcasting intent to neural nodes...' => 'Harmonizing with the Aether...',
				'Intent detected'                       => 'Thought resonance identified...',
				'Adjusting nebula hue'                  => 'Shifting the digital atmosphere...',
			);

			foreach ( $response['reasoning'] as &$reason ) {
				foreach ( $lore_map as $tech => $lore ) {
					if ( strpos( $reason, $tech ) !== false ) {
						$reason = $lore;
					}
				}
			}
		}

		return $response;
	}
}

new Aetheris_Control_Center();