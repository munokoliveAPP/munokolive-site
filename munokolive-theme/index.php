<?php
/**
 * Liste des articles (page blog / accueil du blog)
 */
get_header();

$title    = is_home() ? __( 'Actualités', 'munokolive' ) : get_the_archive_title();
$subtitle = is_home() ? __( 'Histoires, talents, conseils et coulisses de la famille Munokolive.', 'munokolive' ) : get_the_archive_description();
?>
<section class="page-hero">
	<div class="wrap">
		<div class="page-hero-inner">
			<?php mk_breadcrumb(); ?>
			<span class="eyebrow"><?php esc_html_e( 'Le journal', 'munokolive' ); ?></span>
			<h1><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="lead"><?php echo esc_html( wp_strip_all_tags( $subtitle ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="filters">
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>" class="<?php echo is_home() ? 'active' : ''; ?>"><?php esc_html_e( 'Tout', 'munokolive' ); ?></a>
			<?php
			$categories = get_categories( array( 'hide_empty' => true ) );
			foreach ( $categories as $category ) {
				printf(
					'<a href="%s" class="%s">%s</a>',
					esc_url( get_category_link( $category->term_id ) ),
					is_category( $category->term_id ) ? 'active' : '',
					esc_html( $category->name )
				);
			}
			?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				?>
			</div>
			<div class="pagination">
				<?php echo paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?>
			</div>
		<?php else : ?>
			<div class="card center" style="padding:3rem">
				<h3><?php esc_html_e( 'Aucun article pour le moment', 'munokolive' ); ?></h3>
				<p><?php esc_html_e( 'Revenez bientôt : de nouveaux articles arrivent.', 'munokolive' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
