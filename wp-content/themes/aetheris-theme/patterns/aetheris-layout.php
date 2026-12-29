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
    
    <div class="aetheris-nebula"></div>

    <div class="thought-log" id="aetheris-thought-log">
        <!-- Log items injected by JS -->
    </div>

    <div class="ai-command-bar-container">
        <div class="ai-command-bar glass">
            <span class="icon">✧</span>
            <input type="text" placeholder="I am Aetheris. How can I assist your neural interface today?" id="aetheris-ai-input">
            <span class="mic-btn" id="aetheris-mic-btn" title="Voice Command">🎤</span>
        </div>
    </div>

    <div class="wp-block-columns bento-grid">
        <div class="wp-block-column" style="flex-basis:66.66%">
            <div class="wp-block-group card wide glass">
                <h3>Intelligence Solutions</h3>
                <p>Harnessing the future of cognition with multi-agent neural networks. A new paradigm of digital existence.</p>
            </div>
        </div>
        <div class="wp-block-column" style="flex-basis:33.33%">
            <div class="wp-block-group card tall glass">
                <h3>Network Status</h3>
                <p class="stat-glow">OPTIMAL</p>
                <p>Latency: 1.2ms<br>Uptime: 99.99%</p>
            </div>
        </div>
    </div>

    <div class="wp-block-columns bento-grid-row-2">
        <div class="wp-block-column">
             <div class="wp-block-group card glass">
                 <h3>Active Models</h3>
                 <p class="stat-glow-small">147+</p>
             </div>
        </div>
        <div class="wp-block-column">
             <div class="wp-block-group card glass">
                 <h3>Next-Gen AI</h3>
                 <p>Deploying recursive learning loops for autonomous scaling.</p>
             </div>
        </div>
    </div>
</main>
<!-- /wp:group -->
