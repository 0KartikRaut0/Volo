<?php
/**
 * Plugin Name: Aetheris Demo Importer
 * Description: One-click demo content for the Aetheris AI theme.
 * Version: 1.0.0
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
            echo '<div class="updated"><p>Demo content successfully initialized!</p></div>';
        }
        ?>
        <div class="wrap" style="background: #030014; color: #fff; padding: 30px; border-radius: 20px;">
            <h1 style="color: #00d2ff;">Aetheris Demo Importer</h1>
            <p>Click below to generate all required pages for your AI website (Software, Services, etc.).</p>
            <form method="post">
                <input type="submit" name="import_demo" class="button button-primary" style="background: #9d50bb !important; border: none; height: 50px; padding: 0 40px; font-size: 1.1rem; border-radius: 10px;" value="🚀 Launch Demo Content">
            </form>
        </div>
        <?php
    }

    private function run_import() {
        $pages = [
            [
                'title'   => 'Neural Home',
                'content' => '<!-- wp:pattern {"slug":"aetheris/full-layout"} /-->',
                'is_home' => true
            ],
            [
                'title'   => 'Software Solutions',
                'content' => '<!-- wp:pattern {"slug":"aetheris/software"} /-->',
            ],
            [
                'title'   => 'Web Services',
                'content' => '<!-- wp:pattern {"slug":"aetheris/services"} /-->',
            ],
            [
                'title'   => 'Contact Interface',
                'content' => '<!-- wp:group {"tagName":"main","className":"aetheris-main"} --><main class="wp-block-group aetheris-main"><div class="aetheris-nebula"></div><div class="card glass"><h3>Ready to talk?</h3><p>Reach out via the Neural Interface or email us directly at hi@aetheris.ai</p></div></main><!-- /wp:group -->',
            ]
        ];

        foreach ($pages as $page) {
            $existing_page = get_page_by_title($page['title']);
            if (!$existing_page) {
                $page_id = wp_insert_post([
                    'post_title'   => $page['title'],
                    'post_content' => $page['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);

                if (!empty($page['is_home'])) {
                    update_option('page_on_front', $page_id);
                    update_option('show_on_front', 'page');
                }
            }
        }
    }
}

new Aetheris_Demo_Importer();
