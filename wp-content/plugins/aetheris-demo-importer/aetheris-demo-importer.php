<?php
/**
 * Plugin Name: Aetheris Demo Importer
 * Description: Full portfolio demo — pages, media, videos, projects, and blog posts (swap dummy data for real).
 * Version: 2.5.6
 * Author: AI Assistant
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/includes/class-aetheris-demo-import.php';

class Aetheris_Demo_Importer_Plugin {
    public function __construct() {
        add_action('init', array($this, 'register_portfolio_cpt'));
        add_action( 'admin_menu', array( $this, 'add_menu' ), 100 );
    }

    public function register_portfolio_cpt() {
        register_post_type('aetheris_project', array(
            'labels' => array(
                'name'          => __('Portfolio Projects', 'aetheris'),
                'singular_name' => __('Project', 'aetheris'),
            ),
            'public'       => true,
            'has_archive'  => true,
            'rewrite'      => array(
                'slug'       => 'portfolio',
                'with_front' => false,
            ),
            'publicly_queryable' => true,
            'show_in_rest' => true,
            'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon'    => 'dashicons-portfolio',
        ));
    }

    public function add_menu() {
        $parent = 'aetheris-control';
        if ( ! isset( $GLOBALS['admin_page_hooks']['aetheris-control'] ) ) {
            $parent = 'tools.php';
        }
        add_submenu_page(
            $parent,
            'Demo Import',
            'Aetheris Demo Import',
            'manage_options',
            'aetheris-demo-import',
            array( $this, 'import_page_html' )
        );
    }

    public function import_page_html() {
        $log = array();
        if (isset($_POST['import_demo']) && check_admin_referer('aetheris_demo_import')) {
            $importer = new Aetheris_Demo_Import();
            $log = $importer->run();
        }
        ?>
        <div class="wrap" style="background:#030014;color:#fff;padding:30px;border-radius:16px;max-width:900px;">
            <h1 style="color:#00d2ff;">Aetheris Full Demo Package</h1>
            <p>Imports <strong>all portfolio pages</strong>, uploads <strong>images to Media Library</strong>, adds <strong>demo videos</strong>, <strong>6 projects</strong>, and <strong>3 blog posts</strong>. Replace text/images later — structure stays.</p>
            <form method="post">
                <?php wp_nonce_field('aetheris_demo_import'); ?>
                <input type="submit" name="import_demo" class="button button-primary" value="🚀 Import Full Portfolio Demo" style="background:#9d50bb;border:none;height:48px;padding:0 32px;font-size:1rem;border-radius:8px;">
            </form>
            <?php if (!empty($log)) : ?>
                <ul style="margin-top:24px;opacity:.85;line-height:1.8;">
                    <?php foreach ($log as $line) : ?>
                        <li><?php echo esc_html($line); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <?php
    }
}

new Aetheris_Demo_Importer_Plugin();