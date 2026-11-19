<?php get_header(); ?>
<section>
	<?php if (have_posts()) get_template_part('template-parts/grid'); else : ?>
		<p class="text-center text-gray-600">Nothing here yet.</p>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
