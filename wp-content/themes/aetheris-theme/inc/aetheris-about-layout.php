<?php
/**
 * About us page.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_about_sections_html() {
    $team    = esc_url( aetheris_demo_image_url( 'about_team' ) );
    $dash    = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
    $office  = esc_url( aetheris_demo_image_url( 'portfolio_2' ) );
    $contact = esc_url( home_url( '/contact/' ) );
    $work    = esc_url( home_url( '/work/' ) );
    $services = esc_url( home_url( '/services/' ) );

    ob_start();
    ?>
    <header class="service-page-hero about-hero">
        <p class="contact-eyebrow">About Aetheris</p>
        <h1 class="contact-title">We build software &amp; sites people rely on</h1>
        <p class="contact-lead">Aetheris is a remote-first studio for custom software, WordPress product experiences, and applied AI. We partner with founders and internal product teams who want shipping discipline without agency theater.</p>
    </header>

    <figure class="card card-image-hero service-detail-hero about-team-photo">
        <img src="<?php echo $team; ?>" alt="Aetheris team collaboration" loading="lazy">
        <figcaption>Replace with your team photo or office culture shot</figcaption>
    </figure>

    <section class="home-section">
        <h2 class="home-section-title">Mission &amp; values</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-accent card-span-4">
                <h3>Ship truthfully</h3>
                <p>Weekly demos, written decisions, and budgets you can trace — no surprise invoices or vanity metrics.</p>
            </div>
            <div class="card card-gradient card-span-4">
                <h3>Design for operators</h3>
                <p>Products should be runnable by your team: docs, admin tools, and monitoring included in definition of done.</p>
            </div>
            <div class="card card-outline card-span-4">
                <h3>AI when it earns</h3>
                <p>We add agents and automation where they reduce cost or risk — not because slide decks say you should.</p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Who we work with</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-minimal card-span-6">
                <h3>Founders &amp; product leads</h3>
                <p>Pre-seed through Series B — MVPs, rewrites, and growth features with the same engineers who built v1.</p>
                <ul class="service-deliverables">
                    <li>SaaS onboarding &amp; billing flows</li>
                    <li>Agentic marketing sites that convert</li>
                </ul>
            </div>
            <div class="card card-stat card-span-6">
                <h3>Enterprise &amp; IT</h3>
                <p>Portals, integrations, and modernization paths for teams that cannot afford multi-year waterfall projects.</p>
                <ul class="spotlight-metrics work-case-metrics">
                    <li><span>Industries</span><strong>Fintech · Health · Retail</strong></li>
                    <li><span>Engagement</span><strong>Project + retainer</strong></li>
                    <li><span>Regions</span><strong>Global remote</strong></li>
                </ul>
            </div>
        </div>
    </section>

    <div class="home-mosaic home-metrics-band about-stats">
        <div class="card card-stat metric-tile card-span-3"><p class="stat-label">Projects shipped</p><p class="stat-glow-small">120+</p></div>
        <div class="card card-minimal metric-tile card-span-3"><p class="stat-label">Avg. tenure</p><p><strong>3.2 yrs</strong> with repeat clients</p></div>
        <div class="card card-gradient metric-tile card-span-3"><p class="stat-label">Team</p><p><strong>15</strong> engineers &amp; designers</p></div>
        <div class="card card-outline metric-tile card-span-3"><p class="stat-label">Founded</p><p><strong>2018</strong> · remote-first</p></div>
    </div>

    <section class="home-section">
        <h2 class="home-section-title">How we collaborate</h2>
        <div class="home-process service-process-static about-process">
            <div class="card card-accent"><span class="step-num">01</span><strong>Discover together</strong><span>Video workshops, shared FigJam, async Loom updates</span></div>
            <div class="card card-gradient"><span class="step-num">02</span><strong>Build in the open</strong><span>Staging links every sprint, ticket visibility for your PMs</span></div>
            <div class="card card-outline"><span class="step-num">03</span><strong>Transfer cleanly</strong><span>Runbooks, pairing sessions, optional retainers</span></div>
            <div class="card card-minimal"><span class="step-num">04</span><strong>Improve continuously</strong><span>Roadmap reviews, analytics, and AI eval loops</span></div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Studio snapshot</h2>
        <div class="home-mosaic page-mosaic">
            <figure class="card card-image-hero card-span-6">
                <img src="<?php echo $dash; ?>" alt="Product dashboard" loading="lazy">
                <figcaption>Example delivery — ops dashboard from demo kit</figcaption>
            </figure>
            <figure class="card card-image-hero card-span-6">
                <img src="<?php echo $office; ?>" alt="Collaboration" loading="lazy">
                <figcaption>On-site workshops available alongside remote delivery</figcaption>
            </figure>
        </div>
    </section>

    <section class="home-section about-leadership">
        <h2 class="home-section-title">Leadership</h2>
        <p class="home-section-lead">Swap these placeholders with your real founders and practice leads.</p>
        <div class="home-mosaic page-mosaic">
            <div class="card card-accent card-span-4 about-person">
                <h3>Alex Morgan</h3>
                <p class="about-role">Managing partner · Product &amp; delivery</p>
                <p>Former SaaS CTO. Owns roadmaps, architecture reviews, and client communication.</p>
            </div>
            <div class="card card-gradient card-span-4 about-person">
                <h3>Priya Nair</h3>
                <p class="about-role">Head of engineering</p>
                <p>Leads platform squads across PHP, Node, and Python with a focus on quality gates.</p>
            </div>
            <div class="card card-outline card-span-4 about-person">
                <h3>Sam Okonkwo</h3>
                <p class="about-role">Design &amp; AI experience</p>
                <p>Shapes agentic UX, design systems, and conversion-focused marketing surfaces.</p>
            </div>
        </div>
    </section>

    <section class="home-section home-testimonials about-testimonial">
        <h2 class="home-section-title">What partners say</h2>
        <blockquote class="card card-outline work-voice-card about-quote">
            <p>&ldquo;They document like an internal team and ship like a startup — rare combination for an external studio.&rdquo;</p>
            <footer><strong>Director of Engineering</strong> · B2B SaaS</footer>
        </blockquote>
        <p class="has-text-align-center"><a href="<?php echo $work; ?>">Read longer client stories on Work →</a></p>
    </section>

    <section class="home-section service-faq-block">
        <h2 class="home-section-title">Working with us</h2>
        <div class="home-faq">
            <details class="faq-item card card-minimal">
                <summary>Where is the team based?</summary>
                <p>Remote-first across US, EU, and APAC time zones. We overlap 4+ hours with your core team and travel for kickoffs when needed.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>Do you subcontract?</summary>
                <p>Core delivery is in-house. Specialists (security, accessibility) join per-project with clear scopes.</p>
            </details>
            <details class="faq-item card card-outline">
                <summary>How do we start?</summary>
                <p>Book a discovery call, share context, and receive a written proposal within a few business days. <a href="<?php echo $contact; ?>">Contact →</a></p>
            </details>
        </div>
    </section>

    <div class="home-mosaic page-mosaic">
        <div class="card card-strip card-span-8 about-join-strip">
            <span>Join the mission</span>
            <strong>We hire engineers, designers, and AI specialists who love shipping</strong>
            <a class="home-mini-link" href="<?php echo $contact; ?>">Introduce yourself</a>
        </div>
        <div class="card card-minimal card-span-4">
            <h3>Explore</h3>
            <p class="card-cta"><a href="<?php echo $services; ?>">Services →</a></p>
            <p class="card-cta"><a href="<?php echo $work; ?>">Client work →</a></p>
        </div>
    </div>

    <div class="card card-strip card-span-12 home-cta-strip">
        <span>About Aetheris</span>
        <strong>Let&rsquo;s build your next release together</strong>
        <a class="home-cta-btn" href="<?php echo $contact; ?>">Contact →</a>
    </div>
    <?php
    return ob_get_clean();
}