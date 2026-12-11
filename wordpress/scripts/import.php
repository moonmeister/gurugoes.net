<?php
/**
 * Imports public content from the live headless WP into this dev install.
 * Run: wp eval-file /scripts/import.php [https://cms.gurugoes.net]
 */
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$base = rtrim($args[0] ?? 'https://cms.gurugoes.net', '/') . '/wp-json/wp/v2';

function src_get(string $url) {
	$r = wp_remote_get($url, ['timeout' => 60]);
	if (is_wp_error($r) || 200 !== wp_remote_retrieve_response_code($r)) { WP_CLI::warning("GET failed: $url"); return null; }
	return json_decode(wp_remote_retrieve_body($r), true);
}
function media_for(int $id, int $post_id, string $base): int {
	static $cache = [];
	if (!$id) return 0;
	if (isset($cache[$id])) return $cache[$id];
	$m = src_get("$base/media/$id");
	if (!$m) return 0;
	$att = media_sideload_image($m['source_url'], $post_id, $m['alt_text'] ?? '', 'id');
	if (is_wp_error($att)) { WP_CLI::warning($att->get_error_message()); return 0; }
	update_post_meta($att, '_wp_attachment_image_alt', $m['alt_text'] ?? '');
	return $cache[$id] = (int) $att;
}

// Categories
$catmap = [];
foreach (src_get("$base/categories?per_page=100") ?: [] as $c) {
	$existing = get_term_by('slug', $c['slug'], 'category');
	$catmap[$c['id']] = $existing ? $existing->term_id : wp_insert_term(html_entity_decode($c['name']), 'category', ['slug' => $c['slug'], 'description' => $c['description']])['term_id'];
}

// Front page
$front_id = 0;
foreach (src_get("$base/pages?per_page=100") ?: [] as $p) {
	$id = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => html_entity_decode($p['title']['rendered']), 'post_name' => $p['slug'], 'post_content' => $p['content']['rendered']], true);
	if (is_wp_error($id)) { WP_CLI::warning($id->get_error_message()); continue; }
	if ($thumb = media_for((int) $p['featured_media'], $id, $base)) set_post_thumbnail($id, $thumb);
	if (str_ends_with(rtrim($p['link'], '/'), 'gurugoes.net')) $front_id = $id; // page served at "/"
	WP_CLI::log("page: {$p['slug']}");
}
if ($front_id) { update_option('show_on_front', 'page'); update_option('page_on_front', $front_id); }

// Posts (+ comments)
$postmap = [];
foreach (src_get("$base/posts?per_page=100") ?: [] as $p) {
	$id = wp_insert_post([
		'post_type' => 'post', 'post_status' => 'publish',
		'post_title' => html_entity_decode($p['title']['rendered']), 'post_name' => $p['slug'],
		'post_date' => $p['date'], 'post_date_gmt' => $p['date_gmt'], 'post_modified' => $p['modified'],
		'post_content' => $p['content']['rendered'], 'post_excerpt' => wp_strip_all_tags($p['excerpt']['rendered']),
		'post_category' => array_values(array_filter(array_map(fn($c) => $catmap[$c] ?? null, $p['categories']))),
		'comment_status' => $p['comment_status'],
	], true);
	if (is_wp_error($id)) { WP_CLI::warning($id->get_error_message()); continue; }
	$postmap[$p['id']] = $id;
	if ($thumb = media_for((int) $p['featured_media'], $id, $base)) set_post_thumbnail($id, $thumb);
	WP_CLI::log("post: {$p['slug']}");
}
foreach (src_get("$base/comments?per_page=100") ?: [] as $c) {
	if (empty($postmap[$c['post']])) continue;
	wp_insert_comment(['comment_post_ID' => $postmap[$c['post']], 'comment_author' => $c['author_name'], 'comment_content' => wp_strip_all_tags($c['content']['rendered']), 'comment_date_gmt' => $c['date_gmt'], 'comment_date' => get_date_from_gmt($c['date_gmt']), 'comment_approved' => 1]);
}
WP_CLI::success('Imported ' . count($postmap) . ' posts.');
