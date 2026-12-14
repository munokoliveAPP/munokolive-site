<?php
/**
 * Formulaire de contact simple : [mk_contact_form]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mk_contact_form_shortcode( $atts = array() ) {
	$atts    = shortcode_atts( array( 'title' => '' ), $atts );
	$sent    = isset( $_GET['mk_sent'] ) ? sanitize_text_field( wp_unslash( $_GET['mk_sent'] ) ) : '';
	$output  = '<div class="mk-form-wrap">';

	if ( '1' === $sent ) {
		$output .= '<div class="card" style="border-color:#2f8f5b;background:#F0F8F2;margin-bottom:1.6rem"><strong>' . esc_html__( 'Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.', 'munokolive' ) . '</strong></div>';
	} elseif ( 'error' === $sent ) {
		$output .= '<div class="card" style="border-color:#c0392b;background:#FDF2F1;margin-bottom:1.6rem"><strong>' . esc_html__( 'Le message n’a pas pu être envoyé. Vérifiez les champs et réessayez.', 'munokolive' ) . '</strong></div>';
	}

	$output .= '<form class="form-grid" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$output .= '<input type="hidden" name="action" value="mk_contact">';
	$output .= wp_nonce_field( 'mk_contact', 'mk_contact_nonce', true, false );
	$output .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';

	$output .= '<div class="field"><label for="mk-name">' . esc_html__( 'Nom complet', 'munokolive' ) . '</label><input id="mk-name" type="text" name="mk_name" required></div>';
	$output .= '<div class="field"><label for="mk-email">' . esc_html__( 'E-mail', 'munokolive' ) . '</label><input id="mk-email" type="email" name="mk_email" required></div>';
	$output .= '<div class="field"><label for="mk-phone">' . esc_html__( 'Téléphone', 'munokolive' ) . '</label><input id="mk-phone" type="tel" name="mk_phone"></div>';

	$subjects = array(
		__( 'Général', 'munokolive' ),
		__( 'Munokolive Music', 'munokolive' ),
		__( 'Munokolive Media', 'munokolive' ),
		__( 'Munokolive Food', 'munokolive' ),
		__( 'Partenariat', 'munokolive' ),
		__( 'Adhésion', 'munokolive' ),
		__( 'Autre', 'munokolive' ),
	);
	$output .= '<div class="field"><label for="mk-subject">' . esc_html__( 'Sujet', 'munokolive' ) . '</label><select id="mk-subject" name="mk_subject">';
	foreach ( $subjects as $subject ) {
		$output .= '<option value="' . esc_attr( $subject ) . '">' . esc_html( $subject ) . '</option>';
	}
	$output .= '</select></div>';

	$output .= '<div class="field full"><label for="mk-message">' . esc_html__( 'Votre message', 'munokolive' ) . '</label><textarea id="mk-message" name="mk_message" required></textarea></div>';
	$output .= '<div class="field full"><button class="btn btn--gold" type="submit">' . esc_html__( 'Envoyer le message', 'munokolive' ) . '</button></div>';
	$output .= '</form></div>';

	return $output;
}
add_shortcode( 'mk_contact_form', 'mk_contact_form_shortcode' );

function mk_handle_contact_form() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'mk_sent', $back );

	if ( ! isset( $_POST['mk_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_contact_nonce'] ) ), 'mk_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'mk_sent', 'error', $back ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'mk_sent', '1', $back ) );
		exit;
	}

	$name    = isset( $_POST['mk_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_name'] ) ) : '';
	$email   = isset( $_POST['mk_email'] ) ? sanitize_email( wp_unslash( $_POST['mk_email'] ) ) : '';
	$phone   = isset( $_POST['mk_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_phone'] ) ) : '';
	$subject = isset( $_POST['mk_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_subject'] ) ) : '';
	$message = isset( $_POST['mk_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_message'] ) ) : '';

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( add_query_arg( 'mk_sent', 'error', $back ) );
		exit;
	}

	$body = sprintf(
		"%s : %s\n%s : %s\n%s : %s\n%s : %s\n\n%s",
		__( 'Nom', 'munokolive' ), $name,
		__( 'E-mail', 'munokolive' ), $email,
		__( 'Téléphone', 'munokolive' ), $phone,
		__( 'Sujet', 'munokolive' ), $subject,
		$message
	);

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] %s', get_bloginfo( 'name' ), $subject ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	wp_safe_redirect( add_query_arg( 'mk_sent', '1', $back ) );
	exit;
}
add_action( 'admin_post_mk_contact', 'mk_handle_contact_form' );
add_action( 'admin_post_nopriv_mk_contact', 'mk_handle_contact_form' );
