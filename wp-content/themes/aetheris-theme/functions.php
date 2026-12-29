<?php
/**
 * Aetheris AI functions and definitions
 */

function aetheris_setup() {
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('style.css');

    // Register Pattern Category
    register_block_pattern_category(
        'aetheris',
        array( 'label' => __( 'Aetheris AI', 'aetheris' ) )
    );
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&display=swap', array(), null);
    
    // Enqueue Theme Styles
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '1.1.0');

    // Enqueue GSAP & Plugins (ScrollTo is needed for agentic navigation)
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    // Custom AI interactions script
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '1.1.0', true);
    
    // Localize for REST API
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce' => wp_create_nonce('wp_rest')
    ));
}
add_action('wp_enqueue_scripts', 'aetheris_scripts');
