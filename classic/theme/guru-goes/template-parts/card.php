<?php /** Post card used in archives. */ ?>
<article <?php post_class('flex flex-col overflow-hidden rounded-lg shadow-lg'); ?>>
	<div class="shrink-0">
		<?php if (has_post_thumbnail()) :
			the_post_thumbnail('guru-card', ['class' => 'h-48 w-full object-cover', 'loading' => 'lazy']);
		else : ?>
			<div class="h-48 bg-green-600"></div>
		<?php endif; ?>
	</div>
	<div class="flex flex-1 flex-col justify-between bg-white p-6">
		<div class="flex-1">
			<p class="text-sm font-medium text-indigo-600">
				<?php foreach (get_the_category() as $cat) : ?>
					<a class="hover:underline" href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a>
				<?php endforeach; ?>
			</p>
			<a href="<?php the_permalink(); ?>" class="mt-4 block">
				<p class="text-xl font-semibold text-gray-900"><?php the_title(); ?></p>
				<div class="mt-3 text-base text-gray-500"><?php the_excerpt(); ?></div>
			</a>
		</div>
		<div class="mt-6 flex items-center">
			<div class="flex space-x-1 text-sm text-gray-500">
				<time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
				<span aria-hidden="true">&middot;</span>
				<span><?php echo esc_html(guru_reading_time()); ?></span>
			</div>
		</div>
	</div>
</article>
