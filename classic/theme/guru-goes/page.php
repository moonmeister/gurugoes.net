<?php get_header(); while (have_posts()) : the_post(); ?>
<div class="relative overflow-hidden rounded-3xl bg-white">
	<article <?php post_class('relative'); ?>>
		<h1 class="mt-8 text-center text-4xl font-extrabold tracking-tight text-gray-900"><?php the_title(); ?></h1>
		<div class="my-16 px-4 sm:px-6 lg:px-8">
			<div class="wp-blocks prose-lg prose-green mx-auto max-w-prose text-gray-500"><?php the_content(); ?></div>
		</div>
	</article>
</div>
<?php endwhile; get_footer(); ?>
