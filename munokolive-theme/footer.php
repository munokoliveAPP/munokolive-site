<?php
/**
 * Pied de page
 */
?>
</main>

<?php $mk_footer_html = mk_render_elementor_template( 'footer' ); ?>
<?php if ( $mk_footer_html ) : ?>
	<?php echo $mk_footer_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php else : ?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-main">
			<div>
				<a class="brand brand-plate" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png?v=3.4.0' ); ?>" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-300.webp?v=3.4.0' ); ?> 300w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-600.webp?v=3.4.0' ); ?> 600w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png?v=3.4.0' ); ?> 900w" sizes="(max-width: 620px) 140px, 174px" alt="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — logo officiel' ); ?>" width="900" height="538" loading="lazy" decoding="async">
				</a>
				<p style="margin-top:1.2rem">
					<?php esc_html_e( 'Munokolive, plateforme internationale qui détecte, rassemble et accompagne les talents et les entreprises.', 'munokolive' ); ?>
				</p>
				<div class="footer-contact">
					<?php if ( mk_option( 'topbar_phone' ) ) : ?>
						<a href="<?php echo esc_url( mk_phone_href() ); ?>"><?php echo mk_icon( 'phone', 15 ); // phpcs:ignore ?> <?php echo esc_html( mk_option( 'topbar_phone' ) ); ?></a>
					<?php endif; ?>
					<?php if ( mk_option( 'topbar_email' ) ) : ?>
						<a href="mailto:<?php echo esc_attr( mk_option( 'topbar_email' ) ); ?>"><?php echo mk_icon( 'mail', 15 ); // phpcs:ignore ?> <?php echo esc_html( mk_option( 'topbar_email' ) ); ?></a>
					<?php endif; ?>
					<?php if ( mk_option( 'topbar_email2' ) ) : ?>
						<a href="mailto:<?php echo esc_attr( mk_option( 'topbar_email2' ) ); ?>"><?php echo mk_icon( 'mail', 15 ); // phpcs:ignore ?> <?php echo esc_html( mk_option( 'topbar_email2' ) ); ?></a>
					<?php endif; ?>
					<?php if ( mk_whatsapp_url() ) : ?>
						<a href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo mk_icon( 'whatsapp', 15 ); // phpcs:ignore ?> <?php esc_html_e( 'WhatsApp', 'munokolive' ); ?></a>
					<?php endif; ?>
				</div>
				<h3><?php esc_html_e( 'Suivez-nous', 'munokolive' ); ?></h3>
				<div class="footer-socials"><?php echo mk_social_links(); // phpcs:ignore ?></div>
				<p class="footer-social-note"><?php esc_html_e( 'Facebook · YouTube · TikTok · LinkedIn · WhatsApp', 'munokolive' ); ?></p>
				<?php if ( mk_whatsapp_url() ) : ?>
					<a class="btn btn--whatsapp" href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo mk_icon( 'whatsapp', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Écrire à Munokolive sur WhatsApp', 'munokolive' ); ?></a>
				<?php endif; ?>
			</div>

			<div>
				<h3><?php esc_html_e( 'Liens rapides', 'munokolive' ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( mk_page_url( 'qui-sommes-nous' ) ); ?>"><?php esc_html_e( 'À propos', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'notre-vision' ) ); ?>"><?php esc_html_e( 'Notre vision', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'nos-services' ) ); ?>"><?php esc_html_e( 'Nos services', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'rejoindre' ) ); ?>"><?php esc_html_e( 'Rejoindre', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'actualites' ) ); ?>"><?php esc_html_e( 'Actualités', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'faq' ) ); ?>"><?php esc_html_e( 'Questions fréquentes', 'munokolive' ); ?></a></li>
				</ul>
				<form class="footer-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="footer-search-input"><?php esc_html_e( 'Rechercher sur le site', 'munokolive' ); ?></label>
					<input id="footer-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Rechercher…', 'munokolive' ); ?>">
					<button type="submit"><?php esc_html_e( 'OK', 'munokolive' ); ?></button>
				</form>
			</div>

			<div>
				<h3><?php esc_html_e( 'Nos pôles', 'munokolive' ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( mk_page_url( 'munokolive-music' ) ); ?>">Munokolive Music</a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'munokolive-media' ) ); ?>">Munokolive Media</a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'munokolive-food' ) ); ?>">Munokolive Food</a></li>
				</ul>
				<h3 style="margin-top:1.6rem"><?php esc_html_e( 'Nous trouver', 'munokolive' ); ?></h3>
				<ul class="footer-links">
					<li><?php echo mk_icon( 'pin', 14 ); // phpcs:ignore ?> Afrique</li>
					<li><?php echo mk_icon( 'clock', 14 ); // phpcs:ignore ?> <?php esc_html_e( 'Lun. – Ven., 9h – 17h', 'munokolive' ); ?></li>
				</ul>
			</div>

			<div class="footer-news">
				<h3><?php esc_html_e( 'Newsletter', 'munokolive' ); ?></h3>
				<p style="max-width:none"><?php esc_html_e( 'Recevez nos actualités et notre message d’encouragement.', 'munokolive' ); ?></p>
				<?php if ( is_active_sidebar( 'footer-newsletter' ) ) : ?>
					<?php dynamic_sidebar( 'footer-newsletter' ); ?>
				<?php else : ?>
					<a class="btn btn--gold btn--sm" href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Je souhaite recevoir les actualités', 'munokolive' ); ?></a>
					<small><?php esc_html_e( 'La newsletter sera bientôt disponible. En attendant, écrivez-nous pour être informé(e).', 'munokolive' ); ?></small>
				<?php endif; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<p style="margin:0">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'Tous droits réservés', 'munokolive' ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Pages légales', 'munokolive' ); ?>">
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'items_wrap'     => '<ul class="footer-legal-list">%3$s</ul>',
						'fallback_cb'    => false,
						'walker'         => new Walker_Nav_Menu(),
					) );
				} else {
					?>
					<a href="<?php echo esc_url( mk_page_url( 'mentions-legales' ) ); ?>"><?php esc_html_e( 'Mentions légales', 'munokolive' ); ?></a>
					<a href="<?php echo esc_url( mk_page_url( 'politique-de-confidentialite' ) ); ?>"><?php esc_html_e( 'Politique de confidentialité', 'munokolive' ); ?></a>
					<a href="<?php echo esc_url( mk_page_url( 'conditions-utilisation' ) ); ?>"><?php esc_html_e( 'Conditions d’utilisation', 'munokolive' ); ?></a>
					<?php
				}
				?>
			</nav>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php if ( mk_whatsapp_url() && is_page( 'contact' ) ) : ?>
	<a class="wa-float" href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Écrire sur WhatsApp', 'munokolive' ); ?>">
		<?php echo mk_icon( 'whatsapp', 22 ); // phpcs:ignore ?>
		<span><?php esc_html_e( 'WhatsApp', 'munokolive' ); ?></span>
	</a>
<?php endif; ?>

<button class="mk-top" type="button" aria-label="<?php esc_attr_e( 'Retour en haut', 'munokolive' ); ?>"><?php echo mk_icon( 'arrow', 20 ); // phpcs:ignore ?></button>

<?php wp_footer(); ?>
</body>
</html>
