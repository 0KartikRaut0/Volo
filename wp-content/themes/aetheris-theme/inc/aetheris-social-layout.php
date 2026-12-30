<?php
/**
 * Social presence — icons and demo feed widgets for home & contact.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Demo social profile URLs (override via filter in production).
 *
 * @return array<int, array{ id: string, label: string, url: string, handle: string, stat?: string }>
 */
function aetheris_social_profiles() {
	$profiles = function_exists( 'aetheris_social_profiles_from_globals' )
		? aetheris_social_profiles_from_globals()
		: array();

	return apply_filters( 'aetheris_social_profiles', $profiles );
}

/**
 * @param array<int, array<string, string>> $profiles Profile list.
 * @param string                            $id       Network id.
 * @return array<string, string>|null
 */
function aetheris_social_profile_by_id( $profiles, $id ) {
	foreach ( $profiles as $profile ) {
		if ( isset( $profile['id'] ) && $id === $profile['id'] ) {
			return $profile;
		}
	}
	return null;
}

/**
 * @param string $id Network id.
 * @return string SVG markup.
 */
function aetheris_social_icon_svg( $id ) {
	$icons = array(
		'linkedin'  => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
		'x'         => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
		'github'    => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
	);

	return isset( $icons[ $id ] ) ? $icons[ $id ] : '';
}

/**
 * Icon button row.
 *
 * @param string $list_class Extra class on ul.
 * @return string
 */
function aetheris_social_icon_row_html( $list_class = '' ) {
	$profiles = aetheris_social_profiles();
	if ( empty( $profiles ) ) {
		return '';
	}

	$list_class = trim( 'aetheris-social-icons ' . $list_class );
	$out        = '<ul class="' . esc_attr( $list_class ) . '" role="list">';

	foreach ( $profiles as $profile ) {
		$icon = aetheris_social_icon_svg( $profile['id'] );
		if ( ! $icon ) {
			continue;
		}
		$out .= '<li>';
		$net_class = 'aetheris-social-icon-btn--' . sanitize_html_class( $profile['id'] );
		$out      .= '<a class="aetheris-social-icon-btn glass ' . esc_attr( $net_class ) . '" href="' . esc_url( $profile['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $profile['label'] ) . ' (' . esc_attr( $profile['handle'] ) . ')">';
		$out .= $icon;
		$out .= '</a></li>';
	}

	$out .= '</ul>';
	return $out;
}

/**
 * Full social block for home or contact.
 *
 * @param string $context home|contact|compact
 * @return string
 */
function aetheris_social_presence_html( $context = 'home' ) {
	$profiles = aetheris_social_profiles();
	if ( empty( $profiles ) ) {
		return '';
	}

	$icons = aetheris_social_icon_row_html();

	if ( 'compact' === $context ) {
		return '<div class="aetheris-social aetheris-social--compact">' . $icons . '</div>';
	}

	if ( 'contact' === $context ) {
		ob_start();
		?>
		<div class="aetheris-social aetheris-social--contact card card-minimal">
			<h3 class="aetheris-social-title">Follow the studio</h3>
			<p class="aetheris-social-lead">Ship logs, hiring, and release notes — same channels our clients use for async updates.</p>
			<?php echo $icons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<ul class="aetheris-social-handles" role="list">
				<?php foreach ( array_slice( $profiles, 0, 3 ) as $p ) : ?>
					<li>
						<a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<span class="social-handle-net"><?php echo esc_html( $p['label'] ); ?></span>
							<span class="social-handle-id"><?php echo esc_html( $p['handle'] ); ?></span>
							<?php if ( ! empty( $p['stat'] ) ) : ?>
								<span class="social-handle-stat"><?php echo esc_html( $p['stat'] ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
		return ob_get_clean();
	}

	$linkedin  = aetheris_social_profile_by_id( $profiles, 'linkedin' );
	$github    = aetheris_social_profile_by_id( $profiles, 'github' );
	$youtube   = aetheris_social_profile_by_id( $profiles, 'youtube' );
	$count     = count( $profiles );

	ob_start();
	?>
	<section class="home-section aetheris-social-section" id="home-social">
		<h2 class="home-section-title">Social presence</h2>
		<p class="home-section-lead">Follow for delivery notes, open-source drops, and behind-the-scenes from the studio.</p>
		<div class="home-mosaic aetheris-social-mosaic">
			<div class="card card-gradient card-span-5 aetheris-social-intro">
				<h3>Stay in the loop</h3>
				<p>We post sprint recaps, WordPress performance tips, and AI integration patterns — no spam, no vanity metrics chase.</p>
				<?php echo $icons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php if ( $linkedin ) : ?>
			<div class="card card-minimal card-span-4 aetheris-social-widget">
				<p class="social-widget-kicker">LinkedIn</p>
				<p class="social-widget-quote">&ldquo;How we turned an agentic command bar into a production WordPress theme in 6 weeks.&rdquo;</p>
				<p class="social-widget-meta"><strong>2.4k</strong> reactions · <span>Demo post</span></p>
				<p class="card-cta">
					<a href="<?php echo esc_url( $linkedin['url'] ); ?>" target="_blank" rel="noopener noreferrer">Read on LinkedIn →</a>
				</p>
			</div>
			<?php endif; ?>
			<?php if ( $github ) : ?>
			<div class="card card-outline card-span-3 aetheris-social-widget">
				<p class="social-widget-kicker">GitHub</p>
				<p><strong><?php echo esc_html( $github['handle'] ); ?></strong> — WP REST helpers, block patterns, and importer tooling.</p>
				<p class="social-widget-meta">Pinned: <em>aetheris-core</em></p>
				<p class="card-cta">
					<a href="<?php echo esc_url( $github['url'] ); ?>" target="_blank" rel="noopener noreferrer">View org →</a>
				</p>
			</div>
			<?php endif; ?>
			<div class="card card-stat card-span-4 aetheris-social-stat">
				<p class="stat-label">Community</p>
				<p class="stat-glow-small"><?php echo (int) $count; ?></p>
				<p>Channels · edit URLs in <strong>Aetheris Control → Site content &amp; links</strong></p>
			</div>
			<?php if ( $youtube ) : ?>
			<div class="card card-outline card-span-8 aetheris-social-widget aetheris-social-widget--video">
				<p class="social-widget-kicker">YouTube</p>
				<p class="social-widget-quote">&ldquo;Ship log: mosaic home layouts&rdquo;</p>
				<p class="social-widget-meta">Watch the showreel above, then subscribe for more.</p>
				<p class="card-cta card-cta--stack">
					<a href="#home-showreel">Watch showreel ↑</a>
					<a href="<?php echo esc_url( $youtube['url'] ); ?>" target="_blank" rel="noopener noreferrer">Subscribe on YouTube →</a>
				</p>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Replace baked-in social HTML in page content with live Control Center settings.
 *
 * @param string $content Post content.
 */
function aetheris_filter_social_in_content( $content ) {
	if ( strpos( $content, 'aetheris-social' ) === false || ! function_exists( 'aetheris_social_presence_html' ) ) {
		return $content;
	}

	if ( preg_match( '/<section[^>]*\bid=["\']home-social["\'][^>]*>.*?<\/section>/is', $content ) ) {
		$fresh = aetheris_social_presence_html( 'home' );
		$content = preg_replace(
			'/<section[^>]*\bid=["\']home-social["\'][^>]*>.*?<\/section>/is',
			$fresh,
			$content,
			1
		);
	}

	if ( strpos( $content, 'aetheris-social--contact' ) !== false ) {
		$fresh   = aetheris_social_presence_html( 'contact' );
		$content = preg_replace(
			'/<div class="aetheris-social aetheris-social--contact[^>]*>[\s\S]*?<\/ul>\s*<\/div>/',
			$fresh,
			$content,
			1
		);
	}

	return $content;
}

/**
 * @param string $content HTML fragment.
 */
function aetheris_apply_social_to_html( $content ) {
	return aetheris_filter_social_in_content( $content );
}

/**
 * @param string $block_content Block HTML.
 * @param array  $block         Block.
 */
function aetheris_render_block_social( $block_content, $block ) {
	if ( ! is_array( $block ) || ( $block['blockName'] ?? '' ) !== 'core/html' ) {
		return $block_content;
	}
	if ( strpos( $block_content, 'aetheris-social' ) === false ) {
		return $block_content;
	}
	return aetheris_apply_social_to_html( $block_content );
}

add_filter( 'the_content', 'aetheris_filter_social_in_content', 26 );
add_filter( 'render_block', 'aetheris_render_block_social', 13, 2 );