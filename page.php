<?php get_header(); ?>
<section class="page-hero"><div class="wrap"><h1><?php the_title(); ?></h1></div></section>
<section class="section wrap narrow">
<?php while (have_posts()) : the_post(); if (has_post_thumbnail()) the_post_thumbnail('large', array('class'=>'featured')); the_content(); endwhile; ?>
</section>
<?php get_footer(); ?>
