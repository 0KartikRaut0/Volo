<?php
/**
 * Builds and stores a searchable index of public site content.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Knowledge_Index {

	const OPTION_KEY = 'aetheris_knowledge_index';

	/** @var list<string> */
	private static $post_types = array( 'page', 'post', 'aetheris_project' );

	/**
	 * @return array{updated:int,items:list<array<string,mixed>>}
	 */
	public static function get_stored() {
		$data = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $data ) || ! isset( $data['items'] ) || ! is_array( $data['items'] ) ) {
			return array(
				'updated' => 0,
				'items'   => array(),
			);
		}
		return $data;
	}

	public static function rebuild() {
		$items = array();

		foreach ( self::$post_types as $post_type ) {
			if ( ! post_type_exists( $post_type ) ) {
				continue;
			}
			$q = new WP_Query(
				array(
					'post_type'              => $post_type,
					'post_status'            => 'publish',
					'posts_per_page'         => 500,
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			foreach ( $q->posts as $post ) {
				$items[] = self::item_from_post( $post );
			}
		}

		$extra = get_option( 'aetheris_knowledge_extra', '' );
		if ( is_string( $extra ) && trim( $extra ) !== '' ) {
			$items[] = array(
				'id'      => 0,
				'type'    => 'notes',
				'title'   => 'Site notes (Control Center)',
				'slug'    => 'site-notes',
				'url'     => home_url( '/' ),
				'excerpt' => self::trim_text( $extra, 400 ),
				'body'    => self::trim_text( $extra, 6000 ),
				'terms'   => self::slug_terms( 'site-notes' ),
			);
		}

		$data = array(
			'updated' => time(),
			'items'   => $items,
		);
		update_option( self::OPTION_KEY, $data, false );

		return $data;
	}

	/**
	 * @param WP_Post $post Post.
	 * @return array<string, mixed>
	 */
	private static function item_from_post( $post ) {
		$raw   = $post->post_content;
		$plain = self::trim_text( wp_strip_all_tags( $raw ), 6000 );
		$ex    = $post->post_excerpt;
		if ( ! $ex ) {
			$ex = self::trim_text( $plain, 320 );
		} else {
			$ex = self::trim_text( wp_strip_all_tags( $ex ), 320 );
		}

		return array(
			'id'      => (int) $post->ID,
			'type'    => $post->post_type,
			'title'   => get_the_title( $post ),
			'slug'    => $post->post_name,
			'url'     => get_permalink( $post ) ?: home_url( '/' ),
			'excerpt' => $ex,
			'body'    => $plain,
			'terms'   => self::slug_terms( $post->post_name ),
		);
	}

	/**
	 * @return list<string>
	 */
	private static function slug_terms( $slug ) {
		$slug = sanitize_title( $slug );
		$bits = array_filter( explode( '-', $slug ) );
		return array_values( $bits );
	}

	private static function trim_text( $text, $max ) {
		$text = preg_replace( '/\s+/', ' ', trim( (string) $text ) );
		if ( strlen( $text ) <= $max ) {
			return $text;
		}
		return substr( $text, 0, $max - 1 ) . '…';
	}

	public static function schedule_rebuild_if_missing() {
		$store = self::get_stored();
		if ( ! empty( $store['items'] ) ) {
			return;
		}
		if ( get_transient( 'aetheris_knowledge_rebuild_lock' ) ) {
			return;
		}
		set_transient( 'aetheris_knowledge_rebuild_lock', '1', 30 );
		add_action(
			'shutdown',
			function () {
				self::rebuild();
				delete_transient( 'aetheris_knowledge_rebuild_lock' );
			},
			5
		);
	}

	public static function maybe_rebuild_on_save( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || ! $post instanceof WP_Post ) {
			return;
		}
		if ( ! in_array( $post->post_type, self::$post_types, true ) ) {
			return;
		}
		if ( 'publish' !== $post->post_status && 'trash' !== $post->post_status ) {
			return;
		}
		// Debounce: rebuild once per request max.
		static $scheduled = false;
		if ( $scheduled ) {
			return;
		}
		$scheduled = true;
		add_action(
			'shutdown',
			function () {
				self::rebuild();
			},
			20
		);
	}
}