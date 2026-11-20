<?php
/**
 * Guru Goes (block theme): assets + three small dynamic blocks.
 */

add_action('after_setup_theme', function () {
	add_theme_support('post-thumbnails');
	add_theme_support('responsive-embeds');
	add_theme_support('editor-styles');
	add_editor_style('assets/main.css');
	add_image_size('guru-card', 800, 400, true);
});

add_action('wp_enqueue_scripts', function () {
	$css = get_theme_file_path('assets/main.css');
	wp_enqueue_style('guru-main', get_theme_file_uri('assets/main.css'), [], file_exists($css) ? filemtime($css) : null);
	wp_enqueue_script('guru-nav', get_theme_file_uri('assets/nav.js'), [], '1.0', ['strategy' => 'defer', 'in_footer' => true]);
});

add_action('wp_head', function () {
	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url(get_theme_file_uri('assets/favicon.svg')) . '">' . "\n";
});

/**
 * Reading time, computed the way the Astro site did: the `reading-time` package
 * ran on the rendered HTML, so markup counts as words. Matches live numbers.
 */
function guru_reading_time_text(int $post_id = 0): string {
	$post_id = $post_id ?: get_the_ID();
	static $cache = [];
	if (!isset($cache[$post_id])) {
		$html   = apply_filters('the_content', get_post_field('post_content', $post_id));
		$tokens = count(preg_split('/\s+/', trim($html), -1, PREG_SPLIT_NO_EMPTY));
		$cache[$post_id] = max(1, (int) ceil($tokens / 200)) . ' min read';
	}
	return $cache[$post_id];
}

// Excerpts end in " [...]" like the WPGraphQL excerpts on the Astro site.
// The post-excerpt block appends its own bare ellipsis, so rewrite its output.
add_filter('render_block_core/post-excerpt', fn($html) => preg_replace('/\s*(?:&hellip;|…)(\s*<\/p>)/u', ' [&hellip;]$1', $html, 1));

add_action('init', function () {
	// Category navigation (+ mobile menu), prefixed with "All".
	register_block_type('guru/category-nav', ['render_callback' => function () {
		$items = [['All', home_url('/'), is_front_page()]];
		foreach (get_categories(['hide_empty' => true]) as $c) {
			$items[] = [$c->name, get_category_link($c), is_category($c->term_id)];
		}
		$links = fn($cls) => implode('', array_map(
			fn($i) => $i[2] ? '' : sprintf('<a class="%s" role="menuitem" href="%s">%s</a>', $cls, esc_url($i[1]), esc_html($i[0])),
			$items
		));
		$mobile = implode('', array_map(
			fn($i) => $i[2] ? '' : sprintf('<div class="px-2 pt-2 pb-3" role="none"><a class="button block px-3 py-2 hover:bg-gray-50" role="menuitem" href="%s">%s</a></div>', esc_url($i[1]), esc_html($i[0])),
			$items
		));
		return '<nav class="relative flex items-center justify-between sm:h-10 md:justify-center" aria-label="Global">'
			. '<div class="flex flex-1 items-center md:absolute md:inset-y-0 md:left-0"><div class="-mr-2 flex items-center md:hidden">'
			. '<button type="button" id="main-menu" aria-haspopup="true" class="inline-flex items-center justify-center rounded-md bg-gray-50 p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500"><span class="sr-only">Open main menu</span>'
			. '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg></button></div></div>'
			. '<div class="hidden md:flex md:space-x-10">' . $links('button') . '</div></nav>'
			. '<div id="mobile-menu" data-closed="true" class="absolute inset-x-0 top-0 p-2 transition data-[closed=true]:hidden md:hidden"><div class="overflow-hidden rounded-lg bg-white shadow-md ring-1 ring-black/5">'
			. '<div class="flex items-center justify-between px-5 pt-4"><button id="close-menu" type="button" class="inline-flex items-center justify-center rounded-md bg-white p-2 text-gray-400 hover:bg-gray-100"><span class="sr-only">Close menu</span>'
			. '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg></button></div>'
			. '<div role="menu" aria-orientation="vertical">' . $mobile . '</div></div></div>';
	}]);

	// Social icons.
	register_block_type('guru/socials', ['render_callback' => function () {
		$socials = [
			['Instagram', '@moon_meister', 'https://www.instagram.com/moon_meister/', '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 4 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zm5.2-9.4a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>'],
			['X', '@moon_meister', 'https://twitter.com/moon_meister', '<path d="M18.9 1.2h3.7l-8 9.2L24 22.8h-7.4l-5.8-7.6-6.6 7.6H.5l8.6-9.8L0 1.2h7.6l5.2 6.9zm-1.3 19.5h2L6.5 3.2H4.3z"/>'],
			['Bluesky', '@moonmeister.net', 'https://bsky.app/profile/moonmeister.net', '<path d="M12 10.8c-1.087-2.114-4.046-6.053-6.798-7.995C2.566.944 1.561 1.266.902 1.565.139 1.908 0 3.08 0 3.768c0 .69.378 5.65.624 6.479.815 2.736 3.713 3.66 6.383 3.364.136-.02.275-.039.415-.056-.138.022-.276.04-.415.056-3.912.58-7.387 2.005-2.83 7.078 5.013 5.19 6.87-1.113 7.823-4.308.953 3.195 2.05 9.271 7.733 4.308 4.267-4.308 1.172-6.498-2.74-7.078a8.741 8.741 0 0 1-.415-.056c.14.017.279.036.415.056 2.67.297 5.568-.628 6.383-3.364.246-.828.624-5.79.624-6.478 0-.69-.139-1.861-.902-2.206-.659-.298-1.664-.62-4.3 1.24C16.046 4.748 13.087 8.687 12 10.8Z"/>'],
		];
		$out = '<div class="flex justify-center space-x-6 md:order-2">';
		foreach ($socials as [$n, $h, $u, $p]) {
			$out .= sprintf('<a class="button" href="%s" title="%s" rel="noopener"><span class="sr-only">%s</span><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">%s</svg></a>', esc_url($u), esc_attr("$n - $h"), esc_html($n), $p);
		}
		return $out . '</div>';
	}]);

	// Reading time + current year.
	register_block_type('guru/reading-time', ['render_callback' => fn() => '<span>' . esc_html(guru_reading_time_text()) . '</span>']);
	register_block_type('guru/year', ['render_callback' => fn() => '<div class="mt-8 md:order-1 md:mt-0"><p class="text-center text-base text-gray-500">&copy;' . esc_html(date('Y')) . ' Alex Moon. All rights reserved.</p></div>']);
});
