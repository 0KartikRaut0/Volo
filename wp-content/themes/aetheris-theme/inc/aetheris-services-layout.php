<?php
/**
 * Services hub + detail pages (web, AI, cloud).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_service_url( $child_slug = '' ) {
    if ( $child_slug ) {
        return esc_url( home_url( '/services/' . $child_slug . '/' ) );
    }
    return esc_url( home_url( '/services/' ) );
}

/**
 * @return array<string, array<string, mixed>>
 */
function aetheris_service_catalog() {
    return array(
        'web-development' => array(
            'title'    => 'Web development',
            'eyebrow'  => 'Websites & product marketing',
            'lead'     => 'High-performance WordPress and headless sites with editor-friendly block themes, conversion-focused UX, and Core Web Vitals baked in from sprint one.',
            'image'    => 'portfolio_2',
            'style'    => 'card-accent',
            'timeline' => '4–8 weeks',
            'from'     => '$4k',
            'deliverables' => array(
                'Custom block theme (FSE) aligned to your brand system',
                'Responsive page patterns & reusable sections',
                'On-page SEO, analytics, and consent-ready scripts',
                'Staging → production deploy with documentation',
                'Editor training video + handoff checklist',
            ),
            'includes' => array(
                array( 'title' => 'Discovery', 'body' => 'Sitemap, content model, integrations, and success metrics.' ),
                array( 'title' => 'Design system', 'body' => 'Typography, components, and motion rules in Figma + theme.json.' ),
                array( 'title' => 'Build & QA', 'body' => 'Accessibility passes, performance budget, cross-browser checks.' ),
                array( 'title' => 'Launch', 'body' => 'DNS cutover support, monitoring hooks, 30-day hypercare window.' ),
            ),
            'stack' => 'WordPress 6.x · block themes · ACF optional · Cloudflare · GA4 · HubSpot forms',
            'outcomes' => array(
                array( 'label' => 'LCP target', 'value' => '<2.5s' ),
                array( 'label' => 'Editor autonomy', 'value' => '90%+' ),
                array( 'label' => 'Typical pages', 'value' => '6–20' ),
            ),
            'faq' => array(
                array( 'q' => 'Do you migrate existing content?', 'a' => 'Yes — we map old pages to block patterns and set redirects before launch.' ),
                array( 'q' => 'Headless or classic WordPress?', 'a' => 'Both. We recommend classic block themes unless you need a separate JS front-end.' ),
            ),
            'related' => array( 'ai-automation', 'cloud-apis' ),
        ),
        'ai-automation' => array(
            'title'    => 'AI automation',
            'eyebrow'  => 'Agents that ship in production',
            'lead'     => 'Practical copilots, workflow bots, and knowledge search — with logging, guardrails, and human handoff so compliance and support teams stay comfortable.',
            'image'    => 'ai_dashboard',
            'style'    => 'card-gradient',
            'timeline' => '3–10 weeks',
            'from'     => '$3k/mo retainer',
            'deliverables' => array(
                'Intent routing & fallback to human agents',
                'RAG or tool-use flows wired to your APIs/CRM',
                'Prompt/version registry and evaluation set',
                'Rate limits, PII redaction patterns, audit exports',
                'Admin panel or WordPress plugin for non-dev edits',
            ),
            'includes' => array(
                array( 'title' => 'Use-case design', 'body' => 'Define jobs-to-be-done, tone, and escalation paths with stakeholders.' ),
                array( 'title' => 'Integration', 'body' => 'Gemini, OpenAI, or open models via secure gateway keys.' ),
                array( 'title' => 'Safety layer', 'body' => 'Moderation, allow-lists, and structured outputs for downstream systems.' ),
                array( 'title' => 'Operate', 'body' => 'Dashboards for latency, cost, and quality sampling in production.' ),
            ),
            'stack' => 'WordPress agentic UI · REST · Node/Python workers · Vector store · Slack/HubSpot',
            'outcomes' => array(
                array( 'label' => 'Deflection', 'value' => '15–35%' ),
                array( 'label' => 'Time to pilot', 'value' => '3 wks' ),
                array( 'label' => 'Models', 'value' => 'Multi' ),
            ),
            'faq' => array(
                array( 'q' => 'Can you use our private documents?', 'a' => 'Yes — scoped ingestion with access control and periodic re-index jobs.' ),
                array( 'q' => 'What about hallucinations?', 'a' => 'We ground answers in your knowledge base and force citations or safe fallbacks.' ),
            ),
            'related' => array( 'web-development', 'cloud-apis' ),
        ),
        'cloud-apis' => array(
            'title'    => 'Cloud & APIs',
            'eyebrow'  => 'Back-end & integrations',
            'lead'     => 'Services that power your product and site — REST/GraphQL APIs, webhooks, observability, and CI/CD on AWS, GCP, or managed WordPress stacks.',
            'image'    => 'neural_processor',
            'style'    => 'card-outline',
            'timeline' => '6–14 weeks',
            'from'     => '$8k',
            'deliverables' => array(
                'API design doc + OpenAPI/GraphQL schema',
                'Auth (OAuth2, API keys, SSO hooks)',
                'Staging & production environments as code',
                'Monitoring, alerts, and runbooks',
                'Load test summary before go-live',
            ),
            'includes' => array(
                array( 'title' => 'Architecture', 'body' => 'Service boundaries, data stores, and integration map.' ),
                array( 'title' => 'Build', 'body' => 'Containerized or serverless deploys with automated tests.' ),
                array( 'title' => 'Connect', 'body' => 'Stripe, Salesforce, data warehouses, and internal tools.' ),
                array( 'title' => 'Sustain', 'body' => 'On-call playbooks, cost reviews, and phased hardening.' ),
            ),
            'stack' => 'PHP · Node · Python · PostgreSQL · Redis · Docker · GitHub Actions · Terraform lite',
            'outcomes' => array(
                array( 'label' => 'Uptime target', 'value' => '99.9%' ),
                array( 'label' => 'Deploy freq.', 'value' => 'Weekly+' ),
                array( 'label' => 'Incident MTTR', 'value' => '<4h' ),
            ),
            'faq' => array(
                array( 'q' => 'Do you take over legacy APIs?', 'a' => 'We stabilize first — tests, monitoring, and strangler migrations where needed.' ),
                array( 'q' => 'Vendor lock-in?', 'a' => 'Infra as code and documented handoff; you own accounts and repositories.' ),
            ),
            'related' => array( 'web-development', 'ai-automation' ),
        ),
    );
}

function aetheris_services_hub_sections_html() {
    $catalog = aetheris_service_catalog();
    $dash    = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
    $contact = esc_url( home_url( '/contact/' ) );
    $pricing = esc_url( home_url( '/pricing/' ) );

    ob_start();
    ?>
    <header class="service-page-hero">
        <p class="contact-eyebrow">Services</p>
        <h1 class="contact-title">Strategy to launch — one team</h1>
        <p class="contact-lead">Web development, AI automation, and cloud APIs that connect to the rest of your stack. Pick a lane below or blend all three for platform work.</p>
    </header>

    <figure class="card card-image-hero service-hub-hero">
        <img src="<?php echo $dash; ?>" alt="Services overview dashboard" loading="lazy">
        <figcaption>Demo dashboard — replace with your process or product UI</figcaption>
    </figure>

    <div class="home-mosaic page-mosaic service-hub-grid">
        <?php foreach ( $catalog as $slug => $svc ) : ?>
            <article class="card <?php echo esc_attr( $svc['style'] ); ?> card-span-4 service-hub-card">
                <h2 class="service-card-title"><?php echo esc_html( $svc['title'] ); ?></h2>
                <p><?php echo esc_html( $svc['lead'] ); ?></p>
                <p class="service-meta"><strong><?php echo esc_html( $svc['from'] ); ?></strong> · <?php echo esc_html( $svc['timeline'] ); ?></p>
                <p class="card-cta"><a href="<?php echo aetheris_service_url( $slug ); ?>"><?php echo esc_html( $svc['title'] ); ?> details →</a></p>
            </article>
        <?php endforeach; ?>
        <div class="card card-strip card-span-12"><span>Discovery · Design · Build · Operate</span><strong>Fixed-scope or retainer — you choose the engagement model</strong></div>
    </div>

    <section class="home-section service-engage-block">
        <h2 class="home-section-title">How we engage</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-minimal card-span-4">
                <h3>Project</h3>
                <p>Defined scope, milestone invoices, and a launch date — ideal for sites and MVPs.</p>
            </div>
            <div class="card card-stat card-span-4">
                <p class="stat-label">Retainer</p>
                <p class="stat-glow-small">Monthly</p>
                <p>Continuous AI tuning, feature work, and platform care.</p>
            </div>
            <div class="card card-gradient card-span-4">
                <h3>Hybrid</h3>
                <p>Ship v1 on a project basis, then slide into a support retainer with shared roadmap.</p>
            </div>
        </div>
    </section>

    <section class="home-section service-process-overview">
        <h2 class="home-section-title">Delivery rhythm</h2>
        <div class="home-process service-process-static">
            <div class="card card-accent"><span class="step-num">01</span><strong>Kickoff</strong><span>Success metrics &amp; access</span></div>
            <div class="card card-gradient"><span class="step-num">02</span><strong>Sprints</strong><span>Weekly demos &amp; async updates</span></div>
            <div class="card card-outline"><span class="step-num">03</span><strong>QA</strong><span>Perf, security, content</span></div>
            <div class="card card-minimal"><span class="step-num">04</span><strong>Handoff</strong><span>Docs, training, support</span></div>
        </div>
    </section>

    <div class="card card-strip card-span-12 home-cta-strip">
        <span>Not sure which service fits?</span>
        <strong>Book a 20-minute fit call</strong>
        <a class="home-cta-btn" href="<?php echo $contact; ?>">Contact →</a>
        <a class="home-mini-link" href="<?php echo $pricing; ?>">View pricing</a>
    </div>
    <?php
    return ob_get_clean();
}

function aetheris_service_detail_sections_html( $slug ) {
    $catalog = aetheris_service_catalog();
    if ( empty( $catalog[ $slug ] ) ) {
        return '<p>Service not found.</p>';
    }
    $svc     = $catalog[ $slug ];
    $img     = esc_url( aetheris_demo_image_url( $svc['image'] ) );
    $contact = esc_url( home_url( '/contact/' ) );
    $hub     = aetheris_service_url();

    ob_start();
    ?>
    <header class="service-page-hero">
        <p class="contact-eyebrow"><?php echo esc_html( $svc['eyebrow'] ); ?></p>
        <h1 class="contact-title"><?php echo esc_html( $svc['title'] ); ?></h1>
        <p class="contact-lead"><?php echo esc_html( $svc['lead'] ); ?></p>
        <p class="service-meta service-meta--hero"><strong>From <?php echo esc_html( $svc['from'] ); ?></strong> · Typical timeline <?php echo esc_html( $svc['timeline'] ); ?> · <a href="<?php echo $hub; ?>">All services</a></p>
    </header>

    <figure class="card card-image-hero service-detail-hero">
        <img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $svc['title'] ); ?>" loading="lazy">
    </figure>

    <section class="home-section">
        <h2 class="home-section-title">What you receive</h2>
        <div class="home-mosaic page-mosaic">
            <ul class="card card-minimal card-span-7 service-deliverables">
                <?php foreach ( $svc['deliverables'] as $item ) : ?>
                    <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="card card-stat card-span-5">
                <p class="stat-label">Investment</p>
                <p class="stat-glow-small"><?php echo esc_html( $svc['from'] ); ?></p>
                <p><?php echo esc_html( $svc['timeline'] ); ?> typical delivery window for a standard engagement.</p>
                <p class="card-cta"><a href="<?php echo $contact; ?>">Request proposal →</a></p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Phases</h2>
        <div class="home-mosaic page-mosaic">
            <?php
            $phase_styles = array( 'card-accent', 'card-gradient', 'card-outline', 'card-minimal' );
            $i          = 0;
            foreach ( $svc['includes'] as $phase ) :
                $ps = $phase_styles[ $i % count( $phase_styles ) ];
                $i++;
                ?>
                <div class="card <?php echo esc_attr( $ps ); ?> card-span-6 service-phase-card">
                    <h3><?php echo esc_html( $phase['title'] ); ?></h3>
                    <p><?php echo esc_html( $phase['body'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Stack &amp; outcomes</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card <?php echo esc_attr( $svc['style'] ); ?> card-span-6">
                <h3>Technology</h3>
                <p><?php echo esc_html( $svc['stack'] ); ?></p>
            </div>
            <div class="card card-stat card-span-6">
                <p class="stat-label">Benchmarks we plan for</p>
                <ul class="spotlight-metrics work-case-metrics">
                    <?php foreach ( $svc['outcomes'] as $o ) : ?>
                        <li><span><?php echo esc_html( $o['label'] ); ?></span><strong><?php echo esc_html( $o['value'] ); ?></strong></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <section class="home-section service-faq-block">
        <h2 class="home-section-title">Common questions</h2>
        <div class="home-faq">
            <?php foreach ( $svc['faq'] as $item ) : ?>
                <details class="faq-item card card-minimal">
                    <summary><?php echo esc_html( $item['q'] ); ?></summary>
                    <p><?php echo esc_html( $item['a'] ); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Related services</h2>
        <div class="home-mini-links service-related-links">
            <?php foreach ( $svc['related'] as $rel ) :
                if ( empty( $catalog[ $rel ] ) ) {
                    continue;
                }
                ?>
                <a class="home-mini-link" href="<?php echo aetheris_service_url( $rel ); ?>"><?php echo esc_html( $catalog[ $rel ]['title'] ); ?></a>
            <?php endforeach; ?>
            <a class="home-mini-link" href="<?php echo esc_url( home_url( '/software/' ) ); ?>">Custom software</a>
        </div>
    </section>

    <div class="card card-strip card-span-12 home-cta-strip">
        <span><?php echo esc_html( $svc['title'] ); ?></span>
        <strong>Let&rsquo;s scope your next release</strong>
        <a class="home-cta-btn" href="<?php echo $contact; ?>">Start a conversation →</a>
    </div>
    <?php
    return ob_get_clean();
}