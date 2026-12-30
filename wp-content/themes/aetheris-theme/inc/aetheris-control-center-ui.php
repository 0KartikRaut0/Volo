<?php
/**
 * Control Center — full dashboard UI (theme).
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
		'3.8.3'
	);
	wp_enqueue_script(
		'aetheris-cc-ui',
		get_template_directory_uri() . '/js/control-center-tabs.js',
		array( 'jquery' ),
		'3.8.3',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_cc_admin_ui_assets', 15 );

/**
 * Full Control Center page.
 */
function aetheris_cc_render_dashboard() {
	$main_active = isset( $_GET['cc_tab'] ) ? sanitize_key( wp_unslash( $_GET['cc_tab'] ) ) : 'experience'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$main_tabs   = array(
		'site'       => array(
			'label' => 'Site content & links',
			'desc'  => 'Social URLs, showreel, where to edit pages',
		),
		'experience' => array(
			'label' => 'Visitor experience',
			'desc'  => 'Side log, voice mic, background motion',
		),
		'ai'         => array(
			'label' => 'AI assistant',
			'desc'  => 'Command bar brain & API key',
		),
		'appearance' => array(
			'label' => 'Site appearance',
			'desc'  => 'Header, loader, background image',
		),
	);
	if ( ! isset( $main_tabs[ $main_active ] ) ) {
		$main_active = 'experience';
	}

	settings_errors( 'aetheris_cc_settings' );
	?>
	<div class="wrap aetheris-cc-wrap">
		<header class="aetheris-cc-header">
			<h1>Aetheris Control Center</h1>
			<p class="aetheris-cc-tagline">Globals (social, video, branding) live here. Page text and images live in <strong>Pages</strong> and <strong>Portfolio Projects</strong> in the block editor.</p>
		</header>

		<form method="post" action="options.php" class="aetheris-cc-form">
			<?php settings_fields( 'aetheris_cc_settings' ); ?>

			<div class="aetheris-cc-save-hint">
				<span>Changes are not live until you save.</span>
				<?php submit_button( 'Save all settings', 'primary', 'submit', false ); ?>
			</div>

			<div class="aetheris-cc-carousel aetheris-cc-carousel--main" id="aetheris-control-top" data-group="main" data-url-param="cc_tab" data-active="<?php echo esc_attr( $main_active ); ?>">
				<div class="aetheris-cc-tabnav aetheris-cc-tabnav--main" role="tablist" aria-label="Control Center sections">
					<?php foreach ( $main_tabs as $id => $tab ) : ?>
						<button type="button" role="tab" class="aetheris-cc-tab<?php echo $main_active === $id ? ' is-active' : ''; ?>"
							id="aetheris-cc-main-tab-<?php echo esc_attr( $id ); ?>"
							aria-selected="<?php echo $main_active === $id ? 'true' : 'false'; ?>"
							aria-controls="aetheris-cc-panel-<?php echo esc_attr( $id ); ?>"
							data-tab="<?php echo esc_attr( $id ); ?>">
							<span class="aetheris-cc-tab-label"><?php echo esc_html( $tab['label'] ); ?></span>
							<span class="aetheris-cc-tab-desc"><?php echo esc_html( $tab['desc'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="aetheris-cc-tabpanels">
					<div id="aetheris-cc-panel-site" class="aetheris-cc-panel" role="tabpanel" <?php echo 'site' === $main_active ? '' : 'hidden'; ?>>
						<?php
						if ( function_exists( 'aetheris_cc_render_site_content_panel' ) ) {
							aetheris_cc_render_site_content_panel();
						}
						?>
					</div>
					<div id="aetheris-cc-panel-experience" class="aetheris-cc-panel" role="tabpanel" <?php echo 'experience' === $main_active ? '' : 'hidden'; ?>>
						<?php aetheris_cc_render_experience_panel(); ?>
					</div>
					<div id="aetheris-cc-panel-ai" class="aetheris-cc-panel" role="tabpanel" <?php echo 'ai' === $main_active ? '' : 'hidden'; ?>>
						<?php aetheris_cc_render_ai_panel(); ?>
					</div>
					<div id="aetheris-cc-panel-appearance" class="aetheris-cc-panel" role="tabpanel" <?php echo 'appearance' === $main_active ? '' : 'hidden'; ?>>
						<?php aetheris_cc_render_appearance_hub(); ?>
					</div>
				</div>
			</div>

			<div class="aetheris-cc-save-footer">
				<?php submit_button( 'Save all settings', 'primary large', 'submit', false ); ?>
			</div>
		</form>
	</div>
	<?php
}

/**
 * Visitor experience — command bar extras.
 */
function aetheris_cc_render_experience_panel() {
	$log_vis = get_option( 'aetheris_feature_log_visibility', 'public' );
	$voice   = (int) get_option( 'aetheris_feature_voice_enabled', 1 );
	$shift   = (int) get_option( 'aetheris_feature_color_shift', 1 );
	?>
	<p class="aetheris-cc-panel-lead">These options affect the <strong>home command bar</strong> and ambient effects — not your page content.</p>

	<?php aetheris_cc_card_open( 'AI thought log', 'The panel on the right that shows what the assistant is “thinking” while users search.' ); ?>
		<tr>
			<th scope="row">Who can see it?</th>
			<td>
				<select name="aetheris_feature_log_visibility" class="aetheris-cc-select">
					<option value="public" <?php selected( $log_vis, 'public' ); ?>>Everyone</option>
					<option value="admin" <?php selected( $log_vis, 'admin' ); ?>>Only site admins (good for testing)</option>
					<option value="hidden" <?php selected( $log_vis, 'hidden' ); ?>>Hidden for everyone</option>
				</select>
				<p class="description">Choose <strong>Hidden</strong> for a cleaner look on production sites.</p>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Voice & atmosphere', 'Optional mic button and slow color shifts in the background.' ); ?>
		<tr>
			<th scope="row">Microphone button</th>
			<td>
				<input type="hidden" name="aetheris_feature_voice_enabled" value="0" />
				<label><input type="checkbox" name="aetheris_feature_voice_enabled" value="1" <?php checked( $voice, 1 ); ?> /> Show mic icon on the command bar</label>
				<p class="description">Visitors can use speech where their browser supports it.</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Background color motion</th>
			<td>
				<input type="hidden" name="aetheris_feature_color_shift" value="0" />
				<label><input type="checkbox" name="aetheris_feature_color_shift" value="1" <?php checked( $shift, 1 ); ?> /> Gently shift nebula colors over time</label>
				<p class="description">Subtle animation behind your pages. Turn off on low-power devices if needed.</p>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php do_action( 'aetheris_control_center_after_experience' ); ?>
	<?php
}

/**
 * AI assistant — HyperBrain / Gemini.
 */
function aetheris_cc_render_ai_panel() {
	$mode = get_option( 'aetheris_log_mode', 'technical' );
	$key  = get_option( 'aetheris_gemini_key', '' );
	$has_key = $key !== '';
	?>
	<p class="aetheris-cc-panel-lead">Powers the <strong>command bar</strong> and <strong>chatbot</strong>. Built-in keyword routing works without an API key; add Gemini below for richer answers.</p>

	<?php if ( ! $has_key ) : ?>
		<div class="aetheris-cc-callout aetheris-cc-callout--warn">No API key saved yet. Add one below to enable Gemini-powered answers.</div>
	<?php else : ?>
		<div class="aetheris-cc-callout">API key is saved. Paste a new key to replace it, or clear the field and save to remove it.</div>
	<?php endif; ?>

	<?php aetheris_cc_card_open( 'Google Gemini API key', 'Get a key from Google AI Studio. It stays in your WordPress database, not in the theme files.' ); ?>
		<tr>
			<th scope="row">API key</th>
			<td>
				<input type="password" name="aetheris_gemini_key" value="<?php echo esc_attr( $key ); ?>" class="regular-text aetheris-cc-input" placeholder="Paste key here" autocomplete="off" />
				<p class="description"><a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer">Create a Gemini API key ↗</a></p>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php aetheris_cc_card_open( 'Message style in the thought log', 'How status messages read while the AI processes a question.' ); ?>
		<tr>
			<th scope="row">Writing style</th>
			<td>
				<select name="aetheris_log_mode" class="aetheris-cc-select">
					<option value="technical" <?php selected( $mode, 'technical' ); ?>>Plain — short technical status lines</option>
					<option value="sentient" <?php selected( $mode, 'sentient' ); ?>>Story — more playful “lore” wording</option>
				</select>
			</td>
		</tr>
	<?php aetheris_cc_card_close(); ?>

	<?php do_action( 'aetheris_control_center_after_ai' ); ?>
	<?php
}

/**
 * Nested appearance tabs (header / loader / background).
 */
function aetheris_cc_render_appearance_hub() {
	$active = isset( $_GET['appearance_tab'] ) ? sanitize_key( wp_unslash( $_GET['appearance_tab'] ) ) : 'header'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$tabs   = array(
		'header'     => array(
			'label' => 'Header',
			'desc'  => 'Logo, name & tagline in the menu bar',
		),
		'loader'     => array(
			'label' => 'Opening loader',
			'desc'  => 'Splash screen + % progress',
		),
		'background' => array(
			'label' => 'Background',
			'desc'  => 'Company image on every page',
		),
	);
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'header';
	}
	?>
	<p class="aetheris-cc-panel-lead">Three related areas — choose one. Use sub-tabs below; settings still save with <strong>Save all settings</strong>.</p>

	<div class="aetheris-cc-carousel aetheris-cc-carousel--nested" id="aetheris-site-appearance" data-group="appearance" data-url-param="appearance_tab" data-active="<?php echo esc_attr( $active ); ?>">
		<div class="aetheris-cc-tabnav aetheris-cc-tabnav--sub" role="tablist" aria-label="Site appearance">
			<?php foreach ( $tabs as $id => $tab ) : ?>
				<button type="button" role="tab" class="aetheris-cc-tab aetheris-cc-tab--sub<?php echo $active === $id ? ' is-active' : ''; ?>"
					id="aetheris-cc-tab-<?php echo esc_attr( $id ); ?>"
					aria-selected="<?php echo $active === $id ? 'true' : 'false'; ?>"
					aria-controls="aetheris-cc-panel-<?php echo esc_attr( $id ); ?>"
					data-tab="<?php echo esc_attr( $id ); ?>">
					<span class="aetheris-cc-tab-label"><?php echo esc_html( $tab['label'] ); ?></span>
					<span class="aetheris-cc-tab-desc"><?php echo esc_html( $tab['desc'] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="aetheris-cc-tabpanels aetheris-cc-tabpanels--nested">
			<div id="aetheris-cc-panel-header" class="aetheris-cc-panel" role="tabpanel" <?php echo 'header' === $active ? '' : 'hidden'; ?>>
				<?php aetheris_cc_render_header_panel(); ?>
			</div>
			<div id="aetheris-cc-panel-loader" class="aetheris-cc-panel" role="tabpanel" <?php echo 'loader' === $active ? '' : 'hidden'; ?>>
				<?php aetheris_cc_render_loader_panel(); ?>
			</div>
			<div id="aetheris-cc-panel-background" class="aetheris-cc-panel" role="tabpanel" <?php echo 'background' === $active ? '' : 'hidden'; ?>>
				<?php aetheris_cc_render_background_panel(); ?>
			</div>
		</div>
	</div>
	<?php
}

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