<?php
/**
 * Page d'accueil
 */
get_header();

$mk_front_id = get_queried_object_id();
if ( $mk_front_id && 'builder' === get_post_meta( $mk_front_id, '_elementor_edit_mode', true ) ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	get_footer();
	return;
}

$hero_img = mk_hero_image();
$hero_default = ( $hero_img === get_template_directory_uri() . '/assets/img/hero.webp' );
$btn1     = mk_option( 'hero_btn1_url' ) ? mk_option( 'hero_btn1_url' ) : mk_page_url( 'devenir-membre' );
$btn2     = mk_option( 'hero_btn2_url' ) ? mk_option( 'hero_btn2_url' ) : mk_page_url( 'notre-vision' );
?>

<section class="hero">
	<div class="hero-media" aria-hidden="true">
		<img src="<?php echo esc_url( $hero_img ); ?>" alt=""<?php if ( $hero_default ) : ?> width="1184" height="880"<?php endif; ?> fetchpriority="high" decoding="async">
	</div>
	<div class="wrap">
		<div class="hero-inner">
			<span class="eyebrow" data-reveal><?php echo esc_html( mk_option( 'hero_eyebrow' ) ); ?></span>
			<h1 data-reveal data-delay="80">
				<?php echo esc_html( mk_option( 'hero_title' ) ); ?>
				<em><?php echo esc_html( mk_option( 'hero_title_accent' ) ); ?></em>
			</h1>
			<p class="lead" data-reveal data-delay="160"><?php echo esc_html( mk_option( 'hero_text' ) ); ?></p>
			<div class="btn-row" data-reveal data-delay="240">
				<a class="btn btn--gold" href="<?php echo esc_url( $btn1 ); ?>"><?php echo esc_html( mk_option( 'hero_btn1_label' ) ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( $btn2 ); ?>"><?php echo esc_html( mk_option( 'hero_btn2_label' ) ); ?></a>
				<a class="btn btn--chat" href="<?php echo esc_url( mk_page_url( 'tchat' ) ); ?>"><span class="btn-chat-dot"></span>💬 Tchat en ligne avec la communauté</a>
			</div>
			<div class="hero-socials" data-reveal data-delay="280">
				<span><?php esc_html_e( 'Suivez Munokolive', 'munokolive' ); ?></span>
				<?php echo mk_social_links(); // phpcs:ignore ?>
			</div>

			<div class="hero-meta" data-reveal data-delay="320">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php if ( mk_option( 'stat' . $i . '_value' ) ) : ?>
						<div>
							<strong><?php echo esc_html( mk_option( 'stat' . $i . '_value' ) ); ?></strong>
							<span><?php echo esc_html( mk_option( 'stat' . $i . '_label' ) ); ?></span>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	</div>
	<span class="hero-scroll" aria-hidden="true"><?php esc_html_e( 'Défiler', 'munokolive' ); ?></span>
</section>

<div class="marquee" aria-hidden="true">
	<div class="marquee-track">
		<span><?php esc_html_e( 'Vivre de sa passion', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Gospel Family', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Créer', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Entreprendre', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Partager', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Bâtir un avenir durable', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Vivre de sa passion', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Gospel Family', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Créer', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Entreprendre', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Partager', 'munokolive' ); ?></span>
		<span><?php esc_html_e( 'Bâtir un avenir durable', 'munokolive' ); ?></span>
	</div>
</div>

<!-- Présentation -->
<section class="section">
	<div class="wrap split">
		<div data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Qui sommes-nous', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Une idée devenue une vision', 'munokolive' ); ?></h2>
			<p class="lead">
				<?php esc_html_e( 'À un moment de la vie, nous nous sommes retrouvés dans la même situation que beaucoup d’entre vous : la tête pleine d’idées, sans savoir comment les concrétiser pour les rendre accessibles à tous.', 'munokolive' ); ?>
			</p>
			<p>
				<?php esc_html_e( 'Aujourd’hui, ces idées prennent forme dans une vision à long terme : Munokolive. Une grande plateforme internationale qui détecte et rassemble les talents et les entreprises, les accompagne dans leur progrès social, technique, scientifique et moral, et met en valeur leur savoir-faire et leur art.', 'munokolive' ); ?>
			</p>
			<div class="value-chips">
				<span><?php esc_html_e( 'Égalité', 'munokolive' ); ?></span>
				<span><?php esc_html_e( 'Éthique', 'munokolive' ); ?></span>
				<span><?php esc_html_e( 'Diversité', 'munokolive' ); ?></span>
				<span><?php esc_html_e( 'Partage', 'munokolive' ); ?></span>
			</div>
			<div class="btn-row">
				<a class="btn btn--navy" href="<?php echo esc_url( mk_page_url( 'qui-sommes-nous' ) ); ?>"><?php esc_html_e( 'En savoir plus sur nous', 'munokolive' ); ?></a>
			</div>
		</div>
		<?php
		$about_img     = mk_img( 'about_image', 'team.webp' );
		$about_default = ( $about_img === get_template_directory_uri() . '/assets/img/team.webp' );
		?>
		<figure class="about-figure" data-reveal data-delay="120" style="margin:0">
			<img src="<?php echo esc_url( $about_img ); ?>" alt="<?php esc_attr_e( 'Les talents et les entrepreneurs de Munokolive', 'munokolive' ); ?>" loading="lazy" decoding="async"<?php if ( $about_default ) : ?> width="1400" height="933" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/team-350.webp' ); ?> 350w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/team-700.webp' ); ?> 700w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/team.webp' ); ?> 1400w" sizes="(max-width: 900px) 92vw, 520px"<?php endif; ?>>
			<div class="badge">
				<span class="dot"><?php echo mk_icon( 'check', 18 ); // phpcs:ignore ?></span>
				<div>
					<strong>3</strong>
					<span><?php esc_html_e( 'pôles, une même famille', 'munokolive' ); ?></span>
				</div>
			</div>
		</figure>
	</div>
</section>

<!-- Mot du président -->
<section class="section president">
	<div class="wrap president-inner">
		<figure class="president-photo" data-reveal>
			<img src="<?php echo esc_url( mk_img( 'president_image', 'president.webp' ) ); ?>" alt="<?php echo esc_attr( mk_option( 'president_name' ) ); ?>, <?php echo esc_attr( mk_option( 'president_role' ) ); ?>" width="400" height="400" loading="lazy">
			<figcaption><?php esc_html_e( 'Le président fondateur', 'munokolive' ); ?></figcaption>
		</figure>
		<div data-reveal data-delay="100">
			<span class="eyebrow"><?php esc_html_e( 'Mot du président', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Une plateforme pour ceux qui osent.', 'munokolive' ); ?></h2>
			<p class="quote">« <?php echo esc_html( mk_option( 'president_quote' ) ); ?> »</p>
			<div class="sign">
				<strong><?php echo esc_html( mk_option( 'president_name' ) ); ?></strong>
				<?php echo esc_html( mk_option( 'president_role' ) ); ?>
			</div>
			<div class="president-actions">
				<?php $president_url = mk_option( 'president_page' ) ? mk_option( 'president_page' ) : mk_page_url( 'notre-histoire' ); ?>
				<a class="btn btn--gold" href="<?php echo esc_url( $president_url ); ?>"><?php esc_html_e( 'Lire notre histoire', 'munokolive' ); ?></a>
				<?php if ( mk_whatsapp_url() ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( mk_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Écrire au président', 'munokolive' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- Trois pôles -->
<section class="section section--cream">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow"><?php esc_html_e( 'Nos services', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Trois pôles, une même famille', 'munokolive' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'La musique, les médias et la gastronomie forment un écosystème où les talents se rencontrent, collaborent et prospèrent.', 'munokolive' ); ?></p>
		</div>

		<div class="pole-grid">
			<?php
			$poles = array(
				array(
					'slug'   => 'munokolive-music',
					'tag'    => __( 'Gospel Family', 'munokolive' ),
					'title'  => 'Munokolive Music',
					'text'   => __( 'La musique gospel au service de la famille et de la foi : artistes, chorales, productions, concerts et diffusion. Une scène ouverte à ceux qui louent avec passion.', 'munokolive' ),
					'img'    => 'music.webp',
					'key'    => 'pole_music_image',
					'class'  => 'pole-card--violet',
					'w'      => 1184,
					'h'      => 880,
				),
				array(
					'slug'   => 'munokolive-media',
					'tag'    => __( 'Image & communication', 'munokolive' ),
					'title'  => 'Munokolive Media',
					'text'   => __( 'Photo, vidéo, communication et création de contenus pour donner de la visibilité aux talents, aux projets et aux entreprises.', 'munokolive' ),
					'img'    => 'media.webp',
					'key'    => 'pole_media_image',
					'class'  => 'pole-card--sky',
					'w'      => 1184,
					'h'      => 880,
				),
				array(
					'slug'   => 'munokolive-food',
					'tag'    => __( 'Saveurs & partage', 'munokolive' ),
					'title'  => 'Munokolive Food',
					'text'   => __( 'La gastronomie, la restauration et l’entrepreneuriat alimentaire : des saveurs et des savoir-faire à partager et à valoriser.', 'munokolive' ),
					'img'    => 'food.webp',
					'key'    => 'pole_food_image',
					'class'  => 'pole-card--orange',
					'w'      => 1400,
					'h'      => 934,
				),
			);
			foreach ( $poles as $index => $pole ) :
				$page = mk_page( $pole['slug'] );
				$url  = $page ? get_permalink( $page ) : '#';
				$thumb_id = $page ? get_post_thumbnail_id( $page ) : 0;
				$img      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'mk-card' ) : mk_img( $pole['key'], $pole['img'] );
				$img_attr = $thumb_id ? wp_get_attachment_image_src( $thumb_id, 'mk-card' ) : false;
				$img_srcset = $thumb_id ? wp_get_attachment_image_srcset( $thumb_id, 'mk-card' ) : '';
				$img_w    = $img_attr ? (int) $img_attr[1] : (int) $pole['w'];
				$img_h    = $img_attr ? (int) $img_attr[2] : (int) $pole['h'];
				?>
				<a class="pole-card <?php echo esc_attr( $pole['class'] ); ?>" href="<?php echo esc_url( $url ); ?>" data-reveal data-delay="<?php echo esc_attr( $index * 100 ); ?>">
					<span class="pole-card-accent"></span>
					<img src="<?php echo esc_url( $img ); ?>" alt="" width="<?php echo esc_attr( $img_w ); ?>" height="<?php echo esc_attr( $img_h ); ?>" loading="lazy" decoding="async"<?php if ( $img_srcset ) : ?> srcset="<?php echo esc_attr( $img_srcset ); ?>" sizes="(max-width: 900px) 92vw, 420px"<?php endif; ?>>
					<div class="pole-card-body">
						<span class="pole-tag"><?php echo esc_html( $pole['tag'] ); ?></span>
						<h3><?php echo esc_html( $pole['title'] ); ?></h3>
						<p><?php echo esc_html( $pole['text'] ); ?></p>
						<span class="link-arrow"><?php esc_html_e( 'Découvrir', 'munokolive' ); ?> <?php echo mk_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Principe -->
<section class="section">
	<div class="wrap split">
		<figure class="about-figure about-figure--wide" data-reveal style="margin:0">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/food.webp' ); ?>" alt="<?php esc_attr_e( 'Savoir-faire et excellence', 'munokolive' ); ?>" width="1400" height="934" loading="lazy" decoding="async" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/food-350.webp' ); ?> 350w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/food-700.webp' ); ?> 700w, <?php echo esc_url( get_template_directory_uri() . '/assets/img/food.webp' ); ?> 1400w" sizes="(max-width: 900px) 92vw, 520px">
		</figure>
		<div data-reveal data-delay="100">
			<span class="eyebrow"><?php esc_html_e( 'Notre principe', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Lutter contre la pauvreté et la paresse', 'munokolive' ); ?></h2>
			<p>
				<?php esc_html_e( 'L’entrepreneuriat est l’un des moyens les plus efficaces et les plus durables de contribuer au développement économique, social et technique. Munokolive donne leur chance aux jeunes pour qu’ils se construisent une vie meilleure en vivant de leur passion et de leur talent.', 'munokolive' ); ?>
			</p>
			<div class="stat-row">
				<div>
					<strong><span data-count="3">3</span></strong>
					<span><?php esc_html_e( 'Pôles', 'munokolive' ); ?></span>
				</div>
				<div>
					<strong><span data-count="7">7</span></strong>
					<span><?php esc_html_e( 'Valeurs', 'munokolive' ); ?></span>
				</div>
				<div>
					<strong><span data-count="1">1</span></strong>
					<span><?php esc_html_e( 'Vision', 'munokolive' ); ?></span>
				</div>
			</div>
			<div class="btn-row">
				<a class="btn btn--outline" href="<?php echo esc_url( mk_page_url( 'notre-philosophie' ) ); ?>"><?php esc_html_e( 'Notre philosophie', 'munokolive' ); ?></a>
				<a class="link-arrow" href="<?php echo esc_url( mk_page_url( 'planning-vision' ) ); ?>" style="align-self:center"><?php esc_html_e( 'Voir la feuille de route', 'munokolive' ); ?> <?php echo mk_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<!-- Valeurs -->
<section class="quote-band section">
	<div class="wrap center">
		<blockquote data-reveal>
			<p><?php esc_html_e( '« Ce que tu fais avec passion, fais-le avec excellence. »', 'munokolive' ); ?></p>
			<cite><?php esc_html_e( 'L’état d’esprit Munokolive', 'munokolive' ); ?></cite>
		</blockquote>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow"><?php esc_html_e( 'Nos valeurs', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Des valeurs qui guident chacun de nos pas', 'munokolive' ); ?></h2>
		</div>
		<div class="value-chips" style="justify-content:center;margin-top:0" data-reveal>
			<?php
			$values = array(
				__( 'Égalité', 'munokolive' ),
				__( 'Éthique des affaires', 'munokolive' ),
				__( 'Lutte contre la corruption', 'munokolive' ),
				__( 'Diversité', 'munokolive' ),
				__( 'Droits de l’homme', 'munokolive' ),
				__( 'Bonnes conditions de travail', 'munokolive' ),
				__( 'Partage', 'munokolive' ),
			);
			foreach ( $values as $value ) {
				echo '<span>' . esc_html( $value ) . '</span>';
			}
			?>
		</div>
		<div class="center" style="margin-top:2rem">
			<a class="link-arrow" href="<?php echo esc_url( mk_page_url( 'nos-valeurs' ) ); ?>"><?php esc_html_e( 'Découvrir nos sept valeurs', 'munokolive' ); ?> <?php echo mk_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<!-- Actualités -->
<?php
$latest = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
) );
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
?>

<!-- Réseaux sociaux -->
<section class="section social-band">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow center-eyebrow"><?php esc_html_e( 'Communauté', 'munokolive' ); ?></span>
			<h2><?php esc_html_e( 'Suivez Munokolive partout', 'munokolive' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'Vidéos, coulisses, concerts et saveurs : rejoignez la famille sur vos plateformes préférées, et écrivez-nous directement sur WhatsApp.', 'munokolive' ); ?></p>
		</div>
		<div class="social-grid" data-reveal>
			<?php foreach ( mk_social_networks() as $net_key => $net_data ) : ?>
				<?php $net_url = mk_social_url( $net_key ); ?>
				<?php if ( $net_url ) : ?>
					<a class="social-card soc-card--<?php echo esc_attr( $net_key ); ?>" href="<?php echo esc_url( $net_url ); ?>" target="_blank" rel="noopener">
						<span class="social-card-icon"><?php echo mk_icon( $net_key, 26 ); // phpcs:ignore ?></span>
						<span class="social-card-body">
							<strong><?php echo esc_html( $net_data[0] ); ?></strong>
							<small><?php echo esc_html( $net_data[1] ); ?></small>
						</span>
						<span class="social-card-go"><?php esc_html_e( 'Suivre', 'munokolive' ); ?> <?php echo mk_icon( 'arrow', 15 ); // phpcs:ignore ?></span>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Appel à l'action -->
<section class="cta-band">
	<div class="wrap">
		<div class="cta-inner">
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Rejoindre Munokolive', 'munokolive' ); ?></span>
				<h2><?php esc_html_e( 'Vous avez une passion, une idée, une entreprise ? Ne la gardez pas pour vous.', 'munokolive' ); ?></h2>
				<p><?php esc_html_e( 'Rejoignez la famille Munokolive et transformez votre talent en avenir.', 'munokolive' ); ?></p>
			</div>
			<div class="btn-row" style="margin-top:0" data-reveal data-delay="100">
				<a class="btn btn--gold" href="<?php echo esc_url( mk_page_url( 'devenir-membre' ) ); ?>"><?php esc_html_e( 'Devenir membre', 'munokolive' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( mk_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'munokolive' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
