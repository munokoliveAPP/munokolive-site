<?php
/**
 * Carte d'article (boucle)
 */
?>
<article <?php post_class( 'post-card' ); ?> data-reveal>
	<a class="post-card-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'mk-card' );
		} else {
			echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/hero.webp' ) . '" alt="">';
		}
		$cats = get_the_category();
		if ( $cats ) {
			echo '<span class="post-card-cat">' . esc_html( $cats[0]->name ) . '</span>';
		}
		?>
	</a>
	<div class="post-card-body">
		<div class="post-card-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
		</div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<a class="link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Lire la suite', 'munokolive' ); ?>
			<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
		</a>
	</div>
</article>
