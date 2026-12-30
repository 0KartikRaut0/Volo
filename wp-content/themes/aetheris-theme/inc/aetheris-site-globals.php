<?php
/**
 * Site-wide content: social links, showreel video (Control Center).
 * Page copy & images: edit under Pages / Projects / Posts in the block editor.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, mixed>
 */
function aetheris_globals_defaults() {
	return array(
		'showreel_id'  => 0,
		'showreel_url' => '',
		'social'       => array(
			'linkedin'  => array(
				'enabled' => 1,
				'url'     => 'https://www.linkedin.com/company/aetheris-studio',
				'handle'  => '@aetheris-studio',
				'stat'    => '12k+ followers',
			),
			'x'         => array(
				'enabled' => 1,
				'url'     => 'https://x.com/aetherisai',
				'handle'  => '@aetherisai',
				'stat'    => '3.2k followers',
			),
			'github'    => array(
				'enabled' => 1,
				'url'     => 'https://github.com/aetheris-studio',
				'handle'  => 'aetheris-studio',
				'stat'    => 'Open-source snippets',
			),
			'youtube'   => array(
				'enabled' => 1,
				'url'     => 'https://www.youtube.com/@aetherisstudio',
				'handle'  => '@aetherisstudio',
				'stat'    => 'Ship logs & tutorials',
			),
			'instagram' => array(
				'enabled' => 1,
				'url'     => 'https://www.instagram.com/aetherisstudio',
				'handle'  => '@aetherisstudio',
				'stat'    => 'Studio culture',
			),
		),
	);
}

/**
 * @return array<string, mixed>
 */
function aetheris_get_globals() {
	$saved = get_option( 'aetheris_globals_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$merged = array_merge( aetheris_globals_defaults(), $saved );
	$defs   = aetheris_globals_defaults();
	foreach ( $defs['social'] as $id => $row ) {
		if ( ! isset( $merged['social'][ $id ] ) || ! is_array( $merged['social'][ $id ] ) ) {
			$merged['social'][ $id ] = $row;
		} else {
			$merged['social'][ $id ] = array_merge( $row, $merged['social'][ $id ] );
		}
	}
	return $merged;
}

/**
 * @param array<string, mixed>|mixed $input Raw.
 * @return array<string, mixed>
 */
function aetheris_sanitize_globals_settings( $input ) {
	$d = aetheris_globals_defaults();
	if ( ! is_array( $input ) ) {
		return $d;
	}

	$showreel_id  = isset( $input['showreel_id'] ) ? absint( $input['showreel_id'] ) : 0;
	$showreel_url = isset( $input['showreel_url'] ) ? esc_url_raw( trim( (string) $input['showreel_url'] ) ) : '';

	if ( $showreel_id ) {
		$from_att = wp_get_attachment_url( $showreel_id );
		if ( $from_att ) {
			$showreel_url = $from_att;
		}
	}

	$social = array();
	$raw_s  = isset( $input['social'] ) && is_array( $input['social'] ) ? $input['social'] : array();
	foreach ( $d['social'] as $id => $defaults ) {
		$row = isset( $raw_s[ $id ] ) && is_array( $raw_s[ $id ] ) ? $raw_s[ $id ] : array();
		$social[ $id ] = array(
			'enabled' => empty( $row['enabled'] ) ? 0 : 1,
			'url'     => esc_url_raw( trim( (string) ( $row['url'] ?? $defaults['url'] ) ) ),
			'handle'  => sanitize_text_field( $row['handle'] ?? $defaults['handle'] ),
			'stat'    => sanitize_text_field( $row['stat'] ?? $defaults['stat'] ),
		);
	}

	$out = array(
		'showreel_id'  => $showreel_id,
		'showreel_url' => $showreel_url,
		'social'       => $social,
	);

	update_option( 'aetheris_demo_video_url', $showreel_url );

	return $out;
}

/**
 * Public showreel URL (Home + Software video blocks).
 */
function aetheris_showreel_video_url() {
	$g = aetheris_get_globals();
	if ( ! empty( $g['showreel_url'] ) ) {
		return $g['showreel_url'];
	}
	if ( ! empty( $g['showreel_id'] ) ) {
		$url = wp_get_attachment_url( (int) $g['showreel_id'] );
		if ( $url ) {
			return $url;
		}
	}
	$legacy = get_option( 'aetheris_demo_video_url', '' );
	if ( $legacy ) {
		return $legacy;
	}
	return 'https://assets.mixkit.co/videos/preview/mixkit-abstract-technology-network-background-27447-large.mp4';
}

function aetheris_globals_register_settings() {
	register_setting(
		'aetheris_cc_settings',
		'aetheris_globals_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aetheris_sanitize_globals_settings',
			'default'           => aetheris_globals_defaults(),
		)
	);
}
add_action( 'admin_init', 'aetheris_globals_register_settings' );

function aetheris_globals_admin_assets( $hook ) {
	if ( 'toplevel_page_aetheris-control' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'aetheris-globals-admin',
		get_template_directory_uri() . '/js/globals-admin.js',
		array( 'jquery' ),
		'3.9.0',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_globals_admin_assets', 16 );

/**
 * Dynamic showreel — use [aetheris_showreel] in the block editor (Shortcode block).
 */
function aetheris_shortcode_showreel( $atts ) {
	$url    = esc_url( aetheris_showreel_video_url() );
	$poster = '';
	if ( function_exists( 'aetheris_demo_image_url' ) ) {
		$poster = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
	}
	ob_start();
	?>
	<div class="card card-video glass">
		<video class="home-demo-video" controls playsinline preload="metadata"<?php echo $poster ? ' poster="' . $poster . '"' : ''; ?>>
			<source src="<?php echo $url; ?>" type="video/mp4">
		</video>
		<p class="video-caption">Showreel — change video in Aetheris Control → Site content &amp; links.</p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'aetheris_showreel', 'aetheris_shortcode_showreel' );

/**
 * Keep showreel in sync on saved pages (HTML blocks do not run shortcodes).
 *
 * @param string $content Post content.
 */
function aetheris_filter_showreel_in_content( $content ) {
	if ( strpos( $content, 'home-demo-video' ) === false ) {
		return $content;
	}
	$url = esc_url( aetheris_showreel_video_url() );
	return preg_replace(
		'/(<source\s+src=")[^"]+(")/i',
		'${1}' . $url . '${2}',
		$content,
		1
	);
}
add_filter( 'the_content', 'aetheris_filter_showreel_in_content', 25 );

/**
 * Social profiles for icons/widgets (Control Center + filter).
 *
 * @return array<int, array{ id: string, label: string, url: string, handle: string, stat?: string }>
 */
function aetheris_social_profiles_from_globals() {
	$labels = array(
		'linkedin'  => 'LinkedIn',
		'x'         => 'X (Twitter)',
		'github'    => 'GitHub',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
	);
	$g        = aetheris_get_globals();
	$profiles = array();
	foreach ( $g['social'] as $id => $row ) {
		if ( empty( $row['enabled'] ) || empty( $row['url'] ) ) {
			continue;
		}
		$profiles[] = array(
			'id'     => $id,
			'label'  => $labels[ $id ] ?? ucfirst( $id ),
			'url'    => $row['url'],
			'handle' => $row['handle'],
			'stat'   => $row['stat'] ?? '',
		);
	}
	return $profiles;
}

function aetheris_cc_render_site_content_panel() {
	$g         = aetheris_get_globals();
	$prefix    = 'aetheris_globals_settings';
	$show_id   = (int) $g['showreel_id'];
	$show_url  = (string) $g['showreel_url'];
	$show_prev = $show_id ? wp_get_attachment_image( $show_id, 'medium', false, array( 'style' => 'max-height:80px;border-radius:8px;' ) ) : '';

	$labels = array(
		'linkedin'  => 'LinkedIn',
		'x'         => 'X (Twitter)',
		'github'    => 'GitHub',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
	);
	?>
	<p class="aetheris-cc-panel-lead"><strong>Globals here</strong> (social + site-wide showreel). <strong>Page text, section images, and layouts</strong> — edit in <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Pages</a>, <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aetheris_project' ) ); ?>">Portfolio Projects</a>, and <a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">Posts</a> using the block editor.</p>

	<?php aetheris_cc_card_open( 'Edit pages & projects', 'Each page is normal WordPress content — use blocks, images, and video inside the editor.' ); ?>
		<tr>
			<th scope="row">Where to edit</th>
			<td>
				<ul class="aetheris-cc-list">
					<li><strong>Home, About, Software, Pricing, …</strong> → Pages → open the page → block editor. Edit headings/paragraphs, or insert <strong>Image</strong> / <strong>Video</strong> blocks. Patterns: <em>Aetheris AI</em> category.</li>
					<li><strong>Showreel only</strong> → stays in this tab (updates Home &amp; Software video automatically).</li>
					<li><strong>Case studies</strong> → Portfolio Projects → featured image + content.</li>
					<li><strong>Menu</strong> → Appearance → Menus (or your classic menu).</li>
				</ul>
				<p class="description">Re-running demo import can wipe page edits unless you leave <strong>Overwrite page content</strong> unchecked.</p>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Showreel video', 'Used on the Home and Software pages (MP4 from Media Library or external URL).' ); ?>
		<tr>
			<th scope="row">Video file</th>
			<td>
				<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[showreel_id]" id="aetheris-globals-showreel-id" value="<?php echo esc_attr( $show_id ); ?>" />
				<div id="aetheris-globals-showreel-preview"><?php echo $show_prev ? $show_prev : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<p>
					<button type="button" class="button" id="aetheris-globals-pick-showreel">Choose from Media Library</button>
					<button type="button" class="button" id="aetheris-globals-clear-showreel">Clear</button>
				</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Or video URL</th>
			<td>
				<input type="url" class="large-text" name="<?php echo esc_attr( $prefix ); ?>[showreel_url]" id="aetheris-globals-showreel-url" value="<?php echo esc_attr( $show_url ); ?>" placeholder="https://yoursite.com/wp-content/uploads/reel.mp4" />
				<p class="description">If you pick a file above, its URL is saved here on save. You can also paste a direct MP4 link.</p>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Social profiles', 'Icon row on Home & Contact. Disable a network you do not use.' ); ?>
		<?php foreach ( $g['social'] as $id => $row ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $labels[ $id ] ?? $id ); ?></th>
				<td>
					<input type="hidden" name="<?php echo esc_attr( $prefix ); ?>[social][<?php echo esc_attr( $id ); ?>][enabled]" value="0" />
					<label style="display:block;margin-bottom:8px;">
						<input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[social][<?php echo esc_attr( $id ); ?>][enabled]" value="1" <?php checked( ! empty( $row['enabled'] ) ); ?> />
						Show <?php echo esc_html( $labels[ $id ] ?? $id ); ?>
					</label>
					<label>Profile URL<br />
						<input type="url" class="large-text" name="<?php echo esc_attr( $prefix ); ?>[social][<?php echo esc_attr( $id ); ?>][url]" value="<?php echo esc_attr( $row['url'] ); ?>" /></label>
					<label style="display:block;margin-top:8px;">Handle / @name<br />
						<input type="text" class="regular-text" name="<?php echo esc_attr( $prefix ); ?>[social][<?php echo esc_attr( $id ); ?>][handle]" value="<?php echo esc_attr( $row['handle'] ); ?>" /></label>
					<label style="display:block;margin-top:8px;">Short stat (optional)<br />
						<input type="text" class="regular-text" name="<?php echo esc_attr( $prefix ); ?>[social][<?php echo esc_attr( $id ); ?>][stat]" value="<?php echo esc_attr( $row['stat'] ?? '' ); ?>" /></label>
				</td>
			</tr>
		<?php endforeach; ?>
	<?php aetheris_cc_card_close(); ?>

	<?php do_action( 'aetheris_control_center_after_site' ); ?>
	<?php
}