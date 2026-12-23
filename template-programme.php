<?php
/* Template Name: Programme */
get_header(); ?>
<section class="page-hero"><div class="wrap">
<p class="eyebrow">Ages 12–15 · 10 days</p>
<h1><?php the_title(); ?></h1>
<p class="lead">10 Days of Faith, Learning, Discovery and Friendship — Makkah (3 days) and Madinah (7 days).</p>
</div></section>
<section class="section wrap narrow">
	<h2>Objective</h2>
	<p>The overall objective is more than performing Umrah or visiting historical sites. It aims to help young British Muslims return home with a stronger sense of faith, identity, confidence, independence and social responsibility.</p>
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
	<h2>The SECE framework</h2>
	<div class="accordion">
		<details open><summary>S — Spiritual · Faith and Identity · 35%</summary><ul><li>Performing Umrah</li><li>Understanding Salah, du'a and dhikr</li><li>Qur'an recitation and reflection</li><li>Developing Islamic character and manners</li><li>Strengthening Muslim identity in the UK</li><li>Personal spiritual journals</li></ul></details>
		<details><summary>E — Educational · Knowledge and Skills · 30%</summary><ul><li>Seerah of Prophet Muhammad ﷺ</li><li>Islamic history and civilisation</li><li>Practical Arabic language</li><li>Islamic quizzes and research projects</li><li>Understanding the responsibilities of young Muslims</li></ul></details>
		<details><summary>C — Cultural · Heritage and Discovery · 20%</summary><ul><li>Visits to Islamic historical sites</li><li>Museums and exhibitions</li><li>Experiencing Saudi culture and hospitality</li><li>Arabic calligraphy</li><li>Traditional food and local markets</li><li>Exploring the heritage of Makkah and Madinah</li></ul></details>
		<details><summary>E — Entertainment &amp; Enrichment · Fun and Friendship · 15%</summary><ul><li>Sports and recreational activities</li><li>Team-building challenges</li><li>Storytelling competitions</li><li>Creative workshops</li></ul></details>
	</div>
	<h2>Distribution of activities</h2>
	<div class="table-scroll"><table>
	<tr><th>Category</th><th>Makkah — 3 days</th><th>Madinah — 7 days</th></tr>
	<tr><td>Spiritual</td><td>Umrah, worship, reflection</td><td>Worship, Qur'an, Islamic character</td></tr>
	<tr><td>Educational</td><td>History of Makkah and revelation</td><td>Seerah, Arabic language</td></tr>
	<tr><td>Cultural</td><td>Historical heritage visits</td><td>Museums, historical sites and Saudi culture</td></tr>
	<tr><td>Entertainment</td><td>Light group activities</td><td>Sports, competitions and creative projects</td></tr>
	</table></div>
	<h2>Incorporated throughout</h2>
	<p>Safeguarding, supervised movement, adequate rest, hydration, parental consent and age-appropriate learning throughout all four categories.</p>
</section>
<?php get_footer(); ?>
