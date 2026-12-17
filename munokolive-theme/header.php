<?php
/**
 * En-tête du site
 */

/* Le menu est généré une seule fois, puis réutilisé sur desktop et sur mobile. */
$mk_menu_html = '';
if ( has_nav_menu( 'primary' ) ) {
	ob_start();
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'container'      => false,
		'depth'          => 3,
		'fallback_cb'    => false,
	) );
	$mk_menu_html = ob_get_clean();
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#02050F">
	<link rel="manifest" href="<?php echo esc_url( get_template_directory_uri() . '/manifest.json' ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png' ); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
	(function(){try{
		var q=new URLSearchParams(location.search),l=q.get('lang');
		if(l==='fr'||l==='en'){document.cookie='mk_lang='+l+';path=/;max-age=31536000;samesite=lax';return;}
		var m=document.cookie.match(/(?:^|;\s*)mk_lang=(fr|en)/);
		var ua=navigator.userAgent||'';
		if(/(bot|crawler|spider|slurp|bingpreview|facebookexternalhit|twitterbot|linkedinbot|pinterest|whatsapp|googleother|headlesschrome|lighthouse)/i.test(ua)){return;}
		var want=m?m[1]:(((navigator.language||'fr').toLowerCase().indexOf('fr')===0)?'fr':'en');
		var cur=(document.documentElement.lang||'fr').toLowerCase();
		if((want==='en'&&cur.indexOf('en')!==0)||(want==='fr'&&cur.indexOf('en')===0)){location.replace(location.pathname+'?lang='+want+location.hash);}
	}catch(e){}})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="mk-progress" aria-hidden="true"></div>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Aller au contenu', 'munokolive' ); ?></a>

<div class="topbar">
	<div class="wrap">
		<div class="topbar-contact">
			<?php if ( mk_option( 'topbar_phone' ) ) : ?>
				<a href="<?php echo esc_url( mk_phone_href() ); ?>">
					<?php echo mk_icon( 'phone', 14 ); // phpcs:ignore ?>
					<?php echo esc_html( mk_option( 'topbar_phone' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( mk_whatsapp_url() ) : ?>
				<a class="whatsapp-link" href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener">
					<?php echo mk_icon( 'whatsapp', 14 ); // phpcs:ignore ?>
					WhatsApp
				</a>
			<?php endif; ?>
			<?php if ( mk_option( 'topbar_email' ) ) : ?>
				<a href="mailto:<?php echo esc_attr( mk_option( 'topbar_email' ) ); ?>">
					<?php echo mk_icon( 'mail', 14 ); // phpcs:ignore ?>
					<?php echo esc_html( mk_option( 'topbar_email' ) ); ?>
				</a>
			<?php endif; ?>
			<span class="topbar-text"><?php echo esc_html( mk_option( 'topbar_text' ) ); ?></span>
		</div>
		<div class="topbar-right">
			<div class="topbar-actions">
				<a class="topbar-btn topbar-btn--chat" href="<?php echo esc_url( mk_page_url( 'tchat' ) ); ?>"><span class="btn-chat-dot"></span>💬 Tchat</a>
				<a class="topbar-btn topbar-btn--gold" href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php echo esc_html( mk_option( 'header_cta_label' ) ); ?></a>
			</div>
			<div class="topbar-socials"><?php echo mk_social_links(); // phpcs:ignore ?></div>
			<?php mk_lang_switcher(); ?>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="wrap header-inner">
		<?php mk_the_logo(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'munokolive' ); ?>">
			<?php
			if ( $mk_menu_html ) {
				echo $mk_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Accueil', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'qui-sommes-nous' ) ); ?>"><?php esc_html_e( 'À propos', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'notre-vision' ) ); ?>"><?php esc_html_e( 'Notre vision', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'nos-services' ) ); ?>"><?php esc_html_e( 'Nos services', 'munokolive' ); ?></a></li>
					<li><a href="<?php echo esc_url( mk_page_url( 'actualites' ) ); ?>"><?php esc_html_e( 'Actualités', 'munokolive' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="header-cta">
			<button class="nav-toggle" aria-expanded="false" aria-controls="nav-drawer" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'munokolive' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

</header>

<div class="nav-drawer" id="nav-drawer">
	<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Menu mobile', 'munokolive' ); ?>">
		<?php echo $mk_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</nav>
	<a class="btn btn--chat" href="<?php echo esc_url( mk_page_url( 'tchat' ) ); ?>"><span class="btn-chat-dot"></span>💬 Tchat</a>
	<a class="btn btn--gold" href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php echo esc_html( mk_option( 'header_cta_label' ) ); ?></a>
	<?php if ( mk_whatsapp_url() ) : ?>
		<a class="btn btn--ghost" href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Écrire sur WhatsApp', 'munokolive' ); ?></a>
	<?php endif; ?>
</div>

<main id="content">
