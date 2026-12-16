<?php
/**
 * Munokolive : espace Tchat membres (Supabase Realtime).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MK_SUPABASE_URL', 'https://gzqhpvhvnfkxmuwsprat.supabase.co' );
define( 'MK_SUPABASE_KEY', 'sb_publishable_m67BSNNolH7jWxBsjFQXDA_SbW0rVLz' );
define( 'MK_VAPID_PUBLIC', 'BIVrRHM3kKuAiir_Twui-9APkfE1epI3fCDHfOljA7fTlcVCgYXeDQoHyJAZYU48QBCQjzC-4BsWtwii_7eV9RQ' );

function mk_chat_enqueue() {
	if ( ! is_singular() ) {
		return;
	}
	global $post;
	$has = is_page( 'tchat' ) || ( $post && has_shortcode( $post->post_content, 'mk_chat' ) );
	if ( ! $has ) {
		return;
	}
	wp_enqueue_style( 'munokolive-chat', get_template_directory_uri() . '/assets/css/chat.css', array( 'munokolive-theme' ), MK_VERSION );
	wp_register_script( 'supabase-js', 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/dist/umd/supabase.min.js', array(), '2', true );
	wp_enqueue_script( 'supabase-js' );
	wp_enqueue_script( 'munokolive-chat', get_template_directory_uri() . '/assets/js/chat.js', array( 'supabase-js' ), MK_VERSION, true );
	wp_localize_script( 'munokolive-chat', 'mkChatConfig', array(
		'url'      => MK_SUPABASE_URL,
		'key'      => MK_SUPABASE_KEY,
		'avatarFallback' => get_template_directory_uri() . '/assets/img/avatar-default.svg',
		'vapidPublic'  => MK_VAPID_PUBLIC,
		'swUrl'        => home_url( '/mk-sw.js' ),
		'strings'  => array(
			'login'        => __( 'Connexion', 'munokolive' ),
			'signup'       => __( 'Inscription', 'munokolive' ),
			'logout'       => __( 'Déconnexion', 'munokolive' ),
			'send'         => __( 'Envoyer', 'munokolive' ),
			'typing'       => __( 'est en train d’écrire…', 'munokolive' ),
			'online'       => __( 'en ligne', 'munokolive' ),
			'members'      => __( 'Membres', 'munokolive' ),
			'search'       => __( 'Rechercher un membre, un métier, une ville…', 'munokolive' ),
			'profile'      => __( 'Mon profil', 'munokolive' ),
			'save'         => __( 'Enregistrer', 'munokolive' ),
			'connecting'   => __( 'Connexion en cours…', 'munokolive' ),
		),
	) );
}
add_action( 'wp_enqueue_scripts', 'mk_chat_enqueue' );

// Floating chat widget on every page.
function mk_widget_enqueue() {
	wp_register_script( 'supabase-js', 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/dist/umd/supabase.min.js', array(), '2', true );
	wp_enqueue_script( 'supabase-js' );
	wp_enqueue_script( 'munokolive-chat-widget', get_template_directory_uri() . '/assets/js/chat-widget.js', array( 'supabase-js' ), MK_VERSION, true );
	wp_localize_script( 'munokolive-chat-widget', 'mkWidgetConfig', array(
		'url'            => MK_SUPABASE_URL,
		'key'            => MK_SUPABASE_KEY,
		'avatarFallback'  => get_template_directory_uri() . '/assets/img/avatar-default.svg',
	) );
}
add_action( 'wp_enqueue_scripts', 'mk_widget_enqueue' );

// Serve the push service worker from the site root so its scope covers /tchat/.
add_action( 'template_redirect', function () {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) || ! preg_match( '#^/mk-sw\.js$#', $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: application/javascript; charset=utf-8' );
	header( 'Service-Worker-Allowed: /' );
	header( 'Cache-Control: no-cache, no-store, must-revalidate' );
	readfile( get_template_directory() . '/assets/js/sw.js' );
	exit;
}, 1 );

function mk_chat_shortcode() {
	return '<div id="mk-chat" class="mk-chat" aria-live="polite"><div class="mk-chat-loading">' . esc_html__( 'Chargement du tchat…', 'munokolive' ) . '</div></div>';
}
add_shortcode( 'mk_chat', 'mk_chat_shortcode' );
