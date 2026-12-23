<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<?php if ( is_singular() ) : ?><p class="eyebrow"><?php bloginfo( 'name' ); ?></p><?php endif; ?>
	<h1><?php the_title(); ?></h1>
</div></section>
<section class="section wrap narrow">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'featured' ) ); ?>
		<?php endif; ?>
		<div class="prose reveal">
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</section>
<?php get_footer(); ?>
