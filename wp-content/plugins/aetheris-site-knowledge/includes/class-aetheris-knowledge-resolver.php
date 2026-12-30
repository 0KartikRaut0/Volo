<?php
/**
 * Keyword + indexed content resolver for the AI query endpoint.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aetheris_Knowledge_Resolver {

	/**
	 * Topic → slug hints (merged with live page slugs).
	 *
	 * @return array<string, list<string>>
	 */
	private static function topic_aliases() {
		return array(
			'pricing'   => array( 'price', 'pricing', 'cost', 'fee', 'fees', 'rate', 'rates', 'budget', 'quote', 'plans', 'packages' ),
			'contact'   => array( 'contact', 'email', 'call', 'book', 'booking', 'hire', 'talk', 'reach', 'meeting', 'discovery', 'inquiry' ),
			'services'  => array( 'service', 'services', 'solution', 'solutions', 'offer', 'offerings', 'capabilities' ),
			'software'  => array( 'software', 'app', 'application', 'product', 'platform', 'saas' ),
			'about'     => array( 'about', 'who', 'team', 'mission', 'company', 'story' ),
			'work'      => array( 'work', 'client', 'clients', 'testimonial', 'testimonials', 'case', 'cases' ),
			'portfolio' => array( 'portfolio', 'projects', 'project', 'gallery' ),
			'privacy'   => array( 'privacy', 'gdpr', 'data' ),
			'terms'     => array( 'terms', 'legal', 'policy' ),
		);
	}

	/**
	 * @return list<string>
	 */
	public static function tokens( $text ) {
		$text  = strtolower( wp_strip_all_tags( (string) $text ) );
		$text  = preg_replace( '/[^a-z0-9\s]/', ' ', $text );
		$parts = preg_split( '/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY );
		$stop  = array(
			'the', 'a', 'an', 'and', 'or', 'but', 'is', 'are', 'was', 'were', 'i', 'you', 'we', 'they',
			'my', 'your', 'our', 'about', 'what', 'how', 'when', 'where', 'why', 'can', 'do', 'does', 'did',
			'me', 'to', 'for', 'of', 'on', 'in', 'at', 'it', 'this', 'that', 'with', 'be', 'have', 'has',
			'please', 'tell', 'want', 'need', 'would', 'could', 'should', 'am', 'will', 'just', 'some',
		);
		$out   = array();
		foreach ( $parts as $w ) {
			if ( strlen( $w ) >= 2 && ! in_array( $w, $stop, true ) ) {
				$out[] = $w;
			}
		}
		return $out;
	}

	/**
	 * @param string $query User question.
	 * @param int    $min_score Minimum score to return a response.
	 * @return array<string, mixed>|null
	 */
	public static function resolve( $query, $min_score = 8 ) {
		$query = trim( (string) $query );
		if ( $query === '' ) {
			return null;
		}

		$store = Aetheris_Knowledge_Index::get_stored();
		$items = $store['items'];
		if ( empty( $items ) ) {
			Aetheris_Knowledge_Index::schedule_rebuild_if_missing();
			$quick = self::quick_page_intent( $query );
			if ( $quick ) {
				return $quick;
			}
			return null;
		}

		$tokens = self::tokens( $query );
		if ( empty( $tokens ) ) {
			$tokens = self::tokens( preg_replace( '/\b\w{1,2}\b/', ' ', strtolower( $query ) ) );
		}

		$wants_nav = (bool) preg_match(
			'/\b(go to|open|show me|take me|visit|navigate|bring me|where is|where can i find|link to)\b/i',
			$query
		);

		$scored = array();
		foreach ( $items as $item ) {
			$score = self::score_item( $item, $tokens, $query );
			if ( $score > 0 ) {
				$scored[] = array(
					'score' => $score,
					'item'  => $item,
				);
			}
		}

		usort(
			$scored,
			function ( $a, $b ) {
				return $b['score'] <=> $a['score'];
			}
		);

		$slug_hit = self::match_topic_slug( $items, $tokens, $query );
		if ( $slug_hit && ( empty( $scored ) || $scored[0]['score'] < 10 ) ) {
			array_unshift(
				$scored,
				array(
					'score' => 15,
					'item'  => $slug_hit,
				)
			);
		}

		if ( empty( $scored ) || $scored[0]['score'] < $min_score ) {
			return null;
		}

		$top    = $scored[0]['item'];
		$answer = self::build_answer( $top, $tokens, $query );

		$res = array(
			'answer'    => $answer,
			'reasoning' => array(
				'Scanning published site content…',
				sprintf( 'Best match: %s (score %d)', $top['title'], (int) $scored[0]['score'] ),
				$wants_nav ? 'Intent: NAVIGATE' : 'Intent: INFORM',
			),
			'action'    => 'none',
			'color'     => '#00d2ff',
		);

		if ( $wants_nav ) {
			$res['action'] = 'navigate';
			$res['url']    = $top['url'];
			$res['answer'] = sprintf( 'Opening %s…', $top['title'] );
		}

		// Home-only scroll intents when still on front page context in query.
		$q_lower = strtolower( $query );
		if ( ! $wants_nav && strpos( $q_lower, 'delivery' ) !== false ) {
			$res['action']  = 'scroll_to';
			$res['target']  = '.card-delivery';
			$res['color']   = '#32cd32';
			$res['answer'] .= ' Scroll to delivery highlights on the home page.';
		}

		return $res;
	}

	/**
	 * @param array<string, mixed> $item Item.
	 * @param list<string>         $tokens Tokens.
	 */
	private static function score_item( $item, $tokens, $query ) {
		$score   = 0;
		$title_l = strtolower( (string) $item['title'] );
		$slug    = strtolower( (string) $item['slug'] );
		$body_l  = strtolower( (string) $item['body'] );
		$ex_l    = strtolower( (string) $item['excerpt'] );

		foreach ( $tokens as $t ) {
			if ( $t === $slug || strpos( $slug, $t ) !== false ) {
				$score += 12;
			}
			if ( strpos( $title_l, $t ) !== false ) {
				$score += 10;
			}
			if ( ! empty( $item['terms'] ) && in_array( $t, $item['terms'], true ) ) {
				$score += 6;
			}
			if ( strpos( $ex_l, $t ) !== false ) {
				$score += 4;
			}
			if ( strpos( $body_l, $t ) !== false ) {
				$score += 2;
			}
		}

		// Phrase boost.
		$q = strtolower( $query );
		if ( strpos( $body_l, $q ) !== false || strpos( $title_l, $q ) !== false ) {
			$score += 8;
		}

		return $score;
	}

	/**
	 * @param list<array<string,mixed>> $items Items.
	 * @param list<string>              $tokens Tokens.
	 * @return array<string, mixed>|null
	 */
	private static function match_topic_slug( $items, $tokens, $query ) {
		$q = strtolower( $query );
		foreach ( self::topic_aliases() as $slug => $aliases ) {
			$hit = in_array( $slug, $tokens, true );
			if ( ! $hit ) {
				foreach ( $aliases as $alias ) {
					if ( in_array( $alias, $tokens, true ) || strpos( $q, $alias ) !== false ) {
						$hit = true;
						break;
					}
				}
			}
			if ( ! $hit ) {
				continue;
			}
			foreach ( $items as $item ) {
				if ( (string) $item['slug'] === $slug ) {
					return $item;
				}
			}
			foreach ( $items as $item ) {
				if ( strpos( (string) $item['slug'], $slug ) !== false ) {
					return $item;
				}
			}
		}
		return null;
	}

	/**
	 * @param array<string, mixed> $item Item.
	 * @param list<string>         $tokens Tokens.
	 */
	private static function build_answer( $item, $tokens, $query ) {
		$snippet = self::snippet_for_tokens( (string) $item['body'], $tokens );
		if ( ! $snippet ) {
			$snippet = (string) $item['excerpt'];
		}
		$snippet = self::trim_sentence( $snippet, 420 );

		$name = get_bloginfo( 'name' );
		if ( $snippet ) {
			return sprintf( 'From our %s page: %s', $item['title'], $snippet );
		}
		return sprintf( '%s has a page about %s — open it for full details.', $name, $item['title'] );
	}

	/**
	 * @param list<string> $tokens Tokens.
	 */
	private static function snippet_for_tokens( $body, $tokens ) {
		$body_l = strtolower( $body );
		$pos    = false;
		foreach ( $tokens as $t ) {
			$p = strpos( $body_l, $t );
			if ( $p !== false && ( false === $pos || $p < $pos ) ) {
				$pos = $p;
			}
		}
		if ( false === $pos ) {
			return substr( $body, 0, 380 );
		}
		$start = max( 0, $pos - 80 );
		return substr( $body, $start, 420 );
	}

	private static function trim_sentence( $text, $max ) {
		$text = trim( preg_replace( '/\s+/', ' ', $text ) );
		if ( strlen( $text ) <= $max ) {
			return $text;
		}
		$cut = substr( $text, 0, $max );
		$dot = strrpos( $cut, '.' );
		if ( $dot !== false && $dot > (int) ( $max * 0.45 ) ) {
			return substr( $cut, 0, $dot + 1 );
		}
		return rtrim( $cut ) . '…';
	}

	/**
	 * Context block for Gemini (RAG-lite).
	 *
	 * @param string $query Query.
	 */
	public static function context_for_llm( $query, $limit = 5 ) {
		$store = Aetheris_Knowledge_Index::get_stored();
		$items = $store['items'];
		if ( empty( $items ) ) {
			return '';
		}
		$tokens = self::tokens( $query );
		$scored = array();
		foreach ( $items as $item ) {
			$s = self::score_item( $item, $tokens, $query );
			if ( $s > 0 ) {
				$scored[] = array( 'score' => $s, 'item' => $item );
			}
		}
		usort(
			$scored,
			function ( $a, $b ) {
				return $b['score'] <=> $a['score'];
			}
		);
		$scored = array_slice( $scored, 0, $limit );
		if ( empty( $scored ) ) {
			$lines   = array( 'Site pages (titles only):' );
			$slice   = array_slice( $items, 0, 12 );
			foreach ( $slice as $item ) {
				$lines[] = '- ' . $item['title'] . ' → ' . $item['url'];
			}
			return implode( "\n", $lines );
		}
		$parts = array( 'Relevant site content (use this as truth; do not invent prices or policies):' );
		foreach ( $scored as $row ) {
			$item    = $row['item'];
			$excerpt = self::trim_sentence( (string) $item['excerpt'] . ' ' . self::snippet_for_tokens( (string) $item['body'], $tokens ), 650 );
			$parts[] = sprintf( "## %s\nURL: %s\n%s", $item['title'], $item['url'], $excerpt );
		}
		return implode( "\n\n", $parts );
	}

	/**
	 * Softer default when nothing else matched.
	 */
	/**
	 * Fast keyword → page routing without waiting for the full index.
	 *
	 * @param string $query Query.
	 * @return array<string, mixed>|null
	 */
	public static function quick_page_intent( $query ) {
		$q         = strtolower( trim( $query ) );
		$wants_nav = (bool) preg_match(
			'/\b(go to|open|show me|take me|visit|navigate|book|call|contact|hire)\b/i',
			$query
		);
		$routes    = array(
			array( 'keys' => array( 'pricing', 'price', 'cost', 'fee', 'budget' ), 'slug' => 'pricing', 'color' => '#00d2ff' ),
			array( 'keys' => array( 'service', 'solution' ), 'slug' => 'services', 'color' => '#9d50bb' ),
			array( 'keys' => array( 'software', 'app', 'product' ), 'slug' => 'software', 'color' => '#00d2ff' ),
			array( 'keys' => array( 'about', 'who are', 'team', 'mission' ), 'slug' => 'about', 'color' => '#00d2ff' ),
			array( 'keys' => array( 'contact', 'email', 'hire', 'talk', 'book', 'call' ), 'slug' => 'contact', 'color' => '#00d2ff' ),
			array( 'keys' => array( 'portfolio' ), 'slug' => 'portfolio', 'color' => '#9d50bb' ),
			array( 'keys' => array( 'work', 'client', 'case study', 'testimonial' ), 'slug' => 'work', 'color' => '#9d50bb' ),
		);
		foreach ( $routes as $route ) {
			$hit = false;
			foreach ( $route['keys'] as $key ) {
				if ( strpos( $q, $key ) !== false ) {
					$hit = true;
					break;
				}
			}
			if ( ! $hit ) {
				continue;
			}
			$url = self::url_for_slug( $route['slug'] );
			$res = array(
				'answer'    => $wants_nav
					? sprintf( 'Opening %s…', ucfirst( $route['slug'] ) )
					: sprintf( 'You can read about %s on our site — here is a quick link.', $route['slug'] ),
				'reasoning' => array( 'Quick route match (index building).', 'Slug: ' . $route['slug'] ),
				'action'    => $wants_nav ? 'navigate' : 'none',
				'color'     => $route['color'],
			);
			if ( $wants_nav ) {
				$res['url'] = $url;
			}
			return $res;
		}
		return null;
	}

	/**
	 * @param string $slug Page slug.
	 */
	private static function url_for_slug( $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$link = get_permalink( $page );
			if ( $link ) {
				return $link;
			}
		}
		return home_url( '/' . trim( $slug, '/' ) . '/' );
	}

	public static function help_fallback() {
		$store = Aetheris_Knowledge_Index::get_stored();
		$hints = array();
		foreach ( array_slice( $store['items'], 0, 6 ) as $item ) {
			$hints[] = $item['title'];
		}
		$list = $hints ? implode( ', ', $hints ) : 'pricing, services, contact, work';
		return array(
			'answer'    => sprintf( 'I can help with %s. Ask a specific question or say "open contact" to reach our team.', $list ),
			'action'    => 'none',
			'color'     => '#00d2ff',
			'reasoning' => array( 'No strong content match.', 'Suggesting topics from your site index.' ),
		);
	}
}