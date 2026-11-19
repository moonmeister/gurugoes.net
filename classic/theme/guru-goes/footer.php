				</main>
			</div>
		</div>
	</div>
	<footer class="col-start-1 col-end-2 row-start-3 row-end-4">
		<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
			<div class="flex justify-center space-x-6 md:order-2">
				<?php foreach (guru_socials() as [$name, $handle, $url, $path]) : ?>
					<a href="<?php echo esc_url($url); ?>" title="<?php echo esc_attr("$name - $handle"); ?>" rel="noopener">
						<span class="sr-only"><?php echo esc_html($name); ?></span>
						<svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><?php echo $path; // static markup ?></svg>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="mt-8 md:order-1 md:mt-0">
				<p class="text-center text-base text-gray-500">&copy;<?php echo esc_html(date('Y')); ?> Alex Moon. All rights reserved.</p>
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
