<?php
/**
 * Home page sections — used by block pattern and demo importer.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * @return array<string, string>
 */
function aetheris_demo_image_defaults() {
    return array(
        'ai_dashboard'     => 'https://picsum.photos/seed/aetheris-dash/1200/700',
        'neural_processor' => 'https://picsum.photos/seed/aetheris-neural/1200/700',
        'portfolio_1'      => 'https://picsum.photos/seed/aetheris-p1/900/650',
        'portfolio_2'      => 'https://picsum.photos/seed/aetheris-p2/900/650',
        'portfolio_3'      => 'https://picsum.photos/seed/aetheris-p3/900/650',
        'portfolio_4'      => 'https://picsum.photos/seed/aetheris-p4/900/650',
        'about_team'       => 'https://picsum.photos/seed/aetheris-team/900/650',
        'blog_1'           => 'https://picsum.photos/seed/aetheris-blog1/900/500',
    );
}

function aetheris_demo_image_url( $key ) {
    $urls = get_option( 'aetheris_demo_image_urls', array() );
    if ( ! empty( $urls[ $key ] ) ) {
        return $urls[ $key ];
    }
    $defaults = aetheris_demo_image_defaults();
    return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

function aetheris_home_demo_video_url() {
    if ( function_exists( 'aetheris_showreel_video_url' ) ) {
        return aetheris_showreel_video_url();
    }
    $url = get_option( 'aetheris_demo_video_url', '' );
    if ( $url ) {
        return $url;
    }
    return 'https://assets.mixkit.co/videos/preview/mixkit-abstract-technology-network-background-27447-large.mp4';
}

function aetheris_home_sections_html() {
    $dash   = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
    $neural = esc_url( aetheris_demo_image_url( 'neural_processor' ) );
    $p1     = esc_url( aetheris_demo_image_url( 'portfolio_1' ) );
    $p2     = esc_url( aetheris_demo_image_url( 'portfolio_2' ) );
    $p3     = esc_url( aetheris_demo_image_url( 'portfolio_3' ) );
    $p4     = esc_url( aetheris_demo_image_url( 'portfolio_4' ) );
    $team   = esc_url( aetheris_demo_image_url( 'about_team' ) );
    $video  = esc_url( aetheris_home_demo_video_url() );

    ob_start();
    ?>
    <div class="home-prompt-row" aria-label="Try the assistant">
        <span class="home-prompt-label">Try asking</span>
        <button type="button" class="home-chip" data-query="Show me your software work">Software</button>
        <button type="button" class="home-chip" data-query="I need a new website">Websites</button>
        <button type="button" class="home-chip" data-query="What does pricing look like?">Pricing</button>
        <button type="button" class="home-chip" data-query="Show client projects">Portfolio</button>
        <button type="button" class="home-chip" data-query="Book a discovery call">Book a call</button>
    </div>

    <div class="home-trust-marquee glass" aria-hidden="true">
        <div class="home-marquee-track">
            <span>Series A SaaS</span><span>Fortune 500 IT</span><span>Digital agencies</span><span>Healthcare networks</span><span>Retail brands</span><span>Fintech scale-ups</span>
            <span>Series A SaaS</span><span>Fortune 500 IT</span><span>Digital agencies</span><span>Healthcare networks</span><span>Retail brands</span><span>Fintech scale-ups</span>
        </div>
    </div>

    <div class="home-mosaic">
        <div class="card card-accent card-software card-span-8"><h3>Custom software</h3><p>SaaS platforms, client portals, and APIs — discovery, UX, engineering, and DevOps.</p><p class="card-cta"><a href="<?php echo esc_url( home_url( '/software/' ) ); ?>">Software capabilities →</a></p></div>
        <div class="card card-stat card-delivery card-span-4"><p class="stat-label">Shipped</p><p class="stat-glow-small">120+</p><p>Products &amp; sites delivered</p></div>
        <div class="card card-gradient card-web-services card-span-5"><h3>Websites &amp; AI UX</h3><p>WordPress, agentic interfaces, automation, and conversion-focused launches.</p><p class="card-cta"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Web services →</a></p></div>
        <div class="card card-outline card-portfolio card-span-4"><h3>Client work</h3><p>Fintech, retail, health &amp; B2B SaaS case studies.</p><p class="card-cta"><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>">See portfolio →</a></p></div>
        <div class="card card-minimal card-span-3"><h3>Pricing</h3><p>From $4k websites · $12k MVPs</p><p class="card-cta"><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Plans →</a></p></div>
        <div class="card card-strip card-span-12"><span>Fintech · Health · Retail · B2B SaaS</span><strong>One partner for software, websites &amp; AI</strong></div>
    </div>

    <div class="home-mosaic home-metrics-band">
        <div class="card card-stat metric-tile card-span-3"><p class="stat-label">Uptime targets</p><p class="stat-glow-small">99.9%</p></div>
        <div class="card card-minimal metric-tile card-span-3"><p class="stat-label">First proposal</p><p><strong>48h</strong> after discovery</p></div>
        <div class="card card-outline metric-tile card-span-3"><p class="stat-label">Retainer clients</p><p><strong>60%</strong> renew yearly</p></div>
        <div class="card card-gradient metric-tile card-span-3"><p class="stat-label">Avg. sprint</p><p><strong>2 wks</strong> demo cadence</p></div>
    </div>

    <section class="home-section home-spotlight" id="home-spotlight">
        <h2 class="home-section-title">Featured delivery</h2>
        <p class="home-section-lead">Deep work sample — same assets as Work &amp; Portfolio archives.</p>
        <div class="home-mosaic">
            <a class="card card-featured card-accent card-span-8" href="<?php echo esc_url( home_url( '/work/' ) ); ?>">
                <img src="<?php echo $p4; ?>" alt="SaaS onboarding platform" loading="lazy">
                <div class="featured-copy">
                    <span class="media-kicker">B2B SaaS</span>
                    <strong>SaaS Onboarding Hub</strong>
                    <p>Auth, billing, in-app guides, and AI helpdesk — shipped in 14 weeks.</p>
                    <span class="featured-link">Case study →</span>
                </div>
            </a>
            <div class="card card-glow card-span-4 card-spotlight-stats">
                <p class="stat-label">Outcome</p>
                <ul class="spotlight-metrics">
                    <li><span>Activation</span><strong>+38%</strong></li>
                    <li><span>Time-to-value</span><strong>−21%</strong></li>
                    <li><span>Support load</span><strong>−30%</strong></li>
                </ul>
                <p class="card-cta"><a href="<?php echo esc_url( home_url( '/software/' ) ); ?>">How we build →</a></p>
            </div>
        </div>
    </section>

    <section class="home-section home-video-block" id="home-showreel">
        <h2 class="home-section-title">Product &amp; platform in motion</h2>
        <p class="home-section-lead">A reel from our software and web delivery — swap in your own showreel anytime.</p>
        <div class="home-mosaic">
            <div class="card card-video glass card-span-7">
                <?php
                if ( function_exists( 'aetheris_showreel_player_html' ) ) {
                    echo aetheris_showreel_player_html( array( 'poster' => aetheris_demo_image_url( 'ai_dashboard' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                } else {
                    ?>
                    <video class="home-demo-video" controls playsinline preload="metadata" poster="<?php echo esc_url( $dash ); ?>">
                        <source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
                    </video>
                    <?php
                }
                ?>
                <p class="video-caption">Demo loop — same clip used on the Software page.</p>
            </div>
            <div class="card card-gradient card-span-5 card-stack">
                <h3>What you&rsquo;ll see</h3>
                <ul class="home-checklist">
                    <li>Agentic command surfaces like this site</li>
                    <li>Dashboard &amp; API integrations</li>
                    <li>Launch-ready WordPress experiences</li>
                </ul>
                <p class="card-cta"><a href="<?php echo esc_url( home_url( '/software/' ) ); ?>">Explore software →</a></p>
                <figure class="home-inline-shot">
                    <img src="<?php echo $neural; ?>" alt="Platform architecture visualization" loading="lazy" width="600" height="360">
                </figure>
            </div>
        </div>
    </section>

    <section class="home-section home-gallery-block" id="home-gallery">
        <h2 class="home-section-title">Snapshots from client work</h2>
        <p class="home-section-lead">Images pulled from the same demo assets on Work, Services, and About.</p>
        <div class="home-mosaic">
            <a class="card card-media card-accent card-span-4" href="<?php echo esc_url( home_url( '/work/' ) ); ?>">
                <img src="<?php echo $p1; ?>" alt="Nexus Banking AI preview" loading="lazy">
                <span class="media-overlay"><span class="media-kicker">Fintech</span><strong>Nexus Banking AI</strong></span>
            </a>
            <a class="card card-media card-gradient card-span-4" href="<?php echo esc_url( home_url( '/services/web-development/' ) ); ?>">
                <img src="<?php echo $p2; ?>" alt="Retail web experience" loading="lazy">
                <span class="media-overlay"><span class="media-kicker">Retail</span><strong>Retail Agent Hub</strong></span>
            </a>
            <a class="card card-media card-outline card-span-4" href="<?php echo esc_url( home_url( '/work/' ) ); ?>">
                <img src="<?php echo $p3; ?>" alt="Health analytics project" loading="lazy">
                <span class="media-overlay"><span class="media-kicker">Health</span><strong>Health Analytics</strong></span>
            </a>
        </div>
    </section>

    <section class="home-section home-services-visual" id="home-services-visual">
        <div class="home-mosaic">
            <figure class="card card-image-hero card-span-6">
                <img src="<?php echo $dash; ?>" alt="Services dashboard from demo import" loading="lazy">
                <figcaption>Services hub — AI dashboard mock</figcaption>
            </figure>
            <div class="card card-minimal card-span-6 card-services-copy">
                <h3>Services at a glance</h3>
                <p>Web development, AI automation, and cloud APIs — the same sections you&rsquo;ll find under Services in the menu.</p>
                <div class="home-mini-links">
                    <a class="home-mini-link" href="<?php echo esc_url( home_url( '/services/web-development/' ) ); ?>">Web development</a>
                    <a class="home-mini-link" href="<?php echo esc_url( home_url( '/services/ai-automation/' ) ); ?>">AI automation</a>
                    <a class="home-mini-link" href="<?php echo esc_url( home_url( '/services/cloud-apis/' ) ); ?>">Cloud &amp; APIs</a>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-process-block" id="home-process">
        <h2 class="home-section-title">How we work with you</h2>
        <p class="home-section-lead">Tap a step — we&rsquo;ll highlight the path (no forms required).</p>
        <div class="home-process" role="tablist" aria-label="Delivery process">
            <button type="button" class="process-step card card-accent is-active" data-step="0" role="tab" aria-selected="true"><span class="step-num">01</span><strong>Discover</strong><span>Goals, users, stack, timeline</span></button>
            <button type="button" class="process-step card card-gradient" data-step="1" role="tab" aria-selected="false"><span class="step-num">02</span><strong>Design</strong><span>UX, content, AI touchpoints</span></button>
            <button type="button" class="process-step card card-outline" data-step="2" role="tab" aria-selected="false"><span class="step-num">03</span><strong>Build</strong><span>Sprints, demos, QA</span></button>
            <button type="button" class="process-step card card-minimal" data-step="3" role="tab" aria-selected="false"><span class="step-num">04</span><strong>Launch</strong><span>Deploy, train, support</span></button>
        </div>
        <p class="process-readout card card-strip card-span-12" id="home-process-readout">Weekly check-ins, transparent budget, one team from prototype to production.</p>
    </section>

    <section class="home-section home-stack-section" id="home-stack">
        <h2 class="home-section-title">Stack we ship on</h2>
        <p class="home-section-lead">Hover a layer — common combinations we deploy for clients.</p>
        <div class="home-stack" role="list">
            <button type="button" class="stack-pill" data-stack="WordPress · block themes · headless APIs">WordPress</button>
            <button type="button" class="stack-pill" data-stack="Node &amp; Python services with OpenAPI">Node / Python</button>
            <button type="button" class="stack-pill" data-stack="Gemini · OpenAI · agent orchestration">LLM / Agents</button>
            <button type="button" class="stack-pill" data-stack="AWS · GCP · Docker · GitHub Actions">Cloud / CI</button>
            <button type="button" class="stack-pill" data-stack="PostgreSQL · Redis · event-driven jobs">Data layer</button>
            <button type="button" class="stack-pill" data-stack="Stripe · HubSpot · Salesforce integrations">Integrations</button>
        </div>
        <p class="stack-readout card card-minimal" id="home-stack-readout">WordPress · block themes · headless APIs</p>
    </section>

    <section class="home-section home-compare-section" id="home-compare">
        <h2 class="home-section-title">How we&rsquo;re different</h2>
        <div class="home-mosaic compare-mosaic">
            <div class="card card-outline compare-col card-span-6">
                <h3>Typical vendor</h3>
                <ul class="compare-list compare-list--muted">
                    <li>Template sites &amp; change-order creep</li>
                    <li>AI slideware, no production path</li>
                    <li>Handoff without documentation</li>
                </ul>
            </div>
            <div class="card card-gradient compare-col card-span-6">
                <h3>Aetheris delivery</h3>
                <ul class="compare-list compare-list--plus">
                    <li>Custom systems tied to revenue metrics</li>
                    <li>Agentic UX + APIs you can operate</li>
                    <li>Training, runbooks, and retainers</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="home-section home-testimonials" id="home-testimonials" aria-live="polite">
        <h2 class="home-section-title">Teams we&rsquo;ve shipped with</h2>
        <div class="testimonial-stage">
            <blockquote class="testimonial-card card card-accent is-active" data-index="0">
                <p>&ldquo;They turned our AI pilot into a product customers pay for — in one quarter.&rdquo;</p>
                <footer><strong>VP Product</strong> · Fintech</footer>
            </blockquote>
            <blockquote class="testimonial-card card card-gradient" data-index="1">
                <p>&ldquo;Best WordPress performance audit we&rsquo;ve had. Core Web Vitals green in weeks.&rdquo;</p>
                <footer><strong>Marketing lead</strong> · Retail</footer>
            </blockquote>
            <blockquote class="testimonial-card card card-outline" data-index="2">
                <p>&ldquo;Clear sprints, no jargon. Engineering and design in the same room.&rdquo;</p>
                <footer><strong>CTO</strong> · Health tech</footer>
            </blockquote>
        </div>
        <div class="testimonial-dots" role="tablist" aria-label="Testimonials">
            <button type="button" class="testimonial-dot is-active" data-index="0" aria-label="Testimonial 1"></button>
            <button type="button" class="testimonial-dot" data-index="1" aria-label="Testimonial 2"></button>
            <button type="button" class="testimonial-dot" data-index="2" aria-label="Testimonial 3"></button>
        </div>
    </section>

    <section class="home-section home-faq-section" id="home-faq">
        <h2 class="home-section-title">Quick answers</h2>
        <div class="home-faq">
            <details class="faq-item card card-minimal">
                <summary>How fast can we start?</summary>
                <p>Most engagements kick off within 2–3 weeks after discovery. Rush lanes available for focused audits.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>Do you only build on WordPress?</summary>
                <p>No — we ship SaaS, APIs, and AI layers. WordPress is a specialty for marketing and content-heavy products.</p>
            </details>
            <details class="faq-item card card-outline">
                <summary>What about ongoing support?</summary>
                <p>Retainers cover monitoring, feature work, and model tuning. <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing →</a></p>
            </details>
        </div>
    </section>

    <section class="home-section home-team-teaser" id="home-about-teaser">
        <div class="home-mosaic">
            <div class="card card-team card-span-5">
                <img src="<?php echo $team; ?>" alt="Team — from About page demo" loading="lazy">
            </div>
            <div class="card card-stat card-span-7">
                <p class="stat-label">Why teams stay</p>
                <p class="stat-glow-small">4.9★</p>
                <p>Average client satisfaction on follow-on phases. <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Meet the studio →</a></p>
                <p class="card-cta"><button type="button" class="home-chip home-chip--cta" data-query="I want to book a call">Ask the command bar to book a call</button></p>
            </div>
        </div>
    </section>

    <div class="home-logo-wall">
        <span class="logo-cell glass">Nexus</span><span class="logo-cell glass">Orbit Health</span><span class="logo-cell glass">RetailNext</span><span class="logo-cell glass">Pulse HQ</span><span class="logo-cell glass">Ledgerly</span>
    </div>

    <div class="home-page-tail">
    <?php
    if ( function_exists( 'aetheris_social_presence_html' ) ) {
        echo aetheris_social_presence_html( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
    ?>

    <section class="home-section home-cta-block" id="home-contact-cta">
        <div class="card card-strip card-span-12 home-cta-strip">
            <span>Ready when you are</span>
            <strong>Start with a 20-minute discovery chat</strong>
            <a class="home-cta-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact →</a>
        </div>
    </section>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Full block markup for the front page (main wrapper + command bar).
 */
function aetheris_get_home_page_block_content() {
    $sections = aetheris_home_sections_html();

    return '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"},"className":"aetheris-main"} -->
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
    <!-- wp:html -->' . $sections . '<!-- /wp:html -->
</main><!-- /wp:group -->';
}

/**
 * Group social + bottom CTA so spacing stays predictable on saved home pages.
 *
 * @param string $content Post content.
 */
function aetheris_filter_home_page_tail( $content ) {
	if ( ! is_string( $content ) || strpos( $content, 'home-contact-cta' ) === false ) {
		return $content;
	}
	if ( strpos( $content, 'home-page-tail' ) !== false ) {
		return $content;
	}

	$wrapped = preg_replace(
		'/(<section[^>]*\bid=["\']home-social["\'][^>]*>)/i',
		'<div class="home-page-tail">$1',
		$content,
		1
	);
	if ( null === $wrapped || $wrapped === $content ) {
		return $content;
	}

	$wrapped = preg_replace(
		'/(<section[^>]*\bid=["\']home-contact-cta["\'][^>]*>[\s\S]*?<\/section>)/i',
		'$1</div>',
		$wrapped,
		1
	);

	return null !== $wrapped ? $wrapped : $content;
}
add_filter( 'the_content', 'aetheris_filter_home_page_tail', 24 );

/**
 * @param string $block_content HTML block output.
 * @param array  $block         Block.
 */
function aetheris_render_block_home_page_tail( $block_content, $block ) {
	if ( ! is_array( $block ) || ( $block['blockName'] ?? '' ) !== 'core/html' ) {
		return $block_content;
	}
	return aetheris_filter_home_page_tail( $block_content );
}
add_filter( 'render_block', 'aetheris_render_block_home_page_tail', 11, 2 );