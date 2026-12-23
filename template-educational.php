<?php
/* Template Name: Educational Program */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'SECE Pillar · 30%', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( 'Knowledge and skills that bring Islamic history, language and responsibility to life for young learners.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<div class="content-grid">
		<div class="prose reveal">
			<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
			<h2><?php esc_html_e( 'What students learn', 'haramain-retreats' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Seerah of Prophet Muhammad ﷺ', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Islamic history and civilisation', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Practical Arabic language', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Islamic quizzes and research projects', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Understanding the responsibilities of young Muslims', 'haramain-retreats' ); ?></li>
			</ul>
			<div class="banner-note"><strong><?php esc_html_e( 'Across the 10 days:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Makkah — history of Makkah and revelation. Madinah — Seerah and Arabic language.', 'haramain-retreats' ); ?></div>
		</div>
		<aside class="side-card reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'Programme pillar', 'haramain-retreats' ); ?></p>
			<h3><?php esc_html_e( 'Educational (30%)', 'haramain-retreats' ); ?></h3>
			<p class="muted" style="margin-bottom:1rem;"><?php esc_html_e( 'Structured learning that connects knowledge to real places, stories and responsibilities.', 'haramain-retreats' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/spiritual-program/' ) ); ?>"><?php esc_html_e( 'Spiritual program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/cultural-program/' ) ); ?>"><?php esc_html_e( 'Cultural program', 'haramain-retreats' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/entertainment-program/' ) ); ?>"><?php esc_html_e( 'Entertainment program', 'haramain-retreats' ); ?></a></li>
			</ul>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a>
		</aside>
	</div>
</section>
<?php get_footer(); ?>
