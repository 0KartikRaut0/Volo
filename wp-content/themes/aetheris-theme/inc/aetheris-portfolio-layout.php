<?php
/**
 * Portfolio project catalog — archive singles + shared with Work page.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * @return array<string, array<string, mixed>>
 */
function aetheris_portfolio_project_catalog() {
    return array(
        'nexus-banking' => array(
            'title'     => 'Nexus Banking AI',
            'img'       => 'portfolio_1',
            'industry'  => 'Fintech',
            'excerpt'   => 'Conversational banking agent with live fraud signals.',
            'style'     => 'card-accent',
            'quote'     => 'Our agents went from reading six screens to getting a single AI summary with policy citations. Chargeback handling dropped 19% in the first quarter after launch.',
            'name'      => 'Sarah Chen',
            'role'      => 'VP Digital Banking',
            'company'   => 'Nexus Financial',
            'challenge' => 'Support agents juggled legacy consoles while fraud escalations spiked on nights and weekends.',
            'solution'  => 'Unified copilot over core banking APIs, policy-aware summaries, and human handoff queues.',
            'stack'     => 'Node services · Redis · Gemini · WordPress headless marketing',
            'metrics'   => array(
                array( 'label' => 'Handle time', 'value' => '−19%' ),
                array( 'label' => 'CSAT', 'value' => '+24 pts' ),
                array( 'label' => 'Go-live', 'value' => '11 wks' ),
            ),
        ),
        'retail-agent' => array(
            'title'     => 'Retail Agent Hub',
            'img'       => 'portfolio_2',
            'industry'  => 'Retail',
            'excerpt'   => 'Omnichannel sales copilot for enterprise retail.',
            'style'     => 'card-gradient',
            'quote'     => 'Associates finally have one place to search products and talk to customers. We saw basket size climb without adding headcount.',
            'name'      => 'Marcus Doyle',
            'role'      => 'Director of Store Operations',
            'company'   => 'RetailNext Global',
            'challenge' => 'Store teams relied on three different tools for inventory, offers, and customer history.',
            'solution'  => 'Tablet copilot with bilingual scripts, live stock, and CRM handoff for high-value baskets.',
            'stack'     => 'React PWA · GraphQL · Salesforce · Custom WordPress content hub',
            'metrics'   => array(
                array( 'label' => 'Basket size', 'value' => '+12%' ),
                array( 'label' => 'Training time', 'value' => '−40%' ),
                array( 'label' => 'Stores pilot', 'value' => '48' ),
            ),
        ),
        'health-analytics' => array(
            'title'     => 'Health Analytics Cloud',
            'img'       => 'portfolio_3',
            'industry'  => 'Health',
            'excerpt'   => 'Predictive triage dashboards with HIPAA-ready APIs.',
            'style'     => 'card-outline',
            'quote'     => 'Clinicians trust the dashboards because audit trails and redaction were designed in from day one — not bolted on at the end.',
            'name'      => 'Dr. Amira Okonkwo',
            'role'      => 'Chief Medical Information Officer',
            'company'   => 'Orbit Health Network',
            'challenge' => 'Operations teams could not see triage risk across regions without exporting sensitive spreadsheets.',
            'solution'  => 'Role-based dashboards, redaction pipelines, and staged API access to EHR exports.',
            'stack'     => 'Python · PostgreSQL · AWS · FHIR-friendly ingestion',
            'metrics'   => array(
                array( 'label' => 'Triage speed', 'value' => '+31%' ),
                array( 'label' => 'Audit findings', 'value' => '0 critical' ),
                array( 'label' => 'Regions', 'value' => '6' ),
            ),
        ),
        'saas-onboarding' => array(
            'title'     => 'SaaS Onboarding Neural UI',
            'img'       => 'portfolio_4',
            'industry'  => 'B2B SaaS',
            'excerpt'   => 'Adaptive onboarding that rewrites UI per user segment.',
            'style'     => 'card-minimal',
            'quote'     => 'They turned our AI pilot into something customers pay for. Activation and expansion revenue both moved in the same quarter.',
            'name'      => 'Jordan Blake',
            'role'      => 'VP Product',
            'company'   => 'Pulse HQ',
            'challenge' => 'Activation stalled because every segment saw the same onboarding regardless of use case.',
            'solution'  => 'Segment-aware flows, in-app guides, billing hooks, and support copilot trained on docs.',
            'stack'     => 'SaaS monolith · Stripe · LLM router · WordPress docs site',
            'metrics'   => array(
                array( 'label' => 'Activation', 'value' => '+38%' ),
                array( 'label' => 'Time-to-value', 'value' => '−21%' ),
                array( 'label' => 'Support tickets', 'value' => '−30%' ),
            ),
        ),
        'synapse-processor' => array(
            'title'     => 'Synapse Processor Platform',
            'img'       => 'neural_processor',
            'industry'  => 'Deep tech',
            'excerpt'   => 'Control plane for edge AI workloads and observability.',
            'style'     => 'card-accent',
            'quote'     => 'We finally have one pane of glass for firmware channels and model versions in the field.',
            'name'      => 'Elena Vasquez',
            'role'      => 'Director of Platform',
            'company'   => 'Synapse Labs',
            'challenge' => 'Firmware and model bundles were deployed manually with little rollback visibility.',
            'solution'  => 'Multi-tenant control UI, canary deploys, and alerting wired to on-call.',
            'stack'     => 'Go · gRPC · Grafana · Custom admin on WordPress',
            'metrics'   => array(
                array( 'label' => 'Deploy risk', 'value' => '−45%' ),
                array( 'label' => 'Fleet visibility', 'value' => '100%' ),
                array( 'label' => 'Regions', 'value' => '4' ),
            ),
        ),
        'aurora-command' => array(
            'title'     => 'Aurora Command Center',
            'img'       => 'ai_dashboard',
            'industry'  => 'AI ops',
            'excerpt'   => 'Glass dashboard for multi-model observability.',
            'style'     => 'card-gradient',
            'quote'     => 'Product and compliance review the same live metrics — no more screenshot threads.',
            'name'      => 'Tom Hughes',
            'role'      => 'Head of AI Governance',
            'company'   => 'Aurora Systems',
            'challenge' => 'Teams ran disconnected spreadsheets for spend, latency, and prompt drift across vendors.',
            'solution'  => 'Unified command center with role views, rate limits, and exportable audit logs.',
            'stack'     => 'WordPress agentic theme · REST gateways · OpenAI + Gemini',
            'metrics'   => array(
                array( 'label' => 'Incident response', 'value' => '−35%' ),
                array( 'label' => 'Cost visibility', 'value' => 'Real-time' ),
                array( 'label' => 'Models tracked', 'value' => '12' ),
            ),
        ),
    );
}

/**
 * Cases shown on /work/ (subset with UI keys).
 *
 * @return array<int, array<string, mixed>>
 */
function aetheris_work_page_cases() {
    $catalog = aetheris_portfolio_project_catalog();
    $keys    = array( 'nexus-banking', 'retail-agent', 'health-analytics', 'saas-onboarding' );
    $out     = array();
    foreach ( $keys as $slug ) {
        if ( empty( $catalog[ $slug ] ) ) {
            continue;
        }
        $out[] = array_merge( $catalog[ $slug ], array( 'slug' => $slug, 'key' => $catalog[ $slug ]['img'] ) );
    }
    return $out;
}

/**
 * Rich block content for a single portfolio project.
 */
function aetheris_build_portfolio_project_content( $slug ) {
    $catalog = aetheris_portfolio_project_catalog();
    if ( empty( $catalog[ $slug ] ) ) {
        return '';
    }
    $p    = $catalog[ $slug ];
    $work = esc_url( home_url( '/work/' ) );
    $arch = esc_url( get_post_type_archive_link( 'aetheris_project' ) ?: home_url( '/portfolio/' ) );

    $metrics_html = '';
    foreach ( $p['metrics'] as $m ) {
        $metrics_html .= '<li><span>' . esc_html( $m['label'] ) . '</span><strong>' . esc_html( $m['value'] ) . '</strong></li>';
    }

    $html = '<!-- wp:html -->
<div class="project-single-body">
    <p class="project-industry">' . esc_html( $p['industry'] ) . '</p>
    <p class="project-lead">' . esc_html( $p['excerpt'] ) . '</p>
    <div class="home-mosaic page-mosaic">
        <div class="card card-minimal card-span-6"><h3>Challenge</h3><p>' . esc_html( $p['challenge'] ) . '</p></div>
        <div class="card ' . esc_attr( $p['style'] ) . ' card-span-6"><h3>Solution</h3><p>' . esc_html( $p['solution'] ) . '</p></div>
        <blockquote class="card card-outline card-span-12 client-quote project-quote">
            <p>&ldquo;' . esc_html( $p['quote'] ) . '&rdquo;</p>
            <footer><cite>' . esc_html( $p['name'] ) . '</cite><span>' . esc_html( $p['role'] ) . ' · ' . esc_html( $p['company'] ) . '</span></footer>
        </blockquote>
        <div class="card card-stat card-span-4"><p class="stat-label">Stack</p><p>' . esc_html( $p['stack'] ) . '</p></div>
        <div class="card card-gradient card-span-8"><p class="stat-label">Outcomes</p><ul class="spotlight-metrics work-case-metrics">' . $metrics_html . '</ul></div>
    </div>
    <nav class="project-single-nav card card-strip">
        <a href="' . $arch . '">← All projects</a>
        <a href="' . $work . '">Client voices on Work →</a>
    </nav>
</div>
<!-- /wp:html -->';

    return $html;
}