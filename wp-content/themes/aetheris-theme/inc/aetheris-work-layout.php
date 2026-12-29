<?php
/**
 * Client work / portfolio page with detailed testimonials.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_work_sections_html() {
    $cases = array(
        array(
            'key'     => 'portfolio_1',
            'slug'    => 'nexus-banking',
            'industry'=> 'Fintech',
            'title'   => 'Nexus Banking AI',
            'summary' => 'Conversational support and fraud copilot layered on a legacy core banking portal.',
            'quote'   => 'Our agents went from reading six screens to getting a single AI summary with policy citations. Chargeback handling dropped 19% in the first quarter after launch.',
            'name'    => 'Sarah Chen',
            'role'    => 'VP Digital Banking',
            'company' => 'Nexus Financial',
            'metrics' => array(
                array( 'label' => 'Handle time', 'value' => '−19%' ),
                array( 'label' => 'CSAT', 'value' => '+24 pts' ),
                array( 'label' => 'Go-live', 'value' => '11 wks' ),
            ),
            'style'   => 'card-accent',
        ),
        array(
            'key'     => 'portfolio_2',
            'slug'    => 'retail-agent',
            'industry'=> 'Retail',
            'title'   => 'Retail Agent Hub',
            'summary' => 'Store associate copilot on tablet — inventory, upsell prompts, and bilingual customer scripts.',
            'quote'   => 'Associates finally have one place to search products and talk to customers. We saw basket size climb without adding headcount.',
            'name'    => 'Marcus Doyle',
            'role'    => 'Director of Store Operations',
            'company' => 'RetailNext Global',
            'metrics' => array(
                array( 'label' => 'Basket size', 'value' => '+12%' ),
                array( 'label' => 'Training time', 'value' => '−40%' ),
                array( 'label' => 'Stores pilot', 'value' => '48' ),
            ),
            'style'   => 'card-gradient',
        ),
        array(
            'key'     => 'portfolio_3',
            'slug'    => 'health-analytics',
            'industry'=> 'Health',
            'title'   => 'Health Analytics Cloud',
            'summary' => 'Triage dashboards and HIPAA-ready APIs connecting EHR exports to operations teams.',
            'quote'   => 'Clinicians trust the dashboards because audit trails and redaction were designed in from day one — not bolted on at the end.',
            'name'    => 'Dr. Amira Okonkwo',
            'role'    => 'Chief Medical Information Officer',
            'company' => 'Orbit Health Network',
            'metrics' => array(
                array( 'label' => 'Triage speed', 'value' => '+31%' ),
                array( 'label' => 'Audit findings', 'value' => '0 critical' ),
                array( 'label' => 'Regions', 'value' => '6' ),
            ),
            'style'   => 'card-outline',
        ),
        array(
            'key'     => 'portfolio_4',
            'slug'    => 'saas-onboarding',
            'industry'=> 'B2B SaaS',
            'title'   => 'SaaS Onboarding Neural UI',
            'summary' => 'Adaptive onboarding that rewrites in-app paths per segment — auth, billing, and in-product guides.',
            'quote'   => 'They turned our AI pilot into something customers pay for. Activation and expansion revenue both moved in the same quarter.',
            'name'    => 'Jordan Blake',
            'role'    => 'VP Product',
            'company' => 'Pulse HQ',
            'metrics' => array(
                array( 'label' => 'Activation', 'value' => '+38%' ),
                array( 'label' => 'Time-to-value', 'value' => '−21%' ),
                array( 'label' => 'Support tickets', 'value' => '−30%' ),
            ),
            'style'   => 'card-minimal',
        ),
    );

    $archive = esc_url( home_url( '/portfolio/' ) );

    ob_start();
    ?>
    <header class="work-hero">
        <p class="contact-eyebrow">Proof, not promises</p>
        <h1 class="contact-title">Client work</h1>
        <p class="contact-lead">What we shipped — and what clients said in their own words. Replace names and quotes with your real references.</p>
    </header>

    <div class="work-case-list">
        <?php foreach ( $cases as $index => $case ) :
            $img = esc_url( aetheris_demo_image_url( $case['key'] ) );
            $project_url = esc_url( home_url( '/portfolio/' . $case['slug'] . '/' ) );
            $reverse = ( $index % 2 === 1 ) ? ' work-case--reverse' : '';
            ?>
            <article class="work-case home-mosaic<?php echo esc_attr( $reverse ); ?>" id="<?php echo esc_attr( $case['slug'] ); ?>">
                <figure class="card card-media <?php echo esc_attr( $case['style'] ); ?> card-span-6 work-case-visual">
                    <img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $case['title'] ); ?>" loading="lazy">
                    <span class="media-overlay"><span class="media-kicker"><?php echo esc_html( $case['industry'] ); ?></span><strong><?php echo esc_html( $case['title'] ); ?></strong></span>
                </figure>
                <div class="card <?php echo esc_attr( $case['style'] ); ?> card-span-6 work-case-story">
                    <h2 class="work-case-title"><?php echo esc_html( $case['title'] ); ?></h2>
                    <p class="work-case-summary"><?php echo esc_html( $case['summary'] ); ?></p>
                    <blockquote class="client-quote">
                        <p>&ldquo;<?php echo esc_html( $case['quote'] ); ?>&rdquo;</p>
                        <footer>
                            <cite><?php echo esc_html( $case['name'] ); ?></cite>
                            <span><?php echo esc_html( $case['role'] ); ?> · <?php echo esc_html( $case['company'] ); ?></span>
                        </footer>
                    </blockquote>
                    <ul class="spotlight-metrics work-case-metrics">
                        <?php foreach ( $case['metrics'] as $m ) : ?>
                            <li><span><?php echo esc_html( $m['label'] ); ?></span><strong><?php echo esc_html( $m['value'] ); ?></strong></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="card-cta"><a href="<?php echo $project_url; ?>">Full case write-up →</a></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <section class="home-section work-voices">
        <h2 class="home-section-title">More from clients</h2>
        <div class="home-mosaic">
            <blockquote class="card card-stat card-span-4 work-voice-card">
                <p>&ldquo;Weekly demos meant no surprises at board review.&rdquo;</p>
                <footer><strong>CFO</strong> · Series B SaaS</footer>
            </blockquote>
            <blockquote class="card card-gradient card-span-4 work-voice-card">
                <p>&ldquo;Core Web Vitals green in three weeks — our SEO team still talks about it.&rdquo;</p>
                <footer><strong>Head of Marketing</strong> · Retail</footer>
            </blockquote>
            <blockquote class="card card-outline card-span-4 work-voice-card">
                <p>&ldquo;They documented everything so our internal team could own phase two.&rdquo;</p>
                <footer><strong>Engineering Manager</strong> · Enterprise IT</footer>
            </blockquote>
        </div>
    </section>

    <div class="card card-strip card-span-12 home-cta-strip work-archive-cta">
        <span>Project archive</span>
        <strong>Deep dives, tech stacks, and delivery notes</strong>
        <a class="home-cta-btn" href="<?php echo $archive; ?>">Portfolio archive →</a>
    </div>
    <?php
    return ob_get_clean();
}