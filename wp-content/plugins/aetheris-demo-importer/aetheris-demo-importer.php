<?php
/**
 * Plugin Name: Aetheris Demo Importer
 * Description: One-click demo content for the Aetheris AI theme.
 * Version: 1.1.0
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
            echo '<div class="updated"><p>Demo content successfully initialized! Your homepage has been set to "Neural Home".</p></div>';
        }
        ?>
        <div class="wrap" style="background: #030014; color: #fff; padding: 30px; border-radius: 20px;">
            <h1 style="color: #00d2ff;">Aetheris Demo Importer</h1>
            <p>Click below to generate all required pages and set them live instantly.</p>
            <form method="post">
                <input type="submit" name="import_demo" class="button button-primary" style="background: #9d50bb !important; border: none; height: 50px; padding: 0 40px; font-size: 1.1rem; border-radius: 10px;" value="🚀 Launch Demo Content">
            </form>
            
            <div style="margin-top: 20px; opacity: 0.6; font-size: 0.9rem;">
                <strong>Created Pages:</strong> Neural Home, Software Solutions, Web Services, Contact Interface.
            </div>
        </div>
        <?php
    }

    private function run_import() {
        $pages = [
            [
                'title'   => 'Neural Home',
                'slug'    => 'neural-home',
                'content' => '<!-- wp:pattern {"slug":"aetheris/full-layout"} /-->',
                'is_home' => true
            ],
            [
                'title'   => 'Software Solutions',
                'slug'    => 'software-solutions',
                'content' => '<!-- wp:pattern {"slug":"aetheris/software"} /-->',
            ],
            [
                'title'   => 'Web Services',
                'slug'    => 'web-services',
                'content' => '<!-- wp:pattern {"slug":"aetheris/services"} /-->',
            ],
            [
                'title'   => 'Contact Interface',
                'slug'    => 'contact-interface',
                'content' => '<!-- wp:group {"tagName":"main","className":"aetheris-main"} --><main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div><div class="card glass"><h3>Ready to talk?</h3><p>Reach out via the Neural Interface or email us directly at hi@aetheris.ai</p></div></main><!-- /wp:group -->',
            ]
        ];

        foreach ($pages as $page) {
            // Check if page exists by SLUG to be more accurate
            $existing_page = get_posts([
                'name'        => $page['slug'],
                'post_type'   => 'page',
                'post_status' => 'publish',
                'numberposts' => 1
            ]);

            if (empty($existing_page)) {
                $page_id = wp_insert_post([
                    'post_title'   => $page['title'],
                    'post_name'    => $page['slug'],
                    'post_content' => $page['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);
            } else {
                $page_id = $existing_page[0]->ID;
            }

            // Force homepage setting
            if (!empty($page['is_home']) && $page_id) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $page_id);
            }
        }

        // Force a rewrite rules flush to ensure links work
        flush_rewrite_rules();
    }
}

new Aetheris_Demo_Importer();
