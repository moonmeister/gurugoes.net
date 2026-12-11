<?php
/**
 * Creates (or refreshes) the "Primary" navigation menu: an "All" home link
 * plus every non-empty category. Menus are content in a block theme, so this
 * runs per install instead of hardcoding term IDs in the theme.
 *
 * Run: wp eval-file scripts/navigation.php
 */
$blocks = ['<!-- wp:home-link {"label":"All"} /-->'];
foreach (get_categories(['hide_empty' => true, 'orderby' => 'name']) as $cat) {
	$blocks[] = sprintf(
		'<!-- wp:navigation-link %s /-->',
		wp_json_encode([
			'label' => $cat->name,
			'type'  => 'category',
			'id'    => $cat->term_id,
			'url'   => get_category_link($cat),
			'kind'  => 'taxonomy',
		], JSON_UNESCAPED_SLASHES)
	);
}
$existing = get_posts(['post_type' => 'wp_navigation', 'name' => 'primary', 'post_status' => 'any', 'numberposts' => 1]);
$id = wp_insert_post([
	'ID'           => $existing[0]->ID ?? 0,
	'post_type'    => 'wp_navigation',
	'post_name'    => 'primary',
	'post_title'   => 'Primary',
	'post_status'  => 'publish',
	'post_content' => implode("\n", $blocks),
], true);
is_wp_error($id) ? WP_CLI::error($id) : WP_CLI::success("Primary navigation #$id with " . (count($blocks) - 1) . ' categories.');
