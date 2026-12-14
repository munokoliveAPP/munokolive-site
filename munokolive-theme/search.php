<?php
/**
 * Résultats de recherche
 */
get_header();
?>
<section class="page-hero">
	<div class="wrap">
		<div class="page-hero-inner">
			<?php mk_breadcrumb(); ?>
			<span class="eyebrow"><?php esc_html_e( 'Recherche', 'munokolive' ); ?></span>
			<h1>« <?php echo esc_html( get_search_query() ); ?> »</h1>
			<p class="lead"><?php printf( esc_html( _n( '%s résultat', '%s résultats', (int) $wp_query->found_posts, 'munokolive' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) ); ?></p>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card' ); endwhile; ?>
			</div>
			<div class="pagination"><?php echo paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?></div>
		<?php else : ?>
			<div class="entry">
				<p><?php esc_html_e( 'Aucun résultat. Essayez un autre mot.', 'munokolive' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
