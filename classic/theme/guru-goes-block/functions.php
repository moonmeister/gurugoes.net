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
 * Post IDs ranked by how well they match the 404 words: a match on every word
 * ranks first, then each word found in the title counts 2 and in the excerpt
 * or content counts 1. Posts that match fewer than half the words are dropped,
 * so one common word doesn't produce a suggestion. Misspelled words simply
 * match nothing.
 *
 * @return int[]
 */
function guru_goes_404_matches(int $limit = 3): array {
	$terms = guru_goes_404_terms();
	if ('' === $terms) {
		return [];
	}
	$words = explode(' ', $terms);
	$base  = [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'fields'              => 'ids',
		'posts_per_page'      => 20,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	];

	$scores  = [];
	$matched = [];
	foreach (get_posts($base + ['s' => $terms]) as $id) {
		$scores[$id] = 100;
	}
	foreach ($words as $word) {
		$in_title = get_posts($base + ['s' => $word, 'search_columns' => ['post_title']]);
		foreach (get_posts($base + ['s' => $word]) as $id) {
			$scores[$id]          = ($scores[$id] ?? 0) + (in_array($id, $in_title, true) ? 2 : 1);
			$matched[$id][$word] = true;
		}
	}

	$needed = (int) ceil(count($words) / 2);
	$scores = array_filter(
		$scores,
		fn($score, $id) => $score >= 100 || count($matched[$id] ?? []) >= $needed,
		ARRAY_FILTER_USE_BOTH
	);
	arsort($scores);
	return array_slice(array_map('intval', array_keys($scores)), 0, $limit);
}

function guru_goes_404_query_vars(array $query): array {
	$ids = guru_goes_404_matches((int) ($query['posts_per_page'] ?? 3));
	unset($query['s']);
	$query['post__in'] = $ids ?: [0];
	$query['orderby']  = 'post__in';
	return $query;
}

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
