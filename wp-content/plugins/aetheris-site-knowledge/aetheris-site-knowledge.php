<?php
/**
 * Plugin Name: Aetheris Site Knowledge
 * Description: Indexes your pages and posts so the command bar and chatbot answer from real site content (keyword search + context for Gemini).
 * Version: 1.0.1
 * Author: AI Assistant
 * Requires Plugins: aetheris-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-aetheris-knowledge-index.php';
require_once __DIR__ . '/includes/class-aetheris-knowledge-resolver.php';

register_activation_hook( __FILE__, array( 'Aetheris_Knowledge_Index', 'rebuild' ) );

class Aetheris_Site_Knowledge_Plugin {

	public function __construct() {
		add_action( 'init', array( 'Aetheris_Knowledge_Index', 'schedule_rebuild_if_missing' ), 25 );

		add_action( 'save_post', array( 'Aetheris_Knowledge_Index', 'maybe_rebuild_on_save' ), 20, 2 );

		add_filter( 'aetheris_ai_query_response', array( $this, 'filter_strong_match' ), 5, 2 );
		add_filter( 'aetheris_ai_query_response', array( $this, 'filter_soft_match' ), 12, 2 );
		add_filter( 'aetheris_ai_knowledge_context', array( $this, 'filter_llm_context' ), 10, 2 );

		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_aetheris_knowledge_rebuild', array( $this, 'handle_rebuild' ) );
		add_action( 'aetheris_control_center_after_ai', array( $this, 'render_control_center' ) );
	}

	/**
	 * @param mixed  $response Existing.
	 * @param string $query Query.
	 * @return mixed
	 */
	public function filter_strong_match( $response, $query ) {
		if ( $response ) {
			return $response;
		}
		$resolved = Aetheris_Knowledge_Resolver::resolve( $query, 6 );
		if ( $resolved ) {
			return $resolved;
		}
		$quick = Aetheris_Knowledge_Resolver::quick_page_intent( $query );
		return $quick ?: $response;
	}

	/**
	 * @param mixed  $response Existing.
	 * @param string $query Query.
	 * @return mixed
	 */
	public function filter_soft_match( $response, $query ) {
		if ( $response ) {
			return $response;
		}
		$resolved = Aetheris_Knowledge_Resolver::resolve( $query, 4 );
		if ( $resolved ) {
			return $resolved;
		}
		$quick = Aetheris_Knowledge_Resolver::quick_page_intent( $query );
		if ( $quick ) {
			return $quick;
		}
		return Aetheris_Knowledge_Resolver::help_fallback();
	}

	/**
	 * @param string $context Context.
	 * @param string $query Query.
	 */
	public function filter_llm_context( $context, $query ) {
		return Aetheris_Knowledge_Resolver::context_for_llm( $query );
	}

	public function register_settings() {
		register_setting(
			'aetheris_cc_settings',
			'aetheris_knowledge_extra',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => '',
			)
		);
	}

	public function handle_rebuild() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'aetheris' ) );
		}
		check_admin_referer( 'aetheris_knowledge_rebuild' );
		Aetheris_Knowledge_Index::rebuild();
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'               => 'aetheris-control',
					'cc_tab'             => 'ai',
					'knowledge_rebuilt'  => '1',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	public function render_control_center() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$store     = Aetheris_Knowledge_Index::get_stored();
		$count     = count( $store['items'] );
		$updated   = ! empty( $store['updated'] ) ? gmdate( 'Y-m-d H:i:s', (int) $store['updated'] ) . ' UTC' : 'Never';
		$extra     = get_option( 'aetheris_knowledge_extra', '' );
		$rebuild   = wp_nonce_url( admin_url( 'admin-post.php?action=aetheris_knowledge_rebuild' ), 'aetheris_knowledge_rebuild' );

		if ( isset( $_GET['knowledge_rebuilt'] ) && '1' === $_GET['knowledge_rebuilt'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>Site knowledge index rebuilt.</p></div>';
		}

		if ( ! function_exists( 'aetheris_cc_card_open' ) ) {
			return;
		}

		aetheris_cc_card_open( 'Site knowledge index', 'Powers keyword answers for the command bar and chatbot from your live pages.' );
		?>
		<tr>
			<th scope="row">Indexed items</th>
			<td>
				<p><strong><?php echo (int) $count; ?></strong> pages/posts/projects — last rebuilt <?php echo esc_html( $updated ); ?>.</p>
				<p class="description">The index updates automatically when you publish or update content.</p>
				<p><a href="<?php echo esc_url( $rebuild ); ?>" class="button">Rebuild index now</a></p>
			</td>
		</tr>
		<tr>
			<th scope="row">Extra notes for the AI</th>
			<td>
				<textarea name="aetheris_knowledge_extra" rows="5" class="large-text code" placeholder="Optional: pricing ranges, support hours, policies — included in search and Gemini context."><?php echo esc_textarea( $extra ); ?></textarea>
				<p class="description">Saved with <strong>Save all settings</strong>. Use for facts that are not on a page yet.</p>
			</td>
		</tr>
		<?php
		aetheris_cc_card_close();
	}
}

new Aetheris_Site_Knowledge_Plugin();

/**
 * Knowledge context for HyperBrain and other plugins.
 *
 * @param string $query User question.
 */
function aetheris_ai_get_knowledge_context( $query ) {
	return apply_filters( 'aetheris_ai_knowledge_context', '', $query );
}