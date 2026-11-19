<?php get_header(); ?>
<section>
	<div class="text-center">
		<h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
			<span class="block xl:inline"><?php echo esc_html(get_the_archive_title()); ?></span>
		</h1>
		<div class="mx-auto mt-3 max-w-md text-base text-gray-500 sm:text-lg md:mt-5 md:max-w-3xl md:text-xl"><?php the_archive_description(); ?></div>
	</div>
</section>
<section>
	<?php get_template_part('template-parts/grid'); ?>
</section>
<?php get_footer(); ?>
