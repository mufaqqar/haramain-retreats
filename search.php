<?php get_header(); ?>
<section class="page-hero"><div class="wrap"><h1>Search results for: <?php echo esc_html(get_search_query()); ?></h1></div></section>
<section class="section wrap narrow">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article class="post-card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
<?php endwhile; the_posts_pagination(); else : ?><p>No results found.</p><?php get_search_form(); endif; ?>
</section>
<?php get_footer(); ?>
