<?php
/**
 * Plugin Name: Aetheris Chatbot
 * Description: Floating site chat — uses the same AI brain as the command bar (Aetheris Core + optional Gemini).
 * Version: 1.0.3
 * Author: AI Assistant
 * Requires Plugins: aetheris-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Chatbot {

	const OPTION_KEY = 'aetheris_chatbot_settings';

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		// Before wp_print_footer_scripts (priority 20) so chatbot.js finds the DOM.
		add_action( 'wp_footer', array( $this, 'render_widget' ), 5 );
		add_action( 'aetheris_control_center_after_experience', array( $this, 'render_control_center' ) );
	}

	public static function defaults() {
		return array(
			'enabled'     => 1,
			'position'    => 'right',
			'title'       => 'Aetheris Assistant',
			'greeting'    => 'Hi! Ask about software, websites, pricing, or say “book a call”.',
			'placeholder' => 'Type your question…',
			'show_mobile' => 1,
		);
	}

	public static function get_settings() {
		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( self::defaults(), $saved );
	}

	public function register_settings() {
		register_setting(
			'aetheris_cc_settings',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * @param array<string, mixed>|mixed $input Raw.
	 * @return array<string, mixed>
	 */
	public function sanitize_settings( $input ) {
		$d = self::defaults();
		if ( ! is_array( $input ) ) {
			return $d;
		}
		$pos = isset( $input['position'] ) ? sanitize_key( $input['position'] ) : $d['position'];
		if ( ! in_array( $pos, array( 'left', 'right' ), true ) ) {
			$pos = 'right';
		}
		return array(
			'enabled'     => empty( $input['enabled'] ) ? 0 : 1,
			'position'    => $pos,
			'title'       => sanitize_text_field( $input['title'] ?? $d['title'] ),
			'greeting'    => sanitize_text_field( $input['greeting'] ?? $d['greeting'] ),
			'placeholder' => sanitize_text_field( $input['placeholder'] ?? $d['placeholder'] ),
			'show_mobile' => empty( $input['show_mobile'] ) ? 0 : 1,
		);
	}

	public function enqueue_assets() {
		if ( is_admin() || ! $this->should_show() ) {
			return;
		}

		wp_enqueue_style(
			'aetheris-chatbot',
			plugins_url( 'assets/chatbot.css', __FILE__ ),
			array(),
			'1.0.3'
		);
		wp_enqueue_script(
			'aetheris-chatbot',
			plugins_url( 'assets/chatbot.js', __FILE__ ),
			array(),
			'1.0.3',
			true
		);
		wp_localize_script(
			'aetheris-chatbot',
			'aetherisChatbot',
			array(
				'restUrl'  => esc_url_raw( rest_url( 'aetheris/v1' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'contact'  => esc_url_raw( home_url( '/contact/' ) ),
				'title'    => self::get_settings()['title'],
				'greeting' => self::get_settings()['greeting'],
			)
		);
	}

	private function should_show() {
		$s = self::get_settings();
		if ( empty( $s['enabled'] ) ) {
			return false;
		}
		if ( empty( $s['show_mobile'] ) && wp_is_mobile() ) {
			return false;
		}
		return true;
	}

	public function render_widget() {
		if ( ! $this->should_show() ) {
			return;
		}
		$s   = self::get_settings();
		$pos = 'left' === $s['position'] ? 'is-left' : 'is-right';
		?>
		<div id="aetheris-chatbot" class="aetheris-chatbot <?php echo esc_attr( $pos ); ?>" aria-live="polite">
			<button type="button" class="aetheris-chatbot-launcher glass" id="aetheris-chatbot-launcher" aria-expanded="false" aria-controls="aetheris-chatbot-panel" aria-label="<?php echo esc_attr( $s['title'] ); ?>">
				<span class="aetheris-chatbot-launcher-icon" aria-hidden="true">💬</span>
				<span class="aetheris-chatbot-launcher-label"><?php echo esc_html( $s['title'] ); ?></span>
			</button>
			<div class="aetheris-chatbot-panel glass" id="aetheris-chatbot-panel" role="dialog" aria-label="<?php echo esc_attr( $s['title'] ); ?>" hidden>
				<header class="aetheris-chatbot-header">
					<span class="aetheris-chatbot-header-title"><?php echo esc_html( $s['title'] ); ?></span>
					<button type="button" class="aetheris-chatbot-close" id="aetheris-chatbot-close" aria-label="<?php esc_attr_e( 'Close chat', 'aetheris-chatbot' ); ?>">×</button>
				</header>
				<div class="aetheris-chatbot-messages" id="aetheris-chatbot-messages"></div>
				<div class="aetheris-chatbot-quick" id="aetheris-chatbot-quick">
					<button type="button" data-query="What does pricing look like?">Pricing</button>
					<button type="button" data-query="I want to book a discovery call">Book a call</button>
					<button type="button" data-query="Tell me about your services">Services</button>
				</div>
				<form class="aetheris-chatbot-form" id="aetheris-chatbot-form">
					<label class="screen-reader-text" for="aetheris-chatbot-input"><?php esc_html_e( 'Message', 'aetheris-chatbot' ); ?></label>
					<input type="text" id="aetheris-chatbot-input" name="message" autocomplete="off" placeholder="<?php echo esc_attr( $s['placeholder'] ); ?>" />
					<button type="submit" class="aetheris-chatbot-send"><?php esc_html_e( 'Send', 'aetheris-chatbot' ); ?></button>
				</form>
			</div>
		</div>
		<?php
	}

	public function render_control_center() {
		if ( ! function_exists( 'aetheris_cc_card_open' ) ) {
			return;
		}
		$s       = self::get_settings();
		$prefix  = self::OPTION_KEY;
		$core_on = class_exists( 'Aetheris_AI_Core' );
		?>
		<?php aetheris_cc_card_open( 'Floating chatbot', 'Bubble on every page — same answers as the home command bar AI.' ); ?>
			<?php if ( ! $core_on ) : ?>
				<tr>
					<td colspan="2">
						<div class="aetheris-cc-callout aetheris-cc-callout--warn">Activate <strong>Aetheris AI Core</strong> for chat to work.</div>
					</td>
				</tr>
			<?php endif; ?>
			<tr>
				<th scope="row">Enable chatbot</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[enabled]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?> /> Show chat bubble on the site</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Position</th>
				<td>
					<select name="<?php echo esc_attr( $prefix ); ?>[position]" class="aetheris-cc-select">
						<option value="right" <?php selected( $s['position'], 'right' ); ?>>Bottom right</option>
						<option value="left" <?php selected( $s['position'], 'left' ); ?>>Bottom left</option>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row">Title</th>
				<td><input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[title]" value="<?php echo esc_attr( $s['title'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row">Welcome message</th>
				<td><input type="text" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[greeting]" value="<?php echo esc_attr( $s['greeting'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row">Input placeholder</th>
				<td><input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[placeholder]" value="<?php echo esc_attr( $s['placeholder'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row">Mobile</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[show_mobile]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[show_mobile]" value="1" <?php checked( $s['show_mobile'], 1 ); ?> /> Show on phones and tablets</label>
				</td>
			</tr>
		<?php
		aetheris_cc_card_close();
	}
}

new Aetheris_Chatbot();