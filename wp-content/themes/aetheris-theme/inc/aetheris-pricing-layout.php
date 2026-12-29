<?php
/**
 * Pricing page — tiers, comparison, FAQ.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * @return array<int, array<string, mixed>>
 */
function aetheris_pricing_plans() {
    return array(
        array(
            'id'          => 'website',
            'name'        => 'Website launch',
            'price'       => 'from $4k',
            'cadence'     => 'Fixed scope',
            'style'       => 'card-outline',
            'highlight'   => false,
            'summary'     => 'Custom block theme, conversion-focused pages, and launch support for marketing teams.',
            'includes'    => array(
                'Up to 6 core pages + blog/insights template',
                'Custom FSE theme & pattern library',
                'SEO basics, analytics, consent banner',
                '30-day hypercare after launch',
            ),
            'timeline'    => '4–8 weeks',
            'best_for'    => 'Rebrands, product marketing, agency clients',
        ),
        array(
            'id'          => 'mvp',
            'name'        => 'Software MVP',
            'price'       => 'from $12k',
            'cadence'     => 'Fixed scope',
            'style'       => 'card-gradient',
            'highlight'   => true,
            'summary'     => 'Auth, core workflows, admin panel, API, and production deploy for v1 products.',
            'includes'    => array(
                'Discovery + clickable prototype',
                'Production codebase & test coverage on critical paths',
                'Staging + production environments',
                'Handoff docs and training session',
            ),
            'timeline'    => '8–14 weeks',
            'best_for'    => 'Founders validating revenue',
        ),
        array(
            'id'          => 'ai-retainer',
            'name'        => 'AI retainer',
            'price'       => 'from $3k/mo',
            'cadence'     => 'Monthly',
            'style'       => 'card-stat',
            'highlight'   => false,
            'summary'     => 'Operate and improve copilots, agents, and automation after initial launch.',
            'includes'    => array(
                'Model tuning & prompt updates',
                'Usage/cost monitoring dashboards',
                'Feature iterations (scoped hours)',
                'Incident response for AI surfaces',
            ),
            'timeline'    => 'Ongoing',
            'best_for'    => 'Teams with live AI features',
        ),
        array(
            'id'          => 'discovery',
            'name'        => 'Discovery sprint',
            'price'       => '$2.5k',
            'cadence'     => '1 week',
            'style'       => 'card-minimal',
            'highlight'   => false,
            'summary'     => 'Written scope, risk register, and ballpark estimate before a full build.',
            'includes'    => array(
                'Stakeholder workshops (remote)',
                'Architecture & integration sketch',
                'Delivery plan with phases',
                'Credited toward project if you proceed',
            ),
            'timeline'    => '5 business days',
            'best_for'    => 'RFP prep & internal buy-in',
        ),
        array(
            'id'          => 'audit',
            'name'        => 'Stabilization audit',
            'price'       => 'from $5k',
            'cadence'     => 'Fixed',
            'style'       => 'card-accent',
            'highlight'   => false,
            'summary'     => 'Codebase, performance, and security review with a prioritized fix backlog.',
            'includes'    => array(
                'Repo & infrastructure walkthrough',
                'Core Web Vitals or API latency snapshot',
                'Risk-ranked remediation list',
                'Optional fix sprint proposal',
            ),
            'timeline'    => '2–3 weeks',
            'best_for'    => 'Legacy WordPress or SaaS',
        ),
        array(
            'id'          => 'team',
            'name'        => 'Team extension',
            'price'       => 'from $8k/mo',
            'cadence'     => 'Per senior seat',
            'style'       => 'card-outline',
            'highlight'   => false,
            'summary'     => 'Embedded engineer or designer slotted into your rituals and tools.',
            'includes'    => array(
                '~160 hours/month capacity',
                'Your standups, tickets, and code review',
                'Minimum 3-month commitment',
                'Overlap with your timezone',
            ),
            'timeline'    => 'Ongoing',
            'best_for'    => 'Roadmap gaps on internal teams',
        ),
    );
}

function aetheris_pricing_sections_html() {
    $plans   = aetheris_pricing_plans();
    $contact = esc_url( home_url( '/contact/' ) );
    $services = esc_url( home_url( '/services/' ) );
    $software = esc_url( home_url( '/software/' ) );

    ob_start();
    ?>
    <header class="service-page-hero pricing-hero">
        <p class="contact-eyebrow">Pricing</p>
        <h1 class="contact-title">Clear starting points</h1>
        <p class="contact-lead">Ballparks below help you budget — every engagement is scoped after discovery. No hidden fees; change orders are written before work expands.</p>
        <p class="service-meta service-meta--hero"><a href="<?php echo $contact; ?>">Get a custom quote →</a> · Estimates in USD · Remote delivery worldwide</p>
    </header>

    <section class="home-section">
        <h2 class="home-section-title">Core packages</h2>
        <div class="home-mosaic page-mosaic pricing-mosaic">
            <?php foreach ( array_slice( $plans, 0, 3 ) as $plan ) : ?>
                <article class="card <?php echo esc_attr( $plan['style'] ); ?> card-span-4 pricing-tier<?php echo $plan['highlight'] ? ' pricing-tier--featured' : ''; ?>">
                    <?php if ( $plan['highlight'] ) : ?>
                        <p class="pricing-badge">Most popular</p>
                    <?php endif; ?>
                    <h3><?php echo esc_html( $plan['name'] ); ?></h3>
                    <p class="stat-glow-small pricing-price"><?php echo esc_html( $plan['price'] ); ?></p>
                    <p class="pricing-cadence"><?php echo esc_html( $plan['cadence'] ); ?> · <?php echo esc_html( $plan['timeline'] ); ?></p>
                    <p><?php echo esc_html( $plan['summary'] ); ?></p>
                    <ul class="service-deliverables pricing-includes">
                        <?php foreach ( $plan['includes'] as $line ) : ?>
                            <li><?php echo esc_html( $line ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="pricing-best-for"><strong>Best for:</strong> <?php echo esc_html( $plan['best_for'] ); ?></p>
                    <p class="card-cta"><a href="<?php echo $contact; ?>">Request <?php echo esc_html( $plan['name'] ); ?> →</a></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Also available</h2>
        <div class="home-mosaic page-mosaic">
            <?php foreach ( array_slice( $plans, 3 ) as $plan ) : ?>
                <article class="card <?php echo esc_attr( $plan['style'] ); ?> card-span-4 pricing-tier pricing-tier--compact">
                    <h3><?php echo esc_html( $plan['name'] ); ?></h3>
                    <p class="stat-glow-small pricing-price"><?php echo esc_html( $plan['price'] ); ?></p>
                    <p class="pricing-cadence"><?php echo esc_html( $plan['cadence'] ); ?></p>
                    <p><?php echo esc_html( $plan['summary'] ); ?></p>
                    <p class="card-cta"><a href="<?php echo $contact; ?>">Discuss →</a></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Compare at a glance</h2>
        <div class="pricing-compare-wrap card card-minimal">
            <table class="pricing-compare">
                <thead>
                    <tr>
                        <th scope="col">Package</th>
                        <th scope="col">Starts at</th>
                        <th scope="col">Timeline</th>
                        <th scope="col">Engagement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $plans as $plan ) : ?>
                        <tr>
                            <th scope="row"><?php echo esc_html( $plan['name'] ); ?></th>
                            <td><?php echo esc_html( $plan['price'] ); ?></td>
                            <td><?php echo esc_html( $plan['timeline'] ); ?></td>
                            <td><?php echo esc_html( $plan['cadence'] ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Included on every project</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-accent card-span-3"><h3>Transparency</h3><p>Shared backlog, weekly status, and written change orders.</p></div>
            <div class="card card-gradient card-span-3"><h3>Quality</h3><p>Code review, staging URLs, and acceptance criteria per milestone.</p></div>
            <div class="card card-outline card-span-3"><h3>Security</h3><p>Least-privilege access, secrets hygiene, and dependency awareness.</p></div>
            <div class="card card-minimal card-span-3"><h3>Handoff</h3><p>Docs, repo access, and optional training for your team.</p></div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-section-title">Payment &amp; terms</h2>
        <div class="home-mosaic page-mosaic">
            <div class="card card-stat card-span-6">
                <p class="stat-label">Typical structure</p>
                <ul class="service-deliverables">
                    <li><strong>40%</strong> kickoff after SOW signature</li>
                    <li><strong>40%</strong> at beta / staging acceptance</li>
                    <li><strong>20%</strong> at launch or final delivery</li>
                    <li>Retainers billed monthly in advance</li>
                </ul>
            </div>
            <div class="card card-gradient card-span-6">
                <h3>Need flexibility?</h3>
                <p>Milestone billing can align to your procurement rules. We accept wire/ACH for most clients; card available for smaller engagements.</p>
                <p class="card-cta"><a href="<?php echo $services; ?>">See services →</a> · <a href="<?php echo $software; ?>">Software capabilities →</a></p>
            </div>
        </div>
    </section>

    <section class="home-section service-faq-block">
        <h2 class="home-section-title">Pricing FAQ</h2>
        <div class="home-faq">
            <details class="faq-item card card-minimal">
                <summary>Are these prices final?</summary>
                <p>No — they are starting ranges. Final quotes follow discovery and reflect integrations, compliance, and team availability.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>Do you offer discounts for nonprofits or startups?</summary>
                <p>We occasionally reduce discovery fees or extend payment terms for early-stage nonprofits. Ask on the contact form.</p>
            </details>
            <details class="faq-item card card-outline">
                <summary>Can we switch from project to retainer?</summary>
                <p>Yes. Most MVPs roll into a support or AI retainer within 30 days of launch with a shared roadmap.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>What about hosting and third-party fees?</summary>
                <p>Client-owned accounts (hosting, LLM API, Stripe, etc.) are billed directly to you; we estimate monthly run costs during discovery.</p>
            </details>
        </div>
    </section>

    <div class="card card-strip card-span-12 home-cta-strip">
        <span>Ready for a number on your scope?</span>
        <strong>Send a short brief — proposal within ~48 hours</strong>
        <a class="home-cta-btn" href="<?php echo $contact; ?>">Get a quote →</a>
    </div>
    <?php
    return ob_get_clean();
}