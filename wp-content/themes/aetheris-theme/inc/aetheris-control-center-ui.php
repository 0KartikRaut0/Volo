<?php
/**
 * Control Center — tabbed Site appearance (header / loader / background).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aetheris_cc_admin_ui_assets( $hook ) {
	if ( 'toplevel_page_aetheris-control' !== $hook ) {
		return;
	}
	wp_enqueue_style(
		'aetheris-cc-ui',
		get_template_directory_uri() . '/css/control-center-ui.css',
		array(),
		'3.8.1'
	);
	wp_enqueue_script(
		'aetheris-cc-ui',
		get_template_directory_uri() . '/js/control-center-tabs.js',
		array( 'jquery' ),
		'3.8.1',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_cc_admin_ui_assets', 15 );

/**
 * Main appearance block with carousel-style tabs.
 */
function aetheris_cc_render_appearance_hub() {
	$active = isset( $_GET['appearance_tab'] ) ? sanitize_key( wp_unslash( $_GET['appearance_tab'] ) ) : 'header'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$tabs   = array(
		'header'     => array(
			'label' => 'Header',
			'desc'  => 'Logo, name & tagline in the top menu bar',
		),
		'loader'     => array(
			'label' => 'Opening loader',
			'desc'  => 'Splash screen when someone first opens the site',
		),
		'background' => array(
			'label' => 'Background',
			'desc'  => 'Company image behind all pages',
		),
	);
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'header';
	}
	?>
	<div class="aetheris-cc-section aetheris-cc-appearance" id="aetheris-site-appearance">
		<h2 class="aetheris-cc-section-title">4. Site appearance</h2>
		<p class="aetheris-cc-intro">Three separate areas — pick one topic. All changes save together when you click <strong>Update Neural Core</strong> at the bottom.</p>

		<div class="aetheris-cc-carousel" data-active="<?php echo esc_attr( $active ); ?>">
			<div class="aetheris-cc-tabnav" role="tablist" aria-label="Site appearance">
				<?php foreach ( $tabs as $id => $tab ) : ?>
					<button type="button" role="tab" class="aetheris-cc-tab<?php echo $active === $id ? ' is-active' : ''; ?>"
						id="aetheris-cc-tab-<?php echo esc_attr( $id ); ?>"
						aria-selected="<?php echo $active === $id ? 'true' : 'false'; ?>"
						aria-controls="aetheris-cc-panel-<?php echo esc_attr( $id ); ?>"
						data-tab="<?php echo esc_attr( $id ); ?>">
						<span class="aetheris-cc-tab-label"><?php echo esc_html( $tab['label'] ); ?></span>
						<span class="aetheris-cc-tab-desc"><?php echo esc_html( $tab['desc'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="aetheris-cc-tabpanels">
				<div id="aetheris-cc-panel-header" class="aetheris-cc-panel<?php echo 'header' === $active ? ' is-active' : ''; ?>" role="tabpanel" aria-labelledby="aetheris-cc-tab-header" <?php echo 'header' === $active ? '' : 'hidden'; ?>>
					<?php aetheris_cc_render_header_panel(); ?>
				</div>
				<div id="aetheris-cc-panel-loader" class="aetheris-cc-panel<?php echo 'loader' === $active ? ' is-active' : ''; ?>" role="tabpanel" aria-labelledby="aetheris-cc-tab-loader" <?php echo 'loader' === $active ? '' : 'hidden'; ?>>
					<?php aetheris_cc_render_loader_panel(); ?>
				</div>
				<div id="aetheris-cc-panel-background" class="aetheris-cc-panel<?php echo 'background' === $active ? ' is-active' : ''; ?>" role="tabpanel" aria-labelledby="aetheris-cc-tab-background" <?php echo 'background' === $active ? '' : 'hidden'; ?>>
					<?php aetheris_cc_render_background_panel(); ?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'aetheris_control_center_appearance', 'aetheris_cc_render_appearance_hub' );

/**
 * @param string $title Card title.
 * @param string $hint Optional helper text.
 */
function aetheris_cc_card_open( $title, $hint = '' ) {
	echo '<div class="aetheris-cc-card"><h3 class="aetheris-cc-card-title">' . esc_html( $title ) . '</h3>';
	if ( $hint ) {
		echo '<p class="aetheris-cc-hint">' . esc_html( $hint ) . '</p>';
	}
	echo '<table class="form-table aetheris-cc-table">';
}

function aetheris_cc_card_close() {
	echo '</table></div>';
}