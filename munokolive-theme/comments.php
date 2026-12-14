<?php
/**
 * Commentaires
 */
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			printf(
				esc_html( _n( '%s commentaire', '%s commentaires', get_comments_number(), 'munokolive' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
			) );
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'  => __( 'Laisser un commentaire', 'munokolive' ),
		'label_submit' => __( 'Publier', 'munokolive' ),
		'class_submit' => 'btn btn--gold',
	) );
	?>
</div>
