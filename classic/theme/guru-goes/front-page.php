<?php get_header(); ?>
<?php if (have_posts()) : ?>
	<?php
	// Front page = static page with the "about" intro; posts listed below.
	$intro = is_page() ? get_post() : null;
	if ($intro) : ?>
	<section class="grid-rows-2 items-center gap-4 sm:grid sm:grid-cols-3 sm:grid-rows-1 md:gap-8 lg:gap-16">
		<div class="p-8 sm:col-start-1 sm:col-end-2 sm:p-4">
			<?php echo get_the_post_thumbnail($intro, 'large', ['class' => 'rounded-full', 'loading' => 'eager']); ?>
		</div>
		<div class="text-center sm:col-start-2 sm:col-end-4">
			<h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
				<span class="block xl:inline"><?php echo esc_html(get_the_title($intro)); ?></span>
			</h1>
			<div class="mx-auto mt-3 max-w-md text-base text-gray-600 sm:text-lg md:mt-5 md:max-w-3xl md:text-xl">
				<?php echo apply_filters('the_content', $intro->post_content); ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
<?php endif; ?>
<section>
	<?php
	$posts = new WP_Query(['post_type' => 'post', 'paged' => max(1, get_query_var('paged'))]);
	$GLOBALS['wp_query'] = $posts; // let get_template_part / pagination use this query
	if ($posts->have_posts()) get_template_part('template-parts/grid');
	wp_reset_query();
	?>
</section>
<?php get_footer(); ?>
