<?php if (post_password_required()) return; ?>
<section id="comments" class="bg-green-900/10 p-8 text-green-800">
	<h2 class="py-4 text-lg font-bold">Comments</h2>
	<?php if (have_comments()) : ?>
		<ol class="space-y-4">
			<?php wp_list_comments(['style' => 'ol', 'avatar_size' => 0, 'short_ping' => true]); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<hr class="my-4 mt-6">
	<?php if (!comments_open()) : ?>
		<div>Comments are disabled for this post</div>
	<?php else :
		comment_form([
			'class_form'    => 'space-y-4',
			'class_submit'  => 'button cursor-pointer',
			'title_reply'   => 'Leave a comment',
			'comment_field' => '<p class="comment-form-comment"><label class="block text-sm font-medium" for="comment">Comment</label><textarea id="comment" name="comment" rows="5" class="form-inputs w-full" required></textarea></p>',
		]);
	endif; ?>
</section>
