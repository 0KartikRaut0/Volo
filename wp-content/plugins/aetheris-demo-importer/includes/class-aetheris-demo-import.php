<?php
/**
 * Full demo import: media sideload, pages, portfolio, blog.
 */

if (!defined('ABSPATH')) exit;

class Aetheris_Demo_Import {

    /** @var array<string, string> attachment key => URL */
    private $media = array();

    /** @var array<string, int> attachment key => attachment ID */
    private $attachment_ids = array();

    /** @var string[] */
    private $log = array();

    public function run() {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

        $this->log[] = 'Starting full portfolio demo import…';

        $this->import_all_media();
        $page_map = $this->import_pages();
        $this->create_classic_menu( $page_map );
        $this->refresh_home_page( $page_map );
        $this->refresh_contact_page( $page_map );
        $this->refresh_work_page( $page_map );
        $this->import_portfolio_projects();
        $this->import_blog_posts();
        $this->ensure_reading_settings();

        flush_rewrite_rules();
        update_option('aetheris_demo_imported', time());

        $this->log[] = 'Done. Visit your homepage and /portfolio/ archive.';
        return $this->log;
    }

    private function import_all_media() {
        $bundle = array(
            'neural_processor' => 'neural-processor.png',
            'ai_dashboard'     => 'ai-dashboard.png',
        );

        foreach ($bundle as $key => $filename) {
            $path = plugin_dir_path(dirname(__FILE__)) . 'assets/' . $filename;
            if (file_exists($path)) {
                $id = $this->import_local_file($path, $filename);
                if ($id) {
                    $this->attachment_ids[$key] = $id;
                    $this->media[$key] = wp_get_attachment_url($id);
                    $this->log[] = "Uploaded bundled image: {$filename}";
                }
            }
        }

        // Extra portfolio / hero stock images (remote sideload into Media Library)
        $remote = array(
            'portfolio_1' => 'https://picsum.photos/seed/aetheris-p1/1200/800',
            'portfolio_2' => 'https://picsum.photos/seed/aetheris-p2/1200/800',
            'portfolio_3' => 'https://picsum.photos/seed/aetheris-p3/1200/800',
            'portfolio_4' => 'https://picsum.photos/seed/aetheris-p4/1200/800',
            'about_team'  => 'https://picsum.photos/seed/aetheris-team/1400/900',
            'blog_1'      => 'https://picsum.photos/seed/aetheris-blog1/1200/630',
        );

        foreach ($remote as $key => $url) {
            $id = $this->import_remote_url($url, $key);
            if ($id) {
                $this->attachment_ids[$key] = $id;
                $this->media[$key] = wp_get_attachment_url($id);
                $this->log[] = "Sideloaded image: {$key}";
            }
        }

        update_option( 'aetheris_demo_image_urls', $this->media );
        update_option(
            'aetheris_demo_video_url',
            'https://assets.mixkit.co/videos/preview/mixkit-abstract-technology-network-background-27447-large.mp4'
        );
    }

    private function import_local_file($path, $filename) {
        $tmp = wp_tempnam($filename);
        if (!copy($path, $tmp)) {
            return 0;
        }
        $file_array = array(
            'name'     => $filename,
            'tmp_name' => $tmp,
        );
        $id = media_handle_sideload($file_array, 0, sanitize_file_name(pathinfo($filename, PATHINFO_FILENAME)));
        if (is_wp_error($id)) {
            @unlink($tmp);
            $this->log[] = 'Media error: ' . $id->get_error_message();
            return 0;
        }
        return (int) $id;
    }

    private function import_remote_url($url, $title) {
        $tmp = download_url($url, 30);
        if (is_wp_error($tmp)) {
            $this->log[] = 'Download failed: ' . $url;
            return 0;
        }
        $file_array = array(
            'name'     => sanitize_file_name($title) . '.jpg',
            'tmp_name' => $tmp,
        );
        $id = media_handle_sideload($file_array, 0, $title);
        if (is_wp_error($id)) {
            @unlink($tmp);
            return 0;
        }
        return (int) $id;
    }

    private function img_block($media_key, $alt) {
        $url = isset($this->media[$media_key]) ? $this->media[$media_key] : '';
        if (!$url) {
            return '';
        }
        return '<!-- wp:image {"sizeSlug":"large","className":"demo-hero-img"} -->
<figure class="wp-block-image size-large demo-hero-img"><img src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '"/></figure>
<!-- /wp:image -->';
    }

    private function video_block() {
        $src = 'https://assets.mixkit.co/videos/preview/mixkit-abstract-technology-network-background-27447-large.mp4';
        return '<!-- wp:group {"className":"demo-video card glass"} -->
<div class="wp-block-group demo-video card glass"><h3>Product Demo Reel</h3>
<!-- wp:video -->
<figure class="wp-block-video"><video controls src="' . esc_url($src) . '"></video></figure>
<!-- /wp:video -->
<p>Replace this clip with your own showreel or case-study video in the editor.</p></div>
<!-- /wp:group -->';
    }

    private function import_pages() {
        $home = function_exists( 'aetheris_get_home_page_block_content' )
            ? aetheris_get_home_page_block_content()
            : '<!-- wp:pattern {"slug":"aetheris/full-layout"} /-->';

        $services_hub = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Services</h1>
<p class="has-text-align-center page-lead">Strategy, design, engineering, and AI — one partner from prototype to scale.</p>
' . $this->img_block( 'ai_dashboard', 'Aetheris services dashboard' ) . '
<div class="home-mosaic page-mosaic">
<div class="card card-accent card-span-4"><h3>Web development</h3><p>Marketing sites, headless WordPress, performance tuning, and secure hosting guidance.</p><p class="card-cta"><a href="/services/web-development/">Web development →</a></p></div>
<div class="card card-gradient card-span-4"><h3>AI automation</h3><p>Chat agents, workflow bots, CRM integrations, and Gemini/OpenAI connected experiences.</p><p class="card-cta"><a href="/services/ai-automation/">AI automation →</a></p></div>
<div class="card card-outline card-span-4"><h3>Cloud &amp; APIs</h3><p>REST/GraphQL APIs, observability, CI/CD, and cloud deployments on AWS/GCP.</p><p class="card-cta"><a href="/services/cloud-apis/">Cloud &amp; APIs →</a></p></div>
<div class="card card-strip card-span-12"><span>Discovery · Design · Build · Launch</span><strong>One team across the stack</strong></div>
</div>'
        );

        $web_dev = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Web development</h1>
<p class="has-text-align-center">High-performance websites and product marketing experiences built on modern WordPress.</p>
' . $this->img_block( 'portfolio_2', 'Web project showcase' ) . '
<div class="home-mosaic page-mosaic">
<div class="card card-minimal card-span-7"><h3>What you get</h3><p>Custom block themes, editor training, Core Web Vitals optimization, and analytics setup.</p></div>
<div class="card card-stat card-span-5"><p class="stat-label">Typical timeline</p><p class="stat-glow-small">4–8 wks</p><p>Discovery → design system → build → launch with documentation.</p></div>
</div>'
        );

        $ai_auto = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">AI automation</h1>
<p class="has-text-align-center">Practical AI features customers actually use — not demos that never ship.</p>
' . $this->img_block( 'ai_dashboard', 'AI automation console' ) . '
<div class="home-mosaic page-mosaic">
<div class="card card-gradient card-span-6"><h3>Use cases</h3><p>Support copilots, lead qualification, knowledge search, and internal ops assistants.</p></div>
<div class="card card-outline card-span-6"><h3>Compliance</h3><p>Prompt logging, rate limits, PII redaction patterns, and human handoff flows.</p></div>
</div>'
        );

        $cloud = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Cloud &amp; APIs</h1>
<p class="has-text-align-center">Back-end systems that power your software and website experiences.</p>
' . $this->img_block( 'neural_processor', 'Platform architecture' ) . '
<div class="home-mosaic page-mosaic">
<div class="card card-accent card-span-5"><h3>Integrations</h3><p>Stripe, HubSpot, Salesforce, Slack, and custom webhooks.</p></div>
<div class="card card-stat card-span-7"><p class="stat-label">Reliability</p><p class="stat-glow-small">99.9%</p><p>Monitoring, staged rollouts, and uptime targets on managed stacks.</p></div>
</div>'
        );

        $software = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Custom software</h1>
<p class="has-text-align-center">We build SaaS products, client portals, and internal tools with maintainable architectures.</p>
' . $this->img_block( 'neural_processor', 'Software platform' ) . '
' . $this->video_block() . '
<div class="home-mosaic page-mosaic">
<div class="card card-outline card-span-6"><h3>Product engineering</h3><p>Roadmap delivery, modular codebases, automated tests, and clear documentation.</p></div>
<div class="card card-gradient card-span-6"><h3>Technologies</h3><p>PHP/WordPress, Node, Python services, PostgreSQL, Redis, and containerized deploys.</p></div>
</div>'
        );

        $about = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">About us</h1>
<p class="has-text-align-center">Aetheris is a software &amp; web studio focused on AI-ready products for growing companies.</p>
' . $this->img_block( 'about_team', 'Aetheris team' ) . '
<div class="home-mosaic page-mosaic">
<div class="card card-accent card-span-6"><h3>How we work</h3><p>Fixed-scope sprints or retained teams. Weekly demos, transparent budgets, no black boxes.</p></div>
<div class="card card-minimal card-span-6"><h3>Who we help</h3><p>SaaS founders, agencies, and IT leaders modernizing legacy stacks with AI layers.</p></div>
</div>'
        );

        $portfolio_page = $this->wrap_main(
            function_exists( 'aetheris_work_sections_html' )
                ? aetheris_work_sections_html()
                : '<h1>Client work</h1>'
        );

        $pricing = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Pricing</h1>
<p class="has-text-align-center">Transparent starting points — final quotes after a short discovery call.</p>
<div class="home-mosaic page-mosaic pricing-mosaic">
<div class="card card-outline pricing-tier card-span-4"><h3>Website launch</h3><p class="stat-glow-small">from $4k</p><p>Up to 6 pages, custom theme, SEO basics, analytics, 30-day support.</p></div>
<div class="card card-gradient pricing-tier card-span-4"><h3>Software MVP</h3><p class="stat-glow-small">from $12k</p><p>Auth, core features, admin panel, API, staging + production deploy.</p></div>
<div class="card card-stat pricing-tier card-span-4"><p class="stat-label">AI retainer</p><p class="stat-glow-small">$3k/mo</p><p>Model integration, prompt tuning, monitoring, and feature iterations.</p></div>
</div>'
        );

        $contact = $this->wrap_main(
            function_exists( 'aetheris_contact_sections_html' )
                ? aetheris_contact_sections_html()
                : '<h1>Contact</h1><p>hello@aetheris.ai</p>'
        );

        $pages = array(
            array( 'key' => 'home', 'title' => 'Home', 'slug' => 'home', 'content' => $home, 'is_home' => true, 'menu_order' => 0 ),
            array( 'key' => 'services', 'title' => 'Services', 'slug' => 'services', 'content' => $services_hub, 'menu_order' => 1 ),
            array( 'key' => 'web-dev', 'title' => 'Web development', 'slug' => 'services/web-development', 'content' => $web_dev, 'parent' => 'services' ),
            array( 'key' => 'ai-auto', 'title' => 'AI automation', 'slug' => 'services/ai-automation', 'content' => $ai_auto, 'parent' => 'services' ),
            array( 'key' => 'cloud', 'title' => 'Cloud & APIs', 'slug' => 'services/cloud-apis', 'content' => $cloud, 'parent' => 'services' ),
            array( 'key' => 'software', 'title' => 'Software', 'slug' => 'software', 'content' => $software, 'menu_order' => 2 ),
            array( 'key' => 'work', 'title' => 'Work', 'slug' => 'work', 'content' => $portfolio_page, 'menu_order' => 3 ),
            array( 'key' => 'about', 'title' => 'About', 'slug' => 'about', 'content' => $about, 'menu_order' => 4 ),
            array( 'key' => 'insights', 'title' => 'Insights', 'slug' => 'insights', 'content' => $this->wrap_main( '<h1 class="has-text-align-center" style="font-size:3.5rem">Insights</h1><p class="has-text-align-center">Articles on software delivery, WordPress, and applied AI.</p>' ), 'menu_order' => 5 ),
            array( 'key' => 'pricing', 'title' => 'Pricing', 'slug' => 'pricing', 'content' => $pricing, 'menu_order' => 6 ),
            array( 'key' => 'contact', 'title' => 'Contact', 'slug' => 'contact', 'content' => $contact, 'menu_order' => 7 ),
        );

        $map = array();
        foreach ( $pages as $page ) {
            $parent_id = 0;
            if ( ! empty( $page['parent'] ) && isset( $map[ $page['parent'] ] ) ) {
                $parent_id = $map[ $page['parent'] ];
            }
            $id = $this->upsert_page( $page['title'], $page['slug'], $page['content'], $parent_id );
            if ( is_wp_error( $id ) ) {
                $this->log[] = 'Failed page: ' . $page['title'] . ' — ' . $id->get_error_message();
                continue;
            }
            if ( ! $id ) {
                $this->log[] = 'Failed page: ' . $page['title'];
                continue;
            }
            $map[ $page['key'] ] = $id;
            if ( ! empty( $page['is_home'] ) ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $id );
            }
            $this->log[] = 'Page: ' . $page['title'];
        }
        return $map;
    }

    private function create_classic_menu( $map ) {
        if ( empty( $map ) ) {
            $this->log[] = 'Menu skipped: no pages imported.';
            return;
        }

        if ( ! function_exists( 'wp_create_nav_menu' ) ) {
            require_once ABSPATH . 'wp-admin/includes/nav-menu.php';
        }

        $menu_name = 'Aetheris Primary';
        $menu_obj  = wp_get_nav_menu_object( $menu_name );

        if ( $menu_obj ) {
            $menu_id = (int) $menu_obj->term_id;
            $items   = wp_get_nav_menu_items( $menu_id );
            if ( $items ) {
                foreach ( $items as $item ) {
                    wp_delete_post( (int) $item->ID, true );
                }
            }
        } else {
            $menu_id = wp_create_nav_menu( $menu_name );
            if ( is_wp_error( $menu_id ) ) {
                $this->log[] = 'Menu error: ' . $menu_id->get_error_message();
                return;
            }
        }

        $add_page = function ( $key, $parent = 0, $title = '' ) use ( $map, $menu_id ) {
            if ( empty( $map[ $key ] ) ) {
                return 0;
            }
            $item_id = wp_update_nav_menu_item(
                $menu_id,
                0,
                array(
                    'menu-item-title'     => $title ? $title : get_the_title( $map[ $key ] ),
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => (int) $map[ $key ],
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-parent-id' => (int) $parent,
                )
            );
            return is_wp_error( $item_id ) ? 0 : (int) $item_id;
        };

        $add_custom = function ( $title, $parent = 0 ) use ( $menu_id ) {
            $item_id = wp_update_nav_menu_item(
                $menu_id,
                0,
                array(
                    'menu-item-title'  => $title,
                    'menu-item-url'    => '#',
                    'menu-item-type'   => 'custom',
                    'menu-item-status' => 'publish',
                    'menu-item-parent-id' => (int) $parent,
                )
            );
            return is_wp_error( $item_id ) ? 0 : (int) $item_id;
        };

        $add_page( 'home', 0, 'Home' );
        $services_parent = $add_page( 'services', 0, 'Services' );
        $add_page( 'web-dev', $services_parent );
        $add_page( 'ai-auto', $services_parent );
        $add_page( 'cloud', $services_parent );
        $add_page( 'software' );
        $add_page( 'work' );
        $company_parent = $add_custom( 'Company' );
        $add_page( 'about', $company_parent );
        $add_page( 'insights', $company_parent );
        $add_page( 'pricing' );
        $add_page( 'contact' );

        set_theme_mod(
            'nav_menu_locations',
            array_merge(
                (array) get_theme_mod( 'nav_menu_locations', array() ),
                array( 'aetheris-primary' => $menu_id )
            )
        );
        update_option( 'aetheris_primary_menu_id', $menu_id );
        $this->log[] = 'Classic menu created (' . $menu_name . ', ID ' . $menu_id . ').';
    }

    private function refresh_home_page( $map ) {
        if ( empty( $map['home'] ) || ! function_exists( 'aetheris_get_home_page_block_content' ) ) {
            return;
        }
        update_option( 'aetheris_demo_image_urls', $this->media );
        $updated = wp_update_post(
            array(
                'ID'           => (int) $map['home'],
                'post_content' => aetheris_get_home_page_block_content(),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'Home refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'Home updated with video, gallery, and interactive sections.';
    }

    private function refresh_contact_page( $map ) {
        if ( empty( $map['contact'] ) || ! function_exists( 'aetheris_contact_sections_html' ) ) {
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => (int) $map['contact'],
                'post_content' => $this->wrap_main( aetheris_contact_sections_html() ),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'Contact refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'Contact page upgraded with form and rich layout.';
    }

    private function refresh_work_page( $map ) {
        if ( empty( $map['work'] ) || ! function_exists( 'aetheris_work_sections_html' ) ) {
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => (int) $map['work'],
                'post_content' => $this->wrap_main( aetheris_work_sections_html() ),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'Work page refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'Work page updated with client quotes and case studies.';
    }

    private function portfolio_grid_preview() {
        $keys = array('portfolio_1', 'portfolio_2', 'portfolio_3', 'portfolio_4');
        $html = '<div class="wp-block-columns bento-grid portfolio-grid">';
        $titles = array('Nexus Banking AI', 'Retail Agent Hub', 'Health Analytics', 'SaaS Onboarding');
        foreach ($keys as $i => $key) {
            $url = isset($this->media[$key]) ? $this->media[$key] : '';
            if (!$url) continue;
            $styles = array( 'card-accent', 'card-gradient', 'card-outline', 'card-minimal' );
            $style  = $styles[ $i % count( $styles ) ];
            $html  .= '<div class="wp-block-column"><div class="card ' . esc_attr( $style ) . '"><img src="' . esc_url($url) . '" alt=""/><h3>' . esc_html($titles[$i]) . '</h3><p>End-to-end software &amp; web delivery — replace with your client story.</p></div></div>';
        }
        $html .= '</div>';
        return $html;
    }

    private function wrap_main($inner) {
        return '<!-- wp:group {"tagName":"main","className":"aetheris-main","layout":{"type":"constrained"}} -->
<main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div>' . $inner . '</main>
<!-- /wp:group -->';
    }

    private function upsert_page( $title, $slug, $content, $parent_id = 0 ) {
        $existing = get_page_by_path( $slug );
        $leaf     = basename( $slug );
        $data     = array(
            'post_title'   => $title,
            'post_name'    => $leaf,
            'post_content' => $content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_parent'  => (int) $parent_id,
        );
        if ( $existing ) {
            $data['ID'] = $existing->ID;
            return wp_update_post( $data );
        }
        return wp_insert_post( $data );
    }

    private function import_portfolio_projects() {
        $projects = array(
            array('title' => 'Nexus Banking AI', 'slug' => 'nexus-banking', 'img' => 'portfolio_1', 'excerpt' => 'Conversational banking agent with live fraud signals.'),
            array('title' => 'Retail Agent Hub', 'slug' => 'retail-agent', 'img' => 'portfolio_2', 'excerpt' => 'Omnichannel sales copilot for enterprise retail.'),
            array('title' => 'Health Analytics Cloud', 'slug' => 'health-analytics', 'img' => 'portfolio_3', 'excerpt' => 'Predictive triage dashboards with HIPAA-ready APIs.'),
            array('title' => 'SaaS Onboarding Neural UI', 'slug' => 'saas-onboarding', 'img' => 'portfolio_4', 'excerpt' => 'Adaptive onboarding that rewrites UI per user segment.'),
            array('title' => 'Synapse Processor Platform', 'slug' => 'synapse-processor', 'img' => 'neural_processor', 'excerpt' => 'Hardware-adjacent AI control plane.'),
            array('title' => 'Aurora Command Center', 'slug' => 'aurora-command', 'img' => 'ai_dashboard', 'excerpt' => 'Glass dashboard for multi-model observability.'),
        );

        foreach ($projects as $p) {
            $content = '<!-- wp:paragraph --><p>' . esc_html($p['excerpt']) . '</p><!-- /wp:paragraph -->
' . $this->img_block($p['img'], $p['title']) . '
<!-- wp:paragraph --><p><strong>Client:</strong> Demo Corp<br><strong>Services:</strong> Software, Website, AI Integration<br><strong>Results:</strong> +40% engagement, -30% support load (sample metrics).</p><!-- /wp:paragraph -->';

            $existing = get_posts(array('name' => $p['slug'], 'post_type' => 'aetheris_project', 'posts_per_page' => 1));
            $post_data = array(
                'post_title'   => $p['title'],
                'post_name'    => $p['slug'],
                'post_content' => $content,
                'post_excerpt' => $p['excerpt'],
                'post_status'  => 'publish',
                'post_type'    => 'aetheris_project',
            );
            if ($existing) {
                $post_data['ID'] = $existing[0]->ID;
                $id = wp_update_post($post_data);
            } else {
                $id = wp_insert_post($post_data);
            }

            $attach_id = $this->attachment_id_by_key($p['img']);
            if ($id && $attach_id) {
                set_post_thumbnail($id, $attach_id);
            }
            $this->log[] = 'Portfolio project: ' . $p['title'];
        }
    }

    private function attachment_id_by_key($key) {
        return isset($this->attachment_ids[$key]) ? (int) $this->attachment_ids[$key] : 0;
    }

    private function import_blog_posts() {
        $posts = array(
            array('title' => 'Why Agentic Websites Beat Static Landing Pages', 'slug' => 'agentic-websites', 'img' => 'blog_1'),
            array('title' => 'Building a Neural API in WordPress', 'slug' => 'neural-api-wordpress', 'img' => 'ai_dashboard'),
            array('title' => 'Glassmorphism UX Patterns for 2026', 'slug' => 'glassmorphism-2026', 'img' => 'portfolio_1'),
        );

        $ids = array();
        foreach ($posts as $p) {
            $content = '<!-- wp:paragraph --><p>This is demo blog content. Replace with your thought leadership, release notes, or SEO articles.</p><!-- /wp:paragraph -->'
                . $this->img_block($p['img'], $p['title']);

            $existing_posts = get_posts(array('name' => $p['slug'], 'post_type' => 'post', 'posts_per_page' => 1));
            $existing = !empty($existing_posts) ? $existing_posts[0] : null;
            $data = array(
                'post_title'   => $p['title'],
                'post_name'    => $p['slug'],
                'post_content' => $content,
                'post_status'  => 'publish',
                'post_type'    => 'post',
            );
            if ($existing) {
                $data['ID'] = $existing->ID;
                $id = wp_update_post($data);
            } else {
                $id = wp_insert_post($data);
            }
            $attach_id = $this->attachment_id_by_key($p['img']);
            if ($id && $attach_id) {
                set_post_thumbnail($id, $attach_id);
            }
            $ids[] = $id;
            $this->log[] = 'Blog post: ' . $p['title'];
        }

        if ( ! empty( $ids ) ) {
            $insights = get_page_by_path( 'insights' );
            if ( $insights ) {
                update_option( 'page_for_posts', $insights->ID );
                $this->log[] = 'Posts page set to Insights';
            }
        }
    }

    private function ensure_reading_settings() {
        $home = get_page_by_path('home');
        if ($home) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home->ID);
        }
    }
}