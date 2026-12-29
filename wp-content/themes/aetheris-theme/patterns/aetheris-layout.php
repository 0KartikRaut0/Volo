<?php
/**
 * Title: Aetheris AI Layout
 * Slug: aetheris/layout
 * Categories: aetheris, featured
 * Description: The full bento-grid AI oriented layout for Aetheris.
 */
?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"},"className":"aetheris-main"} -->
<main class="wp-block-group aetheris-main">
    
    <!-- wp:group {"className":"aetheris-nebula"} -->
    <div class="wp-block-group aetheris-nebula"></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"ai-command-bar-container"} -->
    <div class="wp-block-group ai-command-bar-container">
        <!-- wp:html -->
        <div class="ai-command-bar glass">
            <span class="icon">✧</span>
            <input type="text" placeholder="ENTER_AI_QUERY..." id="aetheris-ai-input">
        </div>
        <!-- /wp:html -->
    </div>
    <!-- /wp:group -->

    <!-- wp:columns {"className":"bento-grid"} -->
    <div class="wp-block-columns bento-grid">
        <!-- wp:column {"width":"66.66%"} -->
        <div class="wp-block-column" style="flex-basis:66.66%">
            <!-- wp:group {"className":"card wide glass"} -->
            <div class="wp-block-group card wide glass">
                <!-- wp:heading {"level":3} -->
                <h3>Intelligence Solutions</h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p>Harnessing the future of cognition with multi-agent neural networks. A new paradigm of digital existence.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"33.33%"} -->
        <div class="wp-block-column" style="flex-basis:33.33%">
            <!-- wp:group {"className":"card tall glass"} -->
            <div class="wp-block-group card tall glass">
                <!-- wp:heading {"level":3} -->
                <h3>Network Status</h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"className":"stat-glow"} -->
                <p class="stat-glow">OPTIMAL</p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph -->
                <p>Latency: 1.2ms<br>Uptime: 99.99%</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"bento-grid-row-2"} -->
    <div class="wp-block-columns bento-grid-row-2">
        <!-- wp:column -->
        <div class="wp-block-column">
             <!-- wp:group {"className":"card glass"} -->
             <div class="wp-block-group card glass">
                 <!-- wp:heading {"level":3} -->
                 <h3>Active Models</h3>
                 <!-- /wp:heading -->
                 <!-- wp:paragraph {"className":"stat-glow-small"} -->
                 <p class="stat-glow-small">147+</p>
                 <!-- /wp:paragraph -->
             </div>
             <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
             <!-- wp:group {"className":"card glass"} -->
             <div class="wp-block-group card glass">
                 <!-- wp:heading {"level":3} -->
                 <h3>Next-Gen AI</h3>
                 <!-- /wp:heading -->
                 <!-- wp:paragraph -->
                 <p>Deploying recursive learning loops for autonomous scaling.</p>
                 <!-- /wp:paragraph -->
             </div>
             <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</main>
<!-- /wp:group -->
