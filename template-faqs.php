<?php
/* Template Name: FAQs */
get_header(); ?>
<section class="page-hero"><div class="wrap"><p class="eyebrow">Help for parents &amp; guardians</p><h1>FAQs</h1></div></section>
<section class="section wrap narrow">
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
	<div class="accordion">
	<?php
	$faqs = new WP_Query( array( 'post_type' => 'hr_faq', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	if ( $faqs->have_posts() ) :
		while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
			<details><summary><?php the_title(); ?></summary><?php the_content(); ?></details>
		<?php endwhile; wp_reset_postdata();
	else :
		foreach ( hr_default_faqs() as $faq ) : ?>
			<details><summary><?php echo esc_html( $faq[0] ); ?></summary><p><?php echo esc_html( $faq[1] ); ?></p></details>
		<?php endforeach;
	endif; ?>
	</div>
</section>
<?php get_footer(); ?>
