<?php
/**
 * Munokolive Music : tableau des petites annonces « Entre Musicos »
 * et tableau des questions et réponses.
 *
 * - Les contenus envoyés par les visiteurs restent « en attente ».
 * - Un administrateur les valide avant publication.
 * - Les annonces sont classées de la plus récente à la plus ancienne.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Types de contenus
 * ---------------------------------------------------------------------- */
function mk_board_register_types() {
	register_post_type(
		'mk_annonce',
		array(
			'labels'       => array(
				'name'          => __( 'Petites annonces', 'munokolive' ),
				'singular_name' => __( 'Annonce', 'munokolive' ),
				'menu_name'     => __( 'Petites annonces', 'munokolive' ),
				'edit_item'     => __( 'Modifier l’annonce', 'munokolive' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_position' => 26,
			'menu_icon'    => 'dashicons-megaphone',
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'map_meta_cap' => true,
		)
	);

	register_post_type(
		'mk_question',
		array(
			'labels'       => array(
				'name'          => __( 'Questions des membres', 'munokolive' ),
				'singular_name' => __( 'Question', 'munokolive' ),
				'menu_name'     => __( 'Questions des membres', 'munokolive' ),
				'edit_item'     => __( 'Modifier la question', 'munokolive' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_position' => 27,
			'menu_icon'    => 'dashicons-format-chat',
			'supports'     => array( 'title', 'editor' ),
			'map_meta_cap' => true,
		)
	);

	register_post_type(
		'mk_reply',
		array(
			'labels'       => array(
				'name'          => __( 'Réponses', 'munokolive' ),
				'singular_name' => __( 'Réponse', 'munokolive' ),
				'menu_name'     => __( 'Réponses', 'munokolive' ),
				'edit_item'     => __( 'Modifier la réponse', 'munokolive' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_position' => 28,
			'menu_icon'    => 'dashicons-admin-comments',
			'supports'     => array( 'title', 'editor' ),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'mk_board_register_types' );

/* Colonne « Auteur » dans l’administration */
function mk_board_admin_columns( $columns ) {
	$columns['mk_author'] = __( 'Auteur', 'munokolive' );
	return $columns;
}
add_filter( 'manage_mk_annonce_posts_columns', 'mk_board_admin_columns' );
add_filter( 'manage_mk_question_posts_columns', 'mk_board_admin_columns' );
add_filter( 'manage_mk_reply_posts_columns', 'mk_board_admin_columns' );

function mk_board_admin_column_value( $column, $post_id ) {
	if ( 'mk_author' === $column ) {
		$author = get_post_meta( $post_id, '_mk_author_name', true );
		if ( 'mk_reply' === get_post_type( $post_id ) && get_post_parent( $post_id ) ) {
			$author .= ' — ' . get_the_title( get_post_parent( $post_id ) );
		}
		echo esc_html( $author );
	}
}
add_action( 'manage_mk_annonce_posts_custom_column', 'mk_board_admin_column_value', 10, 2 );
add_action( 'manage_mk_question_posts_custom_column', 'mk_board_admin_column_value', 10, 2 );
add_action( 'manage_mk_reply_posts_custom_column', 'mk_board_admin_column_value', 10, 2 );

/* -------------------------------------------------------------------------
 * Outils
 * ---------------------------------------------------------------------- */
function mk_board_back_url( $code ) {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'mk_board', 'mkp', 'mkq' ), $back );
	$back = strtok( $back, '#' );
	$back = add_query_arg( 'mk_board', $code, $back );
	return $back . '#mk-board';
}

function mk_board_notify( $subject, $lines, $edit_link ) {
	$body = implode( "\n", $lines ) . "\n\n" . __( 'À valider dans l’administration :', 'munokolive' ) . "\n" . $edit_link . "\n";
	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] %s', get_bloginfo( 'name' ), $subject ),
		$body
	);
}

function mk_board_edit_link( $post_id ) {
	return admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );
}

function mk_board_notice() {
	if ( empty( $_GET['mk_board'] ) ) {
		return '';
	}
	$code    = sanitize_key( wp_unslash( $_GET['mk_board'] ) );
	$success = array(
		'annonce_ok'  => __( 'Merci ! Votre annonce a bien été envoyée. Elle sera publiée après validation par un administrateur.', 'munokolive' ),
		'question_ok' => __( 'Merci ! Votre question a bien été envoyée. Elle sera publiée après validation par un administrateur.', 'munokolive' ),
		'reply_ok'    => __( 'Merci ! Votre réponse a bien été envoyée. Elle sera publiée après validation par un administrateur.', 'munokolive' ),
		'forum_ok'    => __( 'Merci ! Votre message a bien été envoyé. Il sera publié après validation par un administrateur.', 'munokolive' ),
		'freply_ok'   => __( 'Merci ! Votre commentaire a bien été envoyé. Il sera publié après validation par un administrateur.', 'munokolive' ),
	);
	$errors   = array(
		'error' => __( 'L’envoi n’a pas abouti. Vérifiez les champs obligatoires et réessayez.', 'munokolive' ),
	);
	if ( isset( $success[ $code ] ) ) {
		return '<div class="mk-notice mk-notice--ok">' . esc_html( $success[ $code ] ) . '</div>';
	}
	if ( isset( $errors[ $code ] ) ) {
		return '<div class="mk-notice mk-notice--error">' . esc_html( $errors[ $code ] ) . '</div>';
	}
	return '';
}

/* Enregistre une photo envoyée depuis un formulaire. Retourne l’ID ou 0. */
function mk_board_upload_image( $field ) {
	if ( empty( $_FILES[ $field ] ) || empty( $_FILES[ $field ]['name'] ) || ! empty( $_FILES[ $field ]['error'] ) ) {
		return 0;
	}
	if ( $_FILES[ $field ]['size'] > 3 * 1024 * 1024 ) {
		return 0;
	}
	$check = wp_check_filetype( $_FILES[ $field ]['name'] );
	if ( ! in_array( strtolower( (string) $check['ext'] ), array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$id = media_handle_upload( $field, 0 );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/* -------------------------------------------------------------------------
 * Réception des formulaires
 * ---------------------------------------------------------------------- */
function mk_board_save_annonce() {
	if ( ! isset( $_POST['mk_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_board_nonce'] ) ), 'mk_board_annonce' ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'annonce_ok' ) );
		exit;
	}
	$title  = isset( $_POST['mk_ad_title'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_ad_title'] ) ) : '';
	$text   = isset( $_POST['mk_ad_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_ad_text'] ) ) : '';
	$author = isset( $_POST['mk_ad_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_ad_author'] ) ) : '';
	if ( ! $title || ! $text || ! $author || empty( $_FILES['mk_ad_photo']['name'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}

	$photo = mk_board_upload_image( 'mk_ad_photo' );
	if ( ! $photo ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	$author_photo = mk_board_upload_image( 'mk_ad_author_photo' );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'mk_annonce',
			'post_status'  => 'pending',
			'post_title'   => $title,
			'post_content' => $text,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_delete_attachment( $photo, true );
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	set_post_thumbnail( $post_id, $photo );
	update_post_meta( $post_id, '_mk_author_name', $author );
	if ( $author_photo ) {
		update_post_meta( $post_id, '_mk_author_photo', $author_photo );
		wp_update_post( array( 'ID' => $author_photo, 'post_parent' => $post_id ) );
	}

	mk_board_notify(
		__( 'Nouvelle annonce à valider', 'munokolive' ),
		array(
			__( 'Titre :', 'munokolive' ) . ' ' . $title,
			__( 'Auteur :', 'munokolive' ) . ' ' . $author,
			__( 'Texte :', 'munokolive' ) . ' ' . $text,
		),
		mk_board_edit_link( $post_id )
	);

	wp_safe_redirect( mk_board_back_url( 'annonce_ok' ) );
	exit;
}
add_action( 'admin_post_mk_board_annonce', 'mk_board_save_annonce' );
add_action( 'admin_post_nopriv_mk_board_annonce', 'mk_board_save_annonce' );

function mk_board_save_question() {
	if ( ! isset( $_POST['mk_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_board_nonce'] ) ), 'mk_board_question' ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'question_ok' ) );
		exit;
	}
	$author   = isset( $_POST['mk_q_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_q_author'] ) ) : '';
	$question = isset( $_POST['mk_q_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_q_text'] ) ) : '';
	if ( ! $author || ! $question ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	$title = wp_trim_words( $question, 12, '…' );
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'mk_question',
			'post_status'  => 'pending',
			'post_title'   => $title,
			'post_content' => $question,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	update_post_meta( $post_id, '_mk_author_name', $author );

	mk_board_notify(
		__( 'Nouvelle question à valider', 'munokolive' ),
		array(
			__( 'Auteur :', 'munokolive' ) . ' ' . $author,
			__( 'Question :', 'munokolive' ) . ' ' . $question,
		),
		mk_board_edit_link( $post_id )
	);

	wp_safe_redirect( mk_board_back_url( 'question_ok' ) );
	exit;
}
add_action( 'admin_post_mk_board_question', 'mk_board_save_question' );
add_action( 'admin_post_nopriv_mk_board_question', 'mk_board_save_question' );

function mk_board_save_reply() {
	if ( ! isset( $_POST['mk_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_board_nonce'] ) ), 'mk_board_reply' ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'reply_ok' ) );
		exit;
	}
	$author   = isset( $_POST['mk_r_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_r_author'] ) ) : '';
	$reply    = isset( $_POST['mk_r_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_r_text'] ) ) : '';
	$question = isset( $_POST['mk_r_question'] ) ? (int) $_POST['mk_r_question'] : 0;
	if ( ! $author || ! $reply || ! $question || 'mk_question' !== get_post_type( $question ) || 'publish' !== get_post_status( $question ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'mk_reply',
			'post_status'  => 'pending',
			'post_title'   => wp_trim_words( $reply, 10, '…' ),
			'post_content' => $reply,
			'post_parent'  => $question,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	update_post_meta( $post_id, '_mk_author_name', $author );

	mk_board_notify(
		__( 'Nouvelle réponse à valider', 'munokolive' ),
		array(
			__( 'Question :', 'munokolive' ) . ' ' . get_the_title( $question ),
			__( 'Auteur :', 'munokolive' ) . ' ' . $author,
			__( 'Réponse :', 'munokolive' ) . ' ' . $reply,
		),
		mk_board_edit_link( $post_id )
	);

	wp_safe_redirect( mk_board_back_url( 'reply_ok' ) );
	exit;
}
add_action( 'admin_post_mk_board_reply', 'mk_board_save_reply' );
add_action( 'admin_post_nopriv_mk_board_reply', 'mk_board_save_reply' );

/* -------------------------------------------------------------------------
 * Affichage : [mk_annonces]
 * ---------------------------------------------------------------------- */
function mk_board_annonces_shortcode() {
	$paged = isset( $_GET['mkp'] ) ? max( 1, (int) $_GET['mkp'] ) : 1;
	$query = new WP_Query(
		array(
			'post_type'      => 'mk_annonce',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'paged'          => $paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$out  = '<div class="mk-board" id="mk-board">';
	$out .= mk_board_notice();

	if ( $query->have_posts() ) {
		$out .= '<div class="mk-board-list">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$id           = get_the_ID();
			$author       = get_post_meta( $id, '_mk_author_name', true );
			$author_photo = (int) get_post_meta( $id, '_mk_author_photo', true );
			$out         .= '<article class="mk-board-card">';
			if ( has_post_thumbnail() ) {
				$out .= '<div class="mk-board-media">' . get_the_post_thumbnail( $id, 'mk-card', array( 'loading' => 'lazy' ) ) . '</div>';
			}
			$out .= '<div class="mk-board-body">';
			$out .= '<h3>' . esc_html( get_the_title() ) . '</h3>';
			$out .= '<div class="mk-board-text">' . wpautop( esc_html( get_the_content() ) ) . '</div>';
			$out .= '<div class="mk-board-meta">';
			if ( $author_photo ) {
				$out .= wp_get_attachment_image( $author_photo, 'thumbnail', false, array( 'class' => 'mk-board-avatar', 'alt' => $author, 'loading' => 'lazy' ) );
			}
			$out .= '<span class="mk-board-author">' . esc_html( $author ) . '</span>';
			$out .= '<time class="mk-board-date" datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date( 'j F Y' ) . ' — ' . get_the_time( 'H:i' ) ) . '</time>';
			$out .= '</div></div></article>';
		}
		$out .= '</div>';

		$links = paginate_links(
			array(
				'base'      => add_query_arg( 'mkp', '%#%' ) . '#mk-board',
				'format'    => '',
				'current'   => $paged,
				'total'     => $query->max_num_pages,
				'prev_text' => __( 'Précédents', 'munokolive' ),
				'next_text' => __( 'Suivants', 'munokolive' ),
				'type'      => 'list',
			)
		);
		if ( $links ) {
			$out .= '<nav class="pagination mk-board-pager" aria-label="' . esc_attr__( 'Pages des annonces', 'munokolive' ) . '">' . $links . '</nav>';
		}
		wp_reset_postdata();
	} else {
		$out .= '<p class="mk-board-empty">' . esc_html__( 'Aucune annonce publiée pour le moment. Soyez le premier à publier la vôtre.', 'munokolive' ) . '</p>';
	}

	$out .= '<details class="mk-board-form-wrap"><summary>' . esc_html__( 'Publier une annonce', 'munokolive' ) . '</summary>';
	$out .= '<form class="form-grid mk-board-form" method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="mk_board_annonce">';
	$out .= wp_nonce_field( 'mk_board_annonce', 'mk_board_nonce', true, false );
	$out .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';
	$out .= '<div class="field"><label for="mk-ad-title">' . esc_html__( 'Titre de l’annonce', 'munokolive' ) . '</label><input id="mk-ad-title" type="text" name="mk_ad_title" required maxlength="120"></div>';
	$out .= '<div class="field"><label for="mk-ad-author">' . esc_html__( 'Votre nom', 'munokolive' ) . '</label><input id="mk-ad-author" type="text" name="mk_ad_author" required maxlength="80"></div>';
	$out .= '<div class="field full"><label for="mk-ad-text">' . esc_html__( 'Description', 'munokolive' ) . '</label><textarea id="mk-ad-text" name="mk_ad_text" required></textarea></div>';
	$out .= '<div class="field"><label for="mk-ad-photo">' . esc_html__( 'Photo de l’annonce (obligatoire)', 'munokolive' ) . '</label><input id="mk-ad-photo" type="file" name="mk_ad_photo" accept="image/jpeg,image/png,image/webp" required></div>';
	$out .= '<div class="field"><label for="mk-ad-author-photo">' . esc_html__( 'Votre photo (facultatif)', 'munokolive' ) . '</label><input id="mk-ad-author-photo" type="file" name="mk_ad_author_photo" accept="image/jpeg,image/png,image/webp"></div>';
	$out .= '<div class="field full"><button class="btn btn--gold" type="submit">' . esc_html__( 'Envoyer l’annonce', 'munokolive' ) . '</button></div>';
	$out .= '</form><p class="mk-board-hint">' . esc_html__( 'Chaque annonce affiche la photo de l’annonce, la photo et le nom de son auteur, le jour, la date et l’heure de publication. Les annonces sont validées par un administrateur avant publication et classées de la plus récente à la plus ancienne.', 'munokolive' ) . '</p></details>';

	$out .= '</div>';
	return $out;
}
add_shortcode( 'mk_annonces', 'mk_board_annonces_shortcode' );

/* -------------------------------------------------------------------------
 * Affichage : [mk_questions]
 * ---------------------------------------------------------------------- */
function mk_board_questions_shortcode() {
	$paged = isset( $_GET['mkq'] ) ? max( 1, (int) $_GET['mkq'] ) : 1;
	$query = new WP_Query(
		array(
			'post_type'      => 'mk_question',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'paged'          => $paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$out  = '<div class="mk-board mk-board--questions" id="mk-board">';
	$out .= mk_board_notice();

	if ( $query->have_posts() ) {
		$out .= '<div class="mk-q-list">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$id       = get_the_ID();
			$author   = get_post_meta( $id, '_mk_author_name', true );
			$replies  = get_posts(
				array(
					'post_type'      => 'mk_reply',
					'post_status'    => 'publish',
					'post_parent'    => $id,
					'posts_per_page' => 50,
					'orderby'        => 'date',
					'order'          => 'ASC',
				)
			);
			$out     .= '<article class="mk-q-item" id="mk-q-' . $id . '">';
			$out     .= '<div class="mk-q-text">' . wpautop( esc_html( get_the_content() ) ) . '</div>';
			$out     .= '<div class="mk-board-meta"><span class="mk-board-author">' . esc_html( $author ) . '</span><time class="mk-board-date" datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date( 'j F Y' ) . ' — ' . get_the_time( 'H:i' ) ) . '</time></div>';

			if ( $replies ) {
				$out .= '<div class="mk-q-replies"><h4>' . esc_html__( 'Réponses des membres', 'munokolive' ) . '</h4>';
				foreach ( $replies as $reply ) {
					$r_author = get_post_meta( $reply->ID, '_mk_author_name', true );
					$out     .= '<div class="mk-q-reply"><div class="mk-q-text">' . wpautop( esc_html( $reply->post_content ) ) . '</div>';
					$out     .= '<div class="mk-board-meta"><span class="mk-board-author">' . esc_html( $r_author ) . '</span><time class="mk-board-date" datetime="' . esc_attr( get_the_date( 'c', $reply ) ) . '">' . esc_html( get_the_date( 'j F Y', $reply ) . ' — ' . get_the_time( 'H:i', $reply ) ) . '</time></div></div>';
				}
				$out .= '</div>';
			}

			$out .= '<details class="mk-board-form-wrap mk-board-form-wrap--reply"><summary>' . esc_html__( 'Répondre à cette question', 'munokolive' ) . '</summary>';
			$out .= '<form class="form-grid mk-board-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			$out .= '<input type="hidden" name="action" value="mk_board_reply">';
			$out .= '<input type="hidden" name="mk_r_question" value="' . esc_attr( $id ) . '">';
			$out .= wp_nonce_field( 'mk_board_reply', 'mk_board_nonce', true, false );
			$out .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';
			$out .= '<div class="field"><label for="mk-r-author-' . $id . '">' . esc_html__( 'Votre nom', 'munokolive' ) . '</label><input id="mk-r-author-' . $id . '" type="text" name="mk_r_author" required maxlength="80"></div>';
			$out .= '<div class="field full"><label for="mk-r-text-' . $id . '">' . esc_html__( 'Votre réponse', 'munokolive' ) . '</label><textarea id="mk-r-text-' . $id . '" name="mk_r_text" required></textarea></div>';
			$out .= '<div class="field full"><button class="btn btn--outline" type="submit">' . esc_html__( 'Envoyer la réponse', 'munokolive' ) . '</button></div>';
			$out .= '</form></details>';
			$out .= '</article>';
		}
		$out .= '</div>';

		$links = paginate_links(
			array(
				'base'      => add_query_arg( 'mkq', '%#%' ) . '#mk-board',
				'format'    => '',
				'current'   => $paged,
				'total'     => $query->max_num_pages,
				'prev_text' => __( 'Précédentes', 'munokolive' ),
				'next_text' => __( 'Suivantes', 'munokolive' ),
				'type'      => 'list',
			)
		);
		if ( $links ) {
			$out .= '<nav class="pagination mk-board-pager" aria-label="' . esc_attr__( 'Pages des questions', 'munokolive' ) . '">' . $links . '</nav>';
		}
		wp_reset_postdata();
	} else {
		$out .= '<p class="mk-board-empty">' . esc_html__( 'Aucune question publiée pour le moment. Posez la première.', 'munokolive' ) . '</p>';
	}

	$out .= '<details class="mk-board-form-wrap"><summary>' . esc_html__( 'Poser une question ou faire une suggestion', 'munokolive' ) . '</summary>';
	$out .= '<form class="form-grid mk-board-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="mk_board_question">';
	$out .= wp_nonce_field( 'mk_board_question', 'mk_board_nonce', true, false );
	$out .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';
	$out .= '<div class="field"><label for="mk-q-author">' . esc_html__( 'Votre nom', 'munokolive' ) . '</label><input id="mk-q-author" type="text" name="mk_q_author" required maxlength="80"></div>';
	$out .= '<div class="field full"><label for="mk-q-text">' . esc_html__( 'Votre question ou suggestion', 'munokolive' ) . '</label><textarea id="mk-q-text" name="mk_q_text" required></textarea></div>';
	$out .= '<div class="field full"><button class="btn btn--gold" type="submit">' . esc_html__( 'Envoyer la question', 'munokolive' ) . '</button></div>';
	$out .= '</form><p class="mk-board-hint">' . esc_html__( 'Votre message est vu par les administrateurs du site, qui le confirment avant publication dans le tableau. Les autres membres peuvent ensuite répondre et donner leur point de vue.', 'munokolive' ) . '</p></details>';

	$out .= '</div>';
	return $out;
}
add_shortcode( 'mk_questions', 'mk_board_questions_shortcode' );
