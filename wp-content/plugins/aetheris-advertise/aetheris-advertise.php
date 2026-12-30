<?php
/**
 * Plugin Name: Aetheris Advertise
 * Description: Your own promotions and Google AdSense — separate settings in Aetheris Control Center.
 * Version: 1.2.0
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
		add_shortcode( 'aetheris_ad', array( $this, 'shortcode_house' ) );
		add_shortcode( 'aetheris_adsense', array( $this, 'shortcode_adsense' ) );
		add_filter( 'the_content', array( $this, 'maybe_inject_news_adsense' ), 16 );
		add_filter( 'the_content', array( $this, 'maybe_inject_house_inline' ), 18 );
		add_filter( 'the_content', array( $this, 'maybe_inject_adsense_inline' ), 19 );
		add_filter( 'the_content', array( $this, 'maybe_append_news_multiplex' ), 22 );
		add_action( 'wp_footer', array( $this, 'render_house_strip' ), 8 );
		add_action( 'wp_footer', array( $this, 'render_adsense_strip' ), 9 );
		add_action( 'aetheris_control_center_after_site', array( $this, 'render_control_center' ) );
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		$contact = home_url( '/contact/' );
		return array(
			'house'   => array(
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
			),
			'adsense' => array(
				'enabled'              => 0,
				'show_label'           => 1,
				'label_text'           => 'Advertisement',
				'hide_for_admins'      => 0,
				'client_id'            => '',
				'auto_ads'             => 0,
				'news_provision'       => 1,
				'news_in_article'      => 1,
				'news_in_article_slot' => '',
				'news_multiplex'       => 0,
				'news_multiplex_slot'  => '',
				'slots'                => array(
					'banner' => array(
						'enabled' => 0,
						'slot'    => '',
						'format'  => 'auto',
					),
					'inline' => array(
						'enabled' => 0,
						'slot'    => '',
						'format'  => 'fluid',
					),
					'strip'  => array(
						'enabled' => 0,
						'slot'    => '',
						'format'  => 'horizontal',
					),
				),
			),
		);
	}

	/**
	 * @param array<string, mixed> $saved Raw option.
	 * @return array<string, mixed>
	 */
	private static function migrate_legacy_settings( $saved ) {
		if ( isset( $saved['house'] ) && isset( $saved['adsense'] ) ) {
			return $saved;
		}

		$d = self::defaults();
		if ( ! is_array( $saved ) ) {
			return $d;
		}

		$migrated = $d;

		$migrated['house']['enabled']         = ! empty( $saved['enabled'] );
		$migrated['house']['show_label']      = ! isset( $saved['show_label'] ) || ! empty( $saved['show_label'] );
		$migrated['house']['label_text']      = $saved['label_text'] ?? $d['house']['label_text'];
		$migrated['house']['hide_for_admins'] = ! empty( $saved['hide_for_admins'] );
		$migrated['house']['dismissible']     = ! isset( $saved['dismissible'] ) || ! empty( $saved['dismissible'] );

		if ( ! empty( $saved['slots'] ) && is_array( $saved['slots'] ) ) {
			foreach ( $d['house']['slots'] as $id => $slot_defaults ) {
				$raw = $saved['slots'][ $id ] ?? array();
				if ( ! is_array( $raw ) ) {
					continue;
				}
				$migrated['house']['slots'][ $id ] = array(
					'enabled'   => ! empty( $raw['enabled'] ) && ( ! isset( $raw['source'] ) || 'house' === $raw['source'] ),
					'headline'  => $raw['headline'] ?? $slot_defaults['headline'],
					'body'      => $raw['body'] ?? $slot_defaults['body'],
					'cta'       => $raw['cta'] ?? $slot_defaults['cta'],
					'url'       => $raw['url'] ?? $slot_defaults['url'],
					'image_url' => $raw['image_url'] ?? '',
				);
				if ( ! empty( $raw['source'] ) && 'adsense' === $raw['source'] && ! empty( $raw['adsense_slot'] ) ) {
					$migrated['adsense']['slots'][ $id ] = array(
						'enabled' => ! empty( $raw['enabled'] ),
						'slot'    => $raw['adsense_slot'],
						'format'  => $raw['adsense_format'] ?? $d['adsense']['slots'][ $id ]['format'],
					);
				}
			}
		}

		if ( ! empty( $saved['adsense'] ) && is_array( $saved['adsense'] ) ) {
			$migrated['adsense'] = wp_parse_args( $saved['adsense'], $migrated['adsense'] );
		}

		return $migrated;
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_settings() {
		$saved  = get_option( self::OPTION_KEY, array() );
		$merged = self::migrate_legacy_settings( is_array( $saved ) ? $saved : array() );

		foreach ( self::defaults()['house']['slots'] as $key => $slot_defaults ) {
			$merged['house']['slots'][ $key ] = wp_parse_args(
				$merged['house']['slots'][ $key ] ?? array(),
				$slot_defaults
			);
		}
		foreach ( self::defaults()['adsense']['slots'] as $key => $slot_defaults ) {
			$merged['adsense']['slots'][ $key ] = wp_parse_args(
				$merged['adsense']['slots'][ $key ] ?? array(),
				$slot_defaults
			);
		}
		$merged['house']   = wp_parse_args( $merged['house'], self::defaults()['house'] );
		$merged['adsense'] = wp_parse_args( $merged['adsense'], self::defaults()['adsense'] );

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

		$raw_house = isset( $input['house'] ) && is_array( $input['house'] ) ? $input['house'] : array();
		$house_slots = array();
		foreach ( $d['house']['slots'] as $id => $slot_defaults ) {
			$raw = isset( $raw_house['slots'][ $id ] ) && is_array( $raw_house['slots'][ $id ] ) ? $raw_house['slots'][ $id ] : array();
			$house_slots[ $id ] = array(
				'enabled'   => empty( $raw['enabled'] ) ? 0 : 1,
				'headline'  => sanitize_text_field( $raw['headline'] ?? $slot_defaults['headline'] ),
				'body'      => sanitize_textarea_field( $raw['body'] ?? $slot_defaults['body'] ),
				'cta'       => sanitize_text_field( $raw['cta'] ?? $slot_defaults['cta'] ),
				'url'       => esc_url_raw( $raw['url'] ?? $slot_defaults['url'] ),
				'image_url' => esc_url_raw( $raw['image_url'] ?? '' ),
			);
		}

		$raw_as = isset( $input['adsense'] ) && is_array( $input['adsense'] ) ? $input['adsense'] : array();
		$as_slots = array();
		foreach ( $d['adsense']['slots'] as $id => $slot_defaults ) {
			$raw = isset( $raw_as['slots'][ $id ] ) && is_array( $raw_as['slots'][ $id ] ) ? $raw_as['slots'][ $id ] : array();
			$as_slots[ $id ] = array(
				'enabled' => empty( $raw['enabled'] ) ? 0 : 1,
				'slot'    => self::sanitize_adsense_slot( $raw['slot'] ?? '' ),
				'format'  => self::sanitize_adsense_format( $raw['format'] ?? $slot_defaults['format'] ),
			);
		}

		return array(
			'house'   => array(
				'enabled'         => empty( $raw_house['enabled'] ) ? 0 : 1,
				'show_label'      => empty( $raw_house['show_label'] ) ? 0 : 1,
				'label_text'      => sanitize_text_field( $raw_house['label_text'] ?? $d['house']['label_text'] ),
				'hide_for_admins' => empty( $raw_house['hide_for_admins'] ) ? 0 : 1,
				'dismissible'     => empty( $raw_house['dismissible'] ) ? 0 : 1,
				'slots'           => $house_slots,
			),
			'adsense' => array(
				'enabled'              => empty( $raw_as['enabled'] ) ? 0 : 1,
				'show_label'           => empty( $raw_as['show_label'] ) ? 0 : 1,
				'label_text'           => sanitize_text_field( $raw_as['label_text'] ?? $d['adsense']['label_text'] ),
				'hide_for_admins'      => empty( $raw_as['hide_for_admins'] ) ? 0 : 1,
				'client_id'            => self::sanitize_adsense_client( $raw_as['client_id'] ?? '' ),
				'auto_ads'             => empty( $raw_as['auto_ads'] ) ? 0 : 1,
				'news_provision'       => empty( $raw_as['news_provision'] ) ? 0 : 1,
				'news_in_article'      => empty( $raw_as['news_in_article'] ) ? 0 : 1,
				'news_in_article_slot' => self::sanitize_adsense_slot( $raw_as['news_in_article_slot'] ?? '' ),
				'news_multiplex'       => empty( $raw_as['news_multiplex'] ) ? 0 : 1,
				'news_multiplex_slot'  => self::sanitize_adsense_slot( $raw_as['news_multiplex_slot'] ?? '' ),
				'slots'                => $as_slots,
			),
		);
	}

	public static function sanitize_adsense_client( $client ) {
		$client = strtolower( trim( sanitize_text_field( $client ) ) );
		if ( preg_match( '/^ca-pub-\d{6,}$/', $client ) ) {
			return $client;
		}
		return '';
	}

	public static function sanitize_adsense_slot( $slot ) {
		$slot = preg_replace( '/\D/', '', (string) $slot );
		return is_string( $slot ) ? $slot : '';
	}

	public static function sanitize_adsense_format( $format ) {
		$format  = sanitize_key( $format );
		$allowed = array( 'auto', 'rectangle', 'horizontal', 'vertical', 'fluid', 'in-article', 'multiplex' );
		return in_array( $format, $allowed, true ) ? $format : 'auto';
	}

	private function should_show_house() {
		$h = self::get_settings()['house'];
		if ( empty( $h['enabled'] ) ) {
			return false;
		}
		if ( ! empty( $h['hide_for_admins'] ) && current_user_can( 'manage_options' ) ) {
			return false;
		}
		return true;
	}

	private function should_show_adsense() {
		$as = self::get_settings()['adsense'];
		if ( empty( $as['enabled'] ) || '' === self::sanitize_adsense_client( $as['client_id'] ) ) {
			return false;
		}
		if ( ! empty( $as['hide_for_admins'] ) && current_user_can( 'manage_options' ) ) {
			return false;
		}
		return true;
	}

	public function print_adsense_head_script() {
		if ( is_admin() || ! $this->should_show_adsense() || ! $this->uses_adsense_on_front() ) {
			return;
		}
		$client = self::get_settings()['adsense']['client_id'];
		?>
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo esc_attr( $client ); ?>" crossorigin="anonymous"></script>
		<?php
	}

	private function uses_adsense_on_front() {
		$as = self::get_settings()['adsense'];
		if ( ! empty( $as['auto_ads'] ) ) {
			return true;
		}
		if ( $this->news_adsense_active() ) {
			return true;
		}
		foreach ( $as['slots'] as $slot ) {
			if ( ! empty( $slot['enabled'] ) && ! empty( $slot['slot'] ) ) {
				return true;
			}
		}
		return false;
	}

	private function news_adsense_active() {
		if ( ! $this->should_show_adsense() ) {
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

	public function enqueue_assets() {
		if ( is_admin() || ! $this->should_enqueue_front_assets() ) {
			return;
		}

		wp_enqueue_style(
			'aetheris-advertise',
			plugins_url( 'assets/advertise.css', __FILE__ ),
			array(),
			'1.2.0'
		);

		$h       = self::get_settings()['house'];
		$need_js = ( $this->should_show_house() && ! empty( $h['dismissible'] ) ) || ( $this->should_show_adsense() && $this->uses_adsense_on_front() );
		if ( $need_js ) {
			wp_enqueue_script(
				'aetheris-advertise',
				plugins_url( 'assets/advertise.js', __FILE__ ),
				array(),
				'1.2.0',
				true
			);
		}
	}

	private function should_enqueue_front_assets() {
		if ( $this->should_show_house() && $this->house_has_any_slot() ) {
			return true;
		}
		if ( $this->should_show_adsense() && $this->uses_adsense_on_front() ) {
			return true;
		}
		return false;
	}

	private function house_has_any_slot() {
		foreach ( self::get_settings()['house']['slots'] as $slot ) {
			if ( $this->house_slot_has_output( $slot ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * @param array<string, mixed> $slot Slot.
	 */
	private function house_slot_has_output( $slot ) {
		if ( empty( $slot['enabled'] ) ) {
			return false;
		}
		return '' !== trim( ( $slot['headline'] ?? '' ) . ( $slot['body'] ?? '' ) . ( $slot['cta'] ?? '' ) );
	}

	/**
	 * @param array<string, mixed> $slot Slot.
	 */
	private function adsense_slot_has_output( $slot ) {
		return ! empty( $slot['enabled'] ) && ! empty( $slot['slot'] );
	}

	private function should_render_house_slot( $placement ) {
		if ( ! $this->should_show_house() ) {
			return false;
		}
		$slot = self::get_settings()['house']['slots'][ $placement ] ?? null;
		return is_array( $slot ) && $this->house_slot_has_output( $slot );
	}

	private function should_render_adsense_slot( $placement ) {
		if ( ! $this->should_show_adsense() ) {
			return false;
		}
		$slot = self::get_settings()['adsense']['slots'][ $placement ] ?? null;
		return is_array( $slot ) && $this->adsense_slot_has_output( $slot );
	}

	/**
	 * @param array<string, string> $atts Attributes.
	 */
	public function shortcode_house( $atts ) {
		$atts = shortcode_atts( array( 'placement' => 'banner' ), $atts, 'aetheris_ad' );
		$placement = $this->normalize_placement( $atts['placement'] );
		return $this->render_house_slot( $placement );
	}

	/**
	 * @param array<string, string> $atts Attributes.
	 */
	public function shortcode_adsense( $atts ) {
		$atts = shortcode_atts( array( 'placement' => 'banner' ), $atts, 'aetheris_adsense' );
		$placement = $this->normalize_placement( $atts['placement'] );
		return $this->render_adsense_placement( $placement );
	}

	/**
	 * @param string $placement Raw placement.
	 */
	private function normalize_placement( $placement ) {
		$placement = sanitize_key( $placement );
		if ( ! in_array( $placement, array( 'banner', 'inline', 'strip' ), true ) ) {
			return 'banner';
		}
		return $placement;
	}

	public function maybe_inject_house_inline( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( ! $this->should_render_house_slot( 'inline' ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-house="inline"' ) ) {
			return $content;
		}

		$ad = $this->render_house_slot( 'inline' );
		if ( '' === $ad ) {
			return $content;
		}

		if ( preg_match( '/<\/p>/i', $content, $match, PREG_OFFSET_CAPTURE ) ) {
			$pos = $match[0][1] + strlen( $match[0][0] );
			return substr( $content, 0, $pos ) . $ad . substr( $content, $pos );
		}

		return $ad . $content;
	}

	public function maybe_inject_adsense_inline( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( ! $this->should_render_adsense_slot( 'inline' ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-adsense="inline"' ) ) {
			return $content;
		}

		$ad = $this->render_adsense_placement( 'inline' );
		if ( '' === $ad ) {
			return $content;
		}

		if ( preg_match( '/<\/p>/i', $content, $match, PREG_OFFSET_CAPTURE ) ) {
			$pos = $match[0][1] + strlen( $match[0][0] );
			return substr( $content, 0, $pos ) . $ad . substr( $content, $pos );
		}

		return $ad . $content;
	}

	public function render_house_strip() {
		if ( ! $this->should_render_house_slot( 'strip' ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $this->render_house_slot( 'strip' );
	}

	public function render_adsense_strip() {
		if ( ! $this->should_render_adsense_slot( 'strip' ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $this->render_adsense_placement( 'strip' );
	}

	public function maybe_inject_news_adsense( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! $this->news_adsense_active() ) {
			return $content;
		}
		$as = self::get_settings()['adsense'];
		if ( empty( $as['news_in_article'] ) || empty( $as['news_in_article_slot'] ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-adsense="news-in-article"' ) ) {
			return $content;
		}

		$ad = $this->render_adsense_unit( 'news-in-article', $as['news_in_article_slot'], 'in-article' );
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
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! $this->news_adsense_active() ) {
			return $content;
		}
		$as = self::get_settings()['adsense'];
		if ( empty( $as['news_multiplex'] ) || empty( $as['news_multiplex_slot'] ) ) {
			return $content;
		}
		if ( false !== strpos( $content, 'data-aetheris-adsense="news-multiplex"' ) ) {
			return $content;
		}

		$ad = $this->render_adsense_unit( 'news-multiplex', $as['news_multiplex_slot'], 'multiplex' );
		return '' === $ad ? $content : $content . $ad;
	}

	/**
	 * @param string $placement Placement key.
	 */
	public function render_adsense_placement( $placement ) {
		if ( ! $this->should_render_adsense_slot( $placement ) ) {
			return '';
		}
		$slot = self::get_settings()['adsense']['slots'][ $placement ];
		return $this->render_adsense_unit( $placement, $slot['slot'], $slot['format'] ?? 'auto' );
	}

	public function render_adsense_unit( $placement, $slot_id, $format ) {
		if ( ! $this->should_show_adsense() ) {
			return '';
		}
		$as      = self::get_settings()['adsense'];
		$client  = $as['client_id'];
		$slot_id = self::sanitize_adsense_slot( $slot_id );
		if ( '' === $client || '' === $slot_id ) {
			return '';
		}

		$format = self::sanitize_adsense_format( $format );
		$label  = ! empty( $as['show_label'] ) ? $as['label_text'] : '';

		$classes = array(
			'aetheris-ad',
			'aetheris-ad--adsense',
			'aetheris-ad--adsense-' . sanitize_html_class( str_replace( '_', '-', $placement ) ),
			'glass',
		);

		$style = 'display:block';
		if ( 'rectangle' === $format ) {
			$style = 'display:inline-block;width:300px;height:250px';
		} elseif ( 'vertical' === $format ) {
			$style = 'display:inline-block;width:160px;height:600px';
		}

		ob_start();
		?>
		<aside
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-aetheris-adsense="<?php echo esc_attr( $placement ); ?>"
			role="complementary"
			aria-label="<?php esc_attr_e( 'Advertisement', 'aetheris-advertise' ); ?>"
		>
			<?php if ( $label ) : ?>
				<span class="aetheris-ad__label aetheris-ad__label--adsense"><?php echo esc_html( $label ); ?></span>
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
	 * @param string $placement Placement key.
	 */
	public function render_house_slot( $placement ) {
		if ( ! $this->should_render_house_slot( $placement ) ) {
			return '';
		}

		$h    = self::get_settings()['house'];
		$slot = $h['slots'][ $placement ];
		$label = ! empty( $h['show_label'] ) ? $h['label_text'] : '';

		$classes = array(
			'aetheris-ad',
			'aetheris-ad--house',
			'aetheris-ad--' . $placement,
			'glass',
		);
		if ( ! empty( $h['dismissible'] ) ) {
			$classes[] = 'is-dismissible';
		}

		$headline = $slot['headline'];
		$body     = $slot['body'];
		$cta      = $slot['cta'];
		$url      = $slot['url'];
		$img      = $slot['image_url'];

		ob_start();
		?>
		<aside
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-aetheris-house="<?php echo esc_attr( $placement ); ?>"
			role="complementary"
			aria-label="<?php echo esc_attr( $label ? $label . ': ' . $headline : $headline ); ?>"
		>
			<?php if ( $label ) : ?>
				<span class="aetheris-ad__label aetheris-ad__label--house"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $h['dismissible'] ) ) : ?>
				<button type="button" class="aetheris-ad__dismiss" data-dismiss-house="<?php echo esc_attr( $placement ); ?>" aria-label="<?php esc_attr_e( 'Dismiss promotion', 'aetheris-advertise' ); ?>">×</button>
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
		return ob_get_clean();
	}

	public function render_control_center() {
		if ( ! function_exists( 'aetheris_cc_card_open' ) ) {
			return;
		}

		$s       = self::get_settings();
		$prefix  = self::OPTION_KEY;
		$house   = $s['house'];
		$as      = $s['adsense'];
		$formats = array(
			'auto'       => 'Responsive display (auto)',
			'rectangle'  => 'Medium rectangle (300×250)',
			'horizontal' => 'Horizontal banner',
			'vertical'   => 'Skyscraper (160×600)',
			'fluid'      => 'In-feed / fluid',
			'in-article' => 'In-article (news & blog)',
			'multiplex'  => 'Multiplex / content recommendations',
		);
		$placements = array(
			'banner' => 'Top of main content — shortcode [aetheris_ad] or [aetheris_adsense]',
			'inline' => 'Inside page body (after first paragraph)',
			'strip'  => 'Fixed bar above the footer',
		);
		?>
		<p class="aetheris-cc-panel-lead"><strong>Two independent systems:</strong> your own promotions below, and Google AdSense in its own block. Turn either on or off without affecting the other.</p>

		<h2 class="aetheris-cc-section-title">Your promotions</h2>
		<p class="aetheris-cc-hint">Headline, image, and button — for your services, partners, or campaigns. Shortcode: <code>[aetheris_ad placement="banner"]</code></p>

		<?php aetheris_cc_card_open( 'House ads — global', 'Applies only to your promotion blocks, not Google.' ); ?>
			<tr>
				<th scope="row">Enable</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[house][enabled]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[house][enabled]" value="1" <?php checked( ! empty( $house['enabled'] ) ); ?> /> Show your promotion placements</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Label</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[house][show_label]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[house][show_label]" value="1" <?php checked( ! empty( $house['show_label'] ) ); ?> /> Show badge</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[house][label_text]" value="<?php echo esc_attr( $house['label_text'] ); ?>" placeholder="Sponsored" />
				</td>
			</tr>
			<tr>
				<th scope="row">Visitors</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[house][hide_for_admins]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[house][hide_for_admins]" value="1" <?php checked( ! empty( $house['hide_for_admins'] ) ); ?> /> Hide promotions for logged-in administrators</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Dismiss</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[house][dismissible]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[house][dismissible]" value="1" <?php checked( ! empty( $house['dismissible'] ) ); ?> /> Let visitors close each promotion (saved in browser)</label>
				</td>
			</tr>
		<?php aetheris_cc_card_close(); ?>

		<?php foreach ( $placements as $id => $hint ) : ?>
			<?php $slot = $house['slots'][ $id ]; ?>
			<?php aetheris_cc_card_open( 'Your promotion — ' . $id, $hint ); ?>
				<tr>
					<th scope="row">Active</th>
					<td>
						<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][enabled]" value="0" />
						<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][enabled]" value="1" <?php checked( ! empty( $slot['enabled'] ) ); ?> /> Enable</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Headline</th>
					<td><input type="text" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][headline]" value="<?php echo esc_attr( $slot['headline'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row">Body</th>
					<td><textarea class="large-text aetheris-cc-input" rows="3" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][body]"><?php echo esc_textarea( $slot['body'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row">Button</th>
					<td>
						<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][cta]" value="<?php echo esc_attr( $slot['cta'] ); ?>" />
						<p class="description">Link URL<br />
							<input type="url" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][url]" value="<?php echo esc_attr( $slot['url'] ); ?>" /></p>
					</td>
				</tr>
				<tr>
					<th scope="row">Image URL</th>
					<td><input type="url" class="large-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[house][slots][<?php echo esc_attr( $id ); ?>][image_url]" value="<?php echo esc_attr( $slot['image_url'] ); ?>" /></td>
				</tr>
			<?php aetheris_cc_card_close(); ?>
		<?php endforeach; ?>

		<div class="aetheris-cc-section">
		<h2 class="aetheris-cc-section-title">Google AdSense</h2>
		<p class="aetheris-cc-hint">Publisher ID and ad unit slots from Google only. Shortcode: <code>[aetheris_adsense placement="banner"]</code></p>

		<?php aetheris_cc_card_open( 'AdSense — account', 'Independent of your promotion blocks above.' ); ?>
			<tr>
				<th scope="row">Enable</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][enabled]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][enabled]" value="1" <?php checked( ! empty( $as['enabled'] ) ); ?> /> Load Google AdSense on the site</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Publisher ID</th>
				<td>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][client_id]" value="<?php echo esc_attr( $as['client_id'] ); ?>" placeholder="ca-pub-0000000000000000" autocomplete="off" />
					<p class="description"><a href="https://www.google.com/adsense/" target="_blank" rel="noopener noreferrer">Google AdSense ↗</a></p>
				</td>
			</tr>
			<tr>
				<th scope="row">Label</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][show_label]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][show_label]" value="1" <?php checked( ! empty( $as['show_label'] ) ); ?> /> Show badge on AdSense units</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][label_text]" value="<?php echo esc_attr( $as['label_text'] ); ?>" placeholder="Advertisement" />
				</td>
			</tr>
			<tr>
				<th scope="row">Visitors</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][hide_for_admins]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][hide_for_admins]" value="1" <?php checked( ! empty( $as['hide_for_admins'] ) ); ?> /> Hide AdSense for logged-in administrators</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Auto ads</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][auto_ads]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][auto_ads]" value="1" <?php checked( ! empty( $as['auto_ads'] ) ); ?> /> Enable Auto ads (placements managed in AdSense)</label>
				</td>
			</tr>
		<?php aetheris_cc_card_close(); ?>

		<?php aetheris_cc_card_open( 'AdSense — news & blog posts', 'Only on single blog posts (<code>post</code>). Create in-article and multiplex units in AdSense first.' ); ?>
			<tr>
				<th scope="row">News provision</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_provision]" value="0" />
					<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_provision]" value="1" <?php checked( ! empty( $as['news_provision'] ) ); ?> /> Enable AdSense in blog / news posts</label>
				</td>
			</tr>
			<tr>
				<th scope="row">In-article</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article]" value="1" <?php checked( ! empty( $as['news_in_article'] ) ); ?> /> After 2nd paragraph</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_in_article_slot]" value="<?php echo esc_attr( $as['news_in_article_slot'] ); ?>" placeholder="Slot ID" />
				</td>
			</tr>
			<tr>
				<th scope="row">Multiplex</th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex]" value="0" />
					<label style="display:block;margin-bottom:8px;"><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex]" value="1" <?php checked( ! empty( $as['news_multiplex'] ) ); ?> /> End of post</label>
					<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][news_multiplex_slot]" value="<?php echo esc_attr( $as['news_multiplex_slot'] ); ?>" placeholder="Slot ID" />
				</td>
			</tr>
		<?php aetheris_cc_card_close(); ?>

		<?php foreach ( $placements as $id => $hint ) : ?>
			<?php $slot = $as['slots'][ $id ]; ?>
			<?php aetheris_cc_card_open( 'AdSense unit — ' . $id, $hint ); ?>
				<tr>
					<th scope="row">Active</th>
					<td>
						<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[adsense][slots][<?php echo esc_attr( $id ); ?>][enabled]" value="0" />
						<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[adsense][slots][<?php echo esc_attr( $id ); ?>][enabled]" value="1" <?php checked( ! empty( $slot['enabled'] ) ); ?> /> Enable</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Slot ID</th>
					<td><input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[adsense][slots][<?php echo esc_attr( $id ); ?>][slot]" value="<?php echo esc_attr( $slot['slot'] ); ?>" placeholder="Numeric ad unit id" /></td>
				</tr>
				<tr>
					<th scope="row">Format</th>
					<td>
						<select name="<?php echo esc_attr( $prefix ); ?>[adsense][slots][<?php echo esc_attr( $id ); ?>][format]" class="aetheris-cc-select">
							<?php foreach ( $formats as $fmt => $label ) : ?>
								<option value="<?php echo esc_attr( $fmt ); ?>" <?php selected( $slot['format'] ?? 'auto', $fmt ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			<?php aetheris_cc_card_close(); ?>
		<?php endforeach; ?>
		</div>
		<?php
	}
}

new Aetheris_Advertise();

register_activation_hook(
	__FILE__,
	function () {
		if ( false === get_option( Aetheris_Advertise::OPTION_KEY, false ) ) {
			update_option( Aetheris_Advertise::OPTION_KEY, Aetheris_Advertise::defaults() );
		}
	}
);