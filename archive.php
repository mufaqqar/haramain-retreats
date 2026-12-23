<?php get_header(); ?>
<section class="page-hero"><div class="wrap"><h1><?php the_archive_title(); ?></h1><?php the_archive_description(); ?></div></section>
<section class="section wrap"><div class="site-grid">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article class="site-card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php the_excerpt(); ?></article>
<?php endwhile; endif; ?>
</div><?php the_posts_pagination(); ?></section>
<?php get_footer(); ?>
