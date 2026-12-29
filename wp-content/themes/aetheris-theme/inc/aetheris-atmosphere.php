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
		'loader_show_percent'     => 1,
		'loader_when'             => 'session',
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
		'loader_min_ms'          => max( 500, min( 15000, (int) ( $input['loader_min_ms'] ?? $d['loader_min_ms'] ) ) ),
		'loader_fade_ms'         => max( 200, min( 2000, (int) ( $input['loader_fade_ms'] ?? $d['loader_fade_ms'] ) ) ),
		'loader_shape'           => $shape,
		'loader_panel_opacity'   => aetheris_branding_sanitize_opacity( $input['loader_panel_opacity'] ?? $d['loader_panel_opacity'] ),
		'loader_panel_blur'      => max( 0, min( 60, (int) ( $input['loader_panel_blur'] ?? $d['loader_panel_blur'] ) ) ),
		'loader_bg_opacity'      => aetheris_branding_sanitize_opacity( $input['loader_bg_opacity'] ?? $d['loader_bg_opacity'] ),
		'loader_show_logo'       => empty( $input['loader_show_logo'] ) ? 0 : 1,
		'loader_show_wordmark'   => empty( $input['loader_show_wordmark'] ) ? 0 : 1,
		'loader_show_tagline'    => empty( $input['loader_show_tagline'] ) ? 0 : 1,
		'loader_show_percent'    => empty( $input['loader_show_percent'] ) ? 0 : 1,
		'loader_when'            => aetheris_sanitize_loader_when( $input['loader_when'] ?? $d['loader_when'] ),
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

/**
 * @param mixed $value Raw.
 */
function aetheris_sanitize_loader_when( $value ) {
	$allowed = array( 'session', 'every_page' );
	$value   = is_string( $value ) ? sanitize_key( $value ) : 'session';
	return in_array( $value, $allowed, true ) ? $value : 'session';
}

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
				'appearance_tab'    => isset( $_GET['appearance_tab'] ) ? sanitize_key( wp_unslash( $_GET['appearance_tab'] ) ) : 'loader', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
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

	$when = aetheris_sanitize_loader_when( $a['loader_when'] ?? 'session' );

	printf(
		'<div id="aetheris-site-loader" class="aetheris-site-loader aetheris-site-loader--shape-%1$s" style="%2$s" data-min-ms="%3$d" data-fade-ms="%4$d" data-show-percent="%5$d" data-when="%6$s" role="status" aria-live="polite" aria-label="%7$s">',
		esc_attr( $shape ),
		esc_attr( $style ),
		(int) $a['loader_min_ms'],
		(int) $a['loader_fade_ms'],
		(int) $a['loader_show_percent'],
		esc_attr( $when ),
		esc_attr__( 'Loading site', 'aetheris' )
	);

	echo '<div class="aetheris-site-loader-bg" aria-hidden="true"></div>';
	echo '<div class="aetheris-site-loader-panel glass">';
	echo aetheris_loader_brand_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( $a['loader_show_percent'] ) {
		echo '<p class="aetheris-loader-percent" id="aetheris-loader-percent" aria-live="polite">0%</p>';
	}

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

/**
 * Hide loader before paint when visitor already saw it this browser session.
 */
function aetheris_loader_session_skip_head() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return;
	}
	$a = aetheris_get_atmosphere();
	if ( empty( $a['loader_enabled'] ) || 'session' !== aetheris_sanitize_loader_when( $a['loader_when'] ?? 'session' ) ) {
		return;
	}
	echo "<script>try{if(sessionStorage.getItem('aetheris_loader_done')==='1'){document.documentElement.classList.add('aetheris-loader-skip');}}catch(e){}</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'aetheris_loader_session_skip_head', 0 );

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
		'3.8.4',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aetheris_atmosphere_scripts', 30 );

/**
 * Loader tab — Control Center.
 */
function aetheris_cc_render_loader_panel() {
	$a         = aetheris_get_atmosphere();
	$prefix    = 'aetheris_atmosphere_settings';
	$reset_url = wp_nonce_url( admin_url( 'admin-post.php?action=aetheris_atmosphere_reset&appearance_tab=loader' ), 'aetheris_atmosphere_reset' );

	if ( isset( $_GET['atmosphere_reset'] ) && '1' === $_GET['atmosphere_reset'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Loader settings reset to defaults.</p></div>';
	}
	?>
	<p class="aetheris-cc-panel-lead">Short splash when visitors open the site. Branding text comes from the <strong>Header</strong> tab; choose what to show on the loader here.</p>

	<div class="aetheris-cc-callout">Background photo on the loader uses your <strong>Background</strong> tab image (upload there first). Adjust how strong it appears under “Image strength” below.</div>

	<?php aetheris_cc_card_open( 'Turn loader on', 'Choose when the splash appears — not on every menu click unless you want that.' ); ?>
		<tr>
			<th scope="row">Enable opening loader</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_enabled]" value="1" <?php checked( $a['loader_enabled'], 1 ); ?> /> Show splash screen</label></td>
		</tr>
		<tr>
			<th scope="row">When to show</th>
			<td>
				<?php $when = aetheris_sanitize_loader_when( $a['loader_when'] ?? 'session' ); ?>
				<select name="<?php echo esc_attr( $prefix ); ?>[loader_when]" class="aetheris-cc-select">
					<option value="session" <?php selected( $when, 'session' ); ?>>First visit this session — once until the tab or browser is closed</option>
					<option value="every_page" <?php selected( $when, 'every_page' ); ?>>Every page — each time someone opens a new page on your site</option>
				</select>
				<p class="description">“First visit” uses the browser tab session, so normal in-site navigation won’t show the loader again.</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Loader duration</th>
			<td>
				<p class="description">How long the splash stays visible (minimum). The % counter runs over this time. If the page is still loading, the loader waits until loading finishes.</p>
				<label>Time on screen
					<input type="number" min="0.5" max="15" step="0.1" class="small-text aetheris-cc-ms-sync" value="<?php echo esc_attr( round( $a['loader_min_ms'] / 1000, 1 ) ); ?>" />
					seconds
				</label>
				<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[loader_min_ms]" id="aetheris-loader-min-ms" value="<?php echo esc_attr( (int) $a['loader_min_ms'] ); ?>" />
				<p class="description"><?php echo esc_html( (int) $a['loader_min_ms'] ); ?> ms — allowed range 0.5 – 15 s</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Fade out speed</th>
			<td>
				<label><input type="number" min="200" max="2000" step="50" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_fade_ms]" value="<?php echo esc_attr( $a['loader_fade_ms'] ); ?>" /> ms</label>
				<p class="description">How quickly the loader disappears after reaching 100%.</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Show percentage</th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_percent]" value="1" <?php checked( $a['loader_show_percent'], 1 ); ?> /> Display 0–100% on the loader</label>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Look &amp; feel', 'Spinner style and glass card over the photo.' ); ?>
		<tr>
			<th scope="row">Animation style</th>
			<td>
				<select name="<?php echo esc_attr( $prefix ); ?>[loader_shape]" class="aetheris-cc-select">
					<option value="ring" <?php selected( $a['loader_shape'], 'ring' ); ?>>Ring</option>
					<option value="circle" <?php selected( $a['loader_shape'], 'circle' ); ?>>Circle</option>
					<option value="bar" <?php selected( $a['loader_shape'], 'bar' ); ?>>Progress bar</option>
					<option value="dots" <?php selected( $a['loader_shape'], 'dots' ); ?>>Dots</option>
					<option value="none" <?php selected( $a['loader_shape'], 'none' ); ?>>No animation — brand only</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Glass card opacity</th>
			<td>
				<input type="range" min="0" max="1" step="0.05" name="<?php echo esc_attr( $prefix ); ?>[loader_panel_opacity]" value="<?php echo esc_attr( $a['loader_panel_opacity'] ); ?>" oninput="this.nextElementSibling.textContent=this.value" />
				<span><?php echo esc_html( (string) $a['loader_panel_opacity'] ); ?></span>
				<p class="description">0 = transparent · 1 = solid</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Glass blur</th>
			<td><input type="number" min="0" max="60" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[loader_panel_blur]" value="<?php echo esc_attr( $a['loader_panel_blur'] ); ?>" /> px</td>
		</tr>
		<tr>
			<th scope="row">Background image strength</th>
			<td>
				<input type="range" min="0" max="1" step="0.05" name="<?php echo esc_attr( $prefix ); ?>[loader_bg_opacity]" value="<?php echo esc_attr( $a['loader_bg_opacity'] ); ?>" oninput="this.nextElementSibling.textContent=this.value" />
				<span><?php echo esc_html( (string) $a['loader_bg_opacity'] ); ?></span>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'What to show on loader', 'Same logo / name / tagline as header — visibility only.' ); ?>
		<tr>
			<th scope="row">Brand elements</th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_logo]" value="1" <?php checked( $a['loader_show_logo'], 1 ); ?> /> Logo</label><br />
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_wordmark]" value="1" <?php checked( $a['loader_show_wordmark'], 1 ); ?> /> Site name</label><br />
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[loader_show_tagline]" value="1" <?php checked( $a['loader_show_tagline'], 1 ); ?> /> Tagline</label>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<p class="aetheris-cc-reset-row">
		<a href="<?php echo esc_url( $reset_url ); ?>" class="button" onclick="return confirm('Reset only loader settings?');">Reset loader to defaults</a>
	</p>
	<?php
}

/**
 * Background tab — Control Center.
 */
function aetheris_cc_render_background_panel() {
	$a           = aetheris_get_atmosphere();
	$prefix      = 'aetheris_atmosphere_settings';
	$company_url = $a['company_image_id'] ? wp_get_attachment_image_url( (int) $a['company_image_id'], 'medium' ) : '';
	$reset_url   = wp_nonce_url( admin_url( 'admin-post.php?action=aetheris_atmosphere_reset&appearance_tab=background' ), 'aetheris_atmosphere_reset' );

	if ( isset( $_GET['atmosphere_reset'] ) && '1' === $_GET['atmosphere_reset'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Background settings reset to defaults.</p></div>';
	}
	?>
	<p class="aetheris-cc-panel-lead">One company image can sit <strong>behind every page</strong> (under the colored nebula) and on the <strong>opening loader</strong>.</p>

	<?php aetheris_cc_card_open( 'Company image', 'Office photo, team shot, or abstract brand visual — wide images work best.' ); ?>
		<tr>
			<th scope="row">Upload image</th>
			<td>
				<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[company_image_id]" id="aetheris-atmosphere-company-id" value="<?php echo esc_attr( (int) $a['company_image_id'] ); ?>" />
				<button type="button" class="button" id="aetheris-atmosphere-pick-company">Choose image</button>
				<button type="button" class="button" id="aetheris-atmosphere-clear-company">Clear</button>
				<div id="aetheris-atmosphere-company-preview" style="margin-top:12px;">
					<?php if ( $company_url ) : ?>
						<img src="<?php echo esc_url( $company_url ); ?>" alt="" style="max-height:100px;border-radius:8px;" />
					<?php endif; ?>
				</div>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Show on all pages', 'Keep opacity low so text stays readable.' ); ?>
		<tr>
			<th scope="row">Enable site background</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[site_bg_enabled]" value="1" <?php checked( $a['site_bg_enabled'], 1 ); ?> /> Show image behind content on every page</label></td>
		</tr>
		<tr>
			<th scope="row">Strength</th>
			<td>
				<input type="range" min="0" max="1" step="0.02" name="<?php echo esc_attr( $prefix ); ?>[site_bg_opacity]" value="<?php echo esc_attr( $a['site_bg_opacity'] ); ?>" oninput="this.nextElementSibling.textContent=this.value" />
				<span><?php echo esc_html( (string) $a['site_bg_opacity'] ); ?></span>
				<p class="description">Try 0.10–0.20 for a subtle watermark effect.</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Soft blur</th>
			<td>
				<input type="number" min="0" max="40" class="small-text" name="<?php echo esc_attr( $prefix ); ?>[site_bg_blur]" value="<?php echo esc_attr( $a['site_bg_blur'] ); ?>" /> px
				<p class="description">Optional — helps busy photos sit quieter behind UI.</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Fit &amp; position</th>
			<td>
				<select name="<?php echo esc_attr( $prefix ); ?>[site_bg_size]" class="aetheris-cc-select">
					<option value="cover" <?php selected( $a['site_bg_size'], 'cover' ); ?>>Fill screen (cover)</option>
					<option value="contain" <?php selected( $a['site_bg_size'], 'contain' ); ?>>Fit entire image (contain)</option>
				</select>
				<input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $prefix ); ?>[site_bg_position]" value="<?php echo esc_attr( $a['site_bg_position'] ); ?>" placeholder="center center" />
				<label><input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[site_bg_fixed]" value="1" <?php checked( $a['site_bg_fixed'], 1 ); ?> /> Fixed while scrolling</label>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<p class="aetheris-cc-reset-row">
		<a href="<?php echo esc_url( $reset_url ); ?>" class="button" onclick="return confirm('Reset only background settings?');">Reset background to defaults</a>
	</p>
	<?php
}