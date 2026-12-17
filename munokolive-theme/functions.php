<?php
/**
 * Munokolive — thème WordPress sur mesure
 * Music · Media · Food
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MK_VERSION', '3.16.0' );

/* -------------------------------------------------------------------------
 * Réglages du thème
 * ---------------------------------------------------------------------- */
function munokolive_setup() {
	load_theme_textdomain( 'munokolive', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 360,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );

	add_image_size( 'mk-card', 720, 480, true );
	add_image_size( 'mk-wide', 1400, 800, true );

	/* Palette officielle Munokolive (utile pour Gutenberg et Elementor) */
	add_theme_support( 'editor-color-palette', array(
		array( 'name' => __( 'Bleu Munokolive', 'munokolive' ), 'slug' => 'mk-blue', 'color' => '#0A1E82' ),
		array( 'name' => __( 'Jaune Munokolive', 'munokolive' ), 'slug' => 'mk-yellow', 'color' => '#FFD400' ),
		array( 'name' => __( 'Rouge Munokolive', 'munokolive' ), 'slug' => 'mk-red', 'color' => '#F50505' ),
		array( 'name' => __( 'Orange Munokolive', 'munokolive' ), 'slug' => 'mk-orange', 'color' => '#FF5A00' ),
		array( 'name' => __( 'Bleu nuit', 'munokolive' ), 'slug' => 'mk-night', 'color' => '#06102B' ),
		array( 'name' => __( 'Blanc', 'munokolive' ), 'slug' => 'mk-white', 'color' => '#FFFFFF' ),
	) );

	register_nav_menus( array(
		'primary' => __( 'Menu principal', 'munokolive' ),
		'footer'  => __( 'Pied de page — pages légales', 'munokolive' ),
	) );
}
add_action( 'after_setup_theme', 'munokolive_setup' );
/* -------------------------------------------------------------------------
 * Styles et scripts
 * ---------------------------------------------------------------------- */
function munokolive_assets() {
	wp_enqueue_style( 'munokolive-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), MK_VERSION );
	wp_enqueue_script( 'munokolive', get_template_directory_uri() . '/assets/js/theme.js', array(), MK_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'munokolive_assets' );

/* -------------------------------------------------------------------------
 * Valeurs par défaut du thème
 * ---------------------------------------------------------------------- */
function mk_defaults() {
	return array(
		'topbar_phone'        => '+225 05 84 08 46 12',
		'topbar_email'        => 'info@munokolive.com',
		'topbar_email2'       => 'munokolive@gmail.com',
		'topbar_text'         => __( 'Plateforme internationale du talent gospel', 'munokolive' ),
		'social_facebook'     => 'https://www.facebook.com/munokolive/',
		'social_instagram'    => '',
		'social_youtube'      => 'https://www.youtube.com/@Munokolive',
		'social_tiktok'       => 'https://www.tiktok.com/@munokolive.com',
		'social_linkedin'     => 'https://www.linkedin.com/company/munokolive/',
		'social_whatsapp'     => 'https://wa.me/2250584084612',
		'whatsapp_message'    => __( 'Bonjour Munokolive, je vous écris depuis votre site munokolive.com. Je souhaite vous contacter.', 'munokolive' ),
		'president_name'      => 'Christian Anisonok',
		'president_role'      => __( 'Président fondateur de Munokolive', 'munokolive' ),
		'president_image'     => '',
		'president_page'      => '',
		'pole_music_image'    => '',
		'pole_media_image'    => '',
		'pole_food_image'     => '',
		'about_image'         => '',
		'hero_eyebrow'        => __( 'Music · Media · Food', 'munokolive' ),
		'hero_title'          => __( 'Vivez de votre passion.', 'munokolive' ),
		'hero_title_accent'   => __( 'Bâtissez votre avenir.', 'munokolive' ),
		'hero_text'           => __( 'Munokolive est une plateforme internationale qui détecte, rassemble et accompagne les personnes talentueuses et les entreprises sur le chemin du progrès.', 'munokolive' ),
		'hero_btn1_label'     => __( 'Rejoindre Munokolive', 'munokolive' ),
		'hero_btn1_url'       => '',
		'hero_btn2_label'     => __( 'Découvrir notre vision', 'munokolive' ),
		'hero_btn2_url'       => '',
		'hero_image'          => '',
		'stat1_value'         => '3',
		'stat1_label'         => __( 'Pôles d’activité', 'munokolive' ),
		'stat2_value'         => '7',
		'stat2_label'         => __( 'Valeurs fondatrices', 'munokolive' ),
		'stat3_value'         => '1',
		'stat3_label'         => __( 'Vision à long terme', 'munokolive' ),
		'stat4_value'         => '2036',
		'stat4_label'         => __( 'Horizon du projet', 'munokolive' ),
		'header_cta_label'    => __( 'Nous contacter', 'munokolive' ),
		'president_quote'     => __( 'Notre ambition n’est pas de faire du bruit. C’est de laisser une trace : des jeunes qui vivent de leur passion, des familles qui vivent dignement, une plateforme qui grandit avec les générations.', 'munokolive' ),
	);
}

/* -------------------------------------------------------------------------
 * Vitesse : polices locales, scripts différés, code inutile retiré
 * ---------------------------------------------------------------------- */
function mk_preload_assets() {
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/sora.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/inter.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	if ( is_front_page() ) {
		echo '<link rel="preload" href="' . esc_url( mk_hero_image() ) . '" as="image" fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'mk_preload_assets', 1 );

function mk_clean_head() {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
}
add_action( 'init', 'mk_clean_head' );

function mk_dequeue_frontend_extras() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}
	/* Elementor n’est pas utilisé pour construire les pages : on retire son CSS,
	 * son JavaScript et ses polices Roboto sur le site public. */
	global $wp_styles, $wp_scripts;
	if ( $wp_styles && ! empty( $wp_styles->queue ) ) {
		foreach ( (array) $wp_styles->queue as $handle ) {
			if ( preg_match( '/^(elementor|e-|base-(desktop|mobile))/', $handle ) ) {
				wp_dequeue_style( $handle );
			}
		}
	}
	if ( $wp_scripts && ! empty( $wp_scripts->queue ) ) {
		foreach ( (array) $wp_scripts->queue as $handle ) {
			if ( preg_match( '/^(elementor|e-agents)/', $handle ) ) {
				wp_dequeue_script( $handle );
			}
		}
	}
}
/* Elementor est chargé sur le site public : toutes les pages, l'en-tête et le pied de page sont éditables avec Elementor. */

function mk_defer_theme_script( $tag, $handle, $src ) {
	if ( 'munokolive' === $handle ) {
		$tag = '<script src="' . esc_url( $src ) . '" defer></script>';
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'mk_defer_theme_script', 10, 3 );

function mk_remove_wp_embed() {
	wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'mk_remove_wp_embed', 1 );

/* -------------------------------------------------------------------------
 * Référencement : description par défaut si Yoast n’en a pas
 * ---------------------------------------------------------------------- */
function mk_default_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && ! empty( $post->post_excerpt ) ) {
			return wp_strip_all_tags( $post->post_excerpt );
		}
		if ( $post && ! empty( $post->post_content ) ) {
			$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			$text = trim( preg_replace( '/\s+/', ' ', $text ) );
			if ( $text ) {
				return wp_trim_words( $text, 24, '…' );
			}
		}
	}
	return __( 'Munokolive, plateforme internationale du talent gospel : Music, Media, Food. Découvrez notre vision, nos actions et rejoignez-nous.', 'munokolive' );
}

function mk_default_meta_tag() {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}
	if ( is_singular() || is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( mk_default_description() ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mk_default_meta_tag', 2 );

/* -------------------------------------------------------------------------
 * Nettoyage automatique du cache
 * - Tous les jours à 3 h : cache des pages + anciennes données temporaires.
 * - À chaque publication ou mise à jour, WP Super Cache vide déjà la page.
 * ---------------------------------------------------------------------- */
function mk_schedule_cache_clean() {
	if ( ! wp_next_scheduled( 'mk_daily_cache_clean' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 03:00' ), 'daily', 'mk_daily_cache_clean' );
	}
}
add_action( 'init', 'mk_schedule_cache_clean' );

function mk_daily_cache_clean() {
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	if ( function_exists( 'delete_expired_transients' ) ) {
		delete_expired_transients( true );
	}
}
add_action( 'mk_daily_cache_clean', 'mk_daily_cache_clean' );

/* -------------------------------------------------------------------------
 * Purge du cache Cloudflare après publication ou modification.
 * La zone et la clé sont dans wp-config.php (MK_CF_ZONE, MK_CF_TOKEN).
 * Elles ne sont jamais dans ce dépôt public.
 * ---------------------------------------------------------------------- */
function mk_cloudflare_purge() {
	if ( ! defined( 'MK_CF_ZONE' ) || ! defined( 'MK_CF_TOKEN' ) ) {
		return;
	}
	$response = wp_remote_post(
		'https://api.cloudflare.com/client/v4/zones/' . MK_CF_ZONE . '/purge_cache',
		array(
			'timeout' => 8,
			'headers' => array(
				'Authorization' => 'Bearer ' . MK_CF_TOKEN,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( array( 'purge_everything' => true ) ),
		)
	);
	if ( is_wp_error( $response ) ) {
		error_log( 'MK Cloudflare purge: ' . $response->get_error_message() );
	}
}

function mk_purge_on_save( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( 'publish' !== $post->post_status ) {
		return;
	}
	mk_cloudflare_purge();
}
add_action( 'save_post', 'mk_purge_on_save', 20, 2 );

function mk_purge_on_delete( $post_id ) {
	if ( 'publish' === get_post_status( $post_id ) ) {
		mk_cloudflare_purge();
	}
}
add_action( 'wp_trash_post', 'mk_purge_on_delete' );
add_action( 'before_delete_post', 'mk_purge_on_delete' );

/* Données structurées FAQ pour la page Questions fréquentes */
function mk_faq_schema() {
	if ( ! is_page( 'faq' ) ) {
		return;
	}
	$content = get_post_field( 'post_content', get_queried_object_id() );
	$items   = array();
	if ( preg_match_all( '/<h3[^>]*>(.*?)<\/h3>\s*(?:<!--[^>]*-->\s*)*<p[^>]*>(.*?)<\/p>/is', $content, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $row ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => mk_translate_text( wp_strip_all_tags( $row[1] ) ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => mk_translate_text( wp_strip_all_tags( $row[2] ) ),
				),
			);
		}
	}
	if ( ! $items ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mk_faq_schema', 22 );

/* Fichier de clé IndexNow : permet aux moteurs (Bing, Yandex…) d’être prévenus
 * des nouveaux contenus pour une indexation plus rapide. */
function mk_indexnow_key_file() {
	if ( isset( $_SERVER['REQUEST_URI'] ) && false !== strpos( $_SERVER['REQUEST_URI'], '/munokoliveindexnow2026key.txt' ) ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'munokoliveindexnow2026key';
		exit;
	}
}
add_action( 'init', 'mk_indexnow_key_file', 0 );

/* Coordonnées : liens téléphone et WhatsApp */
function mk_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', mk_option( 'topbar_phone' ) );
}

function mk_whatsapp_url( $message = '' ) {
	$phone = preg_replace( '/[^0-9]/', '', mk_option( 'topbar_phone' ) );
	$url   = mk_option( 'social_whatsapp' );
	if ( $url && preg_match( '/\d{8,}/', $url, $m ) ) {
		$phone = $m[0];
	}
	if ( ! $phone ) {
		return '';
	}
	/* wa.me ouvre directement la discussion : l’application si elle est
	 * installée, sinon WhatsApp Web dans le navigateur, sans téléchargement. */
	$msg = $message ? $message : mk_option( 'whatsapp_message' );
	$base = 'https://wa.me/' . $phone;
	return $msg ? $base . '?text=' . rawurlencode( $msg ) : $base;
}

/* Image réglable dans le personnaliseur, sinon image du thème */
function mk_img( $key, $fallback ) {
	$value = mk_option( $key );
	return $value ? $value : get_template_directory_uri() . '/assets/img/' . $fallback;
}

function mk_option( $key ) {
	$defaults = mk_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/* -------------------------------------------------------------------------
 * Icônes SVG
 * ---------------------------------------------------------------------- */
function mk_icon( $name, $size = 18 ) {
	$icons = array(
		'phone'     => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'youtube'   => '<path d="M22.5 6.4a2.8 2.8 0 0 0-2-2C18.8 4 12 4 12 4s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2C5.2 20 12 20 12 20s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6z"/><path d="m10 15 5-3-5-3z"/>',
		'tiktok'    => '<path d="M16 3v9.5a4.5 4.5 0 1 1-4-4.5"/><path d="M16 3a5 5 0 0 0 5 5"/>',
		'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-13h4v2a6 6 0 0 1 2-2z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
		'whatsapp'  => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.2-5.2A8.5 8.5 0 1 1 21 11.5z"/>',
		'arrow'     => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'music'     => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
		'camera'    => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
		'food'      => '<path d="M4 3v8a2 2 0 0 0 4 0V3"/><path d="M6 11v10"/><path d="M18 3c-2 0-3 2-3 5s1 4 3 4 3-1 3-4-1-5-3-5z"/><path d="M18 12v9"/>',
		'check'     => '<path d="m20 6-11 11-5-5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'spark'     => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M18 6l-2.5 2.5M8.5 15.5 6 18"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" width="' . esc_attr( $size ) . '" height="' . esc_attr( $size ) . '" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */
function mk_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

function mk_page( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? $page : null;
}

function mk_hero_image() {
	$custom = mk_option( 'hero_image' );
	if ( $custom ) {
		return $custom;
	}
	return get_template_directory_uri() . '/assets/img/hero.webp';
}

function mk_site_initials() {
	$name = get_bloginfo( 'name' );
	return strtoupper( mb_substr( trim( $name ), 0, 1 ) );
}

/* Logo officiel, toujours dans ses couleurs d’origine (posé sur une plaque claire). */
function mk_logo_url( $full = false ) {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return get_template_directory_uri() . '/assets/img/' . ( $full ? 'logo.png' : 'logo-light.png' );
}

function mk_the_logo() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$srcset  = $logo_id ? wp_get_attachment_image_srcset( $logo_id, 'full' ) : '';
	?>
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<img class="brand-logo" src="<?php echo esc_url( mk_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — logo officiel' ); ?>" width="900" height="538" decoding="async"<?php if ( $srcset ) : ?> srcset="<?php echo esc_attr( $srcset ); ?>" sizes="(max-width: 620px) 76px, 100px"<?php endif; ?>>
	</a>
	<?php
}

/* Logo en couleur, pour les fonds clairs */
function mk_logo_color_url() {
	return get_template_directory_uri() . '/assets/img/logo.png';
}

function mk_social_networks() {
	return array(
		'facebook'  => array( __( 'Facebook', 'munokolive' ), 'facebook.com/munokolive' ),
		'youtube'   => array( __( 'YouTube', 'munokolive' ), 'youtube.com/@Munokolive' ),
		'tiktok'    => array( __( 'TikTok', 'munokolive' ), 'tiktok.com/@munokolive.com' ),
		'linkedin'  => array( __( 'LinkedIn', 'munokolive' ), 'linkedin.com/company/munokolive' ),
		'whatsapp'  => array( __( 'WhatsApp', 'munokolive' ), '+225 05 84 08 46 12' ),
		'instagram' => array( __( 'Instagram', 'munokolive' ), '' ),
	);
}

function mk_social_url( $key ) {
	if ( 'whatsapp' === $key ) {
		return mk_whatsapp_url();
	}
	$url = mk_option( 'social_' . $key );
	if ( ! $url ) {
		$defaults = mk_defaults();
		$url      = isset( $defaults[ 'social_' . $key ] ) ? $defaults[ 'social_' . $key ] : '';
	}
	return $url;
}

function mk_social_links() {
	$out = '';
	foreach ( mk_social_networks() as $key => $data ) {
		$url = mk_social_url( $key );
		if ( $url ) {
			$out .= '<a class="soc soc--' . esc_attr( $key ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $data[0] ) . '">' . mk_icon( $key, 15 ) . '</a>';
		}
	}
	return $out;
}

/* Données structurées : aide Google à relier le site aux réseaux officiels */
function mk_json_ld() {
	$same_as = array();
	foreach ( array_keys( mk_social_networks() ) as $key ) {
		if ( 'whatsapp' !== $key && mk_social_url( $key ) ) {
			$same_as[] = mk_social_url( $key );
		}
	}
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'logo'        => mk_logo_color_url(),
		'email'       => mk_option( 'topbar_email' ),
		'telephone'   => mk_phone_href(),
		'sameAs'      => $same_as,
		'contactPoint' => array(
			'@type' => 'ContactPoint',
			'telephone' => preg_replace( '/[^0-9+]/', '', mk_option( 'topbar_phone' ) ),
			'contactType' => 'customer service',
			'areaServed' => __( 'Afrique', 'munokolive' ),
			'availableLanguage' => array( 'fr' ),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mk_json_ld', 20 );

/* Partage social propre (Open Graph) quand un visiteur colle le lien */
function mk_og_tags() {
	$title = wp_get_document_title();
	$desc  = get_bloginfo( 'description' );
	if ( is_singular() ) {
		$title = get_the_title();
		$desc  = has_excerpt() ? get_the_excerpt() : $desc;
	}
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( home_url( add_query_arg( null, null ) ) ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( mk_logo_color_url() ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'mk_og_tags', 21 );

/* Connexion admin : l'adresse Gmail demandée par Munokolive permet de se
 * connecter avec le même compte administrateur, sans changer son mot de passe. */
function mk_admin_login_email( $user ) {
	if ( ! $user || is_wp_error( $user ) ) {
		return $user;
	}
	$admin = get_user_by( 'login', 'munokolive' );
	if ( $admin && strcasecmp( (string) $user->user_email, 'munokolive@gmail.com' ) === 0 ) {
		return $admin;
	}
	return $user;
}
add_filter( 'authenticate', 'mk_admin_login_email', 20 );

function mk_sync_admin_email() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	$admin = get_user_by( 'login', 'munokolive' );
	if ( ! $admin ) {
		return;
	}
	/* WordPress accepte deux connexions : le nom « munokolive » et l'e-mail du compte. */
	if ( get_option( 'mk_admin_email_version' ) !== MK_VERSION ) {
		wp_update_user( array( 'ID' => $admin->ID, 'user_email' => 'munokolive@gmail.com' ) );
		update_option( 'mk_admin_email_version', MK_VERSION );
	}
}
add_action( 'wp_login', 'mk_sync_admin_email', 10, 0 );
add_action( 'init', 'mk_sync_admin_email', 12 );

function mk_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Fil d’Ariane', 'munokolive' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'munokolive' ) . '</a>';
	echo '<span class="sep">/</span>';
	if ( is_singular( 'post' ) ) {
		$cat = get_the_category();
		if ( $cat ) {
			echo '<a href="' . esc_url( get_category_link( $cat[0]->term_id ) ) . '">' . esc_html( $cat[0]->name ) . '</a><span class="sep">/</span>';
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		$parents = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $parents as $parent ) {
			echo '<a href="' . esc_url( get_permalink( $parent ) ) . '">' . esc_html( get_the_title( $parent ) ) . '</a><span class="sep">/</span>';
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span>' . esc_html( get_the_archive_title() ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span>' . esc_html__( 'Recherche', 'munokolive' ) . '</span>';
	}
	echo '</nav>';
}

/* -------------------------------------------------------------------------
 * Extraits
 * ---------------------------------------------------------------------- */
function mk_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'mk_excerpt_length', 999 );

function mk_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'mk_excerpt_more' );

/* -------------------------------------------------------------------------
 * Widgets
 * ---------------------------------------------------------------------- */
function munokolive_widgets() {
	register_sidebar( array(
		'name'          => __( 'Pied de page — newsletter', 'munokolive' ),
		'id'            => 'footer-newsletter',
		'description'   => __( 'Déposez ici un formulaire (MailPoet, Brevo…) ou un texte.', 'munokolive' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'munokolive_widgets' );

/* -------------------------------------------------------------------------
 * Menu : supprime les entrées en double à l'affichage
 * (le menu WP contient deux copies de chaque entrée, ce qui élargit la page).
 * ---------------------------------------------------------------------- */
function mk_dedupe_menu_items( $items, $args ) {
	if ( empty( $items ) || ! is_array( $items ) ) {
		return $items;
	}
	$seen = array();
	$sigs = array();
	$out  = array();
	foreach ( $items as $item ) {
		$parent = (int) $item->menu_item_parent;
		$parent_sig = ( $parent && isset( $sigs[ $parent ] ) ) ? $sigs[ $parent ] : '';
		$sig = $parent_sig . '>' . $item->url . '|' . $item->title;
		$sigs[ (int) $item->ID ] = $sig;
		if ( isset( $seen[ $sig ] ) ) {
			continue;
		}
		$seen[ $sig ] = true;
		$out[] = $item;
	}
	return $out;
}
add_filter( 'wp_nav_menu_objects', 'mk_dedupe_menu_items', 5, 2 );

/* -------------------------------------------------------------------------
 * Réglages de lecture : page d'accueil = front-page.php
 * ---------------------------------------------------------------------- */
add_post_type_support( 'page', 'excerpt' );

function mk_blog_label() {
	return __( 'Actualités', 'munokolive' );
}

/* -------------------------------------------------------------------------
 * Contenu de démonstration (créé à l'activation du thème)
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/i18n.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/contact-form.php';
require get_template_directory() . '/inc/music-board.php';
require get_template_directory() . '/inc/music-forum.php';
require get_template_directory() . '/inc/chat.php';
require get_template_directory() . '/inc/demo-content.php';


/* -------------------------------------------------------------------------
 * Elementor : pages, en-tête et pied de page éditables visuellement.
 * ---------------------------------------------------------------------- */
function mk_primary_menu_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'label' => __( 'Menu principal', 'munokolive' ) ),
		$atts,
		'mk_primary_menu'
	);
	ob_start();
	?>
	<nav class="primary-nav" aria-label="<?php echo esc_attr( $atts['label'] ); ?>">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 3,
					'fallback_cb'    => false,
				)
			);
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
	<?php
	return ob_get_clean();
}
add_shortcode( 'mk_primary_menu', 'mk_primary_menu_shortcode' );

function mk_lang_switcher_shortcode() {
	ob_start();
	mk_lang_switcher();
	return ob_get_clean();
}
add_shortcode( 'mk_lang_switcher', 'mk_lang_switcher_shortcode' );

function mk_social_links_shortcode() {
	return mk_social_links();
}
add_shortcode( 'mk_social_links', 'mk_social_links_shortcode' );

function mk_year_shortcode() {
	return esc_html( gmdate( 'Y' ) );
}
add_shortcode( 'mk_year', 'mk_year_shortcode' );

function mk_posts_grid_shortcode() {
	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$q     = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 9,
			'paged'               => $paged,
			'ignore_sticky_posts' => true,
		)
	);
	ob_start();
	?>
	<div class="filters">
		<a href="<?php echo esc_url( get_permalink() ); ?>" class="<?php echo 1 === $paged ? 'active' : ''; ?>"><?php esc_html_e( 'Tout', 'munokolive' ); ?></a>
		<?php
		$categories = get_categories( array( 'hide_empty' => true ) );
		foreach ( $categories as $category ) {
			printf(
				'<a href="%s">%s</a>',
				esc_url( get_category_link( $category->term_id ) ),
				esc_html( $category->name )
			);
		}
		?>
	</div>
	<?php
	if ( $q->have_posts() ) {
		echo '<div class="post-grid">';
		while ( $q->have_posts() ) {
			$q->the_post();
			get_template_part( 'template-parts/card' );
		}
		echo '</div>';
		if ( $q->max_num_pages > 1 ) {
			echo '<div class="pagination">';
			echo wp_kses_post(
				paginate_links(
					array(
						'base'      => trailingslashit( get_permalink() ) . 'page/%#%/',
						'format'    => '',
						'current'   => $paged,
						'total'     => $q->max_num_pages,
						'prev_text' => '←',
						'next_text' => '→',
					)
				)
			);
			echo '</div>';
		}
		wp_reset_postdata();
	} else {
		echo '<div class="card center" style="padding:3rem"><h3>' . esc_html__( 'Aucun article pour le moment', 'munokolive' ) . '</h3><p>' . esc_html__( 'Revenez bientôt : de nouveaux articles arrivent.', 'munokolive' ) . '</p></div>';
	}
	return ob_get_clean();
}
add_shortcode( 'mk_posts_grid', 'mk_posts_grid_shortcode' );

function mk_home_news_shortcode() {
	$latest = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		)
	);
	ob_start();
	if ( $latest->have_posts() ) :
		?>
		<section class="section section--cream">
			<div class="wrap">
				<div class="section-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1.5rem;max-width:none;flex-wrap:wrap">
					<div>
						<span class="eyebrow"><?php esc_html_e( 'Actualités', 'munokolive' ); ?></span>
						<h2 style="margin-bottom:0"><?php esc_html_e( 'La vie de la famille', 'munokolive' ); ?></h2>
					</div>
					<a class="btn btn--outline btn--sm" href="<?php echo esc_url( mk_page_url( 'actualites' ) ); ?>"><?php esc_html_e( 'Tous les articles', 'munokolive' ); ?></a>
				</div>
				<div class="post-grid">
					<?php
					while ( $latest->have_posts() ) :
						$latest->the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
	return ob_get_clean();
}
add_shortcode( 'mk_home_news', 'mk_home_news_shortcode' );

function mk_render_elementor_template( $slug ) {
	if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
		return '';
	}
	$template_id = (int) get_option( 'mk_el_tpl_' . $slug );
	if ( ! $template_id || 'publish' !== get_post_status( $template_id ) ) {
		return '';
	}
	$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true );
	if ( ! is_string( $html ) || '' === trim( $html ) ) {
		return '';
	}
	if ( mk_is_en() && function_exists( 'mk_translate_text' ) ) {
		$html = mk_translate_text( $html );
	}
	return $html;
}

function mk_elementor_admin_menu() {
	add_submenu_page(
		'themes.php',
		__( 'En-tête et pied de page (Elementor)', 'munokolive' ),
		__( 'En-tête & pied (Elementor)', 'munokolive' ),
		'edit_theme_options',
		'mk-elementor-templates',
		'mk_elementor_admin_page'
	);
}
add_action( 'admin_menu', 'mk_elementor_admin_menu' );

function mk_elementor_admin_page() {
	$items = array(
		'header' => array( __( 'En-tête du site', 'munokolive' ), __( 'Modifier l’en-tête avec Elementor', 'munokolive' ) ),
		'footer' => array( __( 'Pied de page', 'munokolive' ), __( 'Modifier le pied de page avec Elementor', 'munokolive' ) ),
	);
	echo '<div class="wrap"><h1>' . esc_html__( 'En-tête et pied de page (Elementor)', 'munokolive' ) . '</h1>';
	echo '<p>' . esc_html__( 'Cliquez sur un bouton pour ouvrir le modèle dans Elementor. Les modifications s’appliquent à toutes les pages.', 'munokolive' ) . '</p>';
	foreach ( $items as $slug => $labels ) {
		$id = (int) get_option( 'mk_el_tpl_' . $slug );
		if ( $id && get_post( $id ) ) {
			$url = admin_url( 'post.php?post=' . $id . '&action=elementor' );
			echo '<h2>' . esc_html( $labels[0] ) . '</h2>';
			echo '<p><a class="button button-primary button-hero" href="' . esc_url( $url ) . '">' . esc_html( $labels[1] ) . '</a></p>';
			echo '<p><a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html__( 'Ouvrir la fiche du modèle', 'munokolive' ) . '</a></p>';
		}
	}
	echo '<hr><p>' . esc_html__( 'Chaque page du site s’ouvre aussi avec « Modifier avec Elementor » depuis Pages.', 'munokolive' ) . '</p></div>';
}
