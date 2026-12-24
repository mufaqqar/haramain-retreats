<?php
/* Template Name: Entertainment Programme */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'SECE Pillar · 15%', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( 'Fun and friendship — safe, supervised activities that help students build confidence, teamwork and lasting memories.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<div class="content-grid">
		<div class="prose reveal">
			<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
			<h2><?php esc_html_e( 'What students enjoy', 'haramain-retreats' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Sports and recreational activities', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Team-building challenges', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Storytelling competitions', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Creative workshops', 'haramain-retreats' ); ?></li>
			</ul>
			<div class="banner-note"><strong><?php esc_html_e( 'Across the 10 days:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Makkah — light group activities. Madinah — sports, competitions and creative projects.', 'haramain-retreats' ); ?></div>
		</div>
		<aside class="side-card reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'Programme pillar', 'haramain-retreats' ); ?></p>
			<h3><?php esc_html_e( 'Entertainment & Enrichment (15%)', 'haramain-retreats' ); ?></h3>
			<p class="muted" style="margin-bottom:1rem;"><?php esc_html_e( 'Positive, age-appropriate fun that builds friendships and rounds out the programme.', 'haramain-retreats' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/spiritual-program/' ) ); ?>"><?php esc_html_e( 'Spiritual Programme', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/educational-program/' ) ); ?>"><?php esc_html_e( 'Educational Programme', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/cultural-program/' ) ); ?>"><?php esc_html_e( 'Cultural Programme', 'haramain-retreats' ); ?></a></li>
			</ul>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Apply', 'haramain-retreats' ); ?></a>
		</aside>
	</div>
</section>
<?php get_footer(); ?>