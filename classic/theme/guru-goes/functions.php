<?php
/**
 * Guru Goes – traditional theme setup.
 */

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links');
	add_theme_support('html5', ['comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'search-form']);
	add_theme_support('responsive-embeds');
	add_theme_support('wp-block-styles');
	add_image_size('guru-card', 800, 400, true);
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('guru-inter', 'https://rsms.me/inter/inter.css', [], null);
	$css = get_theme_file_path('assets/main.css');
	wp_enqueue_style('guru-main', get_theme_file_uri('assets/main.css'), [], file_exists($css) ? filemtime($css) : null);
	wp_enqueue_script('guru-nav', get_theme_file_uri('assets/nav.js'), [], '1.0', ['strategy' => 'defer', 'in_footer' => true]);
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
});

// Estimated reading time, mirrors the `reading-time` npm package (200 wpm).
function guru_reading_time(?int $post_id = null): string {
	$words = str_word_count(wp_strip_all_tags(get_post_field('post_content', $post_id)));
	return max(1, (int) ceil($words / 200)) . ' min read';
}

// Category nav, prefixed with "All".
function guru_nav_items(): array {
	$items = [['name' => 'All', 'url' => home_url('/'), 'current' => is_front_page()]];
	foreach (get_categories(['hide_empty' => true]) as $cat) {
		$items[] = [
			'name'    => $cat->name,
			'url'     => get_category_link($cat),
			'current' => is_category($cat->term_id),
		];
	}
	return $items;
}

// Social-profile links (footer).
function guru_socials(): array {
	return [
		['Instagram', '@moon_meister', 'https://www.instagram.com/moon_meister/', '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 4 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zm5.2-9.4a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>'],
		['X', '@moon_meister', 'https://twitter.com/moon_meister', '<path d="M18.9 1.2h3.7l-8 9.2L24 22.8h-7.4l-5.8-7.6-6.6 7.6H.5l8.6-9.8L0 1.2h7.6l5.2 6.9zm-1.3 19.5h2L6.5 3.2H4.3z"/>'],
		['Bluesky', '@moonmeister.net', 'https://bsky.app/profile/moonmeister.net', '<path d="M12 10.8c-1.087-2.114-4.046-6.053-6.798-7.995C2.566.944 1.561 1.266.902 1.565.139 1.908 0 3.08 0 3.768c0 .69.378 5.65.624 6.479.815 2.736 3.713 3.66 6.383 3.364.136-.02.275-.039.415-.056-.138.022-.276.04-.415.056-3.912.58-7.387 2.005-2.83 7.078 5.013 5.19 6.87-1.113 7.823-4.308.953 3.195 2.05 9.271 7.733 4.308 4.267-4.308 1.172-6.498-2.74-7.078a8.741 8.741 0 0 1-.415-.056c.14.017.279.036.415.056 2.67.297 5.568-.628 6.383-3.364.246-.828.624-5.79.624-6.478 0-.69-.139-1.861-.902-2.206-.659-.298-1.664-.62-4.3 1.24C16.046 4.748 13.087 8.687 12 10.8Z"/>'],
	];
}
