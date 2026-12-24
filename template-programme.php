<?php
/* Template Name: Programme */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Ages 12–15 · 10 days', 'haramain-retreats' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lead"><?php esc_html_e( '10 Days of Faith, Learning, Discovery and Friendship — Makkah (3 days) and Madinah (7 days). A programme designed to help young British Muslims grow with confidence and purpose.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<div class="prose reveal">
		<p class="eyebrow dark"><?php esc_html_e( 'The purpose', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Education first', 'haramain-retreats' ); ?></h2>
		<p><?php esc_html_e( 'The Haramain Youth Development Programme is designed to help young British Muslims return home with a stronger sense of faith, identity, confidence, independence and social responsibility.', 'haramain-retreats' ); ?></p>
		<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
	</div>

	<div class="section-head reveal" style="margin-top:3rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'The SECE framework', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'Four pillars, one balanced journey', 'haramain-retreats' ); ?></h2>
		<p class="section-intro"><?php esc_html_e( 'Spiritual, Educational, Cultural and Entertainment & Enrichment shape every day in Makkah and Madinah.', 'haramain-retreats' ); ?></p>
	</div>
	<div class="accordion reveal">
		<details open>
			<summary><?php esc_html_e( 'S — Spiritual · Faith and Identity · 35%', 'haramain-retreats' ); ?></summary>
			<ul>
				<li><?php esc_html_e( 'Understanding Salah, du\'a and dhikr', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Qur\'an recitation and reflection', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Developing Islamic character and manners', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Strengthening Muslim identity in the UK', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Personal spiritual journals', 'haramain-retreats' ); ?></li>
			</ul>
		</details>
		<details>
			<summary><?php esc_html_e( 'E — Educational · Knowledge and Skills · 30%', 'haramain-retreats' ); ?></summary>
			<ul>
				<li><?php esc_html_e( 'Seerah of Prophet Muhammad ﷺ', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Islamic history and civilisation', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Practical Arabic language', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Islamic quizzes and research projects', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Understanding the responsibilities of young Muslims', 'haramain-retreats' ); ?></li>
			</ul>
		</details>
		<details>
			<summary><?php esc_html_e( 'C — Cultural · Heritage and Discovery · 20%', 'haramain-retreats' ); ?></summary>
			<ul>
				<li><?php esc_html_e( 'Visits to Islamic historical sites', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Museums and exhibitions', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Experiencing Saudi culture and hospitality', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Arabic calligraphy', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Traditional food and local markets', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Exploring the heritage of Makkah and Madinah', 'haramain-retreats' ); ?></li>
			</ul>
		</details>
		<details>
			<summary><?php esc_html_e( 'E — Entertainment & Enrichment · Fun and Friendship · 15%', 'haramain-retreats' ); ?></summary>
			<ul>
				<li><?php esc_html_e( 'Sports and recreational activities', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Team-building challenges', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Storytelling competitions', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Creative workshops', 'haramain-retreats' ); ?></li>
			</ul>
		</details>
	</div>

	<div class="section-head reveal" style="margin-top:3rem;">
		<p class="eyebrow dark"><?php esc_html_e( '10-day distribution', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'How activities are distributed', 'haramain-retreats' ); ?></h2>
	</div>
	<div class="table-scroll reveal">
		<table>
			<thead>
				<tr><th><?php esc_html_e( 'Category', 'haramain-retreats' ); ?></th><th><?php esc_html_e( 'Makkah — 3 days', 'haramain-retreats' ); ?></th><th><?php esc_html_e( 'Madinah — 7 days', 'haramain-retreats' ); ?></th></tr>
			</thead>
			<tbody>
				<tr><td><?php esc_html_e( 'Spiritual', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Worship, reflection', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Worship, Qur\'an, Islamic character', 'haramain-retreats' ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Educational', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'History of Makkah and revelation', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Seerah, Arabic language', 'haramain-retreats' ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Cultural', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Historical heritage visits', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Museums, historical sites and Saudi culture', 'haramain-retreats' ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Entertainment & Enrichment', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Light group activities', 'haramain-retreats' ); ?></td><td><?php esc_html_e( 'Sports, competitions and creative projects', 'haramain-retreats' ); ?></td></tr>
			</tbody>
		</table>
	</div>

	<div class="reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Throughout the programme', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Care is built in', 'haramain-retreats' ); ?></h2>
		<p class="muted"><?php esc_html_e( 'Safeguarding, supervised movement, adequate rest, hydration, parental consent and age-appropriate learning are incorporated throughout all four SECE categories.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<?php get_footer(); ?>