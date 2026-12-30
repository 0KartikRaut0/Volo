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
		$merged['social'][ $id ]['enabled'] = aetheris_social_row_is_enabled( $merged['social'][ $id ] ) ? 1 : 0;
	}
	return $merged;
}

/**
 * @param array<string, mixed> $row Social row from globals.
 */
function aetheris_social_row_is_enabled( $row ) {
	if ( ! is_array( $row ) || ! array_key_exists( 'enabled', $row ) ) {
		return true;
	}
	return 1 === aetheris_sanitize_social_enabled( $row['enabled'] );
}

/**
 * @param mixed $value Raw enabled flag (checkbox + hidden may arrive as array).
 */
function aetheris_sanitize_social_enabled( $value ) {
	if ( is_array( $value ) ) {
		$value = end( $value );
	}
	if ( true === $value || 1 === $value || '1' === (string) $value ) {
		return 1;
	}
	return 0;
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
	$is_embed     = aetheris_showreel_embed_provider( $showreel_url );

	if ( $is_embed ) {
		$showreel_id = 0;
	} elseif ( $showreel_id ) {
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
			'enabled' => aetheris_sanitize_social_enabled( $row['enabled'] ?? 0 ),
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
 * @param string $url Video or embed page URL.
 * @return string youtube|vimeo|''
 */
function aetheris_showreel_embed_provider( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return '';
	}
	if ( preg_match( '#(?:youtube\.com|youtu\.be|youtube-nocookie\.com)#i', $url ) ) {
		return 'youtube';
	}
	if ( preg_match( '#vimeo\.com#i', $url ) ) {
		return 'vimeo';
	}
	return '';
}

/**
 * @param string $url YouTube URL.
 */
function aetheris_showreel_youtube_id( $url ) {
	$patterns = array(
		'#youtube\.com/embed/([a-zA-Z0-9_-]{11})#i',
		'#youtube\.com/shorts/([a-zA-Z0-9_-]{11})#i',
		'#youtube\.com/live/([a-zA-Z0-9_-]{11})#i',
		'#youtu\.be/([a-zA-Z0-9_-]{11})#i',
		'#[?&]v=([a-zA-Z0-9_-]{11})#',
	);
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $url, $m ) ) {
			return $m[1];
		}
	}
	return '';
}

/**
 * @param string $url Vimeo URL.
 */
function aetheris_showreel_vimeo_id( $url ) {
	if ( preg_match( '#vimeo\.com/(?:video/)?(\d+)#', $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Player markup for Home, Software, and shortcode (MP4 file or YouTube/Vimeo embed).
 *
 * @param array<string, string> $args poster, class.
 */
function aetheris_showreel_player_html( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'poster' => '',
			'class'  => 'home-demo-video',
		)
	);

	$url      = aetheris_showreel_video_url();
	$provider = aetheris_showreel_embed_provider( $url );
	$class    = esc_attr( $args['class'] );

	if ( 'youtube' === $provider ) {
		$video_id = aetheris_showreel_youtube_id( $url );
		if ( ! $video_id ) {
			$oembed = wp_oembed_get( $url );
			if ( $oembed ) {
				return '<div class="aetheris-video-embed aetheris-video-embed--oembed">' . $oembed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed HTML from core
			}
			return aetheris_showreel_external_watch_link( $url, $class );
		}
		$origin = home_url( '/', 'https' );
		if ( is_ssl() ) {
			$origin = set_url_scheme( $origin, 'https' );
		}
		$embed = 'https://www.youtube.com/embed/' . rawurlencode( $video_id );
		$embed = add_query_arg(
			array(
				'rel'           => 0,
				'modestbranding' => 1,
				'playsinline'   => 1,
				'origin'        => $origin,
			),
			$embed
		);
		return aetheris_showreel_youtube_iframe_html( $embed, $class );
	}

	if ( 'vimeo' === $provider ) {
		$video_id = aetheris_showreel_vimeo_id( $url );
		if ( ! $video_id ) {
			return '';
		}
		$embed = 'https://player.vimeo.com/video/' . rawurlencode( $video_id );
		return aetheris_showreel_youtube_iframe_html( $embed, $class, __( 'Showreel video', 'aetheris' ), 'autoplay; fullscreen; picture-in-picture' );
	}

	$poster_attr = $args['poster'] ? ' poster="' . esc_url( $args['poster'] ) . '"' : '';
	return '<video class="' . $class . '" controls playsinline preload="metadata"' . $poster_attr . '><source src="' . esc_url( $url ) . '" type="video/mp4"></video>';
}

/**
 * Responsive iframe wrapper (YouTube / Vimeo).
 *
 * @param string $embed_url Full embed src URL.
 * @param string $class     Extra classes for the iframe.
 * @param string $title     Accessible title.
 * @param string $allow     Feature policy allow list.
 */
function aetheris_showreel_youtube_iframe_html( $embed_url, $class, $title = '', $allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' ) {
	if ( '' === $title ) {
		$title = __( 'Showreel video', 'aetheris' );
	}
	$class = esc_attr( $class );
	return '<div class="aetheris-video-embed"><iframe class="' . $class . ' aetheris-video-embed__iframe" src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $title ) . '" allow="' . esc_attr( $allow ) . '" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="eager"></iframe></div>';
}

/**
 * When a link is YouTube but not a single video ID (e.g. channel URL).
 *
 * @param string $url   Watch or channel URL.
 * @param string $class Unused; kept for signature parity.
 */
function aetheris_showreel_external_watch_link( $url, $class = '' ) {
	unset( $class );
	return '<div class="aetheris-video-embed aetheris-video-embed--link glass"><p class="aetheris-video-embed__hint">' . esc_html__( 'This link is not a single video. Open YouTube to watch, or paste a watch / youtu.be URL in Control Center.', 'aetheris' ) . '</p><a class="home-cta-btn" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Open on YouTube →', 'aetheris' ) . '</a></div>';
}

/**
 * Swap saved players in post content for the current showreel (Home, Software, etc.).
 *
 * @param string $content HTML content.
 * @param string $player  Player markup from aetheris_showreel_player_html().
 */
function aetheris_replace_showreel_players_in_content( $content, $player ) {
	if ( '' === $player || ! is_string( $content ) ) {
		return $content;
	}

	$inject = static function ( $matches ) use ( $player ) {
		return $matches[1] . $player . $matches[2];
	};

	if ( strpos( $content, 'home-showreel' ) !== false ) {
		$content = preg_replace_callback(
			'/(<section[^>]*\bid=["\']home-showreel["\'][^>]*>[\s\S]*?<div class="card card-video[^"]*">)\s*[\s\S]*?(\s*<p class="video-caption">)/i',
			$inject,
			$content,
			1
		);
	}

	$content = preg_replace_callback(
		'/(<section[^>]*class="[^"]*home-video-block[^"]*"[^>]*>[\s\S]*?<div class="card card-video[^"]*">)\s*[\s\S]*?(\s*<p class="video-caption">)/i',
		$inject,
		$content
	);

	$content = preg_replace(
		'/<div class="aetheris-video-embed">\s*<iframe class="[^"]*aetheris-video-embed__iframe[^"]*"[^>]*>\s*<\/iframe>\s*<\/div>/is',
		$player,
		$content
	);

	$content = preg_replace(
		'/<video[^>]*\bhome-demo-video\b[^>]*>[\s\S]*?<\/video>/is',
		$player,
		$content
	);

	$content = preg_replace(
		'/<figure class="wp-block-video[^"]*">\s*<video[^>]*>[\s\S]*?<\/video>\s*<\/figure>/is',
		$player,
		$content
	);

	return $content;
}

/**
 * @param string $html Raw HTML fragment.
 */
function aetheris_apply_showreel_player_to_html( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	$marker = strpos( $html, 'home-demo-video' ) !== false
		|| strpos( $html, 'aetheris-video-embed' ) !== false
		|| strpos( $html, 'home-showreel' ) !== false
		|| strpos( $html, 'card-video' ) !== false;
	if ( ! $marker ) {
		return $html;
	}
	$poster = '';
	if ( function_exists( 'aetheris_demo_image_url' ) ) {
		$poster = aetheris_demo_image_url( 'ai_dashboard' );
	}
	$player = aetheris_showreel_player_html( array( 'poster' => $poster ) );
	if ( '' === $player ) {
		return $html;
	}
	return aetheris_replace_showreel_players_in_content( $html, $player );
}

/**
 * HTML blocks on the Home page bypass some content filters; patch at render time.
 *
 * @param string $block_content Block output.
 * @param array  $block         Block data.
 */
function aetheris_render_block_showreel( $block_content, $block ) {
	if ( ! is_array( $block ) || ( $block['blockName'] ?? '' ) !== 'core/html' ) {
		return $block_content;
	}
	return aetheris_apply_showreel_player_to_html( $block_content );
}
add_filter( 'render_block', 'aetheris_render_block_showreel', 12, 2 );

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
	$poster = '';
	if ( function_exists( 'aetheris_demo_image_url' ) ) {
		$poster = aetheris_demo_image_url( 'ai_dashboard' );
	}
	$player = aetheris_showreel_player_html( array( 'poster' => $poster ) );
	if ( '' === $player ) {
		return '';
	}
	ob_start();
	?>
	<div class="card card-video glass">
		<?php echo $player; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built in aetheris_showreel_player_html ?>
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
	return aetheris_apply_showreel_player_to_html( $content );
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
		if ( ! aetheris_social_row_is_enabled( $row ) || empty( $row['url'] ) ) {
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
				<input type="url" class="large-text" name="<?php echo esc_attr( $prefix ); ?>[showreel_url]" id="aetheris-globals-showreel-url" value="<?php echo esc_attr( $show_url ); ?>" placeholder="https://www.youtube.com/watch?v=… or direct .mp4 link" />
				<p class="description">Paste a <strong>watch</strong> or <strong>youtu.be</strong> link (not a channel URL), <strong>Vimeo</strong> video link, or a direct MP4. Media Library picks fill this field with an MP4 link.</p>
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