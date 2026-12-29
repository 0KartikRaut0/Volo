<?php
/**
 * Site loader + global company background image (Control Center).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, mixed>
 */
function aetheris_atmosphere_defaults() {
	return array(
		'loader_enabled'          => 1,
		'loader_min_ms'           => 1400,
		'loader_fade_ms'          => 500,
		'loader_shape'            => 'ring',
		'loader_panel_opacity'    => 0.88,
		'loader_panel_blur'       => 24,
		'loader_bg_opacity'       => 0.35,
		'loader_show_logo'        => 1,
		'loader_show_wordmark'    => 1,
		'loader_show_tagline'     => 1,
		'company_image_id'        => 0,
		'site_bg_enabled'         => 0,
		'site_bg_opacity'         => 0.14,
		'site_bg_blur'            => 0,
		'site_bg_size'            => 'cover',
		'site_bg_position'        => 'center center',
		'site_bg_fixed'           => 1,
	);
}

/**
 * @return array<string, mixed>
 */
function aetheris_get_atmosphere() {
	$saved = get_option( 'aetheris_atmosphere_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( aetheris_atmosphere_defaults(), $saved );
}

/**
 * @param array<string, mixed>|mixed $input Raw.
 * @return array<string, mixed>
 */
function aetheris_sanitize_atmosphere_settings( $input ) {
	$d = aetheris_atmosphere_defaults();
	if ( ! is_array( $input ) ) {
		return $d;
	}

	$shapes = array( 'ring', 'circle', 'bar', 'dots', 'none' );
	$shape  = isset( $input['loader_shape'] ) ? sanitize_key( $input['loader_shape'] ) : $d['loader_shape'];
	if ( ! in_array( $shape, $shapes, true ) ) {
		$shape = $d['loader_shape'];
	}

	$sizes = array( 'cover', 'contain' );
	$size  = isset( $input['site_bg_size'] ) ? sanitize_key( $input['site_bg_size'] ) : $d['site_bg_size'];
	if ( ! in_array( $size, $sizes, true ) ) {
		$size = $d['site_bg_size'];
	}

	return array(
		'loader_enabled'       => empty( $input['loader_enabled'] ) ? 0 : 1,
		'loader_min_ms'          => max( 400, min( 8000, (int) ( $input['loader_min_ms'] ?? $d['loader_min_ms'] ) ) ),
		'loader_fade_ms'         => max( 200, min( 2000, (int) ( $input['loader_fade_ms'] ?? $d['loader_fade_ms'] ) ) ),
		'loader_shape'           => $shape,
		'loader_panel_opacity'   => aetheris_branding_sanitize_opacity( $input['loader_panel_opacity'] ?? $d['loader_panel_opacity'] ),
		'loader_panel_blur'      => max( 0, min( 60, (int) ( $input['loader_panel_blur'] ?? $d['loader_panel_blur'] ) ) ),
		'loader_bg_opacity'      => aetheris_branding_sanitize_opacity( $input['loader_bg_opacity'] ?? $d['loader_bg_opacity'] ),
		'loader_show_logo'       => empty( $input['loader_show_logo'] ) ? 0 : 1,
		'loader_show_wordmark'   => empty( $input['loader_show_wordmark'] ) ? 0 : 1,
		'loader_show_tagline'    => empty( $input['loader_show_tagline'] ) ? 0 : 1,
		'company_image_id'       => isset( $input['company_image_id'] ) ? absint( $input['company_image_id'] ) : 0,
		'site_bg_enabled'        => empty( $input['site_bg_enabled'] ) ? 0 : 1,
		'site_bg_opacity'        => aetheris_branding_sanitize_opacity( $input['site_bg_opacity'] ?? $d['site_bg_opacity'] ),
		'site_bg_blur'           => max( 0, min( 40, (int) ( $input['site_bg_blur'] ?? $d['site_bg_blur'] ) ) ),
		'site_bg_size'           => $size,
		'site_bg_position'       => sanitize_text_field( $input['site_bg_position'] ?? $d['site_bg_position'] ),
		'site_bg_fixed'          => empty( $input['site_bg_fixed'] ) ? 0 : 1,
	);
}

function aetheris_atmosphere_register_settings() {
	register_setting(
		'aetheris_cc_settings',
		'aetheris_atmosphere_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aetheris_sanitize_atmosphere_settings',
			'default'           => aetheris_atmosphere_defaults(),
		)
	);
}
add_action( 'admin_init', 'aetheris_atmosphere_register_settings' );

function aetheris_atmosphere_handle_reset() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'aetheris' ) );
	}
	check_admin_referer( 'aetheris_atmosphere_reset' );
	update_option( 'aetheris_atmosphere_settings', aetheris_atmosphere_defaults() );
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'              => 'aetheris-control',
				'atmosphere_reset'  => '1',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_aetheris_atmosphere_reset', 'aetheris_atmosphere_handle_reset' );

function aetheris_atmosphere_admin_assets( $hook ) {
	if ( 'toplevel_page_aetheris-control' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'aetheris-atmosphere-admin',
		get_template_directory_uri() . '/js/atmosphere-admin.js',
		array( 'jquery' ),
		'3.8.0',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_atmosphere_admin_assets' );

/**
 * Company image URL from atmosphere settings.
 */
function aetheris_company_image_url() {
	$a = aetheris_get_atmosphere();
	if ( empty( $a['company_image_id'] ) ) {
		return '';
	}
	return wp_get_attachment_image_url( (int) $a['company_image_id'], 'full' ) ?: '';
}

/**
 * Brand markup for loader (uses header branding text/logo + loader visibility flags).
 */
function aetheris_loader_brand_html() {
	if ( ! function_exists( 'aetheris_get_branding' ) ) {
		return '';
	}

	$a = aetheris_get_atmosphere();
	$b = aetheris_get_branding();

	$home     = esc_url( home_url( '/' ) );
	$wordmark = $b['wordmark_text'] !== '' ? $b['wordmark_text'] : get_bloginfo( 'name', 'display' );
	$tagline  = $b['tagline_text'] !== '' ? $b['tagline_text'] : get_bloginfo( 'description', 'display' );

	$show_logo = $a['loader_show_logo'] && $b['show_logo'] && $b['logo_id'];
	$show_wm   = $a['loader_show_wordmark'] && $b['show_wordmark'] && $wordmark;
	$show_tag  = $a['loader_show_tagline'] && $b['show_tagline'] && $tagline;

	$brand_style = function_exists( 'aetheris_branding_inline_style_attr' ) ? aetheris_branding_inline_style_attr( $b ) : '';

	$html = '<div class="aetheris-loader-brand aetheris-brand aetheris-brand--logo-above_text aetheris-brand--block-center"' . $brand_style . '>';

	if ( $show_logo ) {
		$img = wp_get_attachment_image(
			(int) $b['logo_id'],
			'full',
			false,
			array(
				'class' => 'aetheris-brand-logo-img',
				'alt'   => get_bloginfo( 'name' ),
			)
		);
		if ( $img ) {
			$html .= '<span class="aetheris-brand-logo aetheris-brand-logo--align-center">' . $img . '</span>';
		}
	}

	$html .= '<div class="aetheris-brand-text aetheris-brand-text--tag-below_wordmark">';
	if ( $show_wm ) {
		$html .= '<p class="aetheris-brand-wordmark aetheris-brand-wordmark--align-center"><span>' . esc_html( $wordmark ) . '</span></p>';
	}
	if ( $show_tag ) {
		$html .= '<p class="aetheris-brand-tagline aetheris-brand-tagline--align-center">' . esc_html( $tagline ) . '</p>';
	}
	$html .= '</div></div>';

	if ( ! $show_logo && ! $show_wm && ! $show_tag ) {
		$html = '<p class="aetheris-loader-fallback">' . esc_html( get_bloginfo( 'name' ) ) . '</p>';
	}

	return $html;
}

function aetheris_render_atmosphere_markup() {
	static $rendered = false;
	if ( $rendered || is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return;
	}
	$rendered = true;

	$a       = aetheris_get_atmosphere();
	$img_url = aetheris_company_image_url();

	if ( $a['site_bg_enabled'] && $img_url ) {
		$style = sprintf(
			'--aetheris-site-bg-url:url(%s);--aetheris-site-bg-opacity:%s;--aetheris-site-bg-blur:%dpx;--aetheris-site-bg-size:%s;--aetheris-site-bg-position:%s;',
			esc_url( $img_url ),
			esc_attr( (string) $a['site_bg_opacity'] ),
			(int) $a['site_bg_blur'],
			esc_attr( $a['site_bg_size'] ),
			esc_attr( $a['site_bg_position'] )
		);
		$class = 'aetheris-company-bg' . ( $a['site_bg_fixed'] ? ' is-fixed' : '' );
		echo '<div class="' . esc_attr( $class ) . '" style="' . esc_attr( $style ) . '" aria-hidden="true"></div>';
	}

	if ( empty( $a['loader_enabled'] ) ) {
		return;
	}

	$shape = sanitize_html_class( $a['loader_shape'] );
	$style = sprintf(
		'--aetheris-loader-panel-opacity:%s;--aetheris-loader-panel-blur:%dpx;--aetheris-loader-bg-opacity:%s;',
		esc_attr( (string) $a['loader_panel_opacity'] ),
		(int) $a['loader_panel_blur'],
		esc_attr( (string) $a['loader_bg_opacity'] )
	);
	if ( $img_url ) {
		$style .= '--aetheris-loader-bg-url:url(' . esc_url( $img_url ) . ');';
	}

	$style .= sprintf( '--aetheris-loader-fade:%dms;', (int) $a['loader_fade_ms'] );

	printf(
		'<div id="aetheris-site-loader" class="aetheris-site-loader aetheris-site-loader--shape-%1$s" style="%2$s" data-min-ms="%3$d" data-fade-ms="%4$d" role="status" aria-live="polite" aria-label="%5$s">',
		esc_attr( $shape ),
		esc_attr( $style ),
		(int) $a['loader_min_ms'],
		(int) $a['loader_fade_ms'],
		esc_attr__( 'Loading site', 'aetheris' )
	);

	echo '<div class="aetheris-site-loader-bg" aria-hidden="true"></div>';
	echo '<div class="aetheris-site-loader-panel glass">';
	echo aetheris_loader_brand_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( 'none' !== $a['loader_shape'] ) {
		if ( 'dots' === $a['loader_shape'] ) {
			echo '<div class="aetheris-site-loader-indicator aetheris-site-loader-dots" aria-hidden="true"><span></span><span></span><span></span></div>';
		} else {
			echo '<div class="aetheris-site-loader-indicator" aria-hidden="true"></div>';
		}
	}
	echo '</div></div>';
}
add_action( 'wp_body_open', 'aetheris_render_atmosphere_markup', 1 );
add_action( 'wp_footer', 'aetheris_render_atmosphere_markup', 1 );

function aetheris_atmosphere_scripts() {
	if ( is_admin() ) {
		return;
	}
	$a = aetheris_get_atmosphere();
	if ( empty( $a['loader_enabled'] ) ) {
		if ( ! empty( $a['site_bg_enabled'] ) && aetheris_company_image_url() ) {
			wp_add_inline_style( 'aetheris-style', '.aetheris-nebula{z-index:-1}' );
		}
		return;
	}

	wp_enqueue_script(
		'aetheris-site-loader',
		get_template_directory_uri() . '/js/site-loader.js',
		array(),
		'3.8.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aetheris_atmosphere_scripts', 30 );

function aetheris_atmosphere_render_control_center_section() {
	$a           = aetheris_get_atmosphere();
	$reset_url   = wp_nonce_url( admin_url( 'admin-post.php?action=aetheris_atmosphere_reset' ), 'aetheris_atmosphere_reset' );
	$prefix      = 'aetheris_atmosphere_settings';
	$company_url = $a['company_image_id'] ? wp_get_attachment_image_url( (int) $a['company_image_id'], 'medium' ) : '';

	if ( isset( $_GET['atmosphere_reset'] ) && '1' === $_GET['atmosphere_reset'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Loader &amp; background reset to defaults.</p></div>';
	}
	?>
	<h2 style="color: #9d50bb;">5. Loader &amp; company background</h2>
	<p style="opacity: 0.75; max-width: 720px;">Opening loader and optional full-site background image. Logo, wordmark, and tagline use the same text and logo as <strong>section 4</strong> (toggle visibility separately for the loader).</p>

	<table class="form-table" style="color: #fff;">
		<tr><th colspan="2" style="color:#00d2ff;">Company image (shared)</th></tr>
		<tr>
			<th scope="row">Company / hero image</th>
			<td>
				<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[company_image_id]" id="aetheris-atmosphere-company-id" value="<?php echo esc_attr( (int) $a['company_image_id'] ); ?>" />
				<button type="button" class="button" id="aetheris-atmosphere-pick-company">Choose image</button>
				<button type="button" class="button" id="aetheris-atmosphere-clear-company">Clear</button>
				<div id="aetheris-atmosphere-company-preview" style="margin-top:12px;">
					<?php if ( $company_url ) : ?>
						<img src="<?php echo esc_url( $company_url ); ?>" alt="" style="max-height:80px;border-radius:8px;" />
					<?php endif; ?>
				</div>
			</td>
		</tr>

		<tr><th colspan="2" style="color:#00d2ff;padding-top:20px;">Site-wide background</th></tr>
		<tr>
			<th scope="row">Enable on all pages</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[site_bg_enabled]" value="1" <?php checked( $a['site_bg_enabled'], 1 ); ?> /> Show company image behind nebula</label></td>
		</tr>
		<tr>
			<th scope="row">Opacity / blur</th>
			<td>
				<label>Opacity <input type="number" step="0.05" min="0" max="1" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[site_bg_opacity]" value="<?php echo esc_attr( $a['site_bg_opacity'] ); ?>" /></label>
				&nbsp;
				<label>Blur (px) <input type="number" min="0" max="40" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[site_bg_blur]" value="<?php echo esc_attr( $a['site_bg_blur'] ); ?>" /></label>
			</td>
		</tr>
		<tr>
			<th scope="row">Size / position</th>
			<td>
				<select name="<?php echo esc_attr( $prefix ); ?>[site_bg_size]" style="background:#111;color:#fff;">
					<option value="cover" <?php selected( $a['site_bg_size'], 'cover' ); ?>>Cover</option>
					<option value="contain" <?php selected( $a['site_bg_size'], 'contain' ); ?>>Contain</option>
				</select>
				<input type="text" class="regular-text" name="<?php echo esc_attr( $prefix ); ?>[site_bg_position]" value="<?php echo esc_attr( $a['site_bg_position'] ); ?>" placeholder="center center" style="background:rgba(255,255,255,0.05);color:#fff;border:1px solid #444;" />
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[site_bg_fixed]" value="1" <?php checked( $a['site_bg_fixed'], 1 ); ?> /> Fixed (parallax-style)</label>
			</td>
		</tr>

		<tr><th colspan="2" style="color:#00d2ff;padding-top:20px;">Opening loader</th></tr>
		<tr>
			<th scope="row">Enable loader</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_enabled]" value="1" <?php checked( $a['loader_enabled'], 1 ); ?> /></label></td>
		</tr>
		<tr>
			<th scope="row">Minimum time / fade out</th>
			<td>
				<label>Display at least <input type="number" min="400" max="8000" step="100" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_min_ms]" value="<?php echo esc_attr( $a['loader_min_ms'] ); ?>" /> ms</label>
				&nbsp;
				<label>Fade <input type="number" min="200" max="2000" step="50" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_fade_ms]" value="<?php echo esc_attr( $a['loader_fade_ms'] ); ?>" /> ms</label>
			</td>
		</tr>
		<tr>
			<th scope="row">Loader shape</th>
			<td>
				<select name="<?php echo esc_attr( $prefix ); ?>[loader_shape]" style="background:#111;color:#fff;">
					<option value="ring" <?php selected( $a['loader_shape'], 'ring' ); ?>>Ring (default)</option>
					<option value="circle" <?php selected( $a['loader_shape'], 'circle' ); ?>>Spinning circle</option>
					<option value="bar" <?php selected( $a['loader_shape'], 'bar' ); ?>>Progress bar</option>
					<option value="dots" <?php selected( $a['loader_shape'], 'dots' ); ?>>Pulsing dots</option>
					<option value="none" <?php selected( $a['loader_shape'], 'none' ); ?>>Brand only (no indicator)</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Loader panel / backdrop</th>
			<td>
				<label>Panel opacity <input type="number" step="0.05" min="0" max="1" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_panel_opacity]" value="<?php echo esc_attr( $a['loader_panel_opacity'] ); ?>" /></label>
				&nbsp;
				<label>Panel blur <input type="number" min="0" max="60" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_panel_blur]" value="<?php echo esc_attr( $a['loader_panel_blur'] ); ?>" /> px</label>
				&nbsp;
				<label>Image opacity <input type="number" step="0.05" min="0" max="1" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_bg_opacity]" value="<?php echo esc_attr( $a['loader_bg_opacity'] ); ?>" /></label>
			</td>
		</tr>
		<tr>
			<th scope="row">Show on loader</th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_logo]" value="1" <?php checked( $a['loader_show_logo'], 1 ); ?> /> Logo</label>
				&nbsp;
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_wordmark]" value="1" <?php checked( $a['loader_show_wordmark'], 1 ); ?> /> Wordmark</label>
				&nbsp;
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_tagline]" value="1" <?php checked( $a['loader_show_tagline'], 1 ); ?> /> Tagline</label>
			</td>
		</tr>
	</table>

	<p style="margin-top: 8px;">
		<a href="<?php echo esc_url( $reset_url ); ?>" class="button" onclick="return confirm('Reset loader and background to theme defaults?');">Reset loader &amp; background to defaults</a>
	</p>
	<?php
}
add_action( 'aetheris_control_center_atmosphere', 'aetheris_atmosphere_render_control_center_section' );