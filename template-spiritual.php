<?php
/* Template Name: Spiritual Program */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'SECE Pillar · 35%', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( 'Faith and identity at the heart of the journey — helping young Muslims strengthen their connection with Allah and their confidence as British Muslims.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<div class="content-grid">
		<div class="prose reveal">
			<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
			<h2><?php esc_html_e( 'What students experience', 'haramain-retreats' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Performing Umrah', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Understanding Salah, du\'a and dhikr', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Qur\'an recitation and reflection', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Developing Islamic character and manners', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Strengthening Muslim identity in the UK', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Personal spiritual journals', 'haramain-retreats' ); ?></li>
			</ul>
			<div class="banner-note"><strong><?php esc_html_e( 'Across the 10 days:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Makkah — Umrah, worship and reflection. Madinah — worship, Qur\'an and Islamic character.', 'haramain-retreats' ); ?></div>
		</div>
		<aside class="side-card reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'Programme pillar', 'haramain-retreats' ); ?></p>
			<h3><?php esc_html_e( 'Spiritual (35%)', 'haramain-retreats' ); ?></h3>
			<p class="muted" style="margin-bottom:1rem;"><?php esc_html_e( 'The largest pillar of the SECE framework, grounding the whole journey in worship, reflection and character.', 'haramain-retreats' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/educational-program/' ) ); ?>"><?php esc_html_e( 'Educational program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/cultural-program/' ) ); ?>"><?php esc_html_e( 'Cultural program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/entertainment-program/' ) ); ?>"><?php esc_html_e( 'Entertainment program', 'haramain-retreats' ); ?></a></li>
			</ul>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a>
		</aside>
	</div>
</section>
<?php get_footer(); ?>
