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
		'3.9.0'
	);
	wp_enqueue_script(
		'aetheris-cc-ui',
		get_template_directory_uri() . '/js/control-center-tabs.js',
		array( 'jquery' ),
		'3.9.0',
		true
	);
	wp_localize_script(
		'aetheris-cc-ui',
		'aetherisCc',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'aetheris_cc_settings-options' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'aetheris_cc_admin_ui_assets', 15 );

/**
 * Auto-save Control Center options (same group as options.php).
 */
function aetheris_cc_ajax_autosave() {
	check_ajax_referer( 'aetheris_cc_settings-options' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Forbidden.', 'aetheris' ) ), 403 );
	}

	$option_page = isset( $_POST['option_page'] ) ? sanitize_key( wp_unslash( $_POST['option_page'] ) ) : '';
	if ( 'aetheris_cc_settings' !== $option_page ) {
		wp_send_json_error( array( 'message' => __( 'Invalid settings group.', 'aetheris' ) ), 400 );
	}

	$option_names = aetheris_cc_get_option_names_for_group( $option_page );
	if ( empty( $option_names ) ) {
		wp_send_json_error( array( 'message' => __( 'No registered options.', 'aetheris' ) ), 400 );
	}

	$registered = get_registered_settings();
	$count      = 0;

	foreach ( $option_names as $option ) {
		$option = trim( (string) $option );
		if ( '' === $option || ! isset( $registered[ $option ] ) ) {
			continue;
		}
		if ( ! array_key_exists( $option, $_POST ) ) {
			continue;
		}

		$value = wp_unslash( $_POST[ $option ] );
		if ( ! is_array( $value ) ) {
			$value = trim( (string) $value );
		}

		$args = $registered[ $option ];
		if ( ! empty( $args['sanitize_callback'] ) && is_callable( $args['sanitize_callback'] ) ) {
			$value = call_user_func( $args['sanitize_callback'], $value );
		}

		update_option( $option, $value );
		++$count;
	}

	wp_send_json_success(
		array(
			'updated' => $count,
			'time'    => time(),
		)
	);
}
add_action( 'wp_ajax_aetheris_cc_autosave', 'aetheris_cc_ajax_autosave' );

/**
 * Option keys registered to a Control Center settings group.
 *
 * @param string $option_page Settings group id.
 * @return string[]
 */
function aetheris_cc_get_option_names_for_group( $option_page ) {
	global $allowed_options, $new_allowed_options;

	if ( ! empty( $allowed_options[ $option_page ] ) && is_array( $allowed_options[ $option_page ] ) ) {
		return array_values( $allowed_options[ $option_page ] );
	}
	if ( ! empty( $new_allowed_options[ $option_page ] ) && is_array( $new_allowed_options[ $option_page ] ) ) {
		return array_values( $new_allowed_options[ $option_page ] );
	}

	$names = array();
	foreach ( get_registered_settings() as $name => $args ) {
		if ( isset( $args['group'] ) && $option_page === $args['group'] ) {
			$names[] = $name;
		}
	}
	return $names;
}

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

	?>
	<div class="wrap aetheris-cc-wrap">
		<header class="aetheris-cc-header">
			<h1>Aetheris Control Center</h1>
			<p class="aetheris-cc-tagline">Globals (social, video, branding) live here. Page text and images live in <strong>Pages</strong> and <strong>Portfolio Projects</strong> in the block editor.</p>
		</header>

		<form class="aetheris-cc-form" id="aetheris-cc-form" method="post" action="#" novalidate>
			<?php settings_fields( 'aetheris_cc_settings' ); ?>

			<div class="aetheris-cc-toolbar" id="aetheris-cc-toolbar">
				<div class="aetheris-cc-autosave" id="aetheris-cc-autosave" role="status" aria-live="polite">
					<span class="aetheris-cc-autosave__dot" aria-hidden="true"></span>
					<span class="aetheris-cc-autosave__text">All changes saved</span>
				</div>
				<div class="aetheris-cc-collapse-actions">
					<button type="button" class="button button-secondary" id="aetheris-cc-expand-all">Expand all</button>
					<button type="button" class="button button-secondary" id="aetheris-cc-collapse-all">Collapse all</button>
				</div>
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
		<div class="aetheris-cc-callout">API key is stored. Paste a new key to replace it, or clear the field — it updates automatically.</div>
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
	<p class="aetheris-cc-panel-lead">Three related areas — choose one. Changes on this page save automatically.</p>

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
	$slug = sanitize_title( $title );
	$id   = 'aetheris-cc-card-' . $slug;
	echo '<div class="aetheris-cc-card is-expanded" data-cc-card id="' . esc_attr( $id ) . '">';
	echo '<div class="aetheris-cc-card-head">';
	echo '<button type="button" class="aetheris-cc-card-toggle" aria-expanded="true" aria-controls="' . esc_attr( $id ) . '-body">';
	echo '<span class="aetheris-cc-card-chevron" aria-hidden="true"></span>';
	echo '<span class="aetheris-cc-card-title">' . esc_html( $title ) . '</span>';
	echo '</button>';
	echo '</div>';
	echo '<div class="aetheris-cc-card-body" id="' . esc_attr( $id ) . '-body">';
	if ( $hint ) {
		echo '<p class="aetheris-cc-hint">' . wp_kses_post( $hint ) . '</p>';
	}
	echo '<table class="form-table aetheris-cc-table">';
}

function aetheris_cc_card_close() {
	echo '</table></div></div>';
}