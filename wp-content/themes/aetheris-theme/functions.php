<?php
/**
 * Aetheris AI functions and definitions
 * Version: 3.5.2
 */

require_once get_template_directory() . '/inc/aetheris-home-layout.php';
require_once get_template_directory() . '/inc/aetheris-contact-layout.php';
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
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_scripts() {
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&family=JetBrains+Mono&display=swap', array(), null);
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '3.5.2');

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '3.5.1', true);
    
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce'   => wp_create_nonce('wp_rest'),
        'homeUrl' => esc_url_raw(home_url('/')),
    ));
}
add_action('wp_enqueue_scripts', 'aetheris_scripts');

/**
 * Reliable header menu (classic menu created by demo importer).
 */
function aetheris_menu_shortcode() {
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
    if ( $html ) {
        return $html;
    }
    return aetheris_menu_fallback();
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
add_shortcode( 'aetheris_menu', 'aetheris_menu_shortcode' );
