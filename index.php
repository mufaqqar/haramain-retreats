<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<p class="eyebrow"><?php bloginfo( 'name' ); ?></p>
	<h1><?php echo esc_html( get_the_archive_title() ? get_the_archive_title() : wp_get_document_title() ); ?></h1>
</div></section>
<section class="section wrap narrow">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="post-card reveal">
			<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
			<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p><?php esc_html_e( 'No content found.', 'haramain-retreats' ); ?></p>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
