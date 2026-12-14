<?php
/**
 * Article seul
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="wrap">
			<div class="page-hero-inner">
				<?php mk_breadcrumb(); ?>
				<div class="entry-meta" style="color:rgba(255,255,255,.6);margin-bottom:1rem">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
					<span class="dot"></span>
					<span><?php the_author(); ?></span>
					<?php $cats = get_the_category(); if ( $cats ) : ?>
						<span class="dot"></span>
						<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" style="color:var(--gold-soft)"><?php echo esc_html( $cats[0]->name ); ?></a>
					<?php endif; ?>
				</div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<article class="section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="wrap">
			<div class="entry">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-hero-img"><?php the_post_thumbnail( 'mk-wide' ); ?></figure>
				<?php endif; ?>

				<div class="entry-body">
					<?php the_content(); ?>
				</div>

				<div class="share">
					<span><?php esc_html_e( 'Partager', 'munokolive' ); ?></span>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener" aria-label="Facebook">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
					</a>
					<a href="https://wa.me/?text=<?php echo rawurlencode( get_the_title() . ' ' . get_permalink() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.2-5.2A8.5 8.5 0 1 1 21 11.5z"/></svg>
					</a>
					<a href="mailto:?subject=<?php echo rawurlencode( get_the_title() ); ?>&body=<?php echo rawurlencode( get_permalink() ); ?>" aria-label="E-mail">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
					</a>
				</div>
			</div>
		</div>
	</article>

	<?php
	$related = new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'category__in'        => wp_get_post_categories( get_the_ID() ),
	) );
	if ( $related->have_posts() ) :
		?>
		<section class="section section--cream section--tight">
			<div class="wrap">
				<div class="section-head"><span class="eyebrow"><?php esc_html_e( 'À lire aussi', 'munokolive' ); ?></span><h2><?php esc_html_e( 'Poursuivez la lecture', 'munokolive' ); ?></h2></div>
				<div class="post-grid">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="wrap"><div class="entry">';
		comments_template();
		echo '</div></div>';
	}
	?>
<?php endwhile; ?>

<?php
get_footer();
