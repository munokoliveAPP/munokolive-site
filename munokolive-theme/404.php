<?php
/**
 * Page 404
 */
get_header();
?>
<section class="page-hero">
	<div class="wrap">
		<div class="page-hero-inner">
			<span class="eyebrow">404</span>
			<h1><?php esc_html_e( 'Cette page s’est perdue en chemin', 'munokolive' ); ?></h1>
			<p class="lead"><?php esc_html_e( 'Le lien est peut-être ancien. Revenez à l’accueil ou explorez nos pages.', 'munokolive' ); ?></p>
			<div class="btn-row">
				<a class="btn btn--gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'munokolive' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'munokolive' ); ?></a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
