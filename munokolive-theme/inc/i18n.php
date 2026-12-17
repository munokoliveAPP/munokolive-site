<?php
/**
 * Site bilingue : français et anglais.
 * - Langue choisie par ?lang=fr / ?lang=en, mémorisée dans un cookie.
 * - Sans cookie : la langue du navigateur est détectée (fr → français, sinon anglais).
 * - Les textes du thème sont traduits par un dictionnaire local (rapide).
 * - Les contenus des pages et articles sont traduits une fois puis mis en cache.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Langue courante : 'fr' ou 'en' */
function mk_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	$lang = 'fr';
	if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'fr', 'en' ), true ) ) {
		$lang = $_GET['lang'];
	} elseif ( isset( $_COOKIE['mk_lang'] ) && in_array( $_COOKIE['mk_lang'], array( 'fr', 'en' ), true ) ) {
		$lang = $_COOKIE['mk_lang'];
	}
	return $lang;
}

function mk_is_en() {
	return 'en' === mk_lang();
}

/* Mémorise le choix de langue (cookie 1 an) quand ?lang= est utilisé */
function mk_set_lang_cookie() {
	if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'fr', 'en' ), true ) ) {
		$lang = $_GET['lang'];
		mk_lang();
		if ( ! headers_sent() ) {
			setcookie( 'mk_lang', $lang, time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), false );
		}
	}
}
add_action( 'init', 'mk_set_lang_cookie', 1 );

/* -------------------------------------------------------------------------
 * Dictionnaire des textes du thème (français → anglais)
 * ---------------------------------------------------------------------- */
function mk_i18n_dictionary() {
	static $dict = null;
	if ( null !== $dict ) {
		return $dict;
	}
	$dict = array(
		'Accueil' => 'Home',
		'Actualités' => 'News',
		'Adhésion' => 'Membership',
		'Afrique' => 'Africa',
		'Aller au contenu' => 'Skip to content',
		'Aucun article pour le moment' => 'No article yet',
		'Aucun résultat. Essayez un autre mot.' => 'No result. Try another word.',
		'Aujourd’hui, ces idées prennent forme dans une vision à long terme : Munokolive. Une grande plateforme internationale qui détecte et rassemble les talents et les entreprises, les accompagne dans leur progrès social, technique, scientifique et moral, et met en valeur leur savoir-faire et leur art.' => 'Today, these ideas are taking shape in a long-term vision: Munokolive. A great international platform that detects and brings together talents and companies, supports them in their social, technical, scientific and moral progress, and showcases their know-how and their art.',
		'Autre' => 'Other',
		'Blanc' => 'White',
		'Bleu Munokolive' => 'Munokolive Blue',
		'Bleu nuit' => 'Night Blue',
		'Bonjour Munokolive, je vous écris depuis votre site munokolive.com. Je souhaite vous contacter.' => 'Hello Munokolive, I am writing to you from your website munokolive.com. I would like to contact you.',
		'Bonnes conditions de travail' => 'Good working conditions',
		'Bouton 1 — lien' => 'Button 1 — link',
		'Bouton 1 — texte' => 'Button 1 — text',
		'Bouton 2 — lien' => 'Button 2 — link',
		'Bouton 2 — texte' => 'Button 2 — text',
		'Bâtir un avenir durable' => 'Building a sustainable future',
		'Bâtissez votre avenir.' => 'Build your future.',
		'Cette page s’est perdue en chemin' => 'This page got lost on the way',
		'Chiffre %1$d — %2$s' => 'Figure %1$d — %2$s',
		'Communauté' => 'Community',
		'Conditions d’utilisation' => 'Terms of use',
		'Contact' => 'Contact',
		'Créer' => 'Create',
		'Des valeurs qui guident chacun de nos pas' => 'Values that guide our every step',
		'Devenir membre' => 'Become a member',
		'Diversité' => 'Diversity',
		'Droits de l’homme' => 'Human rights',
		'Découvrir' => 'Discover',
		'Découvrir nos sept valeurs' => 'Discover our seven values',
		'Découvrir notre vision' => 'Discover our vision',
		'Défiler' => 'Scroll',
		'Déposez ici un formulaire (MailPoet, Brevo…) ou un texte.' => 'Place a form (MailPoet, Brevo…) or a text here.',
		'E-mail' => 'Email',
		'E-mail principal' => 'Main email',
		'E-mail secondaire' => 'Secondary email',
		'En savoir plus sur nous' => 'Learn more about us',
		'Entreprendre' => 'Entrepreneurship',
		'Envoyer le message' => 'Send message',
		'Facebook' => 'Facebook',
		'Facebook · YouTube · TikTok · LinkedIn · WhatsApp' => 'Facebook · YouTube · TikTok · LinkedIn · WhatsApp',
		'Fil d’Ariane' => 'Breadcrumb',
		'Fonction' => 'Position',
		'Gospel Family' => 'Gospel Family',
		'Général' => 'General',
		'Histoires, talents, conseils et coulisses de la famille Munokolive.' => 'Stories, talents, advice and behind the scenes of the Munokolive family.',
		'Horizon du projet' => 'Project horizon',
		'Image & communication' => 'Image & communication',
		'Image du bandeau' => 'Banner image',
		'Image — Munokolive Food' => 'Image — Munokolive Food',
		'Image — Munokolive Media' => 'Image — Munokolive Media',
		'Image — Munokolive Music' => 'Image — Munokolive Music',
		'Image — Présentation (accueil)' => 'Image — About (home)',
		'Instagram' => 'Instagram',
		'Jaune Munokolive' => 'Munokolive Yellow',
		'Je m’abonne' => 'Subscribe',
		'La gastronomie, la restauration et l’entrepreneuriat alimentaire : des saveurs et des savoir-faire à partager et à valoriser.' => 'Gastronomy, catering and food entrepreneurship: flavours and know-how to share and showcase.',
		'La musique gospel au service de la famille et de la foi : artistes, chorales, productions, concerts et diffusion. Une scène ouverte à ceux qui louent avec passion.' => 'Gospel music at the service of family and faith: artists, choirs, productions, concerts and broadcasting. A stage open to those who praise with passion.',
		'La musique, les médias et la gastronomie forment un écosystème où les talents se rencontrent, collaborent et prospèrent.' => 'Music, media and gastronomy form an ecosystem where talents meet, collaborate and thrive.',
		'La vie de la famille' => 'Family life',
		'Laisser un commentaire' => 'Leave a comment',
		'Laissez vide pour utiliser la photo du thème.' => 'Leave empty to use the theme photo.',
		'Laissez vide pour utiliser l’image du thème.' => 'Leave empty to use the theme image.',
		'Langue' => 'Language',
		'Le journal' => 'The journal',
		'Le lien est peut-être ancien. Revenez à l’accueil ou explorez nos pages.' => 'The link may be old. Go back to the home page or explore our pages.',
		'Le message n’a pas pu être envoyé. Vérifiez les champs et réessayez.' => 'The message could not be sent. Check the fields and try again.',
		'Le président fondateur' => 'The founding president',
		'Les talents et les entrepreneurs de Munokolive' => 'The talents and entrepreneurs of Munokolive',
		'Lien « En savoir plus » (URL)' => '“Learn more” link (URL)',
		'Liens rapides' => 'Quick links',
		'LinkedIn' => 'LinkedIn',
		'Lire la suite' => 'Read more',
		'Lire notre histoire' => 'Read our story',
		'Lun. – Ven., 9h – 17h' => 'Mon. – Fri., 9am – 5pm',
		'Lutte contre la corruption' => 'Fight against corruption',
		'Lutter contre la pauvreté et la paresse' => 'Fight poverty and laziness',
		'Légende' => 'Caption',
		'L’entrepreneuriat est l’un des moyens les plus efficaces et les plus durables de contribuer au développement économique, social et technique. Munokolive donne leur chance aux jeunes pour qu’ils se construisent une vie meilleure en vivant de leur passion et de leur talent.' => 'Entrepreneurship is one of the most effective and sustainable ways to contribute to economic, social and technical development. Munokolive gives young people a chance to build a better life by living from their passion and their talent.',
		'L’état d’esprit Munokolive' => 'The Munokolive mindset',
		'Mentions légales' => 'Legal notice',
		'Menu mobile' => 'Mobile menu',
		'Menu principal' => 'Main menu',
		'Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.' => 'Thank you! Your message has been sent. We will reply soon.',
		'Message' => 'Message',
		'Message WhatsApp pré-rempli' => 'Pre-filled WhatsApp message',
		'Mot du président' => 'Word from the president',
		'Munokolive Food' => 'Munokolive Food',
		'Munokolive Media' => 'Munokolive Media',
		'Munokolive Music' => 'Munokolive Music',
		'Munokolive est une plateforme internationale qui détecte, rassemble et accompagne les personnes talentueuses et les entreprises sur le chemin du progrès.' => 'Munokolive is an international platform that detects, brings together and supports talented people and companies on the path to progress.',
		'Munokolive — Bandeau d’accueil' => 'Munokolive — Home banner',
		'Munokolive — Chiffres clés' => 'Munokolive — Key figures',
		'Munokolive — Coordonnées' => 'Munokolive — Contact details',
		'Munokolive — Images du site' => 'Munokolive — Site images',
		'Munokolive — Mot du président' => 'Munokolive — Word from the president',
		'Munokolive — Réseaux sociaux' => 'Munokolive — Social networks',
		'Munokolive, plateforme internationale du talent gospel : Music, Media, Food. Découvrez notre vision, nos actions et rejoignez-nous.' => 'Munokolive, an international gospel talent platform: Music, Media, Food. Discover our vision, our actions and join us.',
		'Munokolive, plateforme internationale qui détecte, rassemble et accompagne les talents et les entreprises.' => 'Munokolive, an international platform that detects, brings together and supports talents and companies.',
		'Music · Media · Food' => 'Music · Media · Food',
		'Newsletter' => 'Newsletter',
		'Nom' => 'Name',
		'Nom complet' => 'Full name',
		'Nos pôles' => 'Our pillars',
		'Nos services' => 'Our services',
		'Nos valeurs' => 'Our values',
		'Notre ambition n’est pas de faire du bruit. C’est de laisser une trace : des jeunes qui vivent de leur passion, des familles qui vivent dignement, une plateforme qui grandit avec les générations.' => 'Our ambition is not to make noise. It is to leave a mark: young people living from their passion, families living with dignity, a platform that grows with generations.',
		'Notre philosophie' => 'Our philosophy',
		'Notre principe' => 'Our principle',
		'Notre vision' => 'Our vision',
		'Nous contacter' => 'Contact us',
		'Nous respectons votre vie privée. Désinscription à tout moment.' => 'We respect your privacy. Unsubscribe at any time.',
		'Nous trouver' => 'Find us',
		'OK' => 'OK',
		'Orange Munokolive' => 'Munokolive Orange',
		'Ouvrir le menu' => 'Open menu',
		'Pages légales' => 'Legal pages',
		'Partage' => 'Share',
		'Partager' => 'Share',
		'Partenariat' => 'Partnership',
		'Photo du président' => 'President photo',
		'Photo, vidéo, communication et création de contenus pour donner de la visibilité aux talents, aux projets et aux entreprises.' => 'Photo, video, communication and content creation to give visibility to talents, projects and companies.',
		'Pied de page — newsletter' => 'Footer — newsletter',
		'Pied de page — pages légales' => 'Footer — legal pages',
		'Plateforme internationale du talent gospel' => 'International gospel talent platform',
		'Politique de confidentialité' => 'Privacy policy',
		'Poursuivez la lecture' => 'Keep reading',
		'Président fondateur de Munokolive' => 'Founding president of Munokolive',
		'Publier' => 'Publish',
		'Pôles' => 'Pillars',
		'Pôles d’activité' => 'Activity pillars',
		'Questions fréquentes' => 'Frequently asked questions',
		'Qui sommes-nous' => 'Who we are',
		'Recevez nos actualités et notre message d’encouragement.' => 'Receive our news and our message of encouragement.',
		'Recherche' => 'Search',
		'Rechercher sur le site' => 'Search the site',
		'Rechercher…' => 'Search…',
		'Rejoignez la famille Munokolive et transformez votre talent en avenir.' => 'Join the Munokolive family and turn your talent into a future.',
		'Rejoindre' => 'Join',
		'Rejoindre Munokolive' => 'Join Munokolive',
		'Retour à l’accueil' => 'Back to home',
		'Retour en haut' => 'Back to top',
		'Revenez bientôt : de nouveaux articles arrivent.' => 'Come back soon: new articles are on the way.',
		'Rouge Munokolive' => 'Munokolive Red',
		'Saveurs & partage' => 'Flavours & sharing',
		'Savoir-faire et excellence' => 'Know-how and excellence',
		'Sous-titre' => 'Subtitle',
		'Suivez Munokolive' => 'Follow Munokolive',
		'Suivez Munokolive partout' => 'Follow Munokolive everywhere',
		'Suivez-nous' => 'Follow us',
		'Suivre' => 'Follow',
		'Sujet' => 'Subject',
		'Sur-titre' => 'Overline',
		'Texte de la barre du haut' => 'Top bar text',
		'Texte du bouton d’en-tête' => 'Header button text',
		'TikTok' => 'TikTok',
		'Titre (ligne 1)' => 'Title (line 1)',
		'Titre (ligne 2, dorée)' => 'Title (line 2, gold)',
		'Tous droits réservés' => 'All rights reserved',
		'Tous les articles' => 'All articles',
		'Tout' => 'All',
		'Trois pôles, une même famille' => 'Three pillars, one family',
		'Téléphone' => 'Phone',
		'Téléphone / WhatsApp' => 'Phone / WhatsApp',
		'Une idée devenue une vision' => 'An idea that became a vision',
		'Une plateforme pour ceux qui osent.' => 'A platform for those who dare.',
		'Valeur' => 'Value',
		'Valeurs' => 'Values',
		'Valeurs fondatrices' => 'Founding values',
		'Version anglaise bientôt disponible' => 'English version available now',
		'Vidéos, coulisses, concerts et saveurs : rejoignez la famille sur vos plateformes préférées, et écrivez-nous directement sur WhatsApp.' => 'Videos, behind the scenes, concerts and flavours: join the family on your favourite platforms, and write to us directly on WhatsApp.',
		'Vision' => 'Vision',
		'Vision à long terme' => 'Long-term vision',
		'Vivez de votre passion.' => 'Live from your passion.',
		'Vivre de sa passion' => 'Living from your passion',
		'Voir la feuille de route' => 'See the roadmap',
		'Votre e-mail' => 'Your email',
		'Votre message' => 'Your message',
		'Vous avez une passion, une idée, une entreprise ? Ne la gardez pas pour vous.' => 'Do you have a passion, an idea, a business? Do not keep it to yourself.',
		'WhatsApp' => 'WhatsApp',
		'YouTube' => 'YouTube',
		'pôles, une même famille' => 'pillars, one family',
		'« Ce que tu fais avec passion, fais-le avec excellence. »' => '“Whatever you do with passion, do it with excellence.”',
		'À lire aussi' => 'Also read',
		'À un moment de la vie, nous nous sommes retrouvés dans la même situation que beaucoup d’entre vous : la tête pleine d’idées, sans savoir comment les concrétiser pour les rendre accessibles à tous.' => 'At one point in life, we found ourselves in the same situation as many of you: head full of ideas, without knowing how to make them real and accessible to all.',
		'Écrire au président' => 'Write to the president',
		'Écrire sur WhatsApp' => 'Write on WhatsApp',
		'Écrire à Munokolive sur WhatsApp' => 'Write to Munokolive on WhatsApp',
		'Égalité' => 'Equality',
		'Éthique' => 'Ethics',
		'Éthique des affaires' => 'Business ethics',
		'Publier une annonce' => 'Post an ad',
		'Titre de l’annonce' => 'Ad title',
		'Description' => 'Description',
		'Photo de l’annonce (obligatoire)' => 'Ad photo (required)',
		'Votre photo (facultatif)' => 'Your photo (optional)',
		'Envoyer l’annonce' => 'Send the ad',
		'Votre nom' => 'Your name',
		'Votre réponse' => 'Your reply',
		'Envoyer la réponse' => 'Send the reply',
		'Répondre à cette question' => 'Reply to this question',
		'Réponses des membres' => 'Members’ replies',
		'Votre question ou suggestion' => 'Your question or suggestion',
		'Envoyer la question' => 'Send the question',
		'Poser une question ou faire une suggestion' => 'Ask a question or make a suggestion',
		'Précédents' => 'Previous',
		'Suivants' => 'Next',
		'Précédentes' => 'Previous',
		'Suivantes' => 'Next',
		'Aucune annonce publiée pour le moment. Soyez le premier à publier la vôtre.' => 'No ad published yet. Be the first to post yours.',
		'Aucune question publiée pour le moment. Posez la première.' => 'No question published yet. Ask the first one.',
		'Merci ! Votre annonce a bien été envoyée. Elle sera publiée après validation par un administrateur.' => 'Thank you! Your ad has been sent. It will be published after an administrator approves it.',
		'Merci ! Votre question a bien été envoyée. Elle sera publiée après validation par un administrateur.' => 'Thank you! Your question has been sent. It will be published after an administrator approves it.',
		'Merci ! Votre réponse a bien été envoyée. Elle sera publiée après validation par un administrateur.' => 'Thank you! Your reply has been sent. It will be published after an administrator approves it.',
		'L’envoi n’a pas abouti. Vérifiez les champs obligatoires et réessayez.' => 'The message was not sent. Check the required fields and try again.',
		'Chaque annonce affiche la photo de l’annonce, la photo et le nom de son auteur, le jour, la date et l’heure de publication. Les annonces sont validées par un administrateur avant publication et classées de la plus récente à la plus ancienne.' => 'Each ad shows the ad photo, the name and photo of its author, and the day, date and time of publication. Ads are approved by an administrator before publication and sorted from newest to oldest.',
		'Votre message est vu par les administrateurs du site, qui le confirment avant publication dans le tableau. Les autres membres peuvent ensuite répondre et donner leur point de vue.' => 'Your message is reviewed by the site administrators, who approve it before publication in the board. Other members can then reply and share their point of view.',		'Tous les espaces' => 'All spaces',
		'Espaces par instrument' => 'Spaces by instrument',
		'Votre espace (instrument)' => 'Your space (instrument)',
		'Votre question ou votre commentaire' => 'Your question or comment',
		'Une image pour appuyer votre message (facultatif)' => 'One image to support your message (optional)',
		'Envoyer le message' => 'Send the message',
		'Commentaires des membres' => 'Members’ comments',
		'Répondre à ce message' => 'Reply to this message',
		'Votre commentaire' => 'Your comment',
		'Envoyer le commentaire' => 'Send the comment',
		'Aucun message dans cet espace pour le moment. Posez la première question.' => 'No message in this space yet. Ask the first question.',
		'Poser une question ou poster un commentaire' => 'Ask a question or post a comment',
		'Chaque espace est réservé aux musiciens instrumentistes. Une seule image au choix peut accompagner votre message. Les messages et les commentaires sont validés par un administrateur avant publication.' => 'Each space is for instrumental musicians. One image of your choice can accompany your message. Messages and comments are approved by an administrator before publication.',
		'Merci ! Votre message a bien été envoyé. Il sera publié après validation par un administrateur.' => 'Thank you! Your message has been sent. It will be published after an administrator approves it.',
		'Merci ! Votre commentaire a bien été envoyé. Il sera publié après validation par un administrateur.' => 'Thank you! Your comment has been sent. It will be published after an administrator approves it.',
		/* Tchat */
		'Chargement du tchat…' => 'Loading chat…',
		'Connexion' => 'Sign in',
		'Inscription' => 'Sign up',
		'Déconnexion' => 'Sign out',
		'Envoyer' => 'Send',
		'est en train d’écrire…' => 'is typing…',
		'en ligne' => 'online',
		'Membres' => 'Members',
		'Rechercher un membre, un métier, une ville…' => 'Search for a member, a job, a city…',
		'Mon profil' => 'My profile',
		'Enregistrer' => 'Save',
		'Connexion en cours…' => 'Connecting…',
		'Hermes IA n’est pas disponible pour le moment.' => 'Hermes AI is not available right now.',
		'Session requise pour utiliser Hermes IA.' => 'Sign in to use Hermes AI.',
		'Session expirée. Reconnectez-vous.' => 'Session expired. Sign in again.',
		'Session invalide.' => 'Invalid session.',
		'Requête invalide.' => 'Invalid request.',
		'Merci de poser une question un peu plus précise.' => 'Please ask a more specific question.',
		'Hermes IA n’a pas renvoyé de réponse valide.' => 'Hermes AI returned no valid answer.',
	);
	return $dict;
}

/* Traduit un texte du thème (dictionnaire local) */
function mk_t( $text ) {
	if ( ! mk_is_en() || ! is_string( $text ) || '' === trim( $text ) ) {
		return $text;
	}
	$dict = mk_i18n_dictionary();
	return isset( $dict[ $text ] ) ? $dict[ $text ] : $text;
}

function mk_filter_gettext( $translation, $text, $domain ) {
	if ( 'munokolive' !== $domain || ! mk_is_en() ) {
		return $translation;
	}
	$dict = mk_i18n_dictionary();
	return isset( $dict[ $text ] ) ? $dict[ $text ] : $translation;
}
add_filter( 'gettext', 'mk_filter_gettext', 10, 3 );

/* -------------------------------------------------------------------------
 * Traduction automatique des contenus (pages, articles, menus)
 * Résultat mis en cache 30 jours pour rester rapide.
 * ---------------------------------------------------------------------- */
function mk_split_translate_chunks( $text, $max = 4000 ) {
	if ( strlen( $text ) <= $max ) {
		return array( $text );
	}
	$tokens = preg_split( '/(<[^>]+>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$parts  = array();
	$cur    = '';
	foreach ( (array) $tokens as $token ) {
		if ( strlen( $token ) > $max && '<' !== substr( $token, 0, 1 ) ) {
			$words = preg_split( '/(\s+)/u', $token, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
			foreach ( (array) $words as $word ) {
				if ( '' !== $cur && strlen( $cur . $word ) > $max ) {
					$parts[] = $cur;
					$cur     = '';
				}
				$cur .= $word;
			}
			continue;
		}
		if ( '' !== $cur && strlen( $cur . $token ) > $max ) {
			$parts[] = $cur;
			$cur     = '';
		}
		$cur .= $token;
	}
	if ( '' !== $cur ) {
		$parts[] = $cur;
	}
	return $parts;
}

function mk_translate_fix_text( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	return strtr(
		$text,
		array(
			'Tchat en ligne avec la communauté' => 'Online chat with the community',
			'Tchat en ligne'                    => 'Online chat',
		)
	);
}

function mk_translate_text( $text ) {
	if ( ! mk_is_en() || ! is_string( $text ) || '' === trim( $text ) ) {
		return $text;
	}
	$key    = 'mk_tr_' . md5( $text );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return mk_translate_fix_text( $cached );
	}
	$result = $text;
	$parts = mk_split_translate_chunks( $text, 4000 );
	$out = '';
	foreach ( $parts as $part ) {
		if ( '' === trim( $part ) ) {
			continue;
		}
		$translated_part = mk_translate_chunk( $part );
		$out            .= $translated_part;
	}
	if ( '' !== $out ) {
		$result = $out;
	}
	$result = mk_translate_fix_text( $result );
	set_transient( $key, $result, 30 * DAY_IN_SECONDS );
	return $result;
}

function mk_translate_chunk( $text ) {
	$url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=fr&tl=en&dt=t&q=' . rawurlencode( $text );
	$res = wp_remote_get( $url, array( 'timeout' => 12, 'user-agent' => 'Mozilla/5.0' ) );
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return $text;
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! isset( $data[0] ) || ! is_array( $data[0] ) ) {
		return $text;
	}
	$out = '';
	foreach ( $data[0] as $row ) {
		if ( isset( $row[0] ) ) {
			$out .= $row[0];
		}
	}
	return '' !== $out ? $out : $text;
}

function mk_filter_content( $content ) {
	if ( ! mk_is_en() || is_admin() || is_feed() ) {
		return $content;
	}
	if ( '' === trim( $content ) || false !== strpos( $content, '[mk_' ) ) {
		return $content;
	}
	return mk_translate_text( $content );
}
add_filter( 'the_content', 'mk_filter_content', 20 );

function mk_filter_title( $title ) {
	if ( ! mk_is_en() || is_admin() ) {
		return $title;
	}
	return mk_translate_text( $title );
}
add_filter( 'the_title', 'mk_filter_title', 20 );
add_filter( 'nav_menu_item_title', 'mk_filter_title', 20 );

function mk_filter_excerpt( $excerpt ) {
	if ( ! mk_is_en() || is_admin() ) {
		return $excerpt;
	}
	return mk_translate_text( $excerpt );
}
add_filter( 'get_the_excerpt', 'mk_filter_excerpt', 20 );

function mk_filter_document_title( $parts ) {
	if ( mk_is_en() && isset( $parts['title'] ) ) {
		$parts['title'] = mk_translate_text( $parts['title'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'mk_filter_document_title', 20 );

function mk_filter_yoast_title( $title ) {
	return mk_is_en() ? mk_translate_text( $title ) : $title;
}
add_filter( 'wpseo_title', 'mk_filter_yoast_title', 20 );

function mk_filter_yoast_metadesc( $desc ) {
	if ( ! $desc ) {
		$desc = mk_default_description();
	}
	return mk_is_en() ? mk_translate_text( $desc ) : $desc;
}
add_filter( 'wpseo_metadesc', 'mk_filter_yoast_metadesc', 20 );

/* Langue de la page pour les navigateurs et les moteurs de recherche */
function mk_language_attributes( $output ) {
	if ( mk_is_en() ) {
		return 'lang="en"';
	}
	return $output;
}
add_filter( 'language_attributes', 'mk_language_attributes' );

/* Liens hreflang : dit à Google qu'il existe une version anglaise */
function mk_hreflang_links() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : '/';
	$base = home_url( $path );
	echo '<link rel="alternate" hreflang="fr" href="' . esc_url( $base ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( add_query_arg( 'lang', 'en', $base ) ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $base ) . '">' . "\n";
}
add_action( 'wp_head', 'mk_hreflang_links', 3 );

/* La version anglaise doit s'auto-canonicaliser pour être indexable. */
function mk_filter_yoast_canonical_en( $canonical ) {
	if ( mk_is_en() && is_string( $canonical ) && '' !== $canonical ) {
		return add_query_arg( 'lang', 'en', remove_query_arg( 'lang', $canonical ) );
	}
	return $canonical;
}
add_filter( 'wpseo_canonical', 'mk_filter_yoast_canonical_en', 20 );

function mk_filter_yoast_opengraph_url_en( $url ) {
	if ( mk_is_en() && is_string( $url ) && '' !== $url ) {
		return add_query_arg( 'lang', 'en', remove_query_arg( 'lang', $url ) );
	}
	return $url;
}
add_filter( 'wpseo_opengraph_url', 'mk_filter_yoast_opengraph_url_en', 20 );

/* Sélecteur de langue (en-tête) */
function mk_lang_switcher() {
	$current = mk_lang();
	$fr_url  = add_query_arg( 'lang', 'fr' );
	$en_url  = add_query_arg( 'lang', 'en' );
	?>
	<div class="lang-switch" aria-label="<?php esc_attr_e( 'Langue', 'munokolive' ); ?>">
		<a href="<?php echo esc_url( $fr_url ); ?>" class="<?php echo 'fr' === $current ? 'active' : ''; ?>" hreflang="fr" lang="fr">FR</a>
		<span>/</span>
		<a href="<?php echo esc_url( $en_url ); ?>" class="<?php echo 'en' === $current ? 'active' : ''; ?>" hreflang="en" lang="en">EN</a>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Bandeau cookies WPConsent : passe en anglais quand la page est en anglais.
 * ---------------------------------------------------------------------- */
/* 1. Textes internes du plugin (boutons, panneau de préférences, etc.) */
function mk_wpconsent_locale( $locale ) {
	if ( ! is_admin() && mk_is_en() ) {
		return 'en_US';
	}
	return $locale;
}
add_filter( 'determine_locale', 'mk_wpconsent_locale', 20 );

/* 2. Textes enregistrés dans les réglages du plugin (souvent saisis en français) */
function mk_wpconsent_en_option( $value, $option_name, $options ) {
	if ( ! mk_is_en() || ! is_string( $value ) || '' === $value ) {
		return $value;
	}
	$map = array(
		'Nous utilisons des cookies pour faire fonctionner le site, mesurer son audience et, avec votre accord, personnaliser les contenus. Vous pouvez accepter, refuser ou choisir vos préférences.' => 'We use cookies to operate the site, measure its audience and, with your consent, personalise content. You can accept, reject or choose your preferences.',
		'Tout accepter' => 'Accept all',
		'Tout refuser' => 'Reject all',
		'Préférences' => 'Preferences',
		'Préférences des cookies' => 'Cookie preferences',
		'Choisissez les catégories de cookies que vous acceptez.' => 'Choose the cookie categories you accept.',
		'Politique de confidentialité' => 'Privacy policy',
		'Pour plus d’informations, consultez notre {cookie_policy} et notre {privacy_policy}.' => 'For more information, read our {cookie_policy} and our {privacy_policy}.',
		'Enregistrer mes choix' => 'Save my choices',
		'Fermer' => 'Close',
		'Essentiels' => 'Essential',
		'Statistiques' => 'Statistics',
		'Nécessaires' => 'Necessary',
	);
	if ( isset( $map[ $value ] ) ) {
		return $map[ $value ];
	}
	return $value;
}
add_filter( 'wpconsent_get_option', 'mk_wpconsent_en_option', 20, 3 );

/* 3. Catégories de cookies (taxonomie WPConsent) */
function mk_wpconsent_en_category( $data, $term_id ) {
	if ( ! mk_is_en() || ! is_array( $data ) ) {
		return $data;
	}
	$names = array(
		'Essentiels' => 'Essential',
		'Statistiques' => 'Statistics',
		'Nécessaires' => 'Necessary',
		'Marketing' => 'Marketing',
	);
	$descs = array(
		'Ces cookies sont nécessaires au fonctionnement du site et ne peuvent pas être désactivés.' => 'These cookies are necessary for the site to work and cannot be disabled.',
		'Ces cookies mesurent l’audience et nous aident à améliorer l’expérience du site.' => 'These cookies measure audience and help us improve the site experience.',
		'Ces cookies permettent de mesurer et personnaliser les contenus et publicités.' => 'These cookies help measure and personalise content and ads.',
	);
	if ( isset( $data['name'] ) && isset( $names[ $data['name'] ] ) ) {
		$data['name'] = $names[ $data['name'] ];
	}
	if ( isset( $data['description'] ) && isset( $descs[ $data['description'] ] ) ) {
		$data['description'] = $descs[ $data['description'] ];
	}
	return $data;
}
add_filter( 'wpconsent_category_data', 'mk_wpconsent_en_category', 20, 2 );
