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
		'aiUrl'        => esc_url_raw( rest_url( 'mk/v1/guide' ) ),
		'aiEnabled'    => defined( 'MK_GUIDE_BRIDGE_URL' ) && defined( 'MK_GUIDE_BRIDGE_TOKEN' ) && MK_GUIDE_BRIDGE_TOKEN !== '',
		'lang'         => mk_lang(),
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
	global $post;
	// Le tchat a sa propre application : inutile de charger le widget flottant sur /tchat/.
	if ( is_page( 'tchat' ) || ( is_singular() && $post && has_shortcode( $post->post_content, 'mk_chat' ) ) ) {
		return;
	}
	$project_ref = wp_parse_url( MK_SUPABASE_URL, PHP_URL_HOST );
	$project_ref = $project_ref ? preg_replace( '/\..*$/', '', $project_ref ) : '';
	wp_enqueue_script( 'munokolive-chat-widget-loader', get_template_directory_uri() . '/assets/js/chat-widget-loader.js', array(), MK_VERSION, true );
	wp_localize_script( 'munokolive-chat-widget-loader', 'mkWidgetConfig', array(
		'url'            => MK_SUPABASE_URL,
		'key'            => MK_SUPABASE_KEY,
		'avatarFallback' => get_template_directory_uri() . '/assets/img/avatar-default.svg',
		'lang'           => mk_lang(),
		'projectRef'     => $project_ref,
		'supabaseScript' => 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/dist/umd/supabase.min.js?ver=2',
		'widgetScript'   => add_query_arg( 'ver', MK_VERSION, get_template_directory_uri() . '/assets/js/chat-widget.js' ),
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

// Classe body dédiée : le tchat devient une application plein écran sous le header (cf. chat.css).
function mk_chat_body_class( $classes ) {
	global $post;
	$has = is_page( 'tchat' ) || ( is_singular() && $post && has_shortcode( $post->post_content, 'mk_chat' ) );
	if ( $has ) {
		$classes[] = 'mk-chat-page';
	}
	return $classes;
}
add_filter( 'body_class', 'mk_chat_body_class' );

/**
 * Hermes IA : le navigateur ne parle jamais directement au fournisseur LLM.
 * Le jeton Supabase est vérifié ici, puis WordPress appelle le pont Docker privé
 * (mk-hermes-bridge) avec un secret serveur. Le pont applique les quotas.
 */
function mk_guide_ai_register_routes() {
	register_rest_route(
		'mk/v1',
		'/guide',
		array(
			'methods'             => 'POST',
			'callback'            => 'mk_guide_ai_handle',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'mk_guide_ai_register_routes' );

function mk_guide_ai_clean_map( $raw, $keys, $max ) {
	$out = array();
	if ( ! is_array( $raw ) ) {
		return $out;
	}
	foreach ( $keys as $key ) {
		if ( ! isset( $raw[ $key ] ) || ! is_scalar( $raw[ $key ] ) ) {
			continue;
		}
		$value = wp_strip_all_tags( (string) $raw[ $key ] );
		$value = trim( preg_replace( '/\s+/u', ' ', $value ) );
		if ( '' === $value ) {
			continue;
		}
		$out[ $key ] = mb_substr( $value, 0, $max );
	}
	return $out;
}

function mk_guide_ai_handle( WP_REST_Request $request ) {
	$unavailable = new WP_REST_Response(
		array(
			'ok'      => false,
			'message' => mk_t( 'Hermes IA n’est pas disponible pour le moment.' ),
		),
		503
	);
	if ( ! defined( 'MK_GUIDE_BRIDGE_URL' ) || ! defined( 'MK_GUIDE_BRIDGE_TOKEN' ) || '' === MK_GUIDE_BRIDGE_TOKEN ) {
		return $unavailable;
	}
	$auth = (string) $request->get_header( 'authorization' );
	if ( ! preg_match( '/^Bearer\s+([A-Za-z0-9._\-]+)$/', $auth, $matches ) ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Session requise pour utiliser Hermes IA.' ),
			),
			401
		);
	}
	$user_response = wp_remote_get(
		MK_SUPABASE_URL . '/auth/v1/user',
		array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $matches[1],
				'apikey'        => MK_SUPABASE_KEY,
			),
			'timeout' => 10,
		)
	);
	if ( is_wp_error( $user_response ) || 200 !== (int) wp_remote_retrieve_response_code( $user_response ) ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Session expirée. Reconnectez-vous.' ),
			),
			401
		);
	}
	$user = json_decode( wp_remote_retrieve_body( $user_response ), true );
	$user_id = isset( $user['id'] ) ? sanitize_text_field( (string) $user['id'] ) : '';
	if ( ! preg_match( '/^[A-Za-z0-9-]{8,64}$/', $user_id ) ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Session invalide.' ),
			),
			401
		);
	}
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Requête invalide.' ),
			),
			400
		);
	}
	$question = isset( $params['question'] ) && is_scalar( $params['question'] ) ? wp_strip_all_tags( (string) $params['question'] ) : '';
	$question = trim( preg_replace( '/\s+/u', ' ', $question ) );
	if ( mb_strlen( $question ) < 2 ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Merci de poser une question un peu plus précise.' ),
			),
			400
		);
	}
	if ( mb_strlen( $question ) > 500 ) {
		$question = mb_substr( $question, 0, 500 );
	}
	$profile    = mk_guide_ai_clean_map(
		isset( $params['profile'] ) ? $params['profile'] : array(),
		array( 'first_name', 'category', 'church', 'commune', 'quartier' ),
		120
	);
	$candidates = array();
	if ( isset( $params['candidates'] ) && is_array( $params['candidates'] ) ) {
		foreach ( array_slice( $params['candidates'], 0, 5 ) as $candidate ) {
			if ( ! is_array( $candidate ) ) {
				continue;
			}
			$clean = mk_guide_ai_clean_map(
				$candidate,
				array( 'name', 'category', 'profession', 'church', 'commune', 'quartier' ),
				160
			);
			if ( ! empty( $clean['name'] ) ) {
				$clean['online'] = ! empty( $candidate['online'] );
				$candidates[]    = $clean;
			}
		}
	}
	$bridge_response = wp_remote_post(
		MK_GUIDE_BRIDGE_URL,
		array(
			'headers' => array(
				'Content-Type' => 'application/json',
				'X-MK-Token'   => MK_GUIDE_BRIDGE_TOKEN,
			),
			'body'    => wp_json_encode(
				array(
					'user_id'    => $user_id,
					'question'   => $question,
					'profile'    => $profile,
					'candidates' => $candidates,
				)
			),
			'timeout' => 35,
		)
	);
	if ( is_wp_error( $bridge_response ) ) {
		return $unavailable;
	}
	$code = (int) wp_remote_retrieve_response_code( $bridge_response );
	$body = json_decode( wp_remote_retrieve_body( $bridge_response ), true );
	if ( ! is_array( $body ) ) {
		return new WP_REST_Response(
			array(
				'ok'      => false,
				'message' => mk_t( 'Hermes IA n’a pas renvoyé de réponse valide.' ),
			),
			502
		);
	}
	$allowed = array( 'ok', 'answer', 'cached', 'remaining_user', 'remaining_global', 'message' );
	$clean   = array();
	foreach ( $allowed as $key ) {
		if ( array_key_exists( $key, $body ) ) {
			$clean[ $key ] = $body[ $key ];
		}
	}
	if ( isset( $clean['message'] ) ) {
		$clean['message'] = sanitize_text_field( (string) $clean['message'] );
	}
	if ( $code < 200 || $code >= 300 ) {
		$clean['ok'] = false;
		$code        = in_array( $code, array( 400, 401, 429, 503 ), true ) ? $code : 502;
	}
	return new WP_REST_Response( $clean, $code );
}

/**
 * E-mails du tchat (lien de connexion) : Supabase Auth délègue l'envoi à ce
 * point d'entrée, qui choisit la langue (FR/EN) et envoie via WP Mail SMTP.
 */
function mk_chat_mail_register_routes() {
	register_rest_route(
		'mk/v1',
		'/chat-email',
		array(
			'methods'             => 'POST',
			'callback'            => 'mk_chat_mail_handle',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'mk_chat_mail_register_routes' );

function mk_chat_mail_handle( WP_REST_Request $request ) {
	$expected = (string) get_option( 'mk_mail_hook_secret' );
	$given    = (string) $request->get_header( 'x_mk_mail_secret' );
	if ( '' === $expected || '' === $given || ! hash_equals( $expected, $given ) ) {
		return new WP_REST_Response( array( 'ok' => false ), 403 );
	}
	$data        = $request->get_json_params();
	$data        = is_array( $data ) ? $data : array();
	$to          = isset( $data['to'] ) ? sanitize_email( (string) $data['to'] ) : '';
	$lang        = isset( $data['lang'] ) && 0 === strpos( strtolower( (string) $data['lang'] ), 'en' ) ? 'en' : 'fr';
	$action      = isset( $data['action'] ) ? sanitize_key( (string) $data['action'] ) : 'magiclink';
	$token_hash  = isset( $data['token_hash'] ) ? (string) $data['token_hash'] : '';
	$token       = isset( $data['token'] ) ? (string) $data['token'] : '';
	$redirect_to = isset( $data['redirect_to'] ) ? esc_url_raw( (string) $data['redirect_to'] ) : '';
	if ( ! $to || ! is_email( $to ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'bad_email' ), 400 );
	}
	$host = $redirect_to ? wp_parse_url( $redirect_to, PHP_URL_HOST ) : '';
	if ( ! $host || 'munokolive.com' !== strtolower( $host ) ) {
		$redirect_to = home_url( '/tchat/' . ( 'en' === $lang ? '?lang=en' : '' ) );
	}
	$action = '' !== $action ? $action : 'magiclink';
	$link   = '';
	if ( $token_hash ) {
		$link = MK_SUPABASE_URL . '/auth/v1/verify?' . http_build_query(
			array(
				'token'       => $token_hash,
				'type'        => $action,
				'redirect_to' => $redirect_to,
			)
		);
	}
	$en = ( 'en' === $lang );
	$copy = array(
		'magiclink'        => $en
			? array( 'Your sign-in link', 'Your sign-in link', 'Follow the link below to sign in. This link expires shortly and can only be used once.', 'Sign in' )
			: array( 'Votre lien de connexion', 'Votre lien de connexion', 'Cliquez sur le lien ci-dessous pour vous connecter. Ce lien expire bientôt et ne peut être utilisé qu’une seule fois.', 'Se connecter' ),
		'signup'           => $en
			? array( 'Confirm your email address', 'Confirm your email address', 'Follow the link below to confirm this email address and finish signing up.', 'Confirm email address' )
			: array( 'Confirmez votre adresse e-mail', 'Confirmez votre adresse e-mail', 'Cliquez sur le lien ci-dessous pour confirmer cette adresse e-mail et terminer votre inscription.', 'Confirmer mon adresse' ),
		'recovery'         => $en
			? array( 'Reset your password', 'Reset your password', 'We received a request to reset your password. Follow the link below to choose a new one.', 'Reset password' )
			: array( 'Réinitialisez votre mot de passe', 'Réinitialisez votre mot de passe', 'Nous avons reçu une demande de réinitialisation de votre mot de passe. Cliquez sur le lien ci-dessous pour en choisir un nouveau.', 'Réinitialiser mon mot de passe' ),
		'invite'           => $en
			? array( "You've been invited", "You've been invited", 'You have been invited to create an account. Follow the link below to accept.', 'Accept invitation' )
			: array( 'Vous avez été invité', 'Vous avez été invité', 'Vous avez été invité à créer un compte. Cliquez sur le lien ci-dessous pour accepter.', 'Accepter l’invitation' ),
		'email_change'     => $en
			? array( 'Confirm your new email address', 'Confirm your new email address', 'Follow the link below to confirm this address as your new email address.', 'Confirm new email address' )
			: array( 'Confirmez votre nouvelle adresse e-mail', 'Confirmez votre nouvelle adresse e-mail', 'Cliquez sur le lien ci-dessous pour confirmer cette adresse comme votre nouvelle adresse e-mail.', 'Confirmer la nouvelle adresse' ),
		'reauthentication' => $en
			? array( 'Your verification code', 'Your verification code', 'Use the code below to verify your identity. It expires shortly.', '' )
			: array( 'Votre code de vérification', 'Votre code de vérification', 'Utilisez le code ci-dessous pour vérifier votre identité. Il expire bientôt.', '' ),
	);
	$item    = isset( $copy[ $action ] ) ? $copy[ $action ] : $copy['magiclink'];
	$subject = $item[0];
	$heading = $item[1];
	$intro   = $item[2];
	$cta     = $item[3];
	$inner   = '<h2 style="margin:0 0 16px;font-size:22px;line-height:1.3;color:#0A1E82;">' . esc_html( $heading ) . '</h2>';
	$inner  .= '<p style="margin:0 0 20px;font-size:16px;line-height:1.6;color:#1f2937;">' . esc_html( $intro ) . '</p>';
	if ( $cta && $link ) {
		$inner .= '<p style="margin:0 0 20px;"><a href="' . esc_url( $link ) . '" style="display:inline-block;padding:12px 22px;border-radius:8px;background:#0A1E82;color:#ffffff;text-decoration:none;font-weight:700;font-size:16px;">' . esc_html( $cta ) . '</a></p>';
	}
	if ( $token && ! $cta ) {
		$inner .= '<p style="margin:0 0 20px;font-size:26px;font-weight:700;letter-spacing:3px;color:#0A1E82;">' . esc_html( $token ) . '</p>';
	}
	if ( $link && $cta ) {
		$inner .= '<p style="margin:0;font-size:13px;line-height:1.5;color:#6b7280;word-break:break-all;">' . esc_html( $en ? 'If the button does not work, open this link: ' : 'Si le bouton ne fonctionne pas, ouvrez ce lien : ' ) . esc_url( $link ) . '</p>';
	}
	$html  = '<!DOCTYPE html><html lang="' . esc_attr( $lang ) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . esc_html( $subject ) . '</title></head>';
	$html .= '<body style="margin:0;padding:24px;background:#f4f6fb;font-family:Arial,Helvetica,sans-serif;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px;border-top:4px solid #FFD400;"><tr><td style="padding:28px 28px 8px;font-size:18px;font-weight:700;color:#0A1E82;">Munokolive</td></tr><tr><td style="padding:8px 28px 28px;">' . $inner . '</td></tr><tr><td style="padding:14px 28px;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;">' . esc_html( $en ? 'Munokolive chat — automatic email. Do not reply.' : 'Tchat Munokolive — e-mail automatique. Ne pas répondre.' ) . '</td></tr></table></body></html>';
	$sent  = wp_mail( $to, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
	if ( ! $sent ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'mail_failed' ), 500 );
	}
	return new WP_REST_Response( array( 'ok' => true, 'lang' => $lang, 'action' => $action ), 200 );
}
