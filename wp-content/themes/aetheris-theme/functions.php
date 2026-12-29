<?php
/**
 * Aetheris AI functions and definitions
 * Version: 3.3.0
 */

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
            'content'     => '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"},"className":"aetheris-main"} -->
<main class="wp-block-group aetheris-main">
    <div class="aetheris-nebula"></div>
    <div class="thought-log" id="aetheris-thought-log"></div>
    <div class="ai-command-bar-container">
        <div class="ai-command-bar glass">
            <span class="icon">✧</span>
            <input type="text" placeholder="Ask about software, websites, pricing, or our work…" id="aetheris-ai-input">
            <span class="mic-btn" id="aetheris-mic-btn" title="Voice Command">🎤</span>
        </div>
    </div>
    <p class="has-text-align-center home-lead">Custom software, AI-powered websites, and long-term support for product teams.</p>
    <!-- wp:html -->
    <div class="home-mosaic">
        <div class="card card-accent card-software card-span-8"><h3>Custom software</h3><p>SaaS platforms, client portals, and APIs — discovery, UX, engineering, and DevOps.</p><p class="card-cta"><a href="/software/">Software capabilities →</a></p></div>
        <div class="card card-stat card-delivery card-span-4"><p class="stat-label">Shipped</p><p class="stat-glow-small">120+</p><p>Products &amp; sites delivered</p></div>
        <div class="card card-gradient card-web-services card-span-5"><h3>Websites &amp; AI UX</h3><p>WordPress, agentic interfaces, automation, and conversion-focused launches.</p><p class="card-cta"><a href="/services/">Web services →</a></p></div>
        <div class="card card-outline card-portfolio card-span-4"><h3>Client work</h3><p>Fintech, retail, health &amp; B2B SaaS case studies.</p><p class="card-cta"><a href="/work/">See portfolio →</a></p></div>
        <div class="card card-minimal card-span-3"><h3>Pricing</h3><p>From $4k websites · $12k MVPs</p><p class="card-cta"><a href="/pricing/">Plans →</a></p></div>
        <div class="card card-strip card-span-12"><span>Fintech · Health · Retail · B2B SaaS</span><strong>One partner for software, websites &amp; AI</strong></div>
    </div>
    <!-- /wp:html -->
</main><!-- /wp:group -->',
        )
    );
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_scripts() {
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&family=JetBrains+Mono&display=swap', array(), null);
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '3.3.1');

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '3.3.0', true);
    
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce' => wp_create_nonce('wp_rest')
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
