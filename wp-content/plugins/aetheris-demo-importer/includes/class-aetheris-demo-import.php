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

    /** @var bool */
    private $overwrite_page_content = false;

    /**
     * @param array<string, mixed> $args overwrite_page_content bool
     * @return string[]
     */
    public function run( $args = array() ) {
        $this->overwrite_page_content = ! empty( $args['overwrite_page_content'] );
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

        $this->log[] = 'Starting full portfolio demo import…';
        if ( $this->overwrite_page_content ) {
            $this->log[] = 'Page content will be replaced with demo HTML.';
        } else {
            $this->log[] = 'Existing page content will be kept (only empty pages get demo HTML).';
        }

        $this->cleanup_legacy_dummy_content();
        $this->import_all_media();
        $page_map = $this->import_pages();
        $this->create_classic_menu( $page_map );
        $this->refresh_home_page( $page_map );
        $this->refresh_contact_page( $page_map );
        $this->refresh_work_page( $page_map );
        $this->refresh_services_pages( $page_map );
        $this->refresh_software_page( $page_map );
        $this->refresh_about_page( $page_map );
        $this->refresh_pricing_page( $page_map );
        $this->refresh_legal_pages( $page_map );
        $this->import_portfolio_projects();
        $this->import_blog_posts();
        $this->ensure_reading_settings();
        $this->refresh_site_branding();

        flush_rewrite_rules();
        update_option('aetheris_demo_imported', time());

        $this->log[] = 'Done. Visit your homepage and /portfolio/ archive.';
        $this->log[] = 'Tip: Activate Aetheris AI Core, Hyper-Brain (optional), Chatbot, and Advertise for AI, chat, and sponsored placements.';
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
        $demo_video = 'https://assets.mixkit.co/videos/preview/mixkit-abstract-technology-network-background-27447-large.mp4';
        update_option( 'aetheris_demo_video_url', $demo_video );
        if ( function_exists( 'aetheris_sanitize_globals_settings' ) && function_exists( 'aetheris_get_globals' ) ) {
            $globals = aetheris_get_globals();
            $globals['showreel_url'] = $demo_video;
            $globals['showreel_id']  = 0;
            update_option( 'aetheris_globals_settings', aetheris_sanitize_globals_settings( $globals ) );
        }
    }

    /**
     * @param int $page_id Page ID.
     */
    private function should_replace_page_content( $page_id ) {
        if ( $this->overwrite_page_content ) {
            return true;
        }
        $post = get_post( $page_id );
        if ( ! $post || 'page' !== $post->post_type ) {
            return true;
        }
        return trim( (string) $post->post_content ) === '';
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
            function_exists( 'aetheris_services_hub_sections_html' )
                ? aetheris_services_hub_sections_html()
                : '<h1>Services</h1>'
        );

        $web_dev = $this->wrap_main(
            function_exists( 'aetheris_service_detail_sections_html' )
                ? aetheris_service_detail_sections_html( 'web-development' )
                : '<h1>Web development</h1>'
        );

        $ai_auto = $this->wrap_main(
            function_exists( 'aetheris_service_detail_sections_html' )
                ? aetheris_service_detail_sections_html( 'ai-automation' )
                : '<h1>AI automation</h1>'
        );

        $cloud = $this->wrap_main(
            function_exists( 'aetheris_service_detail_sections_html' )
                ? aetheris_service_detail_sections_html( 'cloud-apis' )
                : '<h1>Cloud &amp; APIs</h1>'
        );

        $software = $this->wrap_main(
            function_exists( 'aetheris_software_sections_html' )
                ? aetheris_software_sections_html()
                : '<h1>Custom software</h1>'
        );

        $about = $this->wrap_main(
            function_exists( 'aetheris_about_sections_html' )
                ? aetheris_about_sections_html()
                : '<h1>About us</h1>'
        );

        $portfolio_page = $this->wrap_main(
            function_exists( 'aetheris_work_sections_html' )
                ? aetheris_work_sections_html()
                : '<h1>Client work</h1>'
        );

        $pricing = $this->wrap_main(
            function_exists( 'aetheris_pricing_sections_html' )
                ? aetheris_pricing_sections_html()
                : '<h1>Pricing</h1>'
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
            array( 'key' => 'pricing', 'title' => 'Pricing', 'slug' => 'pricing', 'content' => $pricing, 'menu_order' => 5 ),
            array( 'key' => 'contact', 'title' => 'Contact', 'slug' => 'contact', 'content' => $contact, 'menu_order' => 7 ),
            array(
                'key'     => 'privacy',
                'title'   => 'Privacy policy',
                'slug'    => 'privacy-policy',
                'content' => $this->wrap_main(
                    function_exists( 'aetheris_privacy_policy_sections_html' )
                        ? aetheris_privacy_policy_sections_html()
                        : '<h1>Privacy policy</h1>'
                ),
                'menu_order' => 90,
            ),
            array(
                'key'     => 'copyright',
                'title'   => 'Copyright',
                'slug'    => 'copyright',
                'content' => $this->wrap_main(
                    function_exists( 'aetheris_copyright_sections_html' )
                        ? aetheris_copyright_sections_html()
                        : '<h1>Copyright</h1>'
                ),
                'menu_order' => 91,
            ),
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
        $page_id = (int) $map['home'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped home page content (already has editor content).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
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
        $page_id = (int) $map['contact'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped contact page content (preserved).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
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

    private function refresh_services_pages( $map ) {
        if ( ! function_exists( 'aetheris_services_hub_sections_html' ) ) {
            return;
        }
        $keys = array(
            'services' => 'aetheris_services_hub_sections_html',
            'web-dev'  => static function () {
                return aetheris_service_detail_sections_html( 'web-development' );
            },
            'ai-auto'  => static function () {
                return aetheris_service_detail_sections_html( 'ai-automation' );
            },
            'cloud'    => static function () {
                return aetheris_service_detail_sections_html( 'cloud-apis' );
            },
        );
        foreach ( $keys as $map_key => $callback ) {
            if ( empty( $map[ $map_key ] ) ) {
                continue;
            }
            $page_id = (int) $map[ $map_key ];
            if ( ! $this->should_replace_page_content( $page_id ) ) {
                $this->log[] = 'Skipped services page content: ' . $map_key;
                continue;
            }
            $html = is_string( $callback ) ? call_user_func( $callback ) : $callback();
            $updated = wp_update_post(
                array(
                    'ID'           => $page_id,
                    'post_content' => $this->wrap_main( $html ),
                ),
                true
            );
            if ( is_wp_error( $updated ) ) {
                $this->log[] = 'Services refresh failed (' . $map_key . '): ' . $updated->get_error_message();
            }
        }
        $this->log[] = 'Services hub and detail pages updated.';
    }

    private function refresh_site_branding() {
        update_option( 'blogdescription', 'Custom software & AI-powered websites' );
        if ( function_exists( 'aetheris_branding_defaults' ) && ! get_option( 'aetheris_branding_settings', false ) ) {
            update_option( 'aetheris_branding_settings', aetheris_branding_defaults() );
            $this->log[] = 'Header branding defaults stored (Aetheris Control → section 4).';
        }
        $this->log[] = 'Site tagline set for header wordmark (Settings → General).';
    }

    private function refresh_legal_pages( $map ) {
        if ( ! empty( $map['privacy'] ) && function_exists( 'aetheris_privacy_policy_sections_html' ) && $this->should_replace_page_content( (int) $map['privacy'] ) ) {
            wp_update_post(
                array(
                    'ID'           => (int) $map['privacy'],
                    'post_content' => $this->wrap_main( aetheris_privacy_policy_sections_html() ),
                )
            );
            update_option( 'wp_page_for_privacy_policy', (int) $map['privacy'] );
            $this->log[] = 'Privacy policy page published and linked in WordPress settings.';
        }
        if ( ! empty( $map['copyright'] ) && function_exists( 'aetheris_copyright_sections_html' ) && $this->should_replace_page_content( (int) $map['copyright'] ) ) {
            wp_update_post(
                array(
                    'ID'           => (int) $map['copyright'],
                    'post_content' => $this->wrap_main( aetheris_copyright_sections_html() ),
                )
            );
            $this->log[] = 'Copyright page published.';
        }
    }

    private function refresh_pricing_page( $map ) {
        if ( empty( $map['pricing'] ) || ! function_exists( 'aetheris_pricing_sections_html' ) ) {
            return;
        }
        $page_id = (int) $map['pricing'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped pricing page content (preserved).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
                'post_content' => $this->wrap_main( aetheris_pricing_sections_html() ),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'Pricing page refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'Pricing page updated with tiers and comparison table.';
    }

    private function refresh_about_page( $map ) {
        if ( empty( $map['about'] ) || ! function_exists( 'aetheris_about_sections_html' ) ) {
            return;
        }
        $page_id = (int) $map['about'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped about page content (preserved).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
                'post_content' => $this->wrap_main( aetheris_about_sections_html() ),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'About page refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'About page updated with studio story and team section.';
    }

    private function refresh_software_page( $map ) {
        if ( empty( $map['software'] ) || ! function_exists( 'aetheris_software_sections_html' ) ) {
            return;
        }
        $page_id = (int) $map['software'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped software page content (preserved).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
                'post_content' => $this->wrap_main( aetheris_software_sections_html() ),
            ),
            true
        );
        if ( is_wp_error( $updated ) ) {
            $this->log[] = 'Software page refresh failed: ' . $updated->get_error_message();
            return;
        }
        $this->log[] = 'Software page updated with detailed product content.';
    }

    private function refresh_work_page( $map ) {
        if ( empty( $map['work'] ) || ! function_exists( 'aetheris_work_sections_html' ) ) {
            return;
        }
        $page_id = (int) $map['work'];
        if ( ! $this->should_replace_page_content( $page_id ) ) {
            $this->log[] = 'Skipped work page content (preserved).';
            return;
        }
        $updated = wp_update_post(
            array(
                'ID'           => $page_id,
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
        if ( ! function_exists( 'aetheris_portfolio_project_catalog' ) ) {
            $this->log[] = 'Portfolio layout missing — activate Aetheris theme.';
            return;
        }

        $catalog = aetheris_portfolio_project_catalog();
        $known   = array_keys( $catalog );

        foreach ( $catalog as $slug => $p ) {
            $content = function_exists( 'aetheris_build_portfolio_project_content' )
                ? aetheris_build_portfolio_project_content( $slug )
                : '';

            $existing = get_posts(
                array(
                    'name'           => $slug,
                    'post_type'      => 'aetheris_project',
                    'posts_per_page' => 1,
                    'post_status'    => 'any',
                )
            );
            $post_data = array(
                'post_title'   => $p['title'],
                'post_name'    => $slug,
                'post_content' => $content,
                'post_excerpt' => $p['excerpt'],
                'post_status'  => 'publish',
                'post_type'    => 'aetheris_project',
            );
            if ( $existing ) {
                $post_data['ID'] = $existing[0]->ID;
                $id              = wp_update_post( $post_data );
            } else {
                $id = wp_insert_post( $post_data );
            }

            $attach_id = $this->attachment_id_by_key( $p['img'] );
            if ( $id && $attach_id ) {
                set_post_thumbnail( $id, $attach_id );
            }
            $this->log[] = 'Portfolio project: ' . $p['title'];
        }

        $this->remove_orphan_portfolio_projects( $known );
    }

    private function remove_orphan_portfolio_projects( $allowed_slugs ) {
        $orphans = get_posts(
            array(
                'post_type'      => 'aetheris_project',
                'posts_per_page' => -1,
                'post_status'    => 'any',
            )
        );
        foreach ( $orphans as $post ) {
            if ( in_array( $post->post_name, $allowed_slugs, true ) ) {
                continue;
            }
            wp_trash_post( $post->ID );
            $this->log[] = 'Removed old project: ' . $post->post_title;
        }
    }

    private function cleanup_legacy_dummy_content() {
        $page_slugs = array( 'sample-page', 'portfolio', 'project', 'demo', 'aetheris-demo', 'insights' );
        foreach ( $page_slugs as $slug ) {
            $page = get_page_by_path( $slug );
            if ( $page ) {
                wp_trash_post( $page->ID );
                $this->log[] = 'Removed legacy page: ' . $page->post_title;
            }
        }

        $hello = get_posts(
            array(
                'name'           => 'hello-world',
                'post_type'      => 'post',
                'posts_per_page' => 1,
            )
        );
        if ( $hello ) {
            wp_trash_post( $hello[0]->ID );
            $this->log[] = 'Removed default Hello world post.';
        }

        $old_nav = get_page_by_title( 'Aetheris Primary Nav', OBJECT, 'wp_navigation' );
        if ( $old_nav ) {
            wp_delete_post( $old_nav->ID, true );
            $this->log[] = 'Removed unused block navigation (classic menu in use).';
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
            update_option( 'page_for_posts', 0 );
            $this->log[] = 'Blog posts imported (no public Insights page; posts page unset).';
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