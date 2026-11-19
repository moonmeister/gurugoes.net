<?php /** Card grid for the main loop. */ ?>
<div class="relative px-4 pt-4 pb-20 sm:px-6 lg:px-8 lg:pt-24 lg:pb-28">
	<div class="relative mx-auto max-w-7xl">
		<div class="mx-auto mt-12 grid max-w-lg gap-5 md:max-w-xl md:grid-cols-2 lg:max-w-none lg:grid-cols-3">
			<?php while (have_posts()) : the_post(); get_template_part('template-parts/card'); endwhile; ?>
		</div>
		<div class="mt-12 text-center"><?php the_posts_pagination(['mid_size' => 1]); ?></div>
	</div>
</div>
