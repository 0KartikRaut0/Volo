<?php
/**
 * Custom software page — SaaS, portals, internal tools.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_software_sections_html() {
    $hero_img = esc_url( aetheris_demo_image_url( 'neural_processor' ) );
    $dash     = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
    $p4       = esc_url( aetheris_demo_image_url( 'portfolio_4' ) );
    $video    = esc_url( aetheris_home_demo_video_url() );
    $contact  = esc_url( home_url( '/contact/' ) );
    $pricing  = esc_url( home_url( '/pricing/' ) );
    $work     = esc_url( home_url( '/work/' ) );
    $case     = esc_url( home_url( '/portfolio/saas-onboarding/' ) );
    $services = esc_url( home_url( '/services/' ) );

    ob_start();
    ?>
    <header class="service-page-hero software-hero">
        <p class="contact-eyebrow">Custom software</p>
        <h1 class="contact-title">Products that earn revenue</h1>
        <p class="contact-lead">We design and build SaaS platforms, client portals, and internal tools — with maintainable architecture, automated delivery, and AI layers when they move the needle.</p>
        <p class="service-meta service-meta--hero"><strong>MVPs from $12k</strong> · Retainers from $3k/mo · <a href="<?php echo $pricing; ?>">Pricing</a></p>
    </header>

    <figure class="card card-image-hero service-detail-hero">
        <img src="<?php echo $hero_img; ?>" alt="Software platform architecture" loading="lazy">
        <figcaption>Platform overview — swap for your product screenshots</figcaption>
    </figure>

    <section class="home-section home-video-block">
        <h2 class="home-section-title">Build in motion</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-video glass card-span-7">
                <?php
                if ( function_exists( 'aetheris_showreel_player_html' ) ) {
                    echo aetheris_showreel_player_html( array( 'poster' => aetheris_demo_image_url( 'ai_dashboard' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                } else {
                    ?>
                    <video class="home-demo-video" controls playsinline preload="metadata" poster="<?php echo esc_url( aetheris_demo_image_url( 'ai_dashboard' ) ); ?>">
                        <source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
                    </video>
                    <?php
                }
                ?>
                <p class="video-caption">Demo reel — set in Aetheris Control → Site content &amp; links.</p>
            </div>
            <div class="card card-gradient card-span-5">
                <h3>What we ship</h3>
                <ul class="service-deliverables">
                    <li>Auth, roles, and billing-ready account models</li>
                    <li>Admin panels &amp; operational dashboards</li>
                    <li>Public APIs and webhook integrations</li>
                    <li>CI/CD, staging, and observability hooks</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">What we build</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-accent card-span-4">
                <h3>SaaS products</h3>
                <p>Multi-tenant apps, subscription billing, onboarding flows, and in-app analytics for B2B and B2C.</p>
            </div>
            <div class="card card-gradient card-span-4">
                <h3>Client portals</h3>
                <p>Secure hubs for documents, status tracking, approvals, and white-label experiences for your customers.</p>
            </div>
            <div class="card card-outline card-span-4">
                <h3>Internal tools</h3>
                <p>Ops dashboards, workflow automation, and integrations that replace spreadsheets and manual handoffs.</p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Delivery playbook</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-minimal card-span-3">
                <span class="step-num">01</span>
                <h3>Discover</h3>
                <p>Jobs-to-be-done, data model, integrations, and definition of MVP vs phase two.</p>
            </div>
            <div class="card card-accent card-span-3">
                <span class="step-num">02</span>
                <h3>Prototype</h3>
                <p>Clickable flows, API contracts, and risk spikes on the hardest 20% of the build.</p>
            </div>
            <div class="card card-gradient card-span-3">
                <span class="step-num">03</span>
                <h3>Build</h3>
                <p>Two-week sprints, demo recordings, automated tests on critical paths.</p>
            </div>
            <div class="card card-stat card-span-3">
                <span class="step-num">04</span>
                <h3>Scale</h3>
                <p>Hardening, cost tuning, feature flags, and handoff docs for your team.</p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Architecture principles</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-outline card-span-6">
                <h3>Own your runway</h3>
                <p>Modular boundaries, documented APIs, and repositories you control — no black-box vendors.</p>
            </div>
            <div class="card card-minimal card-span-6">
                <h3>AI with guardrails</h3>
                <p>Agents and copilots behind feature flags, with logging and human escalation baked in.</p>
            </div>
            <div class="card card-accent card-span-12">
                <h3>Typical deliverables</h3>
                <ul class="service-deliverables software-deliverables-inline">
                    <li>Product requirements &amp; clickable prototype</li>
                    <li>Production codebase with README and ADRs</li>
                    <li>Automated test suite on core user journeys</li>
                    <li>Staging + production environments</li>
                    <li>Runbooks for deploy, rollback, and on-call</li>
                    <li>Optional WordPress marketing site on the same design system</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Stack &amp; benchmarks</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-gradient card-span-6">
                <h3>Technology</h3>
                <p>PHP / WordPress (headless or app plugins) · Node &amp; Python services · PostgreSQL · Redis · Docker · GitHub Actions · Stripe · OpenAI / Gemini</p>
                <p class="card-cta"><a href="<?php echo $services; ?>">Related services →</a></p>
            </div>
            <div class="card card-stat card-span-6">
                <p class="stat-label">Targets on healthy MVPs</p>
                <ul class="spotlight-metrics work-case-metrics">
                    <li><span>Time to MVP</span><strong>8–14 wks</strong></li>
                    <li><span>Test coverage</span><strong>Critical paths</strong></li>
                    <li><span>Deploy cadence</span><strong>Weekly+</strong></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Proof</h2>
        <div class="home-mosaic page-mosaic">
        <a class="card card-featured card-accent card-span-12 software-case-link" href="<?php echo $case; ?>">
            <img src="<?php echo $p4; ?>" alt="SaaS onboarding case study" loading="lazy">
            <div class="featured-copy">
                <span class="media-kicker">Case study</span>
                <strong>SaaS Onboarding Neural UI</strong>
                <p>+38% activation · −21% time-to-value · client quote on the full project page.</p>
                <span class="featured-link">Read case study →</span>
            </div>
        </a>
        </div>
        <p class="has-text-align-center" style="margin-top:12px;"><a href="<?php echo $work; ?>">More client voices on Work →</a></p>
    </section>

    <section class="home-section service-faq-block">
        <h2 class="home-section-title">Software FAQ</h2>
        <div class="home-faq">
            <details class="faq-item card card-minimal">
                <summary>Fixed price or time &amp; materials?</summary>
                <p>MVPs are usually fixed-scope after discovery; post-launch work is retainer or sprint-based with a shared backlog.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>Can you join an existing codebase?</summary>
                <p>Yes. We start with an audit, stabilization sprint, and a roadmap your internal team can continue.</p>
            </details>
            <details class="faq-item card card-outline">
                <summary>Do you provide ongoing support?</summary>
                <p>Retainers cover incidents, small features, dependency updates, and AI model tuning — see pricing for tiers.</p>
            </details>
        </div>
    </section>

    <div class="home-mosaic page-mosaic">
        <figure class="card card-image-hero card-span-6">
            <img src="<?php echo $dash; ?>" alt="Operations dashboard" loading="lazy">
            <figcaption>Ops dashboard pattern from our demo kit</figcaption>
        </figure>
        <div class="card card-strip card-span-6 software-cta-card">
            <span>Ready to scope?</span>
            <strong>Share your PRD, deck, or napkin sketch</strong>
            <a class="home-cta-btn" href="<?php echo $contact; ?>">Book discovery →</a>
        </div>
    </div>

    <div class="card card-strip card-span-12 home-cta-strip">
        <span>Custom software</span>
        <strong>From MVP to multi-year platform partnership</strong>
        <a class="home-cta-btn" href="<?php echo $contact; ?>">Contact →</a>
    </div>
    <?php
    return ob_get_clean();
}