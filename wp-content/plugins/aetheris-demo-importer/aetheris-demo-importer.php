<?php
/**
 * Plugin Name: Aetheris Demo Importer
 * Description: One-click demo content for the Aetheris AI theme.
 * Version: 1.2.0
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

class Aetheris_Demo_Importer {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
    }

    public function add_menu() {
        add_submenu_page(
            'aetheris-control',
            'Demo Import',
            'Demo Import',
            'manage_options',
            'aetheris-demo-import',
            array($this, 'import_page_html')
        );
    }

    public function import_page_html() {
        if (isset($_POST['import_demo'])) {
            $this->run_import();
            echo '<div class="updated"><p>Demo content successfully initialized! Homepage and Menu have been configured.</p></div>';
        }
        ?>
        <div class="wrap" style="background: #030014; color: #fff; padding: 30px; border-radius: 20px;">
            <h1 style="color: #00d2ff;">Aetheris Demo Importer</h1>
            <p>Click below to generate all required pages, headers, and navigation menus.</p>
            <form method="post">
                <input type="submit" name="import_demo" class="button button-primary" style="background: #9d50bb !important; border: none; height: 50px; padding: 0 40px; font-size: 1.1rem; border-radius: 10px;" value="🚀 Launch Full Website">
            </form>
        </div>
        <?php
    }

    private function run_import() {
        $pages = [
            [
                'title'   => 'Neural Home',
                'slug'    => 'home',
                'content' => '<!-- wp:pattern {"slug":"aetheris/full-layout"} /-->',
                'is_home' => true
            ],
            [
                'title'   => 'Software Solutions',
                'slug'    => 'software',
                'content' => '<!-- wp:pattern {"slug":"aetheris/software"} /-->',
            ],
            [
                'title'   => 'Web Services',
                'slug'    => 'services',
                'content' => '<!-- wp:pattern {"slug":"aetheris/services"} /-->',
            ],
            [
                'title'   => 'Contact',
                'slug'    => 'contact',
                'content' => '<!-- wp:group {"tagName":"main","className":"aetheris-main"} --><main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div><div class="card glass"><h3>Ready to talk?</h3><p>Reach out via the Neural Interface or email us directly at hi@aetheris.ai</p></div></main><!-- /wp:group -->',
            ]
        ];

        $page_ids = [];

        foreach ($pages as $page) {
            $existing_page = get_page_by_path($page['slug']);
            if (!$existing_page) {
                $page_id = wp_insert_post([
                    'post_title'   => $page['title'],
                    'post_name'    => $page['slug'],
                    'post_content' => $page['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);
            } else {
                $page_id = $existing_page->ID;
                // Update content just in case
                wp_update_post([
                    'ID'           => $page_id,
                    'post_content' => $page['content']
                ]);
            }
            $page_ids[$page['slug']] = $page_id;

            if (!empty($page['is_home'])) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $page_id);
            }
        }

        // Create Navigation Menu (Classic or Block)
        $this->create_navigation($page_ids);

        flush_rewrite_rules();
    }

    private function create_navigation($page_ids) {
        // For Block Themes, we need to create a wp_navigation post type
        $nav_title = 'Main Navigation';
        $existing_nav = get_page_by_title($nav_title, OBJECT, 'wp_navigation');
        
        $nav_content = '';
        foreach ($page_ids as $slug => $id) {
            $nav_content .= sprintf(
                '<!-- wp:navigation-link {"label":"%s","type":"page","id":%d,"url":"%s","kind":"post-type"} /-->',
                get_the_title($id),
                $id,
                get_permalink($id)
            );
        }

        if (!$existing_nav) {
            wp_insert_post([
                'post_title'   => $nav_title,
                'post_content' => $nav_content,
                'post_status'  => 'publish',
                'post_type'    => 'wp_navigation',
            ]);
        } else {
            wp_update_post([
                'ID'           => $existing_nav->ID,
                'post_content' => $nav_content,
            ]);
        }
    }
}

new Aetheris_Demo_Importer();
