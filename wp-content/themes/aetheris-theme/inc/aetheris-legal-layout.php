<?php
/**
 * Privacy policy and copyright pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aetheris_legal_last_updated() {
    return gmdate( 'F j, Y' );
}

function aetheris_privacy_policy_sections_html() {
    $contact = esc_url( home_url( '/contact/' ) );
    $email   = esc_html( get_option( 'admin_email' ) );
    $site    = esc_html( get_bloginfo( 'name' ) );
    $updated = esc_html( aetheris_legal_last_updated() );

    ob_start();
    ?>
    <article class="legal-page">
        <header class="service-page-hero legal-hero">
            <p class="contact-eyebrow">Legal</p>
            <h1 class="contact-title">Privacy policy</h1>
            <p class="contact-lead">How <?php echo $site; ?> collects, uses, and protects personal information when you use this website and our services.</p>
            <p class="legal-updated">Last updated: <?php echo $updated; ?></p>
        </header>

        <div class="legal-body card card-minimal">
            <section class="legal-section">
                <h2>1. Who we are</h2>
                <p><?php echo $site; ?> (“we”, “us”) provides custom software, web development, and related consulting. This policy applies to visitors of our website, prospective clients, and users of demo experiences such as the on-site command bar.</p>
            </section>
            <section class="legal-section">
                <h2>2. Information we collect</h2>
                <ul class="service-deliverables">
                    <li><strong>Contact data:</strong> name, email, company, and message content when you submit forms or email us.</li>
                    <li><strong>Usage data:</strong> pages viewed, referring URL, device/browser type, and approximate location from IP (via analytics).</li>
                    <li><strong>Technical data:</strong> cookies and similar technologies as described below.</li>
                    <li><strong>Project data:</strong> materials you voluntarily share during discovery (may include business—not consumer—data).</li>
                </ul>
            </section>
            <section class="legal-section">
                <h2>3. How we use information</h2>
                <p>We use personal data to respond to inquiries, prepare proposals, deliver contracted services, improve our website, and comply with law. We do not sell personal information.</p>
            </section>
            <section class="legal-section">
                <h2>4. Cookies &amp; analytics</h2>
                <p>We may use cookies for essential site function, preferences, and analytics (e.g. page performance). You can control cookies through your browser settings. Blocking cookies may affect some interactive features.</p>
            </section>
            <section class="legal-section">
                <h2>5. Third-party services</h2>
                <p>We may rely on hosting providers, email delivery, analytics, and AI API providers when operating this site or your projects. Those providers process data under their own terms; we choose vendors with appropriate safeguards.</p>
            </section>
            <section class="legal-section">
                <h2>6. Retention</h2>
                <p>Contact records are kept as long as needed for business and legal purposes, then deleted or anonymized unless a longer period is required.</p>
            </section>
            <section class="legal-section">
                <h2>7. Your rights</h2>
                <p>Depending on your location, you may have rights to access, correct, delete, or restrict processing of your personal data, and to object to certain processing. Contact us to exercise these rights.</p>
            </section>
            <section class="legal-section">
                <h2>8. Security</h2>
                <p>We use reasonable administrative and technical measures to protect data. No method of transmission over the internet is 100% secure.</p>
            </section>
            <section class="legal-section">
                <h2>9. Children</h2>
                <p>Our services are not directed to children under 16, and we do not knowingly collect their data.</p>
            </section>
            <section class="legal-section">
                <h2>10. Changes</h2>
                <p>We may update this policy; the “last updated” date will change when we do. Material changes may be noted on this page.</p>
            </section>
            <section class="legal-section">
                <h2>11. Contact</h2>
                <p>Questions about privacy: <a href="mailto:hello@aetheris.ai">hello@aetheris.ai</a> or <a href="<?php echo $contact; ?>">contact form</a>. Site administrator email (demo): <?php echo $email; ?>.</p>
            </section>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function aetheris_copyright_sections_html() {
    $site    = esc_html( get_bloginfo( 'name' ) );
    $year    = esc_html( gmdate( 'Y' ) );
    $contact = esc_url( home_url( '/contact/' ) );
    $privacy = esc_url( home_url( '/privacy-policy/' ) );
    $updated = esc_html( aetheris_legal_last_updated() );

    ob_start();
    ?>
    <article class="legal-page">
        <header class="service-page-hero legal-hero">
            <p class="contact-eyebrow">Legal</p>
            <h1 class="contact-title">Copyright &amp; usage</h1>
            <p class="contact-lead">Ownership of this website’s content, demo materials, and how you may reference our work.</p>
            <p class="legal-updated">Last updated: <?php echo $updated; ?></p>
        </header>

        <div class="legal-body card card-minimal">
            <section class="legal-section">
                <h2>Copyright notice</h2>
                <p>© <?php echo $year; ?> <?php echo $site; ?>. All rights reserved unless otherwise stated.</p>
                <p>Text, graphics, logos, layout, theme code, plugins, and demo media on this site are protected by copyright and other intellectual property laws. Unauthorized reproduction, distribution, or public display may violate applicable law.</p>
            </section>
            <section class="legal-section">
                <h2>Permitted use</h2>
                <ul class="service-deliverables">
                    <li>You may view and print pages for personal, non-commercial reference.</li>
                    <li>You may link to our public pages with a fair, descriptive anchor (no implied endorsement).</li>
                    <li>You may not scrape, mirror, or republish substantial portions without written permission.</li>
                    <li>Do not remove copyright or trademark notices from materials.</li>
                </ul>
            </section>
            <section class="legal-section">
                <h2>Client work &amp; portfolio</h2>
                <p>Case studies, images, and names shown in our portfolio are illustrative demo content or used with permission. Client-owned deliverables remain the property of those clients; we display summaries only when allowed by contract.</p>
            </section>
            <section class="legal-section">
                <h2>Trademarks</h2>
                <p>“Aetheris” and related marks, product names, and logos are identifiers of our studio. Other company and product names may be trademarks of their respective owners.</p>
            </section>
            <section class="legal-section">
                <h2>Third-party content</h2>
                <p>Stock images, fonts, open-source libraries, and embedded media may be subject to separate licenses noted in project documentation or theme/plugin credits.</p>
            </section>
            <section class="legal-section">
                <h2>Reporting infringement</h2>
                <p>If you believe content on this site infringes your copyright, send a notice including: identification of the work, the URL on our site, your contact details, and a good-faith statement. We will review and respond promptly.</p>
            </section>
            <section class="legal-section">
                <h2>Privacy</h2>
                <p>See our <a href="<?php echo $privacy; ?>">Privacy policy</a> for how we handle personal data.</p>
            </section>
            <section class="legal-section">
                <h2>Contact</h2>
                <p>Licensing or copyright questions: <a href="mailto:hello@aetheris.ai">hello@aetheris.ai</a> · <a href="<?php echo $contact; ?>">Contact</a></p>
            </section>
        </div>
    </article>
    <?php
    return ob_get_clean();
}