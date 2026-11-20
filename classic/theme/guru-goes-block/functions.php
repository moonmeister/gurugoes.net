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
