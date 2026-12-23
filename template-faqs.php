<?php
/* Template Name: FAQs */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Help for parents & guardians', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'FAQs', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Clear answers for families considering the Haramain Youth Development Programme. If you need more detail, our team is happy to help.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose reveal" style="margin-bottom:2rem;">'; the_content(); echo '</div>'; } endwhile; ?>
	<div class="accordion reveal">
		<?php
		$faqs = new WP_Query( array( 'post_type' => 'hr_faq', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
		if ( $faqs->have_posts() ) :
			while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
				<details>
					<summary><?php the_title(); ?></summary>
					<div class="prose"><?php the_content(); ?></div>
				</details>
			<?php endwhile; wp_reset_postdata();
		else :
			foreach ( hr_default_faqs() as $faq ) : ?>
				<details>
					<summary><?php echo esc_html( $faq[0] ); ?></summary>
					<p><?php echo esc_html( $faq[1] ); ?></p>
				</details>
			<?php endforeach;
		endif; ?>
	</div>
	<p class="small" style="margin-top:2rem;"><?php esc_html_e( 'Still have a question?', 'haramain-retreats' ); ?> <a href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Contact our team', 'haramain-retreats' ); ?></a>.</p>
</section>
<?php get_footer(); ?>
