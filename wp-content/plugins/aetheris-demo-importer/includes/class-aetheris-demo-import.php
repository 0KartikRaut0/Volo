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

        $this->log[] = 'Starting full portfolio demo import…';

        $this->import_all_media();
        $this->import_pages();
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
        $home = '<!-- wp:pattern {"slug":"aetheris/full-layout"} /-->';

        $about = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">About Aetheris</h1>
<p class="has-text-align-center">We build agentic websites, neural software, and futuristic product experiences for AI-first brands.</p>
' . $this->img_block('about_team', 'Aetheris team') . '
<div class="wp-block-columns bento-grid"><div class="wp-block-column"><div class="card glass"><h3>Our Mission</h3><p>Make every interface sentient — navigation by intent, not menus.</p></div></div>
<div class="wp-block-column"><div class="card glass"><h3>Our Stack</h3><p>WordPress FSE, Gemini LLM, GSAP, glassmorphism, REST agent APIs.</p></div></div></div>'
        );

        $software = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Software Solutions</h1>
<p class="has-text-align-center">Multi-agent orchestration, inference pipelines, and enterprise neural APIs.</p>
' . $this->img_block('neural_processor', 'Neural processor') . '
' . $this->video_block() . '
<div class="wp-block-columns bento-grid"><div class="wp-block-column"><div class="card glass"><h3>Agent Framework</h3><p>Deploy coordinated AI workers for support, sales, and ops.</p></div></div>
<div class="wp-block-column"><div class="card glass"><h3>Neural APIs</h3><p>Sub-50ms gateways with usage analytics and guardrails.</p></div></div></div>'
        );

        $services = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Website &amp; AI Services</h1>
<p class="has-text-align-center">Agentic UI, design systems, performance, and WordPress engineering.</p>
' . $this->img_block('ai_dashboard', 'AI command dashboard') . '
<div class="wp-block-columns bento-grid"><div class="wp-block-column"><div class="card glass"><h3>Agentic UX</h3><p>Command bars, thought logs, voice intent, dynamic layouts.</p></div></div>
<div class="wp-block-column"><div class="card glass"><h3>Launch Packages</h3><p>From MVP to full portfolio + blog + demo importer in days.</p></div></div></div>'
        );

        $portfolio_page = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Portfolio</h1>
<p class="has-text-align-center">Featured client work — or browse the full <a href="' . esc_url(home_url('/portfolio/')) . '">project archive</a>.</p>
' . $this->portfolio_grid_preview() . '
'
        );

        $pricing = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Pricing</h1>
<div class="wp-block-columns bento-grid">
<div class="wp-block-column"><div class="card glass pricing-tier"><h3>Starter</h3><p class="stat-glow-small">$2.5k</p><p>Agentic landing + theme + core plugin.</p></div></div>
<div class="wp-block-column"><div class="card glass pricing-tier"><h3>Studio</h3><p class="stat-glow-small">$7.5k</p><p>Full portfolio, blog, demo package, Hyper-Brain.</p></div></div>
<div class="wp-block-column"><div class="card glass pricing-tier"><h3>Enterprise</h3><p class="stat-glow-small">Custom</p><p>Multi-site, SSO, private models, SLA.</p></div></div>
</div>'
        );

        $contact = $this->wrap_main(
            '<h1 class="has-text-align-center" style="font-size:3.5rem">Contact</h1>
<div class="card glass"><h3>Start a project</h3><p><strong>Email:</strong> hello@aetheris.ai<br><strong>Neural line:</strong> Use the command bar on the homepage — try &quot;contact&quot;.</p>
<p>Replace with your form plugin (Fluent, WPForms) or CRM embed.</p></div>'
        );

        $pages = array(
            array('title' => 'Home', 'slug' => 'home', 'content' => $home, 'is_home' => true),
            array('title' => 'About', 'slug' => 'about', 'content' => $about),
            array('title' => 'Portfolio', 'slug' => 'work', 'content' => $portfolio_page),
            array('title' => 'Software', 'slug' => 'software', 'content' => $software),
            array('title' => 'Services', 'slug' => 'services', 'content' => $services),
            array('title' => 'Pricing', 'slug' => 'pricing', 'content' => $pricing),
            array('title' => 'Contact', 'slug' => 'contact', 'content' => $contact),
        );

        foreach ($pages as $page) {
            $id = $this->upsert_page($page['title'], $page['slug'], $page['content']);
            if (!empty($page['is_home'])) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $id);
            }
            $this->log[] = 'Page: ' . $page['title'];
        }
    }

    private function portfolio_grid_preview() {
        $keys = array('portfolio_1', 'portfolio_2', 'portfolio_3', 'portfolio_4');
        $html = '<div class="wp-block-columns bento-grid portfolio-grid">';
        $titles = array('Nexus Banking AI', 'Retail Agent Hub', 'Health Analytics', 'SaaS Onboarding');
        foreach ($keys as $i => $key) {
            $url = isset($this->media[$key]) ? $this->media[$key] : '';
            if (!$url) continue;
            $html .= '<div class="wp-block-column"><div class="card glass"><img src="' . esc_url($url) . '" alt=""/><h3>' . esc_html($titles[$i]) . '</h3><p>Dummy case study — swap image &amp; copy.</p></div></div>';
        }
        $html .= '</div>';
        return $html;
    }

    private function wrap_main($inner) {
        return '<!-- wp:group {"tagName":"main","className":"aetheris-main","layout":{"type":"constrained"}} -->
<main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div>' . $inner . '</main>
<!-- /wp:group -->';
    }

    private function upsert_page($title, $slug, $content) {
        $existing = get_page_by_path($slug);
        $data = array(
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => $content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        );
        if ($existing) {
            $data['ID'] = $existing->ID;
            return wp_update_post($data);
        }
        return wp_insert_post($data);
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

        if (!empty($ids)) {
            $blog_page = $this->upsert_page('Insights', 'insights', $this->wrap_main(
                '<h1 class="has-text-align-center" style="font-size:3.5rem">Insights</h1>
<p class="has-text-align-center">Latest articles — assign this page under Settings → Reading if you want a posts page.</p>'
            ));
            update_option('page_for_posts', $blog_page);
            $this->log[] = 'Posts page set to Insights';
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