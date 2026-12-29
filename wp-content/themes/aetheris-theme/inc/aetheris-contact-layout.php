<?php
/**
 * Contact page — rich layout for demo import and patterns.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_contact_sections_html() {
    $team  = esc_url( aetheris_demo_image_url( 'about_team' ) );
    $dash  = esc_url( aetheris_demo_image_url( 'ai_dashboard' ) );
    $admin = esc_html( get_option( 'admin_email' ) );
    $mailto = esc_attr( 'hello@aetheris.ai' );

    ob_start();
    ?>
    <header class="contact-hero">
        <p class="contact-eyebrow">Let&rsquo;s build something sharp</p>
        <h1 class="contact-title">Start a project</h1>
        <p class="contact-lead">Tell us what you&rsquo;re shipping — software, a new site, or AI on top of what you already run. We respond within one business day.</p>
    </header>

    <div class="home-prompt-row contact-prompts" aria-label="Quick prompts">
        <span class="home-prompt-label">Or ask the AI on home</span>
        <button type="button" class="home-chip" data-query="I need a quote for a website">Website quote</button>
        <button type="button" class="home-chip" data-query="We need a software MVP">MVP scope</button>
        <button type="button" class="home-chip" data-query="What are your rates?">Rates</button>
    </div>

    <div class="home-mosaic contact-mosaic">
        <p class="contact-form-note contact-form-note--js" hidden role="status" aria-live="polite"></p>
        <form class="card card-accent card-span-7 contact-form" id="aetheris-contact-form" novalidate>
            <h3>Project inquiry</h3>
            <p class="contact-form-sub">Fields marked <span aria-hidden="true">*</span> are required.</p>
            <div class="contact-field-grid">
                <label class="contact-field">
                    <span>Name *</span>
                    <input type="text" name="name" required autocomplete="name" placeholder="Alex Morgan">
                </label>
                <label class="contact-field">
                    <span>Email *</span>
                    <input type="email" name="email" required autocomplete="email" placeholder="you@company.com">
                </label>
                <label class="contact-field">
                    <span>Company</span>
                    <input type="text" name="company" autocomplete="organization" placeholder="Your company">
                </label>
                <label class="contact-field">
                    <span>Budget range</span>
                    <select name="budget">
                        <option value="">Select…</option>
                        <option value="under-10k">Under $10k</option>
                        <option value="10-25k">$10k – $25k</option>
                        <option value="25-50k">$25k – $50k</option>
                        <option value="50k-plus">$50k+</option>
                    </select>
                </label>
            </div>
            <label class="contact-field contact-field--full">
                <span>What are you building? *</span>
                <textarea name="message" rows="5" required placeholder="Goals, timeline, stack, and what success looks like…"></textarea>
            </label>
            <div class="contact-form-actions">
                <button type="submit" class="home-cta-btn contact-submit">Send message</button>
                <a class="contact-mail-fallback" href="mailto:<?php echo $mailto; ?>">Email <?php echo esc_html( $mailto ); ?> directly</a>
            </div>
        </form>

        <aside class="card card-gradient card-span-5 contact-sidebar">
            <figure class="contact-side-visual">
                <img src="<?php echo $team; ?>" alt="Studio team" loading="lazy">
            </figure>
            <ul class="contact-channel-list">
                <li><span class="channel-kicker">Email</span><a href="mailto:<?php echo $mailto; ?>"><?php echo esc_html( $mailto ); ?></a></li>
                <li><span class="channel-kicker">Hours</span><span>Mon–Fri · 9:00–18:00</span></li>
                <li><span class="channel-kicker">Studio inbox</span><span><?php echo $admin; ?> <em>(WP admin — demo)</em></span></li>
            </ul>
            <?php
            if ( function_exists( 'aetheris_social_presence_html' ) ) {
                echo aetheris_social_presence_html( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
            ?>
            <div class="card card-minimal contact-side-card">
                <h3>What happens next</h3>
                <ol class="contact-steps-list">
                    <li>We read your note and match a lead engineer.</li>
                    <li>20-minute video call — scope, risks, ballpark.</li>
                    <li>Written proposal with timeline &amp; fixed phases.</li>
                </ol>
            </div>
        </aside>

        <div class="card card-stat card-span-4">
            <p class="stat-label">Avg. response</p>
            <p class="stat-glow-small">&lt;24h</p>
            <p>Business days, any timezone on request.</p>
        </div>
        <div class="card card-outline card-span-4">
            <h3>Prefer async?</h3>
            <p>Drop a Loom or deck link in the message — we&rsquo;ll review before the call.</p>
        </div>
        <figure class="card card-image-hero card-span-4">
            <img src="<?php echo $dash; ?>" alt="Dashboard preview" loading="lazy">
            <figcaption>Recent delivery snapshot</figcaption>
        </figure>
    </div>

    <section class="home-section contact-faq-section">
        <h2 class="home-section-title">Before you write</h2>
        <div class="home-faq contact-faq">
            <details class="faq-item card card-minimal">
                <summary>Do you work with startups and enterprises?</summary>
                <p>Yes — from pre-seed MVPs to internal tools inside regulated industries. We scale team size to match phase.</p>
            </details>
            <details class="faq-item card card-minimal">
                <summary>Can you rescue an existing WordPress or SaaS codebase?</summary>
                <p>Common request. We audit architecture, ship a stabilization sprint, then roadmap features with AI where it helps.</p>
            </details>
            <details class="faq-item card card-outline">
                <summary>What should I include in the first message?</summary>
                <p>Problem, users, deadline, budget range, and links to references or your current site. Screenshots welcome.</p>
            </details>
        </div>
    </section>

    <div class="card card-strip card-span-12 contact-map-teaser">
        <span>Global · Remote-first</span>
        <strong>Video discovery · Async updates · Secure handoffs</strong>
        <a class="home-cta-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to command bar →</a>
    </div>
    <?php
    return ob_get_clean();
}