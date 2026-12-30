<?php
/**
 * Header branding — logo, wordmark, tagline (Control Center + shortcode).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default branding settings.
 *
 * @return array<string, mixed>
 */
function aetheris_branding_defaults() {
	return array(
		'show_logo'                => 0,
		'logo_id'                  => 0,
		'show_wordmark'            => 1,
		'show_tagline'             => 1,
		'wordmark_text'            => '',
		'tagline_text'             => '',
		'logo_placement'           => 'above_text',
		'tagline_placement'        => 'below_wordmark',
		'block_align'              => 'left',
		'logo_height'              => 32,
		'logo_max_width'           => 140,
		'logo_align'               => 'left',
		'wordmark_font_size'       => '1rem',
		'wordmark_font_weight'     => '700',
		'wordmark_letter_spacing'  => '0.12em',
		'wordmark_text_transform'  => 'uppercase',
		'wordmark_color'           => '#ffffff',
		'wordmark_align'           => 'left',
		'tagline_font_size'        => '0.65rem',
		'tagline_font_weight'      => '400',
		'tagline_letter_spacing'   => '0.04em',
		'tagline_color'            => '#ffffff',
		'tagline_opacity'          => 0.62,
		'tagline_align'            => 'left',
	);
}

/**
 * @return array<string, mixed>
 */
function aetheris_get_branding() {
	$saved = get_option( 'aetheris_branding_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$branding = array_merge( aetheris_branding_defaults(), $saved );

	if ( isset( $saved['layout'] ) && ! isset( $saved['logo_placement'] ) ) {
		$branding['logo_placement'] = ( 'inline' === $saved['layout'] ) ? 'left_of_text' : 'above_text';
	}

	return $branding;
}

/**
 * @param array<string, mixed> $input Raw POST.
 * @return array<string, mixed>
 */
function aetheris_sanitize_branding_settings( $input ) {
	$defaults = aetheris_branding_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$align_choices = array( 'left', 'center', 'right' );

	$logo_placement = isset( $input['logo_placement'] ) ? sanitize_key( $input['logo_placement'] ) : '';
	if ( ! $logo_placement && isset( $input['layout'] ) ) {
		$logo_placement = ( 'inline' === $input['layout'] ) ? 'left_of_text' : 'above_text';
	}
	$logo_choices = array( 'above_text', 'left_of_text', 'right_of_text', 'below_text' );
	if ( ! in_array( $logo_placement, $logo_choices, true ) ) {
		$logo_placement = $defaults['logo_placement'];
	}

	$tagline_placement = isset( $input['tagline_placement'] ) ? sanitize_key( $input['tagline_placement'] ) : $defaults['tagline_placement'];
	$tagline_choices   = array( 'below_wordmark', 'beside_wordmark', 'left_of_wordmark' );
	if ( ! in_array( $tagline_placement, $tagline_choices, true ) ) {
		$tagline_placement = $defaults['tagline_placement'];
	}

	$out = array(
		'show_logo'               => empty( $input['show_logo'] ) ? 0 : 1,
		'logo_id'                 => isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0,
		'show_wordmark'           => empty( $input['show_wordmark'] ) ? 0 : 1,
		'show_tagline'            => empty( $input['show_tagline'] ) ? 0 : 1,
		'wordmark_text'           => isset( $input['wordmark_text'] ) ? sanitize_text_field( $input['wordmark_text'] ) : '',
		'tagline_text'            => isset( $input['tagline_text'] ) ? sanitize_text_field( $input['tagline_text'] ) : '',
		'logo_placement'          => $logo_placement,
		'tagline_placement'       => $tagline_placement,
		'block_align'             => in_array( $input['block_align'] ?? '', $align_choices, true ) ? $input['block_align'] : $defaults['block_align'],
		'logo_height'             => aetheris_branding_sanitize_css_size( $input['logo_height'] ?? $defaults['logo_height'], 16, 80, 'px', (string) $defaults['logo_height'] ),
		'logo_max_width'          => aetheris_branding_sanitize_css_size( $input['logo_max_width'] ?? $defaults['logo_max_width'], 40, 320, 'px', (string) $defaults['logo_max_width'] ),
		'logo_align'              => in_array( $input['logo_align'] ?? '', $align_choices, true ) ? $input['logo_align'] : $defaults['logo_align'],
		'wordmark_font_size'      => aetheris_branding_sanitize_css_size( $input['wordmark_font_size'] ?? $defaults['wordmark_font_size'], 0.5, 3, 'rem', (string) $defaults['wordmark_font_size'] ),
		'wordmark_font_weight'    => sanitize_text_field( $input['wordmark_font_weight'] ?? $defaults['wordmark_font_weight'] ),
		'wordmark_letter_spacing' => sanitize_text_field( $input['wordmark_letter_spacing'] ?? $defaults['wordmark_letter_spacing'] ),
		'wordmark_text_transform' => sanitize_text_field( $input['wordmark_text_transform'] ?? $defaults['wordmark_text_transform'] ),
		'wordmark_color'          => sanitize_hex_color( $input['wordmark_color'] ?? $defaults['wordmark_color'] ) ?: $defaults['wordmark_color'],
		'wordmark_align'          => in_array( $input['wordmark_align'] ?? '', $align_choices, true ) ? $input['wordmark_align'] : $defaults['wordmark_align'],
		'tagline_font_size'       => aetheris_branding_sanitize_css_size( $input['tagline_font_size'] ?? $defaults['tagline_font_size'], 0.45, 2, 'rem', (string) $defaults['tagline_font_size'] ),
		'tagline_font_weight'     => sanitize_text_field( $input['tagline_font_weight'] ?? $defaults['tagline_font_weight'] ),
		'tagline_letter_spacing'  => sanitize_text_field( $input['tagline_letter_spacing'] ?? $defaults['tagline_letter_spacing'] ),
		'tagline_color'           => sanitize_hex_color( $input['tagline_color'] ?? $defaults['tagline_color'] ) ?: $defaults['tagline_color'],
		'tagline_opacity'         => aetheris_branding_sanitize_opacity( $input['tagline_opacity'] ?? $defaults['tagline_opacity'] ),
		'tagline_align'           => in_array( $input['tagline_align'] ?? '', $align_choices, true ) ? $input['tagline_align'] : $defaults['tagline_align'],
	);

	return $out;
}

/**
 * @param mixed  $value Raw value.
 * @param float  $min   Min number.
 * @param float  $max   Max number.
 * @param string $unit      px|rem default suffix if numeric only.
 * @param string $fallback  Value if invalid.
 */
function aetheris_branding_sanitize_css_size( $value, $min, $max, $unit, $fallback = '1rem' ) {
	$value = is_string( $value ) ? trim( $value ) : (string) $value;
	if ( preg_match( '/^(\d+(?:\.\d+)?)(px|rem|em)?$/', $value, $m ) ) {
		$num = (float) $m[1];
		$u   = $m[2] ?: $unit;
		$num = max( $min, min( $max, $num ) );
		return ( strpos( (string) $num, '.' ) !== false ? $num : (int) $num ) . $u;
	}
	return $fallback;
}

/**
 * @param mixed $value Opacity 0–1.
 */
function aetheris_branding_sanitize_opacity( $value ) {
	$f = (float) $value;
	if ( $f < 0 ) {
		$f = 0;
	}
	if ( $f > 1 ) {
		$f = 1;
	}
	return round( $f, 2 );
}

function aetheris_branding_register_settings() {
	register_setting(
		'aetheris_cc_settings',
		'aetheris_branding_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aetheris_sanitize_branding_settings',
			'default'           => aetheris_branding_defaults(),
		)
	);
}
add_action( 'admin_init', 'aetheris_branding_register_settings' );

/**
 * Reset branding to defaults (Control Center).
 */
function aetheris_branding_handle_reset() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'aetheris' ) );
	}
	check_admin_referer( 'aetheris_branding_reset' );
	update_option( 'aetheris_branding_settings', aetheris_branding_defaults() );
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'             => 'aetheris-control',
				'branding_reset'   => '1',
				'appearance_tab'   => isset( $_GET['appearance_tab'] ) ? sanitize_key( wp_unslash( $_GET['appearance_tab'] ) ) : 'header', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_aetheris_branding_reset', 'aetheris_branding_handle_reset' );

function aetheris_branding_admin_assets( $hook ) {
	if ( 'toplevel_page_aetheris-control' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'aetheris-branding-admin',
		get_template_directory_uri() . '/js/branding-admin.js',
		array( 'jquery' ),
		'3.7.1',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_branding_admin_assets' );

/**
 * Header tab — Control Center.
 */
function aetheris_cc_render_header_panel() {
	$b           = aetheris_get_branding();
	$logo_url    = $b['logo_id'] ? wp_get_attachment_image_url( (int) $b['logo_id'], 'medium' ) : '';
	$reset_url = wp_nonce_url( admin_url( 'admin-post.php?action=aetheris_branding_reset&appearance_tab=header' ), 'aetheris_branding_reset' );
	$name_prefix = 'aetheris_branding_settings';

	if ( isset( $_GET['branding_reset'] ) && '1' === $_GET['branding_reset'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Header settings reset to defaults.</p></div>';
	}
	?>
	<p class="aetheris-cc-panel-lead">Top menu bar only. Leave name or tagline empty to use <strong>Settings → General</strong>.</p>

	<?php aetheris_cc_card_open( 'What to show', 'Turn pieces on or off, then upload a logo if you use one.' ); ?>
		<tr>
			<th scope="row">Show logo</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $name_prefix ); ?>[show_logo]" value="1" <?php checked( $b['show_logo'], 1 ); ?> /> Display uploaded logo</label></td>
		</tr>
		<tr>
			<th scope="row">Logo image</th>
			<td>
				<input type="hidden" name="<?php echo esc_attr( $name_prefix ); ?>[logo_id]" id="aetheris-branding-logo-id" value="<?php echo esc_attr( (int) $b['logo_id'] ); ?>" />
				<button type="button" class="button" id="aetheris-branding-pick-logo">Choose from library</button>
				<button type="button" class="button" id="aetheris-branding-clear-logo">Clear</button>
				<div id="aetheris-branding-logo-preview" style="margin-top:12px;">
					<?php if ( $logo_url ) : ?>
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="" style="max-height:48px; border-radius:8px;" />
					<?php endif; ?>
				</div>
			</td>
		</tr>
		<tr>
			<th scope="row">Show wordmark</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $name_prefix ); ?>[show_wordmark]" value="1" <?php checked( $b['show_wordmark'], 1 ); ?> /></label></td>
		</tr>
		<tr>
			<th scope="row">Show tagline</th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $name_prefix ); ?>[show_tagline]" value="1" <?php checked( $b['show_tagline'], 1 ); ?> /></label></td>
		</tr>
		<tr>
			<th scope="row">Wordmark text</th>
			<td><input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_text]" value="<?php echo esc_attr( $b['wordmark_text'] ); ?>" placeholder="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" /></td>
		</tr>
		<tr>
			<th scope="row">Tagline text</th>
			<td><input type="text" class="regular-text aetheris-cc-input" name="<?php echo esc_attr( $name_prefix ); ?>[tagline_text]" value="<?php echo esc_attr( $b['tagline_text'] ); ?>" placeholder="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>" /></td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Where things sit', 'Logo vs text order and tagline beside or below the name.' ); ?>
		<tr>
			<th scope="row">Logo placement</th>
			<td>
				<select name="<?php echo esc_attr( $name_prefix ); ?>[logo_placement]" class="aetheris-cc-select">
					<option value="above_text" <?php selected( $b['logo_placement'], 'above_text' ); ?>>Above name &amp; tagline</option>
					<option value="left_of_text" <?php selected( $b['logo_placement'], 'left_of_text' ); ?>>Left of text</option>
					<option value="right_of_text" <?php selected( $b['logo_placement'], 'right_of_text' ); ?>>Right of text</option>
					<option value="below_text" <?php selected( $b['logo_placement'], 'below_text' ); ?>>Below name &amp; tagline</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Tagline placement</th>
			<td>
				<select name="<?php echo esc_attr( $name_prefix ); ?>[tagline_placement]" class="aetheris-cc-select">
					<option value="below_wordmark" <?php selected( $b['tagline_placement'], 'below_wordmark' ); ?>>Under the name</option>
					<option value="beside_wordmark" <?php selected( $b['tagline_placement'], 'beside_wordmark' ); ?>>Next to name (right)</option>
					<option value="left_of_wordmark" <?php selected( $b['tagline_placement'], 'left_of_wordmark' ); ?>>Next to name (left)</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Align whole block</th>
			<td><?php aetheris_branding_align_select( $name_prefix . '[block_align]', $b['block_align'] ); ?></td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Logo size', 'Only applies when logo is enabled above.' ); ?>
		<tr>
			<th scope="row">Height / max width</th>
			<td>
				<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[logo_height]" value="<?php echo esc_attr( $b['logo_height'] ); ?>" class="small-text" /> px height
				&nbsp;
				<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[logo_max_width]" value="<?php echo esc_attr( $b['logo_max_width'] ); ?>" class="small-text" /> px max width
			</td>
		</tr>
		<tr>
			<th scope="row">Logo alignment</th>
			<td><?php aetheris_branding_align_select( $name_prefix . '[logo_align]', $b['logo_align'] ); ?></td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Name (wordmark) style', 'Typography for your site name in the header.' ); ?>
		<tr>
			<th scope="row">Size / weight</th>
			<td>
				<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_font_size]" value="<?php echo esc_attr( $b['wordmark_font_size'] ); ?>" class="small-text" placeholder="1rem" />
				<select name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_font_weight]" style="background:#111;color:#fff;">
					<?php foreach ( array( '400', '500', '600', '700', '800' ) as $w ) : ?>
						<option value="<?php echo esc_attr( $w ); ?>" <?php selected( $b['wordmark_font_weight'], $w ); ?>><?php echo esc_html( $w ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Letter spacing / transform</th>
			<td>
				<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_letter_spacing]" value="<?php echo esc_attr( $b['wordmark_letter_spacing'] ); ?>" class="small-text" />
				<select name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_text_transform]" style="background:#111;color:#fff;">
					<?php foreach ( array( 'none', 'uppercase', 'lowercase', 'capitalize' ) as $t ) : ?>
						<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $b['wordmark_text_transform'], $t ); ?>><?php echo esc_html( $t ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Color / align</th>
			<td>
				<input type="color" name="<?php echo esc_attr( $name_prefix ); ?>[wordmark_color]" value="<?php echo esc_attr( $b['wordmark_color'] ); ?>" />
				<?php aetheris_branding_align_select( $name_prefix . '[wordmark_align]', $b['wordmark_align'] ); ?>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Tagline style', 'Smaller line under or beside your name.' ); ?>
		<tr>
			<th scope="row">Size / weight</th>
			<td>
				<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[tagline_font_size]" value="<?php echo esc_attr( $b['tagline_font_size'] ); ?>" class="small-text" />
				<select name="<?php echo esc_attr( $name_prefix ); ?>[tagline_font_weight]" style="background:#111;color:#fff;">
					<?php foreach ( array( '300', '400', '500', '600' ) as $w ) : ?>
						<option value="<?php echo esc_attr( $w ); ?>" <?php selected( $b['tagline_font_weight'], $w ); ?>><?php echo esc_html( $w ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Letter spacing</th>
			<td><input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[tagline_letter_spacing]" value="<?php echo esc_attr( $b['tagline_letter_spacing'] ); ?>" class="small-text" /></td>
		</tr>
		<tr>
			<th scope="row">Color / opacity / align</th>
			<td>
				<input type="color" name="<?php echo esc_attr( $name_prefix ); ?>[tagline_color]" value="<?php echo esc_attr( $b['tagline_color'] ); ?>" />
				<input type="number" step="0.05" min="0" max="1" name="<?php echo esc_attr( $name_prefix ); ?>[tagline_opacity]" value="<?php echo esc_attr( $b['tagline_opacity'] ); ?>" class="small-text" />
				<?php aetheris_branding_align_select( $name_prefix . '[tagline_align]', $b['tagline_align'] ); ?>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<p class="aetheris-cc-reset-row">
		<a href="<?php echo esc_url( $reset_url ); ?>" class="button" onclick="return confirm('Reset header settings to theme defaults?');">Reset header to defaults</a>
	</p>
	<?php
}

/**
 * @param string $name  Field name.
 * @param string $value Current value.
 */
function aetheris_branding_align_select( $name, $value ) {
	?>
	<select name="<?php echo esc_attr( $name ); ?>" style="background:#111;color:#fff;">
		<option value="left" <?php selected( $value, 'left' ); ?>>Left</option>
		<option value="center" <?php selected( $value, 'center' ); ?>>Center</option>
		<option value="right" <?php selected( $value, 'right' ); ?>>Right</option>
	</select>
	<?php
}

function aetheris_brand_shortcode() {
	$b         = aetheris_get_branding();
	$home      = esc_url( home_url( '/' ) );
	$wordmark  = $b['wordmark_text'] !== '' ? $b['wordmark_text'] : get_bloginfo( 'name', 'display' );
	$tagline   = $b['tagline_text'] !== '' ? $b['tagline_text'] : get_bloginfo( 'description', 'display' );
	$show_logo = $b['show_logo'] && $b['logo_id'];
	$show_wm   = $b['show_wordmark'] && $wordmark;
	$show_tag  = $b['show_tagline'] && $tagline;

	if ( ! $show_logo && ! $show_wm && ! $show_tag ) {
		return '';
	}

	$logo_placement    = sanitize_html_class( $b['logo_placement'] );
	$tagline_placement = sanitize_html_class( $b['tagline_placement'] );
	$align             = sanitize_html_class( $b['block_align'] );
	$style             = aetheris_branding_inline_style_attr( $b );

	$logo_html = '';
	if ( $show_logo ) {
		$img = wp_get_attachment_image(
			(int) $b['logo_id'],
			'full',
			false,
			array(
				'class'    => 'aetheris-brand-logo-img',
				'loading'  => 'eager',
				'decoding' => 'async',
				'alt'      => get_bloginfo( 'name' ),
			)
		);
		if ( $img ) {
			$logo_html = '<a class="aetheris-brand-logo aetheris-brand-logo--align-' . esc_attr( $b['logo_align'] ) . '" href="' . $home . '" rel="home">' . $img . '</a>';
		}
	}

	$text_html = '';
	if ( $show_wm || $show_tag ) {
		$wm  = '';
		$tag = '';
		if ( $show_wm ) {
			$wm = '<p class="aetheris-brand-wordmark wp-block-site-title aetheris-brand-wordmark--align-' . esc_attr( $b['wordmark_align'] ) . '">';
			$wm .= '<a href="' . $home . '" rel="home">' . esc_html( $wordmark ) . '</a></p>';
		}
		if ( $show_tag ) {
			$tag = '<p class="aetheris-brand-tagline wp-block-site-tagline aetheris-brand-tagline--align-' . esc_attr( $b['tagline_align'] ) . '">' . esc_html( $tagline ) . '</p>';
		}

		$inner = $wm . $tag;
		if ( 'left_of_wordmark' === $b['tagline_placement'] && $show_wm && $show_tag ) {
			$inner = $tag . $wm;
		}

		$text_html = '<div class="aetheris-brand-text aetheris-brand-text--tag-' . esc_attr( $tagline_placement ) . '">' . $inner . '</div>';
	}

	$html = '<div class="aetheris-brand aetheris-brand--logo-' . esc_attr( $logo_placement ) . ' aetheris-brand--block-' . esc_attr( $align ) . '"' . $style . '>';

	if ( 'left_of_text' === $b['logo_placement'] || 'above_text' === $b['logo_placement'] ) {
		$html .= $logo_html . $text_html;
	} else {
		$html .= $text_html . $logo_html;
	}

	$html .= '</div>';
	return $html;
}

/**
 * @param array<string, mixed> $b Branding settings.
 */
function aetheris_branding_inline_style_attr( $b ) {
	$vars = array(
		'--aetheris-logo-h'          => is_numeric( $b['logo_height'] ) ? $b['logo_height'] . 'px' : $b['logo_height'],
		'--aetheris-logo-max-w'      => is_numeric( $b['logo_max_width'] ) ? $b['logo_max_width'] . 'px' : $b['logo_max_width'],
		'--aetheris-wordmark-size'   => $b['wordmark_font_size'],
		'--aetheris-wordmark-weight' => $b['wordmark_font_weight'],
		'--aetheris-wordmark-space'  => $b['wordmark_letter_spacing'],
		'--aetheris-wordmark-color'  => $b['wordmark_color'],
		'--aetheris-wordmark-transform' => $b['wordmark_text_transform'],
		'--aetheris-tagline-size'    => $b['tagline_font_size'],
		'--aetheris-tagline-weight'  => $b['tagline_font_weight'],
		'--aetheris-tagline-space'   => $b['tagline_letter_spacing'],
		'--aetheris-tagline-color'   => $b['tagline_color'],
		'--aetheris-tagline-opacity' => (string) $b['tagline_opacity'],
	);

	$parts = array();
	foreach ( $vars as $k => $v ) {
		$parts[] = $k . ':' . esc_attr( $v );
	}
	return ' style="' . implode( ';', $parts ) . ';"';
}

function aetheris_branding_frontend_styles() {
	if ( is_admin() ) {
		return;
	}
	$css = '
.aetheris-brand--block-left { align-items: flex-start; }
.aetheris-brand--block-center { align-items: center; }
.aetheris-brand--block-right { align-items: flex-end; }
.aetheris-brand-logo--align-left { align-self: flex-start; }
.aetheris-brand-logo--align-center { align-self: center; }
.aetheris-brand-logo--align-right { align-self: flex-end; }
.aetheris-brand-wordmark--align-left, .aetheris-brand-tagline--align-left { text-align: left; }
.aetheris-brand-wordmark--align-center, .aetheris-brand-tagline--align-center { text-align: center; }
.aetheris-brand-wordmark--align-right, .aetheris-brand-tagline--align-right { text-align: right; }
.aetheris-brand-logo-img {
	height: var(--aetheris-logo-h, 32px);
	width: auto;
	max-width: var(--aetheris-logo-max-w, 140px);
	object-fit: contain;
	display: block;
}
.aetheris-brand-wordmark {
	font-size: var(--aetheris-wordmark-size, 1rem) !important;
	font-weight: var(--aetheris-wordmark-weight, 700);
	letter-spacing: var(--aetheris-wordmark-space, 0.12em);
	color: var(--aetheris-wordmark-color, #fff);
	text-transform: var(--aetheris-wordmark-transform, uppercase);
}
.aetheris-brand-wordmark a { color: inherit; text-decoration: none; }
.aetheris-brand-tagline {
	font-size: var(--aetheris-tagline-size, 0.65rem) !important;
	font-weight: var(--aetheris-tagline-weight, 400);
	letter-spacing: var(--aetheris-tagline-space, 0.04em);
	color: var(--aetheris-tagline-color, #fff);
	opacity: var(--aetheris-tagline-opacity, 0.62);
}
.aetheris-brand--logo-above_text {
	flex-direction: column;
	align-items: flex-start;
}
.aetheris-brand--logo-left_of_text,
.aetheris-brand--logo-right_of_text {
	flex-direction: row;
	flex-wrap: nowrap;
	gap: 12px;
	align-items: center;
}
.aetheris-brand--logo-right_of_text { flex-direction: row; }
.aetheris-brand--logo-below_text {
	flex-direction: column-reverse;
	align-items: flex-start;
}
.aetheris-brand--logo-left_of_text .aetheris-brand-text,
.aetheris-brand--logo-right_of_text .aetheris-brand-text,
.aetheris-brand--logo-above_text .aetheris-brand-text,
.aetheris-brand--logo-below_text .aetheris-brand-text {
	min-width: 0;
	width: 100%;
}
.aetheris-brand-text--tag-below_wordmark {
	flex-direction: column;
	align-items: flex-start;
	gap: 3px;
}
.aetheris-brand-text--tag-beside_wordmark,
.aetheris-brand-text--tag-left_of_wordmark {
	flex-direction: row;
	flex-wrap: wrap;
	align-items: baseline;
	gap: 8px 10px;
}
.aetheris-brand-text--tag-beside_wordmark .aetheris-brand-wordmark,
.aetheris-brand-text--tag-left_of_wordmark .aetheris-brand-wordmark {
	white-space: nowrap;
}
.aetheris-brand-text--tag-beside_wordmark .aetheris-brand-tagline,
.aetheris-brand-text--tag-left_of_wordmark .aetheris-brand-tagline {
	white-space: normal;
	flex: 1 1 auto;
	min-width: 0;
	max-width: 200px;
}
.aetheris-header .aetheris-brand-text--tag-beside_wordmark .aetheris-brand-tagline,
.aetheris-header .aetheris-brand-text--tag-left_of_wordmark .aetheris-brand-tagline {
	max-width: none;
}
';
	wp_add_inline_style( 'aetheris-style', $css );
}
add_action( 'wp_enqueue_scripts', 'aetheris_branding_frontend_styles', 25 );

add_shortcode( 'aetheris_brand', 'aetheris_brand_shortcode' );