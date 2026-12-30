<?php
/**
 * Aetheris AI functions and definitions
 * Version: 3.9.0
 */

require_once get_template_directory() . '/inc/aetheris-home-layout.php';
require_once get_template_directory() . '/inc/aetheris-control-center-ui.php';
require_once get_template_directory() . '/inc/aetheris-branding.php';
require_once get_template_directory() . '/inc/aetheris-atmosphere.php';
require_once get_template_directory() . '/inc/aetheris-site-globals.php';
require_once get_template_directory() . '/inc/aetheris-social-layout.php';
require_once get_template_directory() . '/inc/aetheris-contact-layout.php';
require_once get_template_directory() . '/inc/aetheris-services-layout.php';
require_once get_template_directory() . '/inc/aetheris-software-layout.php';
require_once get_template_directory() . '/inc/aetheris-about-layout.php';
require_once get_template_directory() . '/inc/aetheris-pricing-layout.php';
require_once get_template_directory() . '/inc/aetheris-legal-layout.php';
require_once get_template_directory() . '/inc/aetheris-portfolio-layout.php';
require_once get_template_directory() . '/inc/aetheris-work-layout.php';

function aetheris_setup() {
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('menus');
    register_nav_menus( array(
        'aetheris-primary' => __( 'Aetheris Primary Menu', 'aetheris' ),
    ) );
    add_editor_style('style.css');

    register_block_pattern_category(
        'aetheris',
        array( 'label' => __( 'Aetheris AI', 'aetheris' ) )
    );

    register_block_pattern(
        'aetheris/full-layout',
        array(
            'title'       => __( 'Aetheris God-Tier Layout', 'aetheris' ),
            'categories'  => array( 'aetheris' ),
            'content'     => aetheris_get_home_page_block_content(),
        )
    );

    if ( function_exists( 'aetheris_software_sections_html' ) ) {
        register_block_pattern(
            'aetheris/software-page',
            array(
                'title'      => __( 'Custom Software Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_software_sections_html() . '<!-- /wp:html -->',
            )
        );
    }

    if ( function_exists( 'aetheris_about_sections_html' ) ) {
        register_block_pattern(
            'aetheris/about-page',
            array(
                'title'      => __( 'About Us Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_about_sections_html() . '<!-- /wp:html -->',
            )
        );
    }

    if ( function_exists( 'aetheris_pricing_sections_html' ) ) {
        register_block_pattern(
            'aetheris/pricing-page',
            array(
                'title'      => __( 'Pricing Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_pricing_sections_html() . '<!-- /wp:html -->',
            )
        );
    }

    if ( function_exists( 'aetheris_contact_sections_html' ) ) {
        register_block_pattern(
            'aetheris/contact-page',
            array(
                'title'      => __( 'Contact Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_contact_sections_html() . '<!-- /wp:html -->',
            )
        );
    }

    if ( function_exists( 'aetheris_work_sections_html' ) ) {
        register_block_pattern(
            'aetheris/work-page',
            array(
                'title'      => __( 'Client Work Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_work_sections_html() . '<!-- /wp:html -->',
            )
        );
    }

    if ( function_exists( 'aetheris_services_hub_sections_html' ) ) {
        register_block_pattern(
            'aetheris/services-hub',
            array(
                'title'      => __( 'Services Hub Page', 'aetheris' ),
                'categories' => array( 'aetheris' ),
                'content'    => '<!-- wp:html -->' . aetheris_services_hub_sections_html() . '<!-- /wp:html -->',
            )
        );
    }
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_menu_toggle_markup() {
	return '<button type="button" class="aetheris-nav-toggle" aria-expanded="false" aria-controls="aetheris-primary-navigation" aria-label="' . esc_attr__( 'Menu', 'aetheris' ) . '"><span class="aetheris-nav-toggle-icon" aria-hidden="true"></span></button>';
}

function aetheris_prepare_primary_nav_html( $html ) {
	if ( ! is_string( $html ) || strpos( $html, 'aetheris-nav' ) === false ) {
		return $html;
	}

	if ( strpos( $html, 'id="aetheris-primary-navigation"' ) === false && preg_match( '/<nav\b[^>]*\bclass="[^"]*\baetheris-nav\b/i', $html ) ) {
		$html = preg_replace(
			'/<nav\b/i',
			'<nav id="aetheris-primary-navigation"',
			$html,
			1
		);
	}

	return $html;
}

function aetheris_scripts() {
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&family=JetBrains+Mono&display=swap', array(), null);
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '4.0.6');
    wp_enqueue_style(
        'aetheris-mobile',
        get_template_directory_uri() . '/css/mobile.css',
        array( 'aetheris-style' ),
        '1.6.0'
    );

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '3.5.3', true);
    wp_enqueue_script(
        'aetheris-mobile-nav',
        get_template_directory_uri() . '/js/mobile-nav.js',
        array(),
        '1.3.1',
        true
    );
    
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce'   => wp_create_nonce('wp_rest'),
        'homeUrl' => esc_url_raw(home_url('/')),
    ));
}
add_action('wp_enqueue_scripts', 'aetheris_scripts');

/**
 * Match main content offset to real fixed header height (wordmark + tagline on mobile).
 */
function aetheris_header_clear_sync_script() {
	if ( is_admin() ) {
		return;
	}
	?>
	<script>
	(function () {
		"use strict";
		function syncHeaderClear() {
			var header = document.querySelector(".aetheris-header");
			if (!header) {
				return;
			}
			var mq = window.matchMedia("(max-width: 900px)");
			if (!mq.matches) {
				document.documentElement.style.removeProperty("--aetheris-header-clear");
				return;
			}
			var top = parseFloat(window.getComputedStyle(header).top) || 0;
			var gap = 6;
			var clear = Math.ceil(top + header.getBoundingClientRect().height + gap);
			document.documentElement.style.setProperty("--aetheris-header-clear", clear + "px");
		}
		function boot() {
			syncHeaderClear();
			window.setTimeout(syncHeaderClear, 150);
			window.setTimeout(syncHeaderClear, 500);
		}
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", boot);
		} else {
			boot();
		}
		window.addEventListener("resize", syncHeaderClear);
		window.addEventListener("load", syncHeaderClear);
		document.addEventListener("aetheris-nav-toggle", syncHeaderClear);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'aetheris_header_clear_sync_script', 20 );

/**
 * Reliable header menu (classic menu created by demo importer).
 */
function aetheris_get_primary_nav_html() {
	$args = array(
		'theme_location'  => 'aetheris-primary',
		'container'       => 'nav',
		'container_class' => 'aetheris-nav',
		'menu_class'      => 'aetheris-nav-list',
		'depth'           => 2,
		'echo'            => false,
		'fallback_cb'     => 'aetheris_menu_fallback',
	);

	$menu_id = (int) get_option( 'aetheris_primary_menu_id', 0 );
	if ( $menu_id ) {
		$args['menu'] = $menu_id;
		unset( $args['theme_location'] );
	}

	$html = wp_nav_menu( $args );
	if ( ! $html ) {
		$html = aetheris_menu_fallback();
	}

	return aetheris_prepare_primary_nav_html( $html );
}

function aetheris_header_bar_shortcode() {
	$brand = function_exists( 'aetheris_brand_shortcode' ) ? aetheris_brand_shortcode() : '';
	return '<div class="aetheris-header-bar">' . $brand . aetheris_menu_toggle_markup() . '</div>';
}

function aetheris_menu_toggle_shortcode() {
	return aetheris_menu_toggle_markup();
}

function aetheris_menu_nav_shortcode() {
	return '<div class="aetheris-header-nav">' . aetheris_get_primary_nav_html() . '</div>';
}

function aetheris_menu_shortcode() {
	return aetheris_menu_toggle_markup() . '<div class="aetheris-header-nav">' . aetheris_get_primary_nav_html() . '</div>';
}

function aetheris_menu_fallback() {
    $links = array(
        home_url( '/' )             => 'Home',
        home_url( '/services/' )    => 'Services',
        home_url( '/software/' )    => 'Software',
        home_url( '/work/' )        => 'Work',
        home_url( '/pricing/' )     => 'Pricing',
        home_url( '/contact/' )     => 'Contact',
    );
    $out = '<nav class="aetheris-nav" aria-label="Primary"><ul class="aetheris-nav-list">';
    foreach ( $links as $url => $label ) {
        $out .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
    }
    $out .= '</ul></nav>';
    return $out;
}
add_shortcode( 'aetheris_header_bar', 'aetheris_header_bar_shortcode' );
add_shortcode( 'aetheris_menu', 'aetheris_menu_shortcode' );
add_shortcode( 'aetheris_menu_toggle', 'aetheris_menu_toggle_shortcode' );
add_shortcode( 'aetheris_menu_nav', 'aetheris_menu_nav_shortcode' );

/**
 * Correct header markup on the live site when the saved template part is outdated
 * (Site Editor often has no “Reset” — only Edit / Duplicate).
 */
function aetheris_get_header_template_inner_html() {
	$bar = do_shortcode( '[aetheris_header_bar]' );
	$nav = do_shortcode( '[aetheris_menu_nav]' );
	return $bar . $nav;
}

/**
 * @param string $html Header element HTML or fragment.
 */
function aetheris_normalize_header_html( $html ) {
	if ( ! is_string( $html ) || '' === $html || strpos( $html, 'aetheris-header' ) === false ) {
		return $html;
	}
	if ( strpos( $html, 'aetheris-header-bar' ) !== false && strpos( $html, 'aetheris-header-nav' ) !== false ) {
		return aetheris_prepare_primary_nav_html( $html );
	}

	$inner = aetheris_get_header_template_inner_html();

	if ( preg_match( '/(<header[^>]*class="[^"]*aetheris-header[^"]*"[^>]*>)[\s\S]*(<\/header>)/i', $html, $m ) ) {
		return aetheris_prepare_primary_nav_html( $m[1] . $inner . $m[2] );
	}

	return aetheris_prepare_primary_nav_html( '<header class="wp-block-group aetheris-header glass">' . $inner . '</header>' );
}

/**
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 */
function aetheris_render_block_normalize_header( $block_content, $block ) {
	if ( ! is_array( $block ) ) {
		return $block_content;
	}

	$name = $block['blockName'] ?? '';
	if ( 'core/template-part' === $name && ( $block['attrs']['slug'] ?? '' ) === 'header' ) {
		return aetheris_normalize_header_html( $block_content );
	}

	if ( 'core/group' === $name && ( $block['attrs']['tagName'] ?? '' ) === 'header' ) {
		$class = $block['attrs']['className'] ?? '';
		if ( strpos( $class, 'aetheris-header' ) !== false ) {
			return aetheris_normalize_header_html( $block_content );
		}
	}

	return $block_content;
}
add_filter( 'render_block', 'aetheris_render_block_normalize_header', 9, 2 );

/**
 * Site footer — copyright + legal links.
 */
function aetheris_footer_shortcode() {
    $year    = gmdate( 'Y' );
    $name    = get_bloginfo( 'name' );
    $privacy = home_url( '/privacy-policy/' );
    $copy    = home_url( '/copyright/' );
    $contact = home_url( '/contact/' );

    return '<div class="aetheris-footer-inner glass">'
        . '<p class="aetheris-copyright">© ' . esc_html( $year ) . ' '
        . esc_html( $name ) . '. All rights reserved.</p>'
        . '<nav class="aetheris-footer-nav" aria-label="Legal">'
        . '<a href="' . esc_url( $privacy ) . '">Privacy policy</a>'
        . '<span class="footer-sep" aria-hidden="true">·</span>'
        . '<a href="' . esc_url( $copy ) . '">Copyright</a>'
        . '<span class="footer-sep" aria-hidden="true">·</span>'
        . '<a href="' . esc_url( $contact ) . '">Contact</a>'
        . '</nav></div>';
}
add_shortcode( 'aetheris_footer', 'aetheris_footer_shortcode' );
