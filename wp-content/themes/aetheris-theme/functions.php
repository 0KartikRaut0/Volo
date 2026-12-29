<?php
/**
 * Aetheris AI functions and definitions
 * Version: 3.2.0
 */

/**
 * Attach demo primary navigation to header block (keeps menu bar aligned).
 */
function aetheris_bind_primary_navigation( $parsed ) {
    if ( ( $parsed['blockName'] ?? '' ) !== 'core/navigation' ) {
        return $parsed;
    }
    $class = $parsed['attrs']['className'] ?? '';
    if ( strpos( $class, 'aetheris-primary-nav' ) === false ) {
        return $parsed;
    }
    $ref = (int) get_option( 'aetheris_primary_nav_ref', 0 );
    if ( $ref && empty( $parsed['attrs']['ref'] ) ) {
        $parsed['attrs']['ref'] = $ref;
    }
    return $parsed;
}
add_filter( 'render_block_data', 'aetheris_bind_primary_navigation', 10, 1 );

function aetheris_setup() {
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');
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
    <div class="wp-block-columns bento-grid">
        <div class="wp-block-column" style="flex-basis:66.66%"><div class="wp-block-group card wide glass card-software"><h3>Custom Software</h3><p>We design and ship SaaS platforms, internal tools, and APIs — from discovery to production DevOps.</p><p><a href="/software/">Explore software services →</a></p></div></div>
        <div class="wp-block-column" style="flex-basis:33.33%"><div class="wp-block-group card tall glass card-web-services"><h3>Websites &amp; AI UX</h3><p class="stat-glow-small">Full-stack</p><p>WordPress engineering, agentic interfaces, automation, and conversion-focused launches.</p><p><a href="/services/">View web services →</a></p></div></div>
    </div>
    <div class="wp-block-columns bento-grid-row-2">
        <div class="wp-block-column"><div class="wp-block-group card glass card-delivery"><h3>Delivery track record</h3><p class="stat-glow-small">120+</p><p>Products and marketing sites shipped for startups and enterprises.</p></div></div>
        <div class="wp-block-column"><div class="wp-block-group card glass card-portfolio"><h3>Selected work</h3><p>Banking AI, retail automation, health analytics, and SaaS onboarding — see case studies.</p><p><a href="/work/">Open portfolio →</a></p></div></div>
    </div>
</main><!-- /wp:group -->',
        )
    );
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_scripts() {
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&family=JetBrains+Mono&display=swap', array(), null);
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '3.2.0');

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '3.1.0', true);
    
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce' => wp_create_nonce('wp_rest')
    ));
}
add_action('wp_enqueue_scripts', 'aetheris_scripts');
