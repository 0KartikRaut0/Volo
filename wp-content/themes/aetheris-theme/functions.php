<?php
/**
 * Aetheris AI functions and definitions
 * Version: 3.1.0
 */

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
            <input type="text" placeholder="I am Aetheris. How can I assist your neural interface today?" id="aetheris-ai-input">
            <span class="mic-btn" id="aetheris-mic-btn" title="Voice Command">🎤</span>
        </div>
    </div>
    <div class="wp-block-columns bento-grid">
        <div class="wp-block-column" style="flex-basis:66.66%"><div class="wp-block-group card wide glass"><h3>Intelligence Solutions</h3><p>Harnessing the future of cognition with multi-agent neural networks. A new paradigm of digital existence.</p></div></div>
        <div class="wp-block-column" style="flex-basis:33.33%"><div class="wp-block-group card tall glass"><h3>Network Status</h3><p class="stat-glow">OPTIMAL</p><p>Latency: 1.2ms<br>Uptime: 99.99%</p></div></div>
    </div>
    <div class="wp-block-columns bento-grid-row-2">
        <div class="wp-block-column"><div class="wp-block-group card glass"><h3>Active Models</h3><p class="stat-glow-small">147+</p></div></div>
        <div class="wp-block-column"><div class="wp-block-group card glass"><h3>Next-Gen AI</h3><p>Deploying recursive learning loops for autonomous scaling.</p></div></div>
    </div>
</main><!-- /wp:group -->',
        )
    );
    register_block_pattern(
        'aetheris/services',
        array(
            'title'       => __( 'Aetheris Web Services', 'aetheris' ),
            'categories'  => array( 'aetheris' ),
            'content'     => '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"},"className":"aetheris-main"} --><main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div><h1 class="has-text-align-center" style="font-size:4rem">Web Services</h1><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="C:/Users/me7v9cs59/.grok/agent-host-daemon/projects/C-Users-me7v9cs59-Desktop-Volo/assets/b39ea392-19be-4907-b066-dc20141aa9c7.png" alt="AI Dashboard" style="border-radius:30px; box-shadow:0 0 50px rgba(0,210,255,0.2)"/></figure><!-- /wp:image --><div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div><div class="wp-block-columns bento-grid"><div class="wp-block-column"><div class="wp-block-group card glass"><h3>Agentic UI/UX</h3><p>Interfaces that learn and adapt to user intent in real-time. Pure glassmorphism aesthetic.</p></div></div><div class="wp-block-column"><div class="wp-block-group card glass"><h3>Vivid Performance</h3><p>Ultra-fast loading times with optimized Three.js and GSAP engines.</p></div></div></div></main><!-- /wp:group -->',
        )
    );

    register_block_pattern(
        'aetheris/software',
        array(
            'title'       => __( 'Aetheris Software Solutions', 'aetheris' ),
            'categories'  => array( 'aetheris' ),
            'content'     => '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"},"className":"aetheris-main"} --><main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div><h1 class="has-text-align-center" style="font-size:4rem">Software Solutions</h1><p class="has-text-align-center" style="font-size:1.2rem">Empowering the next generation of digital infrastructure through autonomous neural agents.</p><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="C:/Users/me7v9cs59/.grok/agent-host-daemon/projects/C-Users-me7v9cs59-Desktop-Volo/assets/9b9b5300-2a47-416f-8d01-28ede6114985.png" alt="Neural Processor" style="border-radius:30px; box-shadow:0 0 50px rgba(157,80,187,0.2)"/></figure><!-- /wp:image --><div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div><div class="wp-block-columns bento-grid"><div class="wp-block-column"><div class="wp-block-group card glass"><h3>Multi-Agent Systems</h3><p>Distributed intelligence that coordinates complex workflows across global networks.</p></div></div><div class="wp-block-column"><div class="wp-block-group card glass"><h3>Neural APIs</h3><p>Low-latency gateways to advanced LLM processing for enterprise-scale integration.</p></div></div></div></main><!-- /wp:group -->',
        )
    );
}
add_action('after_setup_theme', 'aetheris_setup');

function aetheris_scripts() {
    wp_enqueue_style('aetheris-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&family=JetBrains+Mono&display=swap', array(), null);
    wp_enqueue_style('aetheris-style', get_stylesheet_uri(), array(), '3.1.0');

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrollTo', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js', array('gsap'), null, true);
    
    wp_enqueue_script('aetheris-ai-core', get_template_directory_uri() . '/js/ai-core.js', array('gsap', 'gsap-scrollTo'), '3.1.0', true);
    
    wp_localize_script('aetheris-ai-core', 'aetherisVars', array(
        'restUrl' => esc_url_raw(rest_url('aetheris/v1')),
        'nonce' => wp_create_nonce('wp_rest')
    ));
}
add_action('wp_enqueue_scripts', 'aetheris_scripts');
