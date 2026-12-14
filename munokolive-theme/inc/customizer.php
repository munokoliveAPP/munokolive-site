<?php
/**
 * Personnaliseur : coordonnées, réseaux sociaux, bandeau d'accueil.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function munokolive_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport        = 'refresh';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'refresh';

	/* Coordonnées */
	$wp_customize->add_section( 'mk_contact_infos', array(
		'title'    => __( 'Munokolive — Coordonnées', 'munokolive' ),
		'priority' => 25,
	) );

	$fields = array(
		'topbar_phone'    => __( 'Téléphone / WhatsApp', 'munokolive' ),
		'topbar_email'    => __( 'E-mail principal', 'munokolive' ),
		'topbar_email2'   => __( 'E-mail secondaire', 'munokolive' ),
		'topbar_text'     => __( 'Texte de la barre du haut', 'munokolive' ),
		'header_cta_label'=> __( 'Texte du bouton d’en-tête', 'munokolive' ),
		'whatsapp_message'=> __( 'Message WhatsApp pré-rempli', 'munokolive' ),
	);

	foreach ( $fields as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => mk_defaults()[ $key ],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'mk_contact_infos',
			'type'    => 'text',
		) );
	}

	/* Réseaux sociaux */
	$wp_customize->add_section( 'mk_socials', array(
		'title'    => __( 'Munokolive — Réseaux sociaux', 'munokolive' ),
		'priority' => 26,
	) );

		foreach ( array( 'facebook', 'instagram', 'youtube', 'tiktok', 'linkedin', 'whatsapp' ) as $network ) {
		$key = 'social_' . $network;
		$wp_customize->add_setting( $key, array(
			'default'           => mk_defaults()[ $key ],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => ucfirst( $network ),
			'section' => 'mk_socials',
			'type'    => 'url',
		) );
	}

	/* Président */
	$wp_customize->add_section( 'mk_president', array(
		'title'    => __( 'Munokolive — Mot du président', 'munokolive' ),
		'priority' => 29,
	) );

	foreach ( array(
		'president_name'  => __( 'Nom', 'munokolive' ),
		'president_role'  => __( 'Fonction', 'munokolive' ),
		'president_quote' => __( 'Message', 'munokolive' ),
		'president_page'  => __( 'Lien « En savoir plus » (URL)', 'munokolive' ),
	) as $key => $label ) {
		$is_url = in_array( $key, array( 'president_page' ), true );
		$wp_customize->add_setting( $key, array(
			'default'           => mk_defaults()[ $key ],
			'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'mk_president',
			'type'    => $is_url ? 'url' : ( 'president_quote' === $key ? 'textarea' : 'text' ),
		) );
	}

	$wp_customize->add_setting( 'president_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'president_image', array(
		'label'       => __( 'Photo du président', 'munokolive' ),
		'description' => __( 'Laissez vide pour utiliser la photo du thème.', 'munokolive' ),
		'section'     => 'mk_president',
	) ) );

	/* Images du site (modifiables sans toucher au code) */
	$wp_customize->add_section( 'mk_images', array(
		'title'    => __( 'Munokolive — Images du site', 'munokolive' ),
		'priority' => 30,
	) );

	$images = array(
		'pole_music_image' => __( 'Image — Munokolive Music', 'munokolive' ),
		'pole_media_image' => __( 'Image — Munokolive Media', 'munokolive' ),
		'pole_food_image'  => __( 'Image — Munokolive Food', 'munokolive' ),
		'about_image'      => __( 'Image — Présentation (accueil)', 'munokolive' ),
	);

	foreach ( $images as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, array(
			'label'       => $label,
			'description' => __( 'Laissez vide pour utiliser l’image du thème.', 'munokolive' ),
			'section'     => 'mk_images',
		) ) );
	}

	/* Bandeau d'accueil */
	$wp_customize->add_section( 'mk_hero', array(
		'title'    => __( 'Munokolive — Bandeau d’accueil', 'munokolive' ),
		'priority' => 27,
	) );

	$hero_fields = array(
		'hero_eyebrow'      => array( __( 'Sur-titre', 'munokolive' ), 'text' ),
		'hero_title'        => array( __( 'Titre (ligne 1)', 'munokolive' ), 'text' ),
		'hero_title_accent' => array( __( 'Titre (ligne 2, dorée)', 'munokolive' ), 'text' ),
		'hero_text'         => array( __( 'Sous-titre', 'munokolive' ), 'textarea' ),
		'hero_btn1_label'   => array( __( 'Bouton 1 — texte', 'munokolive' ), 'text' ),
		'hero_btn1_url'     => array( __( 'Bouton 1 — lien', 'munokolive' ), 'url' ),
		'hero_btn2_label'   => array( __( 'Bouton 2 — texte', 'munokolive' ), 'text' ),
		'hero_btn2_url'     => array( __( 'Bouton 2 — lien', 'munokolive' ), 'url' ),
	);

	foreach ( $hero_fields as $key => $config ) {
		$wp_customize->add_setting( $key, array(
			'default'           => mk_defaults()[ $key ],
			'sanitize_callback' => 'url' === $config[1] ? 'esc_url_raw' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $config[0],
			'section' => 'mk_hero',
			'type'    => $config[1],
		) );
	}

	$wp_customize->add_setting( 'hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
		'label'       => __( 'Image du bandeau', 'munokolive' ),
		'description' => __( 'Laissez vide pour utiliser l’image du thème.', 'munokolive' ),
		'section'     => 'mk_hero',
	) ) );

	/* Chiffres clés */
	$wp_customize->add_section( 'mk_stats', array(
		'title'    => __( 'Munokolive — Chiffres clés', 'munokolive' ),
		'priority' => 28,
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		foreach ( array( 'value' => __( 'Valeur', 'munokolive' ), 'label' => __( 'Légende', 'munokolive' ) ) as $part => $part_label ) {
			$key = 'stat' . $i . '_' . $part;
			$wp_customize->add_setting( $key, array(
				'default'           => mk_defaults()[ $key ],
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( $key, array(
				/* translators: 1: number, 2: field */
				'label'   => sprintf( __( 'Chiffre %1$d — %2$s', 'munokolive' ), $i, $part_label ),
				'section' => 'mk_stats',
				'type'    => 'text',
			) );
		}
	}
}
add_action( 'customize_register', 'munokolive_customize_register' );
