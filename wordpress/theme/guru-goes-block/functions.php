<?php
/**
 * Guru Goes theme.
 *
 * Everything visual lives in theme.json, styles/, templates/, parts/ and
 * patterns/. This file only registers a Block Bindings source for the two
 * computed strings the design needs, so the templates can use plain
 * core/paragraph blocks for them.
 */

add_action('init', function () {
	register_block_bindings_source('guru-goes/computed', [
		'label'              => __('Guru Goes computed values', 'guru-goes'),
		'uses_context'       => ['postId'],
		'get_value_callback' => function (array $args, WP_Block $block) {
			switch ($args['key'] ?? '') {
				case 'reading-time':
					return guru_goes_reading_time((int) ($block->context['postId'] ?? get_the_ID()));
				case 'copyright':
					/* translators: %s: current year. */
					return sprintf(__('&copy;%s Alex Moon. All rights reserved.', 'guru-goes'), wp_date('Y'));
			}
			return null;
		},
	]);
});

/**
 * Estimated reading time at 200 words per minute.
 */
function guru_goes_reading_time(int $post_id): string {
	$words   = str_word_count(wp_strip_all_tags(strip_shortcodes(get_post_field('post_content', $post_id))));
	$minutes = max(1, (int) ceil($words / 200));
	/* translators: %d: minutes. */
	return sprintf(_n('%d min read', '%d min read', $minutes, 'guru-goes'), $minutes);
}

/**
 * Block styles the design needs beyond theme.json. Registered as block styles
 * so they are selectable in the editor rather than magic classes.
 *
 * - Navigation "Pills": rounded links; the link for the page you're on is
 *   hidden, as on the original site.
 * - Column "Intro": centred text for the front-page hero.
 */
add_action('init', function () {
	register_block_style('core/navigation', [
		'name'         => 'pills',
		'label'        => __('Pills', 'guru-goes'),
		'inline_style' => '.wp-block-navigation.is-style-pills .wp-block-navigation-item__content{padding:var(--wp--preset--spacing--30);border-radius:9999px;background:var(--wp--preset--color--pill)}'
			. '.wp-block-navigation.is-style-pills .wp-block-navigation-item__content:hover{color:var(--wp--preset--color--primary-dark);text-decoration:none}'
			. '.wp-block-navigation.is-style-pills .wp-block-navigation-item.current-menu-item{display:none}',
	]);
	register_block_style('core/column', [
		'name'         => 'intro',
		'label'        => __('Intro', 'guru-goes'),
		'inline_style' => '.wp-block-column.is-style-intro{text-align:center}',
	]);
});

/*
 * 404 suggestions.
 *
 * The 404 template contains a Query Loop variation (namespace
 * "guru-goes/404-suggestions"). While that block renders, its query is
 * replaced with the posts that best match the words in the missing URL, and
 * the page's search field is prefilled with those words.
 */

const GURU_GOES_404_NAMESPACE = 'guru-goes/404-suggestions';

/**
 * Search words taken from the requested path's last segment,
 * e.g. "/cdt/lake-city-to-salidaa/" -> "lake city salidaa".
 */
function guru_goes_404_terms(): string {
	static $terms = null;
	if (null !== $terms) {
		return $terms;
	}
	$path     = (string) wp_parse_url(urldecode($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
	$segments = array_values(array_filter(explode('/', $path), 'strlen'));
	$slug     = preg_replace('/\.(html?|php|aspx?)$/i', '', (string) end($segments));
	$words    = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($slug), -1, PREG_SPLIT_NO_EMPTY) ?: [];
	$stop     = ['a', 'an', 'and', 'at', 'for', 'from', 'in', 'of', 'on', 'the', 'to', 'with'];
	$words    = array_filter($words, fn($w) => !in_array($w, $stop, true) && mb_strlen($w) > 1);
	return $terms = implode(' ', array_slice(array_unique($words), 0, 6));
}

/**
 * Minimum Smart Search relevance score for a 404 suggestion. Scores are raw
 * (unbounded). Kept low on purpose: better to suggest a loose match than
 * nothing. It only drops the weakest hits (under 1), and still lets a single
 * misspelled word through (e.g. "salidaa" scores about 1.5).
 */
const GURU_GOES_404_MIN_SCORE = 1.0;

/**
 * The suggestions are a search for the 404 words. Smart Search runs it and
 * ranks the results; hits below the minimum score are dropped (see below).
 */
function guru_goes_404_query_vars(array $query): array {
	$terms = guru_goes_404_terms();
	if ('' === $terms) {
		$query['post__in'] = [0];
		return $query;
	}
	$query['s']                   = $terms;
	$query['orderby']             = 'relevance'; // So each hit's sort value is its score.
	$query['guru_goes_min_score'] = GURU_GOES_404_MIN_SCORE;
	$query['ignore_sticky_posts'] = true;
	return $query;
}

// Drop Smart Search hits below the minimum score on queries that ask for one.
add_filter('wpe_smartsearch/search_hits', function ($hits, $query_vars) {
	$min = $query_vars['guru_goes_min_score'] ?? null;
	if (null === $min || !is_array($hits)) {
		return $hits;
	}
	return array_values(array_filter($hits, fn($hit) => (float) ($hit['sort'][0] ?? 0) >= $min));
}, 10, 2);

// Swap the query only while the variation renders.
add_filter('pre_render_block', function ($pre, array $block) {
	if ('core/query' === $block['blockName'] && GURU_GOES_404_NAMESPACE === ($block['attrs']['namespace'] ?? '')) {
		add_filter('query_loop_block_query_vars', 'guru_goes_404_query_vars');
	}
	return $pre;
}, 10, 2);

add_filter('render_block_core/query', function (string $content, array $block) {
	if (GURU_GOES_404_NAMESPACE === ($block['attrs']['namespace'] ?? '')) {
		remove_filter('query_loop_block_query_vars', 'guru_goes_404_query_vars');
	}
	return $content;
}, 10, 2);

// Prefill the search field on 404s with the words from the missing URL.
add_filter('get_search_query', fn($query) => ('' === $query && is_404()) ? esc_attr(guru_goes_404_terms()) : $query);
