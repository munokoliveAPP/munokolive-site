<?php
/**
 * Installation du contenu de démonstration à l'activation du thème.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-pages.php';

/**
 * Importe une image du thème dans la médiathèque.
 */
function mk_import_theme_image( $filename, $title = '' ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'meta_key'       => '_mk_source_file',
		'meta_value'     => $filename,
		'fields'         => 'ids',
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}

	$source = get_template_directory() . '/assets/img/' . $filename;
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	$upload = wp_upload_dir();
	$dest   = trailingslashit( $upload['path'] ) . 'mk-' . $filename;
	if ( ! copy( $source, $dest ) ) {
		return 0;
	}

	$ext  = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	$mime = ( 'png' === $ext ) ? 'image/png' : 'image/jpeg';

	$attachment_id = wp_insert_attachment( array(
		'post_mime_type' => $mime,
		'post_title'     => $title ? $title : preg_replace( '/\.[^.]+$/', '', $filename ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	), $dest );

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $dest );
	wp_update_attachment_metadata( $attachment_id, $metadata );
	update_post_meta( $attachment_id, '_mk_source_file', $filename );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $title );

	return (int) $attachment_id;
}

/**
 * Crée les pages, les articles, les menus et les réglages du site.
 */
function mk_install_demo_content() {
	if ( get_option( 'mk_demo_content_version' ) === MK_VERSION ) {
		return;
	}

	/* Catégories */
	$categories = array( 'Munokolive', 'Music', 'Media', 'Food', 'Entrepreneuriat', 'Témoignages' );
	$cat_ids    = array();
	foreach ( $categories as $category ) {
		$term = term_exists( $category, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $category, 'category' );
		}
		if ( ! is_wp_error( $term ) ) {
			$cat_ids[ $category ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		}
	}

	/* Pages */
	$page_ids = array();
	foreach ( mk_demo_page_list() as $page_data ) {
		if ( get_page_by_path( $page_data['slug'] ) ) {
			$page = get_page_by_path( $page_data['slug'] );
			$page_ids[ $page_data['slug'] ] = $page->ID;
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page_data['title'],
			'post_name'    => $page_data['slug'],
			'post_content' => isset( $page_data['content'] ) ? $page_data['content'] : '',
			'post_excerpt' => isset( $page_data['excerpt'] ) ? $page_data['excerpt'] : '',
			'post_parent'  => 0,
		) );

		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		$page_ids[ $page_data['slug'] ] = $post_id;

		if ( ! empty( $page_data['image'] ) ) {
			$image_id = mk_import_theme_image( $page_data['image'], $page_data['title'] );
			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}
		}
	}

	/* Articles */
	$posts = array(
		array(
			'title'    => 'Pourquoi nous avons créé Munokolive',
			'category' => 'Munokolive',
			'image'    => 'team.webp',
			'days'     => 2,
			'excerpt'  => 'Des idées plein la tête, puis une plateforme concrète : l’histoire d’un projet né d’un constat partagé.',
			'content'  => <<<'HTML'
<p>Tout est parti d’un constat simple. Nous avions des idées, de l’énergie et de la volonté, mais nous ne savions pas comment les concrétiser ni comment les rendre accessibles à tous.</p>
<p>Cette expérience nous a appris une chose : un talent seul s’épuise, mais un talent entouré grandit. De ce constat est née Munokolive.</p>
<h2>Une plateforme, trois pôles</h2>
<p>La musique, les médias et la gastronomie forment un même écosystème. Un artiste a besoin d’images. Un cuisinier a besoin d’une histoire. Une entreprise a besoin d’une voix. Ensemble, ces métiers se renforcent.</p>
<blockquote><p>Vivre de sa passion, bâtir un avenir durable.</p></blockquote>
<p>Ce site est notre maison ouverte. Vous y trouverez nos services, notre vision et nos actions. Et surtout, vous y trouverez une place.</p>
HTML,
		),
		array(
			'title'    => '5 conseils pour vivre de sa passion',
			'category' => 'Entrepreneuriat',
			'image'    => 'food-blog.webp',
			'days'     => 6,
			'excerpt'  => 'Transformer une passion en métier demande une méthode. Voici cinq habitudes simples pour commencer.',
			'content'  => <<<'HTML'
<p>Vivre de sa passion n’est pas un rêve réservé à quelques-uns. C’est un travail régulier, construit sur des habitudes simples.</p>
<h2>1. Nommer précisément votre talent</h2>
<p>« J’aime la musique » est trop large. « Je chante du gospel en chorale et je sais diriger un chœur » est un point de départ.</p>
<h2>2. Fixer un objectif à 90 jours</h2>
<p>Un objectif court et clair force une action concrète : trois concerts, dix portraits, vingt repas vendus.</p>
<h2>3. Montrer votre travail</h2>
<p>Une photo, une vidéo, un extrait audio. Le talent visible attire les opportunités.</p>
<h2>4. Entourer votre talent</h2>
<p>Un mentor, un partenaire, une communauté. Personne ne grandit seul.</p>
<h2>5. Compter, puis ajuster</h2>
<p>Notez vos revenus, vos clients et vos progrès. Ce qui se mesure s’améliore.</p>
HTML,
		),
		array(
			'title'    => 'Gospel Family : les coulisses d’un enregistrement',
			'category' => 'Music',
			'image'    => 'music.webp',
			'days'     => 10,
			'excerpt'  => 'Entrer dans le studio, c’est entrer dans une famille. Récit d’une journée de production.',
			'content'  => <<<'HTML'
<p>Il est neuf heures. Les câbles sont posés, les micros réglés. La chorale arrive doucement, encore endormie, puis la salle se remplit de voix.</p>
<p>Un enregistrement gospel ne se raconte pas seulement en notes. Il se raconte en patience, en écoute et en confiance.</p>
<h2>La voix d’abord</h2>
<p>L’ingénieur du son cherche le timbre juste. Le directeur musical ajuste la respiration. On répète une phrase jusqu’à ce qu’elle porte l’émotion.</p>
<h2>La famille ensuite</h2>
<p>À la pause, on partage un repas. Les rires remplacent la fatigue. La musique devient une histoire commune.</p>
<p>Le résultat sortira sur les plateformes. Mais le plus fort reste ce moment partagé.</p>
HTML,
		),
		array(
			'title'    => 'Portrait d’un talent accompagné par Munokolive',
			'category' => 'Témoignages',
			'image'    => 'media.webp',
			'days'     => 15,
			'excerpt'  => 'Un jeune créatif raconte comment le réseau a changé la visibilité de son travail.',
			'content'  => <<<'HTML'
<p>Il filmait avec un téléphone, dans sa cour. Aujourd’hui, il réalise des clips pour des artistes de sa ville.</p>
<p>« Ce qui a changé, ce n’est pas la caméra. C’est le réseau », explique-t-il. Un atelier, une rencontre, un premier client satisfait.</p>
<h2>Un accompagnement concret</h2>
<p>Munokolive Media l’a aidé à structurer son offre, à soigner son portfolio et à fixer ses prix. Trois mois plus tard, il vit de son travail.</p>
<p>Son conseil aux autres jeunes : « Montrez ce que vous savez faire, même imparfaitement. On ne peut pas aider quelqu’un qui reste invisible. »</p>
HTML,
		),
		array(
			'title'    => 'Bien manger, bien vendre : le pari de Munokolive Food',
			'category' => 'Food',
			'image'    => 'food.webp',
			'days'     => 21,
			'excerpt'  => 'La gastronomie est un métier de passion, mais aussi de méthode. Nos repères pour les jeunes entrepreneurs.',
			'content'  => <<<'HTML'
<p>La cuisine attire. Mais vendre ses plats demande une organisation précise : hygiène, coût des matières premières, conditionnement, prix juste.</p>
<h2>Trois règles simples</h2>
<ul>
  <li>Calculer le coût réel de chaque plat, avant de fixer le prix.</li>
  <li>Soigner la présentation : une photo claire vend mieux qu’un long discours.</li>
  <li>Choisir un seul produit phare, puis élargir la carte.</li>
</ul>
<p>Munokolive Food accompagne les jeunes sur ces trois points, du premier marché au premier contrat traiteur.</p>
HTML,
		),
	);

	foreach ( $posts as $index => $post_data ) {
		if ( get_page_by_title( $post_data['title'], OBJECT, 'post' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $post_data['title'],
			'post_content'  => $post_data['content'],
			'post_excerpt'  => $post_data['excerpt'],
			'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $post_data['days'] . ' days' ) ),
			'post_category' => isset( $cat_ids[ $post_data['category'] ] ) ? array( $cat_ids[ $post_data['category'] ] ) : array(),
		) );

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		$image_id = mk_import_theme_image( $post_data['image'], $post_data['title'] );
		if ( $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}
	}

	/* Menus */
	$menu_name = 'Principal';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu->term_id;
	}

	if ( $menu_id && ! is_wp_error( $menu_id ) ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $items ) ) {
			$structure = array(
				'accueil'         => array(),
				'qui-sommes-nous' => array( 'notre-histoire', 'notre-philosophie', 'mission-objectifs', 'nos-valeurs', 'notre-equipe' ),
				'notre-vision'    => array( 'planning-vision', 'etat-esprit-entrepreneurial' ),
				'nos-services'    => array( 'munokolive-music', 'munokolive-media', 'munokolive-food' ),
				'nos-actions'     => array( 'actions-sociales', 'projets-realisations', 'partenaires-reseaux' ),
				'rejoindre'       => array( 'devenir-membre', 'talents-artistes', 'entreprises-partenaires', 'faire-un-don', 'tchat' ),
				'actualites'      => array( 'evenements', 'galerie' ),
			);

			foreach ( $structure as $parent_slug => $children ) {
				if ( empty( $page_ids[ $parent_slug ] ) ) {
					continue;
				}
				$parent_item = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-object-id' => $page_ids[ $parent_slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );

				foreach ( $children as $child_slug ) {
					if ( empty( $page_ids[ $child_slug ] ) ) {
						continue;
					}
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-object-id' => $page_ids[ $child_slug ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => $parent_item,
					) );
				}
			}

			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-object-id' => $page_ids['contact'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}

		$footer_name = 'Pied de page';
		$footer      = wp_get_nav_menu_object( $footer_name );
		if ( ! $footer ) {
			$footer_id = wp_create_nav_menu( $footer_name );
			foreach ( array( 'mentions-legales', 'politique-de-confidentialite', 'conditions-utilisation' ) as $legal ) {
				if ( ! empty( $page_ids[ $legal ] ) ) {
					wp_update_nav_menu_item( $footer_id, 0, array(
						'menu-item-object-id' => $page_ids[ $legal ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					) );
				}
			}
		} else {
			$footer_id = $footer->term_id;
		}

		$locations                   = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary']        = $menu_id;
		$locations['footer']         = $footer_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/* Logo officiel et portraits */
	$logo = mk_import_theme_image( 'logo-light.png', 'Logo Munokolive (en-tête)' );
	if ( $logo ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	mk_import_theme_image( 'logo.png', 'Logo Munokolive (couleurs)' );
	mk_import_theme_image( 'president.webp', 'Christian Anisonok — président fondateur' );
	$favicon = mk_import_theme_image( 'favicon.png', 'Icône du site Munokolive' );
	if ( $favicon ) {
		update_option( 'site_icon', $favicon );
	}

	/* Réglages du site */
	update_option( 'blogname', 'Munokolive' );
	update_option( 'blogdescription', 'Vivre de sa passion, bâtir un avenir durable.' );
	update_option( 'show_on_front', 'page' );
	if ( ! empty( $page_ids['accueil'] ) ) {
		update_option( 'page_on_front', $page_ids['accueil'] );
	}
	if ( ! empty( $page_ids['actualites'] ) ) {
		update_option( 'page_for_posts', $page_ids['actualites'] );
	}
	update_option( 'permalink_structure', '/%postname%/' );

	update_option( 'mk_demo_content_version', MK_VERSION );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'mk_install_demo_content' );

/**
 * Supprime le contenu par défaut de WordPress.
 */
function mk_cleanup_default_content() {
	if ( get_option( 'mk_cleanup_done' ) ) {
		return;
	}

	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_delete_post( $sample->ID, true );
	}

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_delete_post( $hello->ID, true );
	}

	$general = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $general ) {
		wp_update_term( $general->term_id, 'category', array( 'name' => 'Général', 'slug' => 'general' ) );
	}

	update_option( 'mk_cleanup_done', 1 );
}
add_action( 'admin_init', 'mk_cleanup_default_content' );

/**
 * Structure du menu principal : parent => enfants.
 */
function mk_menu_structure() {
	return array(
		'accueil'         => array(),
		'qui-sommes-nous' => array( 'notre-histoire', 'notre-philosophie', 'mission-objectifs', 'nos-valeurs', 'notre-equipe' ),
		'notre-vision'    => array( 'planning-vision', 'etat-esprit-entrepreneurial' ),
		'nos-services'    => array( 'munokolive-music', 'munokolive-media', 'munokolive-food' ),
		'nos-actions'     => array( 'actions-sociales', 'projets-realisations', 'partenaires-reseaux' ),
		'rejoindre'       => array( 'devenir-membre', 'talents-artistes', 'entreprises-partenaires', 'faire-un-don', 'tchat' ),
		'actualites'      => array( 'evenements', 'galerie' ),
		'contact'         => array(),
	);
}

/**
 * Reconstruit le menu principal (avec ses sous-menus).
 */
function mk_rebuild_primary_menu( $menu_id, $page_ids ) {
	$existing = wp_get_nav_menu_items( $menu_id );
	if ( $existing ) {
		foreach ( $existing as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}
	foreach ( mk_menu_structure() as $parent_slug => $children ) {
		if ( empty( $page_ids[ $parent_slug ] ) ) {
			continue;
		}
		$parent_item = wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-object-id' => $page_ids[ $parent_slug ],
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-title'     => ( 'rejoindre' === $parent_slug ) ? __( 'Rejoindre', 'munokolive' ) : '',
		) );
		foreach ( $children as $child_slug ) {
			if ( empty( $page_ids[ $child_slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-object-id' => $page_ids[ $child_slug ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent_item,
			) );
		}
	}
}

/**
 * Répare les menus et leurs emplacements (desktop, mobile, pied de page).
 */
function mk_repair_menus() {
	if ( get_option( 'mk_menus_version' ) === MK_VERSION ) {
		return;
	}

	$page_ids = array();
	foreach ( get_pages( array( 'number' => 200, 'post_status' => 'publish' ) ) as $p ) {
		$page_ids[ $p->post_name ] = $p->ID;
	}

	$primary = wp_get_nav_menu_object( 'Principal' );
	if ( ! $primary ) {
		wp_create_nav_menu( 'Principal' );
		$primary = wp_get_nav_menu_object( 'Principal' );
	}
	$menu_id = $primary ? (int) $primary->term_id : 0;

	if ( $menu_id ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( ! $items || 27 !== count( $items ) ) {
			mk_rebuild_primary_menu( $menu_id, $page_ids );
		} else {
			foreach ( $items as $item ) {
				if ( 'Rejoindre Munokolive' === $item->title ) {
					wp_update_post( array( 'ID' => $item->ID, 'post_title' => __( 'Rejoindre', 'munokolive' ) ) );
				}
			}
		}
	}

	$footer    = wp_get_nav_menu_object( 'Pied de page' );
	$footer_id = 0;
	if ( $footer ) {
		$footer_id = (int) $footer->term_id;
		if ( ! wp_get_nav_menu_items( $footer_id ) ) {
			foreach ( array( 'mentions-legales', 'politique-de-confidentialite', 'conditions-utilisation' ) as $legal ) {
				if ( ! empty( $page_ids[ $legal ] ) ) {
					wp_update_nav_menu_item( $footer_id, 0, array(
						'menu-item-object-id' => $page_ids[ $legal ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					) );
				}
			}
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( $menu_id ) {
		$locations['primary'] = $menu_id;
	}
	if ( $footer_id ) {
		$locations['footer'] = $footer_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'mk_menus_version', MK_VERSION );
}
add_action( 'admin_init', 'mk_repair_menus' );

/**
 * Met à jour la page Contact (coordonnées réelles) une seule fois.
 */
function mk_refresh_contact_page() {
	if ( get_option( 'mk_contact_page_version' ) === MK_VERSION ) {
		return;
	}
	$page = get_page_by_path( 'contact' );
	if ( $page && false === strpos( $page->post_content, 'cc-body' ) ) {
		foreach ( mk_demo_page_list() as $data ) {
			if ( 'contact' === $data['slug'] && ! empty( $data['content'] ) ) {
				wp_update_post( array(
					'ID'           => $page->ID,
					'post_content' => $data['content'],
				) );
			}
		}
	}
	update_option( 'mk_contact_page_version', MK_VERSION );
}
add_action( 'admin_init', 'mk_refresh_contact_page' );

/**
 * Vide les widgets par défaut de WordPress dans la zone « newsletter ».
 */
function mk_clear_default_widgets() {
	if ( get_option( 'mk_widgets_cleared' ) ) {
		return;
	}
	$sidebars = get_option( 'sidebars_widgets', array() );
	if ( is_array( $sidebars ) && isset( $sidebars['footer-newsletter'] ) ) {
		$sidebars['footer-newsletter'] = array();
		update_option( 'sidebars_widgets', $sidebars );
	}
	update_option( 'mk_widgets_cleared', 1 );
}
add_action( 'admin_init', 'mk_clear_default_widgets' );

/**
 * Réimporte une image du thème déjà envoyée dans la médiathèque (fichier mis à jour).
 */
function mk_refresh_theme_image( $filename ) {
	$id = mk_import_theme_image( $filename );
	if ( ! $id ) {
		return 0;
	}
	$source = get_template_directory() . '/assets/img/' . $filename;
	$target = get_attached_file( $id );
	if ( $source && $target && file_exists( $source ) ) {
		copy( $source, $target );
		if ( function_exists( 'wp_generate_attachment_metadata' ) ) {
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
		}
	}
	return $id;
}

/**
 * Met à jour le logo officiel et l’icône du site après une mise à jour du thème.
 */
function mk_upgrade_branding() {
	if ( get_option( 'mk_branding_version' ) === MK_VERSION ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$logo = mk_refresh_theme_image( 'logo-light.png' );
	if ( $logo ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	$favicon = mk_refresh_theme_image( 'favicon.png' );
	if ( $favicon ) {
		update_option( 'site_icon', $favicon );
	}
	mk_import_theme_image( 'logo.png', 'Logo Munokolive (couleurs)' );
	mk_import_theme_image( 'president.webp', 'Christian Anisonok — président fondateur' );
	update_option( 'mk_branding_version', MK_VERSION );
}
add_action( 'init', 'mk_upgrade_branding' );

/**
 * Lancement manuel depuis Apparence > Thème (ou WP-CLI).
 */
function mk_maybe_install_demo() {
	if ( is_admin() && current_user_can( 'manage_options' ) && ! get_option( 'mk_demo_content_version' ) ) {
		mk_install_demo_content();
	}
}
add_action( 'admin_init', 'mk_maybe_install_demo' );
