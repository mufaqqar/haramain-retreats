<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<p class="eyebrow"><?php esc_html_e( 'Search', 'haramain-retreats' ); ?></p>
	<h1><?php printf( esc_html__( 'Search results for: %s', 'haramain-retreats' ), esc_html( get_search_query() ) ); ?></h1>
</div></section>
<section class="section wrap narrow">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="post-card reveal">
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
			<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p><?php esc_html_e( 'No results found. Try a different search.', 'haramain-retreats' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
