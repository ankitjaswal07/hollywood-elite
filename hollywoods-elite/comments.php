<?php
/**
 * Comments template.
 *
 * @package HollywoodsElite
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="he-comments" aria-labelledby="comments-title">

	<?php if ( have_comments() ) : ?>
		<h2 id="comments-title" class="he-comments-title">
			<?php
			$he_comment_count = get_comments_number();
			printf(
				/* translators: %s: post title */
				esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $he_comment_count, 'comments title', 'hollywoods-elite' ) ),
				number_format_i18n( $he_comment_count ),
				get_the_title()
			);
			?>
		</h2>

		<ol class="he-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 56,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( 'Older comments', 'hollywoods-elite' ),
				'next_text' => __( 'Newer comments', 'hollywoods-elite' ),
			)
		);
		?>

	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
		<p class="he-comments-closed">
			<?php esc_html_e( 'Comments are closed.', 'hollywoods-elite' ); ?>
		</p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => __( 'Leave a reply', 'hollywoods-elite' ),
			'title_reply_to'     => __( 'Reply to %s', 'hollywoods-elite' ),
			'cancel_reply_link'  => __( 'Cancel reply', 'hollywoods-elite' ),
			'label_submit'       => __( 'Post comment', 'hollywoods-elite' ),
			'class_submit'       => 'he-btn he-btn--gold',
			'comment_notes_before' => '',
			'comment_notes_after'  => '',
		)
	);
	?>

</section>
