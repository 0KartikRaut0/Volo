<?php
/**
 * Plugin Name: Aetheris Advertise
 * Description: Sponsored placements on the site — banner, inline, and optional bottom strip. Managed in Aetheris Control Center.
 * Version: 1.0.0
 * Author: AI Assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Advertise {

	const OPTION_KEY = 'aetheris_advertise_settings';

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_shortcode( 'aetheris_ad', array( $this, 'shortcode' ) );
		add_filter( 'the_content', array( $this, 'maybe_inject_inline' ), 18 );
		add_action( 'wp_footer', array( $this, 'render_strip' ), 8 );
		add_action( 'aetheris_control_center_after_site', array( $this, 'render_control_center' ) );
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		$contact = home_url( '/contact/' );
		return array(
			'enabled'         => 1,
			'show_label'      => 1,
			'label_text'      => 'Sponsored',
			'hide_for_admins' => 0,
			'dismissible'     => 1,
			'slots'           => array(
				'banner' => array(
					'enabled'   => 1,
					'headline'  => 'Ship your next product with a senior software team',
					'body'      => 'Custom apps, WordPress builds, and AI integrations — scoped sprints from discovery to launch.',
					'cta'       => 'Book a discovery call',
					'url'       => $contact,
					'image_url' => '',
				),
				'inline' => array(
					'enabled'   => 0,
					'headline'  => 'Need help with a roadmap or estimate?',
					'body'      => 'We publish fixed-scope proposals for software and site work within a week of kickoff.',
					'cta'       => 'Talk to us',
					'url'       => $contact,
					'image_url' => '',
				),
				'strip'  => array(
					'enabled'   => 0,
					'headline'  => 'Limited Q1 build slots',
					'body'      => 'Reserve a discovery call for your MVP, redesign, or AI feature.',
					'cta'       => 'Reserve slot',
					'url'       => $contact,
					'image_url' => '',
				),
			),
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$merged = wp_parse_args( $saved, self::defaults() );
		if ( ! isset( $merged['slots'] ) || ! is_array( $merged['slots'] ) ) {
			$merged['slots'] = self::defaults()['slots'];
		}
		foreach ( self::defaults()['slots'] as $key => $slot_defaults ) {
			$merged['slots'][ $key ] = wp_parse_args(
				isset( $merged['slots'][ $key ] ) && is_array( $merged['slots'][ $key ] ) ? $merged['slots'][ $key ] : array(),
				$slot_defaults
			);
		}
		return $merged;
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

		$slots = array();
		foreach ( $d['slots'] as $id => $slot_defaults ) {
			$raw = isset( $input['slots'][ $id ] ) && is_array( $input['slots'][ $id ] ) ? $input['slots'][ $id ] : array();
			$slots[ $id ] = array(
				'enabled'   => empty( $raw['enabled'] ) ? 0 : 1,
				'headline'  => sanitize_text_field( $raw['headline'] ?? $slot_defaults['headline'] ),
				'body'      => sanitize_textarea_field( $raw['body'] ?? $slot_defaults['body'] ),
				'cta'       => sanitize_text_field( $raw['cta'] ?? $slot_defaults['cta'] ),
				'url'       => esc_url_raw( $raw['url'] ?? $slot_defaults['url'] ),
				'image_url' => esc_url_raw( $raw['image_url'] ?? '' ),
			);
		}

		return array(
			'enabled'         => empty( $input['enabled'] ) ? 0 : 1,
			'show_label'      => empty( $input['show_label'] ) ? 0 : 1,
			'label_text'      => sanitize_text_field( $input['label_text'] ?? $d['label_text'] ),
			'hide_for_admins' => empty( $input['hide_for_admins'] ) ? 0 : 1,
			'dismissible'     => empty( $input['dismissible'] ) ? 0 : 1,
			'slots'           => $slots,
		);
	}

	public function enqueue_assets() {
		if ( is_admin() || ! $this->should_render_any() ) {
			return;
		}

		wp_enqueue_style(
			'aetheris-advertise',
			plugins_url( 'assets/advertise.css', __FILE__ ),
			array(),
			'1.0.0'
		);

		$s = self::get_settings();
		if ( ! empty( $s['dismissible'] ) ) {
			wp_enqueue_script(
				'aetheris-advertise',
				plugins_url( 'assets/advertise.js', __FILE__ ),
				array(),
				'1.0.0',
				true
			);
		}
	}

	private function should_render_any() {
		$s = self::get_settings();
		if ( empty( $s['enabled'] ) ) {
			return false;
		}
		if ( ! empty( $s['hide_for_admins'] ) && current_user_can( 'manage_options' ) ) {
			return false;
		}
		foreach ( $s['slots'] as $slot ) {
			if ( ! empty( $slot['enabled'] ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * @param string $placement banner|inline|strip.
	 */
	private function should_render_slot( $placement ) {
		if ( ! $this->should_render_any() ) {
			return false;
		}
		$s    = self::get_settings();
		$slot = $s['slots'][ $placement ] ?? null;
		return is_array( $slot ) && ! empty( $slot['enabled'] );
	}

	/**
	 * @param array<string, string> $atts Shortcode attributes.
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'placement' => 'banner',
			),
			$atts,
			'aetheris_ad'
		);
		$placement = sanitize_key( $atts['placement'] );
		if ( ! in_array( $placement, array( 'banner', 'inline', 'strip' ), true ) ) {
			$placement = 'banner';
		}
		return $this->render_slot( $placement );
	}

	public function maybe_inject_inline( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( ! $this->should_render_slot( 'inline' ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'aetheris-ad--inline' ) ) {
			return $content;
		}

		$ad = $this->render_slot( 'inline' );
		if ( '' === $ad ) {
			return $content;
		}

		if ( preg_match( '/<\/p>/i', $content, $match, PREG_OFFSET_CAPTURE ) ) {
			$pos = $match[0][1] + strlen( $match[0][0] );
			return substr( $content, 0, $pos ) . $ad . substr( $content, $pos );
		}

		return $ad . $content;
	}

	public function render_strip() {
		if ( ! $this->should_render_slot( 'strip' ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in render_slot.
		echo $this->render_slot( 'strip' );
	}

	/**
	 * @param string $placement Slot id.
	 */
	public function render_slot( $placement ) {
		if ( ! $this->should_render_slot( $placement ) ) {
			return '';
		}

		$s       = self::get_settings();
		$slot    = $s['slots'][ $placement ];
		$label   = ! empty( $s['show_label'] ) ? $s['label_text'] : '';
		$classes = array(
			'aetheris-ad',
			'aetheris-ad--' . $placement,
			'glass',
		);
		if ( ! empty( $s['dismissible'] ) ) {
			$classes[] = 'is-dismissible';
		}

		$headline = $slot['headline'];
		$body     = $slot['body'];
		$cta      = $slot['cta'];
		$url      = $slot['url'];
		$img      = $slot['image_url'];

		if ( '' === trim( $headline . $body . $cta ) ) {
			return '';
		}

		ob_start();
		?>
		<aside
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-aetheris-ad="<?php echo esc_attr( $placement ); ?>"
			role="complementary"
			aria-label="<?php echo esc_attr( $label ? $label . ': ' . $headline : $headline ); ?>"
		>
			<?php if ( $label ) : ?>
				<span class="aetheris-ad__label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $s['dismissible'] ) ) : ?>
				<button type="button" class="aetheris-ad__dismiss" data-dismiss-ad="<?php echo esc_attr( $placement ); ?>" aria-label="<?php esc_attr_e( 'Dismiss ad', 'aetheris-advertise' ); ?>">×</button>
			<?php endif; ?>
			<div class="aetheris-ad__inner">
				<?php if ( $img ) : ?>
					<div class="aetheris-ad__media">
						<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async" />
					</div>
				<?php endif; ?>
				<div class="aetheris-ad__copy">
					<?php if ( $headline ) : ?>
						<p class="aetheris-ad__headline"><?php echo esc_html( $headline ); ?></p>
					<?php endif; ?>
					<?php if ( $body ) : ?>
						<p class="aetheris-ad__body"><?php echo esc_html( $body ); ?></p>
					<?php endif; ?>
					<?php if ( $cta && $url ) : ?>
						<a class="aetheris-ad__cta" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $cta ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</aside>
		<?php
		$html = ob_get_clean();
		return $html;
	}

	public function render_control_center() {
		if ( ! function_exists( 'aetheris_cc_card_open' ) ) {
			return;
		}
		$s      = self::get_settings();
		$prefix = self::OPTION_KEY;
		$slots  = array(
			'banner' => 'Top banner (shortcode in theme templates)',
			'inline' => 'Inside page & post body (after first paragraph)',
			'strip'  => 'Fixed strip above the footer on every page',
		);
		?>
		<?php aetheris_cc_card_open( 'Site advertising', 'Promote offers, partners, or your own services. Use the shortcode [aetheris_ad placement="banner"] in any page.' ); ?>
			<tr>
				<th scope="row">Enable ads</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[enabled]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?> /> Show configured placements on the public site</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Label</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[show_label]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[show_label]" value="1" <?php checked( $s['show_label'], 1 ); ?> /> Show “Sponsored” badge</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[label_text]" value="<?php echo esc_attr( $s['label_text'] ); ?>" placeholder="Sponsored" />
				</td>
			</tr>
			<tr>
				<th scope="row">Visitors</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[hide_for_admins]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[hide_for_admins]" value="1" <?php checked( $s['hide_for_admins'], 1 ); ?> /> Hide ads while logged in as an administrator</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Dismiss</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[dismissible]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[dismissible]" value="1" <?php checked( $s['dismissible'], 1 ); ?> /> Let visitors close each placement (remembered in the browser)</label>
				</td>
			</tr>
		<?php aetheris_cc_card_close(); ?>

		<?php foreach ( $slots as $id => $hint ) : ?>
			<?php
			$slot = $s['slots'][ $id ];
			?>
			<?php aetheris_cc_card_open( ucfirst( $id ) . ' placement', $hint ); ?>
				<tr>
					<th scope="row">Active</th>
					<td>
						<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][enabled]" value="0" />
						<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][enabled]" value="1" <?php checked( ! empty( $slot['enabled'] ) ); ?> /> Enable this placement</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Headline</th>
					<td><input type="text" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][headline]" value="<?php echo esc_attr( $slot['headline'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row">Body</th>
					<td><textarea class="large-text aetheris-cc-input" rows="3" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][body]"><?php echo esc_textarea( $slot['body'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row">Button</th>
					<td>
						<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][cta]" value="<?php echo esc_attr( $slot['cta'] ); ?>" placeholder="Call to action" />
						<p class="description">Link URL<br />
							<input type="url" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][url]" value="<?php echo esc_attr( $slot['url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/' ) ); ?>" /></p>
					</td>
				</tr>
				<tr>
					<th scope="row">Image URL</th>
					<td>
						<input type="url" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][image_url]" value="<?php echo esc_attr( $slot['image_url'] ); ?>" placeholder="Optional — square or wide creative" />
					</td>
				</tr>
			<?php aetheris_cc_card_close(); ?>
		<?php endforeach; ?>
		<?php
	}
}

new Aetheris_Advertise();

register_activation_hook( __FILE__, function () {
	if ( false === get_option( Aetheris_Advertise::OPTION_KEY, false ) ) {
		update_option( Aetheris_Advertise::OPTION_KEY, Aetheris_Advertise::defaults() );
	}
} );