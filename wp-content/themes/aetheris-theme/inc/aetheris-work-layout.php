<?php
/**
 * Client work page — testimonials linked to portfolio projects.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_work_sections_html() {
    $cases   = function_exists( 'aetheris_work_page_cases' ) ? aetheris_work_page_cases() : array();
    $archive = esc_url( get_post_type_archive_link( 'aetheris_project' ) ?: home_url( '/portfolio/' ) );

    ob_start();
    ?>
    <header class="work-hero">
        <p class="contact-eyebrow">Proof, not promises</p>
        <h1 class="contact-title">Client work</h1>
        <p class="contact-lead">What we shipped — and what clients said in their own words. Each story links to the full project archive.</p>
    </header>

    <div class="work-case-list">
        <?php foreach ( $cases as $index => $case ) :
            $img         = esc_url( aetheris_demo_image_url( $case['key'] ) );
            $project_url = esc_url( home_url( '/portfolio/' . $case['slug'] . '/' ) );
            $reverse     = ( $index % 2 === 1 ) ? ' work-case--reverse' : '';
            ?>
            <article class="work-case home-mosaic<?php echo esc_attr( $reverse ); ?>" id="<?php echo esc_attr( $case['slug'] ); ?>">
                <a class="card card-media <?php echo esc_attr( $case['style'] ); ?> card-span-6 work-case-visual" href="<?php echo $project_url; ?>">
                    <img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $case['title'] ); ?>" loading="lazy">
                    <span class="media-overlay"><span class="media-kicker"><?php echo esc_html( $case['industry'] ); ?></span><strong><?php echo esc_html( $case['title'] ); ?></strong></span>
                </a>
                <div class="card <?php echo esc_attr( $case['style'] ); ?> card-span-6 work-case-story">
                    <h2 class="work-case-title"><?php echo esc_html( $case['title'] ); ?></h2>
                    <p class="work-case-summary"><?php echo esc_html( $case['excerpt'] ); ?></p>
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
                    <p class="card-cta"><a href="<?php echo $project_url; ?>">Full case study →</a></p>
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
        <strong>All six portfolio projects with case details</strong>
        <a class="home-cta-btn" href="<?php echo $archive; ?>">Portfolio archive →</a>
    </div>
    <?php
    return ob_get_clean();
}