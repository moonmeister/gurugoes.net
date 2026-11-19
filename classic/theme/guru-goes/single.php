<?php get_header(); while (have_posts()) : the_post(); ?>
<div class="relative overflow-hidden rounded-3xl bg-white">
	<article <?php post_class('relative'); ?>>
		<header class="static mx-auto w-full text-lg">
			<div class="grid w-full" style="grid-template-columns:1fr auto 1fr;grid-template-rows:1fr auto 1fr;gap:1em">
				<div class="col-span-full row-span-full">
					<?php if (has_post_thumbnail()) the_post_thumbnail('full', ['class' => 'w-full object-cover max-h-96']);
					else echo '<div class="bg-green-600 max-h-96"></div>'; ?>
				</div>
				<h1 class="z-10 col-start-2 col-end-3 row-start-2 row-end-3">
					<span class="mt-2 block rounded-lg bg-green-700/50 p-2 text-center text-3xl leading-8 font-extrabold tracking-tight text-white sm:text-4xl"><?php the_title(); ?></span>
				</h1>
			</div>
			<div class="text-center text-sm leading-8 text-gray-500">
				<time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
				<span aria-hidden="true">&nbsp;&middot;&nbsp;</span>
				<span><?php echo esc_html(guru_reading_time()); ?></span>
			</div>
		</header>
		<div class="my-16 px-4 sm:px-6 lg:px-8">
			<div class="wp-blocks prose-lg prose-green mx-auto mt-6 max-w-prose text-gray-500"><?php the_content(); ?></div>
		</div>
	</article>
	<?php comments_template(); ?>
</div>
<?php endwhile; get_footer(); ?>
