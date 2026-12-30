<?php
/**
 * Plugin Name: Aetheris Advertise
 * Description: House ads and Google AdSense (including news/blog in-article & multiplex). Managed in Aetheris Control Center.
 * Version: 1.1.0
 * Author: AI Assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Advertise {

	const OPTION_KEY = 'aetheris_advertise_settings';

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_head', array( $this, 'print_adsense_head_script' ), 15 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_shortcode( 'aetheris_ad', array( $this, 'shortcode' ) );
		add_filter( 'the_content', array( $this, 'maybe_inject_news_adsense' ), 16 );
		add_filter( 'the_content', array( $this, 'maybe_inject_inline' ), 18 );
		add_filter( 'the_content', array( $this, 'maybe_append_news_multiplex' ), 22 );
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
			'adsense'         => array(
				'enabled'             => 0,
				'client_id'           => '',
				'auto_ads'            => 0,
				'news_provision'      => 1,
				'news_in_article'     => 1,
				'news_in_article_slot' => '',
				'news_multiplex'      => 0,
				'news_multiplex_slot' => '',
			),
			'slots'           => array(
				'banner' => array(
					'enabled'        => 1,
					'source'         => 'house',
					'adsense_slot'   => '',
					'adsense_format' => 'auto',
					'headline'       => 'Ship your next product with a senior software team',
					'body'           => 'Custom apps, WordPress builds, and AI integrations — scoped sprints from discovery to launch.',
					'cta'            => 'Book a discovery call',
					'url'            => $contact,
					'image_url'      => '',
				),
				'inline' => array(
					'enabled'        => 0,
					'source'         => 'house',
					'adsense_slot'   => '',
					'adsense_format' => 'fluid',
					'headline'       => 'Need help with a roadmap or estimate?',
					'body'           => 'We publish fixed-scope proposals for software and site work within a week of kickoff.',
					'cta'            => 'Talk to us',
					'url'            => $contact,
					'image_url'      => '',
				),
				'strip'  => array(
					'enabled'        => 0,
					'source'         => 'house',
					'adsense_slot'   => '',
					'adsense_format' => 'horizontal',
					'headline'       => 'Limited Q1 build slots',
					'body'           => 'Reserve a discovery call for your MVP, redesign, or AI feature.',
					'cta'            => 'Reserve slot',
					'url'            => $contact,
					'image_url'      => '',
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
		$merged['adsense'] = wp_parse_args(
			isset( $merged['adsense'] ) && is_array( $merged['adsense'] ) ? $merged['adsense'] : array(),
			self::defaults()['adsense']
		);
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
			$raw    = isset( $input['slots'][ $id ] ) && is_array( $input['slots'][ $id ] ) ? $input['slots'][ $id ] : array();
			$source = isset( $raw['source'] ) ? sanitize_key( $raw['source'] ) : $slot_defaults['source'];
			if ( ! in_array( $source, array( 'house', 'adsense' ), true ) ) {
				$source = 'house';
			}
			$slots[ $id ] = array(
				'enabled'        => empty( $raw['enabled'] ) ? 0 : 1,
				'source'         => $source,
				'adsense_slot'   => self::sanitize_adsense_slot( $raw['adsense_slot'] ?? '' ),
				'adsense_format' => self::sanitize_adsense_format( $raw['adsense_format'] ?? $slot_defaults['adsense_format'] ),
				'headline'       => sanitize_text_field( $raw['headline'] ?? $slot_defaults['headline'] ),
				'body'           => sanitize_textarea_field( $raw['body'] ?? $slot_defaults['body'] ),
				'cta'            => sanitize_text_field( $raw['cta'] ?? $slot_defaults['cta'] ),
				'url'            => esc_url_raw( $raw['url'] ?? $slot_defaults['url'] ),
				'image_url'      => esc_url_raw( $raw['image_url'] ?? '' ),
			);
		}

		$raw_as = isset( $input['adsense'] ) && is_array( $input['adsense'] ) ? $input['adsense'] : array();

		return array(
			'enabled'         => empty( $input['enabled'] ) ? 0 : 1,
			'show_label'      => empty( $input['show_label'] ) ? 0 : 1,
			'label_text'      => sanitize_text_field( $input['label_text'] ?? $d['label_text'] ),
			'hide_for_admins' => empty( $input['hide_for_admins'] ) ? 0 : 1,
			'dismissible'     => empty( $input['dismissible'] ) ? 0 : 1,
			'adsense'         => array(
				'enabled'              => empty( $raw_as['enabled'] ) ? 0 : 1,
				'client_id'            => self::sanitize_adsense_client( $raw_as['client_id'] ?? '' ),
				'auto_ads'             => empty( $raw_as['auto_ads'] ) ? 0 : 1,
				'news_provision'       => empty( $raw_as['news_provision'] ) ? 0 : 1,
				'news_in_article'      => empty( $raw_as['news_in_article'] ) ? 0 : 1,
				'news_in_article_slot' => self::sanitize_adsense_slot( $raw_as['news_in_article_slot'] ?? '' ),
				'news_multiplex'       => empty( $raw_as['news_multiplex'] ) ? 0 : 1,
				'news_multiplex_slot'  => self::sanitize_adsense_slot( $raw_as['news_multiplex_slot'] ?? '' ),
			),
			'slots'           => $slots,
		);
	}

	/**
	 * @param string $client Publisher id.
	 */
	public static function sanitize_adsense_client( $client ) {
		$client = strtolower( trim( sanitize_text_field( $client ) ) );
		if ( preg_match( '/^ca-pub-\d{6,}$/', $client ) ) {
			return $client;
		}
		return '';
	}

	/**
	 * @param string $slot Ad unit slot id.
	 */
	public static function sanitize_adsense_slot( $slot ) {
		$slot = preg_replace( '/\D/', '', (string) $slot );
		return is_string( $slot ) ? $slot : '';
	}

	/**
	 * @param string $format Ad format key.
	 */
	public static function sanitize_adsense_format( $format ) {
		$format = sanitize_key( $format );
		$allowed = array( 'auto', 'rectangle', 'horizontal', 'vertical', 'fluid', 'in-article', 'multiplex' );
		return in_array( $format, $allowed, true ) ? $format : 'auto';
	}

	/**
	 * @return string
	 */
	public function get_adsense_client_id() {
		$s = self::get_settings();
		if ( empty( $s['adsense']['enabled'] ) ) {
			return '';
		}
		return (string) $s['adsense']['client_id'];
	}

	private function adsense_is_configured() {
		return '' !== $this->get_adsense_client_id();
	}

	public function print_adsense_head_script() {
		if ( is_admin() || ! $this->should_show_publicly() ) {
			return;
		}
		if ( ! $this->adsense_is_configured() || ! $this->uses_adsense_on_front() ) {
			return;
		}
		$client = $this->get_adsense_client_id();
		?>
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo esc_attr( $client ); ?>" crossorigin="anonymous"></script>
		<?php
	}

	private function uses_adsense_on_front() {
		$s = self::get_settings();
		if ( ! empty( $s['adsense']['auto_ads'] ) ) {
			return true;
		}
		if ( $this->news_adsense_active() ) {
			return true;
		}
		foreach ( $s['slots'] as $slot ) {
			if ( empty( $slot['enabled'] ) ) {
				continue;
			}
			if ( isset( $slot['source'] ) && 'adsense' === $slot['source'] && ! empty( $slot['adsense_slot'] ) ) {
				return true;
			}
		}
		return false;
	}

	private function should_show_publicly() {
		$s = self::get_settings();
		if ( empty( $s['enabled'] ) ) {
			return false;
		}
		if ( ! empty( $s['hide_for_admins'] ) && current_user_can( 'manage_options' ) ) {
			return false;
		}
		return true;
	}

	private function news_adsense_active() {
		if ( ! $this->adsense_is_configured() ) {
			return false;
		}
		$as = self::get_settings()['adsense'];
		if ( empty( $as['news_provision'] ) ) {
			return false;
		}
		if ( ! empty( $as['news_in_article'] ) && ! empty( $as['news_in_article_slot'] ) ) {
			return true;
		}
		if ( ! empty( $as['news_multiplex'] ) && ! empty( $as['news_multiplex_slot'] ) ) {
			return true;
		}
		return false;
	}

	private function is_news_content_context() {
		return is_singular( 'post' );
	}

	public function enqueue_assets() {
		if ( is_admin() || ! $this->should_render_any() ) {
			return;
		}

		wp_enqueue_style(
			'aetheris-advertise',
			plugins_url( 'assets/advertise.css', __FILE__ ),
			array(),
			'1.1.0'
		);

		$s = self::get_settings();
		$need_js = ! empty( $s['dismissible'] ) || $this->uses_adsense_on_front();
		if ( $need_js ) {
			wp_enqueue_script(
				'aetheris-advertise',
				plugins_url( 'assets/advertise.js', __FILE__ ),
				array(),
				'1.1.0',
				true
			);
		}
	}

	private function should_render_any() {
		if ( ! $this->should_show_publicly() ) {
			return false;
		}
		$s = self::get_settings();
		foreach ( $s['slots'] as $slot ) {
			if ( $this->slot_has_output( $slot ) ) {
				return true;
			}
		}
		if ( $this->news_adsense_active() && $this->is_news_content_context() ) {
			return true;
		}
		if ( ! empty( $s['adsense']['auto_ads'] ) && $this->adsense_is_configured() ) {
			return true;
		}
		return false;
	}

	/**
	 * @param array<string, mixed> $slot Slot settings.
	 */
	private function slot_has_output( $slot ) {
		if ( empty( $slot['enabled'] ) ) {
			return false;
		}
		if ( isset( $slot['source'] ) && 'adsense' === $slot['source'] ) {
			return $this->adsense_is_configured() && ! empty( $slot['adsense_slot'] );
		}
		return '' !== trim( ( $slot['headline'] ?? '' ) . ( $slot['body'] ?? '' ) . ( $slot['cta'] ?? '' ) );
	}

	/**
	 * @param string $placement banner|inline|strip.
	 */
	private function should_render_slot( $placement ) {
		if ( ! $this->should_show_publicly() ) {
			return false;
		}
		$s    = self::get_settings();
		$slot = $s['slots'][ $placement ] ?? null;
		return is_array( $slot ) && $this->slot_has_output( $slot );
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

	public function maybe_inject_news_adsense( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( ! $this->should_show_publicly() || ! $this->news_adsense_active() ) {
			return $content;
		}
		$as = self::get_settings()['adsense'];
		if ( empty( $as['news_in_article'] ) || empty( $as['news_in_article_slot'] ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-ad="news-in-article"' ) ) {
			return $content;
		}

		$ad = $this->render_adsense_unit(
			'news-in-article',
			$as['news_in_article_slot'],
			'in-article'
		);
		if ( '' === $ad ) {
			return $content;
		}

		if ( preg_match_all( '/<\/p>/i', $content, $matches, PREG_OFFSET_CAPTURE ) && count( $matches[0] ) >= 2 ) {
			$second = $matches[0][1];
			$pos    = $second[1] + strlen( $second[0] );
			return substr( $content, 0, $pos ) . $ad . substr( $content, $pos );
		}

		return $ad . $content;
	}

	public function maybe_append_news_multiplex( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( ! $this->should_show_publicly() || ! $this->news_adsense_active() ) {
			return $content;
		}
		$as = self::get_settings()['adsense'];
		if ( empty( $as['news_multiplex'] ) || empty( $as['news_multiplex_slot'] ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-ad="news-multiplex"' ) ) {
			return $content;
		}

		$ad = $this->render_adsense_unit(
			'news-multiplex',
			$as['news_multiplex_slot'],
			'multiplex'
		);
		return '' === $ad ? $content : $content . $ad;
	}

	/**
	 * @param string $placement Slot id.
	 * @param string $slot_id   AdSense ad slot.
	 * @param string $format Ad format.
	 */
	public function render_adsense_unit( $placement, $slot_id, $format ) {
		$client = $this->get_adsense_client_id();
		$slot_id = self::sanitize_adsense_slot( $slot_id );
		if ( '' === $client || '' === $slot_id ) {
			return '';
		}

		$format = self::sanitize_adsense_format( $format );
		$s      = self::get_settings();
		$label  = ! empty( $s['show_label'] ) ? $s['label_text'] : '';

		$classes = array(
			'aetheris-ad',
			'aetheris-ad--adsense',
			'aetheris-ad--' . sanitize_html_class( str_replace( '_', '-', $placement ) ),
			'glass',
		);

		$style = 'display:block';
		if ( 'horizontal' === $format ) {
			$style = 'display:block';
		} elseif ( 'rectangle' === $format ) {
			$style = 'display:inline-block;width:300px;height:250px';
		} elseif ( 'vertical' === $format ) {
			$style = 'display:inline-block;width:160px;height:600px';
		}

		ob_start();
		?>
		<aside
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-aetheris-ad="<?php echo esc_attr( $placement ); ?>"
			role="complementary"
			aria-label="<?php esc_attr_e( 'Advertisement', 'aetheris-advertise' ); ?>"
		>
			<?php if ( $label ) : ?>
				<span class="aetheris-ad__label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<div class="aetheris-ad__adsense">
				<ins class="adsbygoogle"
					style="<?php echo esc_attr( $style ); ?>"
					data-ad-client="<?php echo esc_attr( $client ); ?>"
					data-ad-slot="<?php echo esc_attr( $slot_id ); ?>"
					<?php if ( 'in-article' === $format ) : ?>
						data-ad-format="fluid"
						data-ad-layout="in-article"
					<?php elseif ( 'multiplex' === $format ) : ?>
						data-ad-format="autorelaxed"
					<?php else : ?>
						data-ad-format="<?php echo esc_attr( $format ); ?>"
						data-full-width-responsive="true"
					<?php endif; ?>
				></ins>
			</div>
		</aside>
		<?php
		return ob_get_clean();
	}

	/**
	 * @param string $placement Slot id.
	 */
	public function render_slot( $placement ) {
		if ( ! $this->should_render_slot( $placement ) ) {
			return '';
		}

		$s    = self::get_settings();
		$slot = $s['slots'][ $placement ];

		if ( isset( $slot['source'] ) && 'adsense' === $slot['source'] ) {
			return $this->render_adsense_unit(
				$placement,
				$slot['adsense_slot'],
				$slot['adsense_format'] ?? 'auto'
			);
		}

		$label   = ! empty( $s['show_label'] ) ? $s['label_text'] : '';
		$classes = array(
			'aetheris-ad',
			'aetheris-ad--house',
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
		$as     = $s['adsense'];
		$formats = array(
			'auto'        => 'Responsive display (auto)',
			'rectangle'   => 'Medium rectangle (300×250)',
			'horizontal'  => 'Horizontal banner',
			'vertical'    => 'Skyscraper (160×600)',
			'fluid'       => 'In-feed / fluid',
			'in-article'  => 'In-article (news & blog)',
			'multiplex'   => 'Multiplex / content recommendations',
		);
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

		<?php aetheris_cc_card_open( 'Google AdSense', 'Publisher ID (ca-pub-…) and ad unit slot numbers from AdSense → Ads → By ad unit.' ); ?>
			<tr>
				<th scope="row">AdSense</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][enabled]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][enabled]" value="1" <?php checked( ! empty( $as['enabled'] ) ); ?> /> Load Google AdSense on the public site</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Publisher ID</th>
				<td>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][client_id]" value="<?php echo esc_attr( $as['client_id'] ); ?>" placeholder="ca-pub-0000000000000000" autocomplete="off" />
					<p class="description"><a href="https://www.google.com/adsense/" target="_blank" rel="noopener noreferrer">Google AdSense ↗</a> — account → <strong>Account information</strong> for your <code>ca-pub</code> id.</p>
				</td>
			</tr>
			<tr>
				<th scope="row">Auto ads</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][auto_ads]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][auto_ads]" value="1" <?php checked( ! empty( $as['auto_ads'] ) ); ?> /> Enable AdSense auto ads (script only — placements controlled in AdSense)</label>
				</td>
			</tr>
		<?php aetheris_cc_card_close(); ?>

		<?php aetheris_cc_card_open( 'News & blog provision', 'In-article and multiplex units on single blog posts (post type <strong>post</strong>). Create matching ad units in AdSense first.' ); ?>
			<tr>
				<th scope="row">News provision</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_provision]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_provision]" value="1" <?php checked( ! empty( $as['news_provision'] ) ); ?> /> Enable AdSense on blog / news posts</label>
				</td>
			</tr>
			<tr>
				<th scope="row">In-article ad</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article]" value="1" <?php checked( ! empty( $as['news_in_article'] ) ); ?> /> Insert after the 2nd paragraph</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article_slot]" value="<?php echo esc_attr( $as['news_in_article_slot'] ); ?>" placeholder="Ad unit slot ID (numbers only)" />
				</td>
			</tr>
			<tr>
				<th scope="row">Multiplex ad</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex]" value="1" <?php checked( ! empty( $as['news_multiplex'] ) ); ?> /> Append recommendation block at end of post</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex_slot]" value="<?php echo esc_attr( $as['news_multiplex_slot'] ); ?>" placeholder="Multiplex ad unit slot ID" />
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
					<th scope="row">Source</th>
					<td>
						<select name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][source]" class="aetheris-cc-select">
							<option value="house" <?php selected( $slot['source'] ?? 'house', 'house' ); ?>>House ad (headline + button)</option>
							<option value="adsense" <?php selected( $slot['source'] ?? 'house', 'adsense' ); ?>>Google AdSense unit</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">AdSense unit</th>
					<td>
						<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][adsense_slot]" value="<?php echo esc_attr( $slot['adsense_slot'] ?? '' ); ?>" placeholder="Slot ID" />
						<p class="description">Format<br />
							<select name="<?php echo esc_attr( $prefix ); ?>[slots][<?php echo esc_attr( $id ); ?>][adsense_format]" class="aetheris-cc-select">
								<?php foreach ( $formats as $fmt => $label ) : ?>
									<option value="<?php echo esc_attr( $fmt ); ?>" <?php selected( $slot['adsense_format'] ?? 'auto', $fmt ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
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