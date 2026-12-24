<?php
/* Template Name: About Us */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Haramain Retreats', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( 'A trusted Haramain youth development programme for UK Muslim students aged 12–15, focused on education, faith and personal growth.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<div class="content-grid">
		<div class="prose reveal">
			<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : the_content(); else : ?>
				<p class="eyebrow dark"><?php esc_html_e( 'Who we are', 'haramain-retreats' ); ?></p>
				<h2><?php esc_html_e( 'Education-led. Purposeful. Age-appropriate.', 'haramain-retreats' ); ?></h2>
				<p><?php esc_html_e( 'Haramain Retreats delivers the Haramain Youth Development Programme — a 10-day educational journey in Makkah and Madinah for UK Muslim students aged 12–15.', 'haramain-retreats' ); ?></p>
				<p><?php esc_html_e( 'Our aim is to help young British Muslims return home with a stronger sense of faith, identity, confidence, independence and social responsibility. Every part of the experience is designed with care and educational purpose.', 'haramain-retreats' ); ?></p>
				<h3><?php esc_html_e( 'What makes the programme different', 'haramain-retreats' ); ?></h3>
				<p><?php esc_html_e( 'The SECE framework places education first. Students spend 10 days in Makkah and Madinah immersed in Spiritual, Educational, Cultural and Entertainment & Enrichment activities — balancing worship, learning, heritage and friendship.', 'haramain-retreats' ); ?></p>
			<?php endif; endwhile; ?>
		</div>
		<aside class="side-card reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'At a glance', 'haramain-retreats' ); ?></p>
			<h3><?php esc_html_e( 'Programme summary', 'haramain-retreats' ); ?></h3>
			<ul>
				<li><?php esc_html_e( 'Ages 12–15 (UK Muslim students)', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( '10 days total', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Makkah: 3 days', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Madinah: 7 days', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'SECE framework: Spiritual, Educational, Cultural, Entertainment & Enrichment', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Safeguarding and parental consent built in', 'haramain-retreats' ); ?></li>
			</ul>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Apply Now', 'haramain-retreats' ); ?></a>
		</aside>
	</div>
	<div class="pathway-grid reveal" style="margin-top:2.5rem;">
		<div class="pathway"><h3><?php esc_html_e( 'Faith & identity', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'Meaningful worship, reflection and guidance that strengthens Muslim identity in the UK.', 'haramain-retreats' ); ?></p></div>
		<div class="pathway"><h3><?php esc_html_e( 'Learning & discovery', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'Seerah, history, Arabic and heritage experiences that bring knowledge to life.', 'haramain-retreats' ); ?></p></div>
		<div class="pathway"><h3><?php esc_html_e( 'Care & confidence', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'Supervised, age-appropriate activities that build independence, friendship and responsibility.', 'haramain-retreats' ); ?></p></div>
	</div>
</section>
<?php get_footer(); ?>