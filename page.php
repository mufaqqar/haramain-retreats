<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>

<article class="post-card reveal">
	<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<?php the_excerpt(); ?>
	<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
</article>
</section>
<?php get_footer(); ?>
