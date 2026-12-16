<?php
/**
 * Munokolive Music : forum des instrumentistes [mk_forum].
 *
 * - Un espace par instrument (taxonomie mk_instrument).
 * - Les membres posent une question ou postent un commentaire, avec une seule image au choix.
 * - Les membres répondent aux messages.
 * - Tout est validé par un administrateur avant publication.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Types de contenus et espaces (instruments)
 * ---------------------------------------------------------------------- */
function mk_forum_register_types() {
	register_post_type(
		'mk_forum',
		array(
			'labels'        => array(
				'name'          => __( 'Forum des instrumentistes', 'munokolive' ),
				'singular_name' => __( 'Message du forum', 'munokolive' ),
				'menu_name'     => __( 'Forum instrumentistes', 'munokolive' ),
				'edit_item'     => __( 'Modifier le message', 'munokolive' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_position' => 29,
			'menu_icon'     => 'dashicons-format-status',
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'map_meta_cap'  => true,
		)
	);

	register_post_type(
		'mk_forum_reply',
		array(
			'labels'        => array(
				'name'          => __( 'Réponses du forum', 'munokolive' ),
				'singular_name' => __( 'Réponse du forum', 'munokolive' ),
				'menu_name'     => __( 'Réponses forum', 'munokolive' ),
				'edit_item'     => __( 'Modifier la réponse', 'munokolive' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_position' => 30,
			'menu_icon'     => 'dashicons-admin-comments',
			'supports'      => array( 'title', 'editor' ),
			'map_meta_cap'  => true,
		)
	);

	register_taxonomy(
		'mk_instrument',
		array( 'mk_forum' ),
		array(
			'labels'            => array(
				'name'          => __( 'Espaces par instrument', 'munokolive' ),
				'singular_name' => __( 'Instrument', 'munokolive' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_menu'      => false,
			'hierarchical'      => false,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);

	/* Espaces créés une seule fois */
	if ( ! get_option( 'mk_forum_spaces_ready' ) ) {
		$spaces = array(
			'Claviers'                   => 'claviers',
			'Guitare et basse'           => 'guitare-basse',
			'Batterie et percussions'    => 'batterie-percussions',
			'Cordes'                     => 'cordes',
			'Bois'                       => 'bois',
			'Cuivres'                    => 'cuivres',
			'Percussions traditionnelles' => 'percussions-traditionnelles',
			'Son et technique'           => 'son-technique',
			'Autre instrument'           => 'autre',
		);
		foreach ( $spaces as $name => $slug ) {
			if ( ! term_exists( $slug, 'mk_instrument' ) ) {
				wp_insert_term( $name, 'mk_instrument', array( 'slug' => $slug ) );
			}
		}
		update_option( 'mk_forum_spaces_ready', 1 );
	}
}
add_action( 'init', 'mk_forum_register_types', 11 );

/* Colonnes « Auteur » dans l’administration */
function mk_forum_admin_columns( $columns ) {
	$columns['mk_author'] = __( 'Auteur', 'munokolive' );
	$columns['mk_space']  = __( 'Espace', 'munokolive' );
	return $columns;
}
add_filter( 'manage_mk_forum_posts_columns', 'mk_forum_admin_columns' );
add_filter( 'manage_mk_forum_reply_posts_columns', 'mk_forum_admin_columns' );

function mk_forum_admin_column_value( $column, $post_id ) {
	if ( 'mk_author' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_mk_author_name', true ) );
		if ( 'mk_forum_reply' === get_post_type( $post_id ) && get_post_parent( $post_id ) ) {
			echo ' — ' . esc_html( get_the_title( get_post_parent( $post_id ) ) );
		}
	}
	if ( 'mk_space' === $column ) {
		$terms = get_the_terms( $post_id, 'mk_instrument' );
		echo $terms ? esc_html( $terms[0]->name ) : '—';
	}
}
add_action( 'manage_mk_forum_posts_custom_column', 'mk_forum_admin_column_value', 10, 2 );
add_action( 'manage_mk_forum_reply_posts_custom_column', 'mk_forum_admin_column_value', 10, 2 );

/* -------------------------------------------------------------------------
 * Réception : nouveau message (question ou commentaire + une image au choix)
 * ---------------------------------------------------------------------- */
function mk_forum_save_post() {
	if ( ! isset( $_POST['mk_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_board_nonce'] ) ), 'mk_forum_post' ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'forum_ok' ) );
		exit;
	}
	$author = isset( $_POST['mk_f_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_f_author'] ) ) : '';
	$text   = isset( $_POST['mk_f_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_f_text'] ) ) : '';
	$space  = isset( $_POST['mk_f_space'] ) ? sanitize_title( wp_unslash( $_POST['mk_f_space'] ) ) : '';
	$term   = $space ? get_term_by( 'slug', $space, 'mk_instrument' ) : false;
	if ( ! $author || ! $text || ! $term ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}

	$image = 0;
	if ( ! empty( $_FILES['mk_f_image']['name'] ) ) {
		$image = mk_board_upload_image( 'mk_f_image' );
		if ( ! $image ) {
			wp_safe_redirect( mk_board_back_url( 'error' ) );
			exit;
		}
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'mk_forum',
			'post_status'  => 'pending',
			'post_title'   => wp_trim_words( $text, 12, '…' ),
			'post_content' => $text,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		if ( $image ) {
			wp_delete_attachment( $image, true );
		}
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	wp_set_object_terms( $post_id, array( (int) $term->term_id ), 'mk_instrument' );
	update_post_meta( $post_id, '_mk_author_name', $author );
	if ( $image ) {
		set_post_thumbnail( $post_id, $image );
		wp_update_post( array( 'ID' => $image, 'post_parent' => $post_id ) );
	}

	mk_board_notify(
		__( 'Nouveau message du forum à valider', 'munokolive' ),
		array(
			__( 'Espace :', 'munokolive' ) . ' ' . $term->name,
			__( 'Auteur :', 'munokolive' ) . ' ' . $author,
			__( 'Message :', 'munokolive' ) . ' ' . $text,
		),
		mk_board_edit_link( $post_id )
	);

	wp_safe_redirect( mk_board_back_url( 'forum_ok' ) );
	exit;
}
add_action( 'admin_post_mk_forum_post', 'mk_forum_save_post' );
add_action( 'admin_post_nopriv_mk_forum_post', 'mk_forum_save_post' );

/* Réponse à un message du forum */
function mk_forum_save_reply() {
	if ( ! isset( $_POST['mk_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mk_board_nonce'] ) ), 'mk_forum_reply' ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	if ( ! empty( $_POST['mk_hp'] ) ) {
		wp_safe_redirect( mk_board_back_url( 'freply_ok' ) );
		exit;
	}
	$author = isset( $_POST['mk_fr_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mk_fr_author'] ) ) : '';
	$reply  = isset( $_POST['mk_fr_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mk_fr_text'] ) ) : '';
	$topic  = isset( $_POST['mk_fr_topic'] ) ? (int) $_POST['mk_fr_topic'] : 0;
	if ( ! $author || ! $reply || ! $topic || 'mk_forum' !== get_post_type( $topic ) || 'publish' !== get_post_status( $topic ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'mk_forum_reply',
			'post_status'  => 'pending',
			'post_title'   => wp_trim_words( $reply, 10, '…' ),
			'post_content' => $reply,
			'post_parent'  => $topic,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( mk_board_back_url( 'error' ) );
		exit;
	}
	update_post_meta( $post_id, '_mk_author_name', $author );

	mk_board_notify(
		__( 'Nouvelle réponse du forum à valider', 'munokolive' ),
		array(
			__( 'Message :', 'munokolive' ) . ' ' . get_the_title( $topic ),
			__( 'Auteur :', 'munokolive' ) . ' ' . $author,
			__( 'Réponse :', 'munokolive' ) . ' ' . $reply,
		),
		mk_board_edit_link( $post_id )
	);

	wp_safe_redirect( mk_board_back_url( 'freply_ok' ) );
	exit;
}
add_action( 'admin_post_mk_forum_reply', 'mk_forum_save_reply' );
add_action( 'admin_post_nopriv_mk_forum_reply', 'mk_forum_save_reply' );

/* -------------------------------------------------------------------------
 * Affichage : [mk_forum]
 * ---------------------------------------------------------------------- */
function mk_forum_shortcode() {
	$spaces = get_terms(
		array(
			'taxonomy'   => 'mk_instrument',
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	if ( is_wp_error( $spaces ) ) {
		$spaces = array();
	}

	$current = isset( $_GET['mkinst'] ) ? sanitize_title( wp_unslash( $_GET['mkinst'] ) ) : '';
	$current_term = $current ? get_term_by( 'slug', $current, 'mk_instrument' ) : false;
	if ( ! $current_term ) {
		$current = '';
	}
	$paged = isset( $_GET['mkfp'] ) ? max( 1, (int) $_GET['mkfp'] ) : 1;

	$args = array(
		'post_type'      => 'mk_forum',
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $current ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'mk_instrument',
				'field'    => 'slug',
				'terms'    => $current,
			),
		);
	}
	$query = new WP_Query( $args );

	$base = remove_query_arg( array( 'mkfp' ) );

	$out  = '<div class="mk-board mk-forum" id="mk-forum">';
	$out .= mk_board_notice();

	/* Onglets des espaces */
	if ( $spaces ) {
		$out .= '<nav class="mk-forum-spaces" aria-label="' . esc_attr__( 'Espaces par instrument', 'munokolive' ) . '">';
		$all = remove_query_arg( array( 'mkinst', 'mkfp' ), $base ) . '#mk-forum';
		$out .= '<a class="mk-forum-tab' . ( $current ? '' : ' is-active' ) . '" href="' . esc_url( $all ) . '">' . esc_html__( 'Tous les espaces', 'munokolive' ) . '</a>';
		foreach ( $spaces as $term ) {
			$link = add_query_arg( 'mkinst', $term->slug, remove_query_arg( array( 'mkfp' ), $base ) ) . '#mk-forum';
			$out .= '<a class="mk-forum-tab' . ( $current === $term->slug ? ' is-active' : '' ) . '" href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . ' <span>' . (int) $term->count . '</span></a>';
		}
		$out .= '</nav>';
	}

	if ( $query->have_posts() ) {
		$out .= '<div class="mk-q-list">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$id        = get_the_ID();
			$author    = get_post_meta( $id, '_mk_author_name', true );
			$terms     = get_the_terms( $id, 'mk_instrument' );
			$space_name = $terms ? $terms[0]->name : '';
			$replies   = get_posts(
				array(
					'post_type'      => 'mk_forum_reply',
					'post_status'    => 'publish',
					'post_parent'    => $id,
					'posts_per_page' => 50,
					'orderby'        => 'date',
					'order'          => 'ASC',
				)
			);
			$out .= '<article class="mk-q-item" id="mk-f-' . $id . '">';
			if ( $space_name ) {
				$out .= '<span class="mk-forum-badge">' . esc_html( $space_name ) . '</span>';
			}
			$out .= '<div class="mk-q-text">' . wpautop( esc_html( get_the_content() ) ) . '</div>';
			if ( has_post_thumbnail() ) {
				$out .= '<div class="mk-forum-media">' . get_the_post_thumbnail( $id, 'mk-card', array( 'loading' => 'lazy' ) ) . '</div>';
			}
			$out .= '<div class="mk-board-meta"><span class="mk-board-author">' . esc_html( $author ) . '</span><time class="mk-board-date" datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date( 'j F Y' ) . ' — ' . get_the_time( 'H:i' ) ) . '</time></div>';

			if ( $replies ) {
				$out .= '<div class="mk-q-replies"><h4>' . esc_html__( 'Commentaires des membres', 'munokolive' ) . '</h4>';
				foreach ( $replies as $reply ) {
					$r_author = get_post_meta( $reply->ID, '_mk_author_name', true );
					$out     .= '<div class="mk-q-reply"><div class="mk-q-text">' . wpautop( esc_html( $reply->post_content ) ) . '</div>';
					$out     .= '<div class="mk-board-meta"><span class="mk-board-author">' . esc_html( $r_author ) . '</span><time class="mk-board-date" datetime="' . esc_attr( get_the_date( 'c', $reply ) ) . '">' . esc_html( get_the_date( 'j F Y', $reply ) . ' — ' . get_the_time( 'H:i', $reply ) ) . '</time></div></div>';
				}
				$out .= '</div>';
			}

			$out .= '<details class="mk-board-form-wrap mk-board-form-wrap--reply"><summary>' . esc_html__( 'Répondre à ce message', 'munokolive' ) . '</summary>';
			$out .= '<form class="form-grid mk-board-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			$out .= '<input type="hidden" name="action" value="mk_forum_reply">';
			$out .= '<input type="hidden" name="mk_fr_topic" value="' . esc_attr( $id ) . '">';
			$out .= wp_nonce_field( 'mk_forum_reply', 'mk_board_nonce', true, false );
			$out .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';
			$out .= '<div class="field"><label for="mk-fr-author-' . $id . '">' . esc_html__( 'Votre nom', 'munokolive' ) . '</label><input id="mk-fr-author-' . $id . '" type="text" name="mk_fr_author" required maxlength="80"></div>';
			$out .= '<div class="field full"><label for="mk-fr-text-' . $id . '">' . esc_html__( 'Votre commentaire', 'munokolive' ) . '</label><textarea id="mk-fr-text-' . $id . '" name="mk_fr_text" required></textarea></div>';
			$out .= '<div class="field full"><button class="btn btn--outline" type="submit">' . esc_html__( 'Envoyer le commentaire', 'munokolive' ) . '</button></div>';
			$out .= '</form></details>';
			$out .= '</article>';
		}
		$out .= '</div>';

		$links = paginate_links(
			array(
				'base'      => add_query_arg( 'mkfp', '%#%' ) . '#mk-forum',
				'format'    => '',
				'current'   => $paged,
				'total'     => $query->max_num_pages,
				'prev_text' => __( 'Précédents', 'munokolive' ),
				'next_text' => __( 'Suivants', 'munokolive' ),
				'type'      => 'list',
			)
		);
		if ( $links ) {
			$out .= '<nav class="pagination mk-board-pager" aria-label="' . esc_attr__( 'Pages du forum', 'munokolive' ) . '">' . $links . '</nav>';
		}
		wp_reset_postdata();
	} else {
		$out .= '<p class="mk-board-empty">' . esc_html__( 'Aucun message dans cet espace pour le moment. Posez la première question.', 'munokolive' ) . '</p>';
	}

	/* Formulaire : poser une question ou poster un commentaire */
	$out .= '<details class="mk-board-form-wrap"><summary>' . esc_html__( 'Poser une question ou poster un commentaire', 'munokolive' ) . '</summary>';
	$out .= '<form class="form-grid mk-board-form" method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="mk_forum_post">';
	$out .= wp_nonce_field( 'mk_forum_post', 'mk_board_nonce', true, false );
	$out .= '<input type="text" name="mk_hp" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">';
	$out .= '<div class="field"><label for="mk-f-author">' . esc_html__( 'Votre nom', 'munokolive' ) . '</label><input id="mk-f-author" type="text" name="mk_f_author" required maxlength="80"></div>';
	$out .= '<div class="field"><label for="mk-f-space">' . esc_html__( 'Votre espace (instrument)', 'munokolive' ) . '</label><select id="mk-f-space" name="mk_f_space" required>';
	foreach ( $spaces as $term ) {
		$out .= '<option value="' . esc_attr( $term->slug ) . '"' . ( $current === $term->slug ? ' selected' : '' ) . '>' . esc_html( $term->name ) . '</option>';
	}
	$out .= '</select></div>';
	$out .= '<div class="field full"><label for="mk-f-text">' . esc_html__( 'Votre question ou votre commentaire', 'munokolive' ) . '</label><textarea id="mk-f-text" name="mk_f_text" required></textarea></div>';
	$out .= '<div class="field full"><label for="mk-f-image">' . esc_html__( 'Une image pour appuyer votre message (facultatif)', 'munokolive' ) . '</label><input id="mk-f-image" type="file" name="mk_f_image" accept="image/jpeg,image/png,image/webp"></div>';
	$out .= '<div class="field full"><button class="btn btn--gold" type="submit">' . esc_html__( 'Envoyer le message', 'munokolive' ) . '</button></div>';
	$out .= '</form><p class="mk-board-hint">' . esc_html__( 'Chaque espace est réservé aux musiciens instrumentistes. Une seule image au choix peut accompagner votre message. Les messages et les commentaires sont validés par un administrateur avant publication.', 'munokolive' ) . '</p></details>';

	$out .= '</div>';
	return $out;
}
add_shortcode( 'mk_forum', 'mk_forum_shortcode' );
