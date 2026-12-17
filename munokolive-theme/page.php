<?php
/**
 * Gabarit des pages (contenu Elementor)
 */
get_header();

while ( have_posts() ) :
	the_post();
	if ( 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) ) {
		the_content();
	} else {
		$subtitle = has_excerpt() ? get_the_excerpt() : '';
		?>
		<section class="page-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-hero-media" aria-hidden="true"><?php the_post_thumbnail( 'mk-wide' ); ?></div>
			<?php endif; ?>
			<div class="wrap">
				<div class="page-hero-inner">
					<?php mk_breadcrumb(); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( $subtitle ) : ?>
						<p class="lead"><?php echo esc_html( wp_strip_all_tags( $subtitle ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<article class="section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="wrap">
				<div class="entry">
					<?php the_content(); ?>
					<?php
					wp_link_pages(
						array(
							'before' => '<div class="pagination">',
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
		</article>
		<?php
	}
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="wrap"><div class="entry">';
		comments_template();
		echo '</div></div>';
	}
endwhile;

get_footer();
