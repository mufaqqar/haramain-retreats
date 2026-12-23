<?php
/* Template Name: Cultural Program */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'SECE Pillar · 20%', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( 'Heritage and discovery — connecting students to the places, stories and living culture of Makkah and Madinah.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<div class="content-grid">
		<div class="prose reveal">
			<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
			<h2><?php esc_html_e( 'What students discover', 'haramain-retreats' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Visits to Islamic historical sites', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Museums and exhibitions', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Experiencing Saudi culture and hospitality', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Arabic calligraphy', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Traditional food and local markets', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Exploring the heritage of Makkah and Madinah', 'haramain-retreats' ); ?></li>
			</ul>
			<div class="banner-note"><strong><?php esc_html_e( 'Please note:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Historical site visits are indicative and subject to programme scheduling, access and safeguarding.', 'haramain-retreats' ); ?></div>
			<p style="margin-top:1.25rem;"><a class="btn btn-outline" href="<?php echo esc_url( home_url( '/historical-sites/' ) ); ?>"><?php esc_html_e( 'View historical sites', 'haramain-retreats' ); ?></a></p>
		</div>
		<aside class="side-card reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'Programme pillar', 'haramain-retreats' ); ?></p>
			<h3><?php esc_html_e( 'Cultural (20%)', 'haramain-retreats' ); ?></h3>
			<p class="muted" style="margin-bottom:1rem;"><?php esc_html_e( 'Discovery experiences that deepen appreciation for Islamic heritage and local culture.', 'haramain-retreats' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/spiritual-program/' ) ); ?>"><?php esc_html_e( 'Spiritual program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/educational-program/' ) ); ?>"><?php esc_html_e( 'Educational program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/entertainment-program/' ) ); ?>"><?php esc_html_e( 'Entertainment program', 'haramain-retreats' ); ?></a></li>
			</ul>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a>
		</aside>
	</div>
</section>
<?php get_footer(); ?>
