<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<p class="eyebrow"><?php bloginfo( 'name' ); ?></p>
	<h1><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="lead">', '</div>' ); ?>
</div></section>
<section class="section wrap">
	<?php if ( have_posts() ) : ?>
		<div class="site-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="site-card reveal">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'style' => 'border-radius:12px;margin-bottom:1rem;width:100%;height:auto;' ) ); ?></a>
					<?php endif; ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content found.', 'haramain-retreats' ); ?></p>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
