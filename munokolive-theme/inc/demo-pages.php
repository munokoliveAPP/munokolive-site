<?php
/**
 * Contenu des pages de démonstration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mk_demo_page_list() {
	$pages = array();

	$pages[] = array(
		'slug'  => 'accueil',
		'title' => 'Accueil',
		'front' => true,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'qui-sommes-nous',
		'title'   => 'Qui sommes-nous',
		'excerpt' => 'Une plateforme internationale née d’un constat simple : un talent seul s’épuise, mais un talent entouré grandit.',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive est une plateforme internationale et une société coopérative. Nous détectons, rassemblons et accompagnons les personnes talentueuses et les entreprises.</p>
<p>Derrière Munokolive, il y a des hommes et des femmes engagés pour la même cause : permettre à chacun de vivre de sa passion, dans la dignité. Découvrez notre histoire, notre philosophie, notre mission, nos valeurs et notre équipe.</p>
<h2>Notre parcours</h2>
<div class="grid grid-2" style="margin:2rem 0">
  <a class="card" href="/notre-histoire/"><span class="kicker-cap">Notre histoire</span><h3>Une idée devenue une vision</h3><p>Des idées plein la tête, puis une plateforme concrète.</p></a>
  <a class="card" href="/notre-philosophie/"><span class="kicker-cap">Notre philosophie</span><h3>Lutter contre la pauvreté et la paresse</h3><p>L’entrepreneuriat comme chemin de dignité.</p></a>
  <a class="card" href="/mission-objectifs/"><span class="kicker-cap">Notre mission</span><h3>Une justice globale</h3><p>Cinq objectifs clairs au service des talents.</p></a>
  <a class="card" href="/nos-valeurs/"><span class="kicker-cap">Nos valeurs</span><h3>Sept valeurs fondatrices</h3><p>Égalité, éthique, diversité, partage.</p></a>
  <a class="card" href="/notre-equipe/"><span class="kicker-cap">Notre équipe</span><h3>Une famille fidèle</h3><p>Des visages dévoués à la cause.</p></a>
</div>
<blockquote><p>Un talent seul s’épuise, mais un talent entouré grandit.</p></blockquote>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'notre-histoire',
		'parent'  => 'qui-sommes-nous',
		'title'   => 'Notre histoire',
		'excerpt' => 'Tout est parti d’un constat simple : des idées plein la tête, sans savoir comment les rendre accessibles à tous.',
		'content' => <<<'HTML'
<p class="entry-lead">Tout est parti d’un constat simple. À un certain moment de la vie, nous nous sommes retrouvés dans la même situation que beaucoup d’entre vous : des idées plein la tête, sans savoir comment les concrétiser ni comment les rendre accessibles à tous.</p>
<p>Cette expérience nous a appris une chose : un talent seul s’épuise, mais un talent entouré grandit. De ce constat est née Munokolive, une vision à long terme, désormais concrète.</p>
<h2>Une plateforme, plusieurs arts</h2>
<p>Munokolive est aujourd’hui une large plateforme internationale qui détecte et rassemble les personnes talentueuses et les entreprises, les accompagne dans l’élan du progrès (social, technique, scientifique, moral…) et valorise leur savoir-faire et leur art : architecture, arts visuels, littérature, arts de la scène, cinéma, musique, sculpture.</p>
<p>C’est aussi une plateforme de visionnaires et d’entrepreneurs qui créent entre eux des liens étroits, se rapprochent et partagent leurs expériences et leurs connaissances.</p>
<h2>Les grandes étapes</h2>
<ul>
  <li><strong>L’idée</strong> — un constat partagé par des amis entrepreneurs et artistes.</li>
  <li><strong>Les premiers projets</strong> — accompagnement de jeunes talents et premiers enregistrements gospel.</li>
  <li><strong>Munokolive Music</strong> — création du pôle musical et de la famille Gospel Family.</li>
  <li><strong>2026</strong> — lancement de la plateforme et mise en ligne du site.</li>
</ul>
<p><em>Complétez cette frise avec vos dates réelles : chaque étape raconte votre crédibilité.</em></p>
HTML,
	);

	$pages[] = array(
		'slug'    => 'notre-philosophie',
		'parent'  => 'qui-sommes-nous',
		'title'   => 'Notre philosophie',
		'excerpt' => 'Lutter contre la pauvreté et la paresse : l’entrepreneuriat comme moyen durable de développement.',
		'content' => <<<'HTML'
<p class="entry-lead">Le principe qui dirige toutes les actions de Munokolive est simple : lutter contre la pauvreté et la paresse.</p>
<p>Pour y parvenir, Munokolive a constaté que l’entrepreneuriat est l’un des moyens les plus efficaces et les plus durables de contribuer au développement économique, social et technique. Il donne à des jeunes la chance de se construire une vie meilleure en vivant de leur passion et de leur talent.</p>
<h2>Nous croyons que</h2>
<ul>
  <li>chaque personne porte en elle un talent qui mérite d’être découvert ;</li>
  <li>la pauvreté n’est pas une fatalité quand on dispose d’un accompagnement, d’un réseau et d’un plan ;</li>
  <li>le travail, la discipline et l’audace transforment une passion en métier ;</li>
  <li>la réussite est plus belle quand elle est partagée.</li>
</ul>
<blockquote><p>Ce que tu fais avec passion, fais-le avec excellence.</p></blockquote>
HTML,
	);

	$pages[] = array(
		'slug'    => 'mission-objectifs',
		'parent'  => 'qui-sommes-nous',
		'title'   => 'Notre mission et nos objectifs',
		'excerpt' => 'Promouvoir une justice globale et permettre à chacun d’entreprendre librement selon sa passion.',
		'content' => <<<'HTML'
<h2>Notre mission</h2>
<p>En tant que société coopérative active au niveau national et international, Munokolive œuvre pour la promotion d’une justice globale.</p>
<p><strong>Enjeu social :</strong> permettre à chaque personne d’entreprendre librement selon sa passion et de réaliser ses projets.</p>
<h2>Nos objectifs</h2>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="icon-box"><span class="num">01</span><h3>Faciliter les échanges</h3><p>Créer des relations d’échange dans tous les domaines d’activité productive.</p></div>
  <div class="icon-box"><span class="num">02</span><h3>Multiplier les secteurs</h3><p>Vous permettre d’entreprendre dans plusieurs secteurs d’activité.</p></div>
  <div class="icon-box"><span class="num">03</span><h3>Rester motivé</h3><p>Vous aider à travailler ensemble, d’un commun accord.</p></div>
  <div class="icon-box"><span class="num">04</span><h3>Ouvrir au monde</h3><p>Apporter des idées pour la progression de vos projets.</p></div>
  <div class="icon-box"><span class="num">05</span><h3>Voir loin</h3><p>Vous projeter dans la vision du futur à long terme, vers l’horizon.</p></div>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'nos-valeurs',
		'parent'  => 'qui-sommes-nous',
		'title'   => 'Nos valeurs',
		'excerpt' => 'Sept valeurs guident chacun de nos pas, du recrutement aux partenariats.',
		'content' => <<<'HTML'
<p class="entry-lead">Notre modèle d’entreprise repose sur une vision de l’entrepreneuriat et du leadership durables sur le long terme. Il est bâti sur sept valeurs.</p>
<table>
  <thead><tr><th>Valeur</th><th>Ce que cela signifie pour nous</th></tr></thead>
  <tbody>
    <tr><td><strong>Égalité</strong></td><td>Chaque personne a la même dignité et les mêmes chances d’être accompagnée, quels que soient son origine, son sexe ou son milieu.</td></tr>
    <tr><td><strong>Éthique des affaires</strong></td><td>Nous agissons avec honnêteté, transparence et responsabilité dans toutes nos relations professionnelles.</td></tr>
    <tr><td><strong>Lutte contre la corruption</strong></td><td>Nous refusons toute forme de pratique malhonnête. Les décisions se prennent au mérite et dans la clarté.</td></tr>
    <tr><td><strong>Diversité</strong></td><td>Les cultures, les talents et les parcours différents sont une richesse qui nourrit la plateforme.</td></tr>
    <tr><td><strong>Droits de l’homme</strong></td><td>Nous respectons et défendons la dignité, la liberté et les droits fondamentaux de chacun.</td></tr>
    <tr><td><strong>Conditions de travail</strong></td><td>Nous veillons à un cadre de travail juste, sûr et respectueux, avec une rémunération équitable.</td></tr>
    <tr><td><strong>Partage</strong></td><td>Nous partageons nos connaissances, nos expériences et nos réussites pour que tous progressent ensemble.</td></tr>
  </tbody>
</table>
HTML,
	);

	$pages[] = array(
		'slug'    => 'notre-equipe',
		'parent'  => 'qui-sommes-nous',
		'title'   => 'Notre équipe',
		'excerpt' => 'Une équipe dévouée, une famille fidèle.',
		'content' => <<<'HTML'
<p class="entry-lead">Derrière Munokolive, il y a des hommes et des femmes engagés pour la même cause. Nous formons une équipe dynamique, dévouée, où règnent un esprit de famille et la fidélité entre les membres.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="card"><span class="kicker-cap">Vision & Munokolive Music</span><h3>Christian Anisonok</h3><p>Responsable de la vision du futur à long terme et de Munokolive Music (Gospel Family).</p></div>
  <div class="card"><span class="kicker-cap">Munokolive Media</span><h3>À compléter</h3><p>Responsable du pôle image, vidéo et communication.</p></div>
  <div class="card"><span class="kicker-cap">Munokolive Food</span><h3>À compléter</h3><p>Responsable du pôle gastronomie et entrepreneuriat alimentaire.</p></div>
  <div class="card"><span class="kicker-cap">Administration</span><h3>À compléter</h3><p>Administration, partenariats et relations avec les membres.</p></div>
</div>
<p>Remplacez ces fiches par les noms, les photos et les messages personnels de votre équipe réelle.</p>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'notre-vision',
		'title'   => 'Notre vision',
		'excerpt' => 'Un regard fixé vers l’horizon : devenir une référence internationale de l’accompagnement des talents.',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive n’est pas un projet pour demain matin. C’est une construction pensée pour durer, génération après génération.</p>
<p>Notre vision est de devenir une référence internationale de l’accompagnement des talents et de l’entrepreneuriat durable, où chacun peut vivre de sa passion dans la dignité.</p>
<h2>Quatre images</h2>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="icon-box"><h3>Un réseau mondial</h3><p>Des talents, des artistes et des entrepreneurs qui s’entraident.</p></div>
  <div class="icon-box"><h3>Une économie solidaire</h3><p>La réussite d’un membre profite à toute la communauté.</p></div>
  <div class="icon-box"><h3>Une jeunesse debout</h3><p>Formée, confiante et capable de créer sa propre activité.</p></div>
  <div class="icon-box"><h3>Une institution durable</h3><p>Fondée sur l’éthique, la transparence et le partage.</p></div>
</div>
<div class="btn-row"><a class="btn btn--navy" href="/planning-vision/">Voir la feuille de route</a><a class="btn btn--outline" href="/etat-esprit-entrepreneurial/">L’état d’esprit</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'planning-vision',
		'parent'  => 'notre-vision',
		'title'   => 'Planning vision',
		'excerpt' => 'Cinq phases, de la fondation à l’héritage.',
		'content' => <<<'HTML'
<p class="entry-lead">Cette feuille de route présente les grandes étapes de la vision de Munokolive. Les périodes sont proposées à titre indicatif : adaptez-les à votre réalité.</p>
<div class="timeline">
  <div class="timeline-item"><span class="timeline-phase">Phase 1 · Année 1</span><h3>Fondations</h3><ul><li>Regrouper une équipe dévouée à la cause.</li><li>Définir clairement les rôles.</li><li>Créer le site web et les réseaux sociaux.</li><li>Lancer officiellement Music, Media et Food.</li><li>Poser le cadre juridique de la coopérative.</li></ul></div>
  <div class="timeline-item"><span class="timeline-phase">Phase 2 · Années 2–3</span><h3>Structuration</h3><ul><li>Départager les tâches par chaîne d’activité.</li><li>Instaurer une ambiance familiale et fidèle.</li><li>Mettre en place les premiers programmes d’accompagnement.</li><li>Organiser les premiers événements publics.</li></ul></div>
  <div class="timeline-item"><span class="timeline-phase">Phase 3 · Années 3–5</span><h3>Rayonnement</h3><ul><li>Solidifier les relations avec les partenaires.</li><li>Ouvrir l’espace membres en ligne.</li><li>Développer des activités à but lucratif.</li><li>Ouvrir les premières antennes.</li></ul></div>
  <div class="timeline-item"><span class="timeline-phase">Phase 4 · Années 5–10</span><h3>Expansion internationale</h3><ul><li>Étendre la plateforme à l’international.</li><li>Créer des fonds de soutien aux jeunes entrepreneurs.</li><li>Organiser un festival annuel Munokolive.</li><li>Lancer une académie de formation.</li></ul></div>
  <div class="timeline-item"><span class="timeline-phase">Phase 5 · 10 ans et au-delà</span><h3>Héritage</h3><ul><li>Consolider une institution durable.</li><li>Former la génération suivante de leaders.</li><li>Mesurer et publier l’impact social.</li></ul></div>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'etat-esprit-entrepreneurial',
		'parent'  => 'notre-vision',
		'title'   => 'État d’esprit entrepreneurial',
		'excerpt' => 'Cinq qualités forment l’état d’esprit Munokolive.',
		'content' => <<<'HTML'
<p class="entry-lead">Entreprendre, c’est d’abord une façon de penser. Cinq qualités forment notre état d’esprit.</p>
<table>
  <thead><tr><th>Qualité</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td><strong>La vision</strong></td><td>Voir plus loin que le présent, savoir où l’on va et pourquoi. Sans vision, l’énergie se disperse.</td></tr>
    <tr><td><strong>La direction</strong></td><td>Transformer la vision en plan clair, avec des objectifs, des étapes et des responsables.</td></tr>
    <tr><td><strong>L’audace</strong></td><td>Oser commencer, oser demander, oser échouer et recommencer. Le courage précède la réussite.</td></tr>
    <tr><td><strong>Créer de l’énergie</strong></td><td>Motiver les autres, entretenir l’enthousiasme, transformer les difficultés en moteur.</td></tr>
    <tr><td><strong>Développer la maîtrise</strong></td><td>Se former sans cesse, perfectionner son savoir-faire et viser l’excellence.</td></tr>
  </tbody>
</table>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'nos-services',
		'title'   => 'Nos services',
		'excerpt' => 'Trois pôles complémentaires : la musique, les médias et la gastronomie.',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive réunit trois grands pôles complémentaires qui permettent à chacun de vivre de sa passion : la musique, les médias et la gastronomie. Ensemble, ils forment un écosystème où les talents se rencontrent, collaborent et prospèrent.</p>
<div class="grid grid-3" style="margin:2rem 0">
  <a class="card" href="/munokolive-music/"><span class="kicker-cap">Music</span><h3>Gospel Family</h3><p>Artistes, chorales, productions et concerts gospel.</p></a>
  <a class="card" href="/munokolive-media/"><span class="kicker-cap">Media</span><h3>Image & communication</h3><p>Photo, vidéo, design et contenus.</p></a>
  <a class="card" href="/munokolive-food/"><span class="kicker-cap">Food</span><h3>Saveurs & partage</h3><p>Restauration, traiteur et produits locaux.</p></a>
</div>
HTML,
	);

	$pages[] = array(
		'slug'      => 'munokolive-music',
		'title'     => 'Munokolive Music',
		'excerpt'   => 'Le gospel, une famille qui chante.',
		'image'     => 'music.webp',
		'content'   => <<<'HTML'
<p class="entry-lead">Munokolive Music est le pôle musical de la plateforme, dédié à la musique gospel. Plus qu’un label, c’est une famille : les artistes, les chorales, les musiciens, les ingénieurs du son et les passionnés s’y retrouvent pour louer, créer et partager.</p>
<p>Notre mission musicale : détecter les voix et les talents, les accompagner dans leur développement artistique et professionnel, produire leurs œuvres et les faire connaître au plus grand nombre.</p>
<h2>Ce que propose Munokolive Music</h2>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="icon-box"><h3>Détection de talents</h3><p>Auditions, appels à candidature et scènes ouvertes.</p></div>
  <div class="icon-box"><h3>Accompagnement artistique</h3><p>Coaching vocal, direction musicale, écriture, composition.</p></div>
  <div class="icon-box"><h3>Production</h3><p>Enregistrement, mixage, mastering et création de clips.</p></div>
  <div class="icon-box"><h3>Diffusion</h3><p>Streaming, radio, télévision et réseaux sociaux.</p></div>
  <div class="icon-box"><h3>Événements</h3><p>Concerts, soirées de louange, festivals et tournées.</p></div>
  <div class="icon-box"><h3>Formation</h3><p>Ateliers de chant, de musique et de gestion de carrière.</p></div>
</div>
<blockquote><p>Vous chantez, vous jouez, vous dirigez une chorale ? Rejoignez la Gospel Family.</p></blockquote>
<div class="btn-row"><a class="btn btn--gold" href="/talents-artistes/">Je postule</a><a class="btn btn--outline" href="/evenements/">Voir les concerts</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'munokolive-media',
		'title'   => 'Munokolive Media',
		'excerpt' => 'Donner de la visibilité aux talents par l’image, la vidéo et le numérique.',
		'image'   => 'media.webp',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive Media est le pôle de la création et de la communication. Il valorise l’art et le savoir-faire des talents et des entreprises à travers l’image, la vidéo, l’écriture et le numérique.</p>
<p>Un bon talent mal présenté reste invisible. Notre rôle est de le faire briller et de lui donner une voix à la hauteur de sa qualité.</p>
<h2>Nos domaines</h2>
<ul>
  <li><strong>Photographie et vidéographie</strong> — reportages, clips, films de présentation, couverture d’événements.</li>
  <li><strong>Cinéma et production audiovisuelle</strong> — courts métrages, documentaires, témoignages.</li>
  <li><strong>Arts visuels et design</strong> — identité visuelle, logos, affiches, supports de communication.</li>
  <li><strong>Rédaction et édition</strong> — articles, livres, scénarios, contenus pour sites et réseaux sociaux.</li>
  <li><strong>Communication digitale</strong> — réseaux sociaux, sites web, publicité en ligne.</li>
  <li><strong>Diffusion</strong> — web-radio, chaîne vidéo Munokolive, newsletter.</li>
</ul>
<blockquote><p>Vous avez un projet à faire connaître ? Parlons-en.</p></blockquote>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Demander un devis</a><a class="btn btn--outline" href="/talents-artistes/">Rejoindre Media</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'munokolive-food',
		'title'   => 'Munokolive Food',
		'excerpt' => 'Des saveurs qui rassemblent.',
		'image'   => 'food.webp',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive Food est le pôle de la gastronomie et de l’entrepreneuriat alimentaire. Il soutient celles et ceux qui vivent de leur passion pour la cuisine, la transformation et la vente de produits alimentaires.</p>
<p>La table est un lieu de partage et de rencontre. Nous croyons que bien manger, bien cuisiner et bien vendre peuvent changer la vie d’une famille et dynamiser toute une communauté.</p>
<h2>Nos domaines</h2>
<ul>
  <li><strong>Restauration et traiteur</strong> — repas pour événements, mariages, rencontres d’entreprise.</li>
  <li><strong>Produits locaux et transformés</strong> — jus, épices, produits du terroir, pâtisserie.</li>
  <li><strong>Accompagnement des entrepreneurs</strong> — hygiène, gestion, conditionnement et vente.</li>
  <li><strong>Événements culinaires</strong> — ateliers de cuisine, dégustations, marchés.</li>
  <li><strong>Partenariats</strong> — producteurs, agriculteurs et commerçants.</li>
</ul>
<blockquote><p>Un événement à organiser ? Un produit à vendre ? Découvrez Munokolive Food.</p></blockquote>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Commander</a><a class="btn btn--outline" href="/contact/">Demander un devis</a></div>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'nos-actions',
		'title'   => 'Nos actions',
		'excerpt' => 'Agir pour changer des vies : actions sociales, projets et partenaires.',
		'content' => <<<'HTML'
<p class="entry-lead">Notre action sociale est au cœur de Munokolive. Nous ne nous contentons pas de parler : nous agissons concrètement pour donner une chance à ceux qui n’en ont pas encore eu.</p>
<div class="grid grid-3" style="margin:2rem 0">
  <a class="card" href="/actions-sociales/"><h3>Actions sociales</h3><p>Accompagnement, formation et solidarité.</p></a>
  <a class="card" href="/projets-realisations/"><h3>Projets et réalisations</h3><p>Ce que nous avons construit ensemble.</p></a>
  <a class="card" href="/partenaires-reseaux/"><h3>Partenaires et réseaux</h3><p>Ensemble, nous allons plus loin.</p></a>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'actions-sociales',
		'parent'  => 'nos-actions',
		'title'   => 'Actions sociales',
		'excerpt' => 'Agir pour changer des vies.',
		'content' => <<<'HTML'
<p class="entry-lead">Notre action sociale est au cœur de Munokolive. Nous nous engageons concrètement pour donner une chance à ceux qui n’en ont pas encore eu.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="icon-box"><h3>Accompagnement des jeunes talents</h3><p>Détection, orientation, mentorat et mise en relation.</p></div>
  <div class="icon-box"><h3>Formation à l’entrepreneuriat</h3><p>Ateliers sur la gestion, la vente, la communication et le leadership.</p></div>
  <div class="icon-box"><h3>Soutien aux projets</h3><p>Aide à la structuration, aux partenaires et aux financements.</p></div>
  <div class="icon-box"><h3>Lutte contre l’oisiveté</h3><p>Occuper utilement les jeunes par l’apprentissage et la production.</p></div>
  <div class="icon-box"><h3>Solidarité</h3><p>Actions d’entraide envers les familles et les personnes en difficulté.</p></div>
  <div class="icon-box"><h3>Justice globale</h3><p>Égalité des chances et accès à l’entrepreneuriat pour tous.</p></div>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'projets-realisations',
		'parent'  => 'nos-actions',
		'title'   => 'Projets et réalisations',
		'excerpt' => 'Les projets menés et ceux qui arrivent.',
		'content' => <<<'HTML'
<p class="entry-lead">Chaque projet a un titre, une date, un lieu, des photos et des résultats. Voici nos réalisations et les projets en préparation.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="card"><span class="kicker-cap">Projet à venir</span><h3>Soirée Gospel Family</h3><p>Concert de louange et scène ouverte aux jeunes talents. Lieu et date à compléter.</p></div>
  <div class="card"><span class="kicker-cap">Projet à venir</span><h3>Atelier « Vivre de sa passion »</h3><p>Formation gratuite à l’entrepreneuriat pour 30 jeunes.</p></div>
  <div class="card"><span class="kicker-cap">Projet à venir</span><h3>Studio Munokolive Media</h3><p>Production de clips et de portraits d’artistes émergents.</p></div>
</div>
<p>Remplacez ces exemples par vos projets réels, avec des photos et des chiffres.</p>
HTML,
	);

	$pages[] = array(
		'slug'    => 'partenaires-reseaux',
		'parent'  => 'nos-actions',
		'title'   => 'Partenaires et réseaux',
		'excerpt' => 'Ensemble, nous allons plus loin.',
		'content' => <<<'HTML'
<p class="entry-lead">Munokolive croit à la force des alliances. Nous solidifions nos relations avec des partenaires, des institutions, des entreprises et d’autres réseaux qui partagent nos valeurs.</p>
<h2>Devenir partenaire</h2>
<p>En devenant partenaire, vous soutenez la jeunesse, bénéficiez de visibilité auprès de notre communauté et accédez à un réseau international d’entrepreneurs.</p>
<div class="btn-row"><a class="btn btn--gold" href="/entreprises-partenaires/">Devenir partenaire</a></div>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'rejoindre',
		'title'   => 'Rejoindre Munokolive',
		'excerpt' => 'Artiste, entrepreneur, créatif, entreprise : il y a une place pour vous.',
		'content' => <<<'HTML'
<p class="entry-lead">Que vous soyez artiste, entrepreneur, créatif, cuisinier, étudiant ou entreprise, il y a une place pour vous. Devenir membre, c’est entrer dans un réseau de personnes motivées qui s’entraident.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <a class="card" href="/devenir-membre/"><h3>Devenir membre</h3><p>Un profil, un réseau, un accompagnement.</p></a>
  <a class="card" href="/talents-artistes/"><h3>Talents et artistes</h3><p>Présentez votre don et votre portfolio.</p></a>
  <a class="card" href="/entreprises-partenaires/"><h3>Entreprises et partenaires</h3><p>Associons nos forces.</p></a>
  <a class="card" href="/faire-un-don/"><h3>Faire un don</h3><p>Aidez un jeune à lancer son projet.</p></a>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'devenir-membre',
		'parent'  => 'rejoindre',
		'title'   => 'Devenir membre',
		'excerpt' => 'Rejoignez la famille Munokolive.',
		'content' => <<<'HTML'
<p class="entry-lead">Devenir membre, c’est entrer dans un réseau de personnes motivées qui s’entraident et grandissent ensemble.</p>
<h2>Avantages des membres</h2>
<ul>
  <li>Un profil personnel visible sur la plateforme.</li>
  <li>Accès à l’espace membres, aux ressources et aux formations.</li>
  <li>Mise en relation avec d’autres talents, entrepreneurs et partenaires.</li>
  <li>Participation aux événements et aux projets collectifs.</li>
  <li>Accompagnement et conseils pour développer votre projet.</li>
</ul>
<h2>Comment ça marche</h2>
<div class="timeline">
  <div class="timeline-item"><span class="timeline-phase">Étape 1</span><h3>Remplir le formulaire</h3><p>Nom, pays, domaine d’activité et présentation de votre projet.</p></div>
  <div class="timeline-item"><span class="timeline-phase">Étape 2</span><h3>Étude du dossier</h3><p>Notre équipe vous répond sous quelques jours.</p></div>
  <div class="timeline-item"><span class="timeline-phase">Étape 3</span><h3>Entretien d’accueil</h3><p>Un échange pour comprendre vos besoins et vos objectifs.</p></div>
  <div class="timeline-item"><span class="timeline-phase">Étape 4</span><h3>Bienvenue !</h3><p>Accès à l’espace membres et début de l’accompagnement.</p></div>
</div>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Je veux devenir membre</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'talents-artistes',
		'parent'  => 'rejoindre',
		'title'   => 'Talents et artistes',
		'excerpt' => 'Vous avez un don ? Présentez-le à Munokolive.',
		'content' => <<<'HTML'
<p class="entry-lead">Vous avez un don dans l’architecture, les arts visuels, la littérature, les arts de la scène, le cinéma, la musique, la sculpture, la cuisine ou l’entrepreneuriat ? Présentez-vous à Munokolive.</p>
<p>Nous détectons les talents, les accompagnons et valorisons leur savoir-faire. Envoyez-nous votre parcours, vos réalisations et vos liens.</p>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Envoyer ma candidature</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'entreprises-partenaires',
		'parent'  => 'rejoindre',
		'title'   => 'Entreprises et partenaires',
		'excerpt' => 'Votre entreprise partage nos valeurs ? Associons-nous.',
		'content' => <<<'HTML'
<p class="entry-lead">Votre entreprise partage nos valeurs d’éthique, d’égalité et de partage ? Associons-nous.</p>
<p>En devenant partenaire, vous soutenez la jeunesse, bénéficiez de visibilité auprès de notre communauté et accédez à un réseau international d’entrepreneurs.</p>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Proposer un partenariat</a></div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'faire-un-don',
		'parent'  => 'rejoindre',
		'title'   => 'Faire un don ou soutenir',
		'excerpt' => 'Chaque contribution aide un jeune à lancer son projet.',
		'content' => <<<'HTML'
<p class="entry-lead">Chaque contribution aide un jeune à lancer son projet. Choisissez de soutenir ponctuellement ou régulièrement.</p>
<p>Vous pouvez aussi offrir votre temps, vos compétences ou votre réseau en devenant bénévole. Écrivez-nous pour convenir du meilleur moyen de soutenir Munokolive.</p>
<div class="btn-row"><a class="btn btn--gold" href="/contact/">Je veux soutenir</a><a class="btn btn--outline" href="/contact/">Devenir bénévole</a></div>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'actualites',
		'title'   => 'Actualités',
		'blog'    => true,
		'excerpt' => 'Histoires, talents, conseils et coulisses de la famille Munokolive.',
	);

	$pages[] = array(
		'slug'    => 'evenements',
		'title'   => 'Événements',
		'excerpt' => 'Concerts, ateliers, rencontres et webinaires.',
		'content' => <<<'HTML'
<p class="entry-lead">Retrouvez les concerts, ateliers, rencontres et webinaires de la famille Munokolive.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <div class="card"><span class="kicker-cap">À venir</span><h3>Soirée de louange Gospel Family</h3><p>Concert et scène ouverte. Lieu, date et billetterie à compléter.</p></div>
  <div class="card"><span class="kicker-cap">À venir</span><h3>Atelier image & vidéo</h3><p>Apprenez à filmer et à monter avec Munokolive Media.</p></div>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'galerie',
		'title'   => 'Galerie photos et vidéos',
		'excerpt' => 'Les moments forts de Munokolive.',
		'content' => <<<'HTML'
<p class="entry-lead">Albums classés par événement et par pôle. Ajoutez vos photos dans la médiathèque, puis insérez une galerie dans cette page.</p>
<div class="grid grid-2" style="margin:2rem 0">
  <a href="/wp-content/themes/munokolive/assets/img/music.webp" data-lightbox><img src="/wp-content/themes/munokolive/assets/img/music.webp" alt="Studio Munokolive Music" style="border-radius:14px"></a>
  <a href="/wp-content/themes/munokolive/assets/img/food.webp" data-lightbox><img src="/wp-content/themes/munokolive/assets/img/food.webp" alt="Munokolive Food" style="border-radius:14px"></a>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'contact',
		'title'   => 'Contact',
		'excerpt' => 'Une question, une idée, une collaboration ? Écrivez-nous.',
		'content' => <<<'HTML'
<p class="entry-lead">Une question, une idée, une proposition de collaboration ? Écrivez-nous, nous vous répondrons avec plaisir.</p>
<div class="grid grid-2" style="margin:2rem 0;align-items:start">
  <div>
    [mk_contact_form]
  </div>
  <div class="contact-cards">
    <a class="contact-card" href="tel:+2250584084612"><span class="dot">☎</span><span class="cc-body"><span class="cc-label">Téléphone</span><strong>+225 05 84 08 46 12</strong></span></a>
    <a class="contact-card" href="https://wa.me/2250584084612" target="_blank" rel="noopener"><span class="dot">✆</span><span class="cc-body"><span class="cc-label">WhatsApp</span><strong>05 84 08 46 12</strong></span></a>
    <a class="contact-card" href="mailto:info@munokolive.com"><span class="dot">✉</span><span class="cc-body"><span class="cc-label">E-mail</span><strong>info@munokolive.com</strong></span></a>
    <a class="contact-card" href="mailto:munokolive@gmail.com"><span class="dot">✉</span><span class="cc-body"><span class="cc-label">E-mail secondaire</span><strong>munokolive@gmail.com</strong></span></a>
    <div class="contact-card"><span class="dot">⌖</span><span class="cc-body"><span class="cc-label">Adresse</span><strong>Afrique</strong></span></div>
    <div class="contact-card"><span class="dot">◷</span><span class="cc-body"><span class="cc-label">Horaires</span><strong>Lundi – vendredi, 9h – 17h</strong></span></div>
  </div>
</div>
HTML,
	);

	$pages[] = array(
		'slug'    => 'mentions-legales',
		'title'   => 'Mentions légales',
		'content' => <<<'HTML'
<h2>Éditeur du site</h2>
<p>Munokolive — société coopérative.<br>Adresse : Afrique<br>Téléphone : +225 05 84 08 46 12<br>E-mails : info@munokolive.com — munokolive@gmail.com<br>Responsable de publication : Christian Anisonok.</p>
<h2>Hébergement</h2>
<p>Hébergeur : [à compléter].</p>
<h2>Propriété intellectuelle</h2>
<p>Les textes, images et éléments graphiques de ce site sont protégés. Toute reproduction sans autorisation est interdite.</p>
HTML,
	);

	$pages[] = array(
		'slug'    => 'politique-de-confidentialite',
		'title'   => 'Politique de confidentialité',
		'content' => <<<'HTML'
<h2>Données collectées</h2>
<p>Nous collectons les données envoyées par les formulaires : nom, e-mail, téléphone et message. Ces données servent uniquement à répondre à votre demande.</p>
<h2>Durée de conservation</h2>
<p>Les messages sont conservés pendant la durée nécessaire au traitement de la demande.</p>
<h2>Vos droits</h2>
<p>Vous pouvez demander l’accès, la correction ou la suppression de vos données en nous écrivant.</p>
<h2>Cookies</h2>
<p>Le site peut utiliser des cookies nécessaires à son fonctionnement et à la mesure d’audience. [À compléter avec l’outil de consentement choisi.]</p>
HTML,
	);

	$pages[] = array(
		'slug'    => 'conditions-utilisation',
		'title'   => 'Conditions d’utilisation',
		'content' => <<<'HTML'
<h2>Objet</h2>
<p>Les présentes conditions régissent l’usage du site Munokolive et de ses services.</p>
<h2>Engagements des membres</h2>
<p>Les membres s’engagent à respecter les valeurs du projet : égalité, éthique, diversité et partage.</p>
<h2>Responsabilité</h2>
<p>Munokolive met les informations du site à disposition avec soin, sans garantie d’exhaustivité. [À compléter selon votre cadre juridique.]</p>
HTML,
	);

	/* ------------------------------------------------------------------ */
	$pages[] = array(
		'slug'    => 'tchat',
		'title'   => 'Tchat membres',
		'excerpt' => 'Espace de discussion en temps réel pour les membres inscrits.',
		'content' => <<<'HTML'
<p class="entry-lead">Bienvenue dans l’espace tchat de Munokolive. Inscrivez-vous ou connectez-vous pour discuter en temps réel avec les autres membres, par catégorie : musiciens, chantres, hommes de Dieu et partenaires.</p>
[mk_chat]
HTML,
	);

	return $pages;
}
