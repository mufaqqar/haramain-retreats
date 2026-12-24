<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy reveal">
			<p class="eyebrow"><?php esc_html_e( 'Haramain Youth Development Programme · Ages 12–15', 'haramain-retreats' ); ?></p>
			<h1><?php echo esc_html( hr_option( 'hr_hero_title', '10 Days of Faith, Learning, Discovery and Friendship' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( hr_option( 'hr_hero_text', 'A Haramain youth development programme in Makkah and Madinah for UK Muslim students aged 12–15 — returning home with stronger faith, identity, confidence, independence and social responsibility.' ) ); ?></p>
			<div class="hero-actions">
				<a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Apply Now', 'haramain-retreats' ); ?></a>
				<a class="btn btn-outline-light btn-large" href="<?php echo esc_url( home_url( '/programme/' ) ); ?>"><?php esc_html_e( 'Explore the Programme', 'haramain-retreats' ); ?></a>
			</div>
			<ul class="hero-points" aria-label="<?php esc_attr_e( 'Programme highlights', 'haramain-retreats' ); ?>">
				<li><?php esc_html_e( '10 days in total — 3 days in Makkah, 7 days in Madinah', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'SECE framework: Spiritual, Educational, Cultural, Entertainment & Enrichment', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Safeguarding built in for peace of mind', 'haramain-retreats' ); ?></li>
			</ul>
		</div>
		<div class="hero-card reveal" aria-label="<?php esc_attr_e( 'Programme summary', 'haramain-retreats' ); ?>">
			<p class="hero-card-kicker"><?php esc_html_e( 'Your journey starts here', 'haramain-retreats' ); ?></p>
			<h2><?php esc_html_e( 'Education first. Application only.', 'haramain-retreats' ); ?><br><?php esc_html_e( 'A structured programme — not a holiday.', 'haramain-retreats' ); ?></h2>
			<p><?php esc_html_e( 'A carefully structured 10-day journey helping young British Muslims grow in faith, identity, confidence, independence and social responsibility. Places are limited and students must apply to be part of the programme.', 'haramain-retreats' ); ?></p>
			<dl class="hero-stats">
				<div><dt>10</dt><dd><?php esc_html_e( 'Days in the Haramain', 'haramain-retreats' ); ?></dd></div>
				<div><dt>2</dt><dd><?php esc_html_e( 'Holy cities', 'haramain-retreats' ); ?></dd></div>
				<div><dt>12–15</dt><dd><?php esc_html_e( 'Age group', 'haramain-retreats' ); ?></dd></div>
				<div><dt>4</dt><dd><?php esc_html_e( 'SECE pillars', 'haramain-retreats' ); ?></dd></div>
			</dl>
		</div>
	</div>
</section>

<section class="objective-band">
	<div class="wrap">
		<div class="reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'The purpose', 'haramain-retreats' ); ?></p>
			<h2><?php esc_html_e( 'A journey that stays with them long after they return home.', 'haramain-retreats' ); ?></h2>
			<p><?php esc_html_e( 'The Haramain Youth Development Programme is designed to help young British Muslims return home with more than memories. Every day is shaped to build character, belonging and confidence — grounded in the sacred atmosphere of Makkah and Madinah.', 'haramain-retreats' ); ?></p>
		</div>
		<div class="objective-points reveal">
			<div class="objective-point"><span class="num">01</span><div><h3><?php esc_html_e( 'Stronger faith & identity', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'A deeper connection to worship, Qur\'an and Muslim identity in the UK.', 'haramain-retreats' ); ?></p></div></div>
			<div class="objective-point"><span class="num">02</span><div><h3><?php esc_html_e( 'Confidence & independence', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'Age-appropriate experiences that encourage responsibility, resilience and growth.', 'haramain-retreats' ); ?></p></div></div>
			<div class="objective-point"><span class="num">03</span><div><h3><?php esc_html_e( 'Friendship & social responsibility', 'haramain-retreats' ); ?></h3><p><?php esc_html_e( 'Meaningful friendships and a sense of responsibility to community and others.', 'haramain-retreats' ); ?></p></div></div>
		</div>
	</div>
</section>

<section class="section wrap">
	<div class="section-head reveal">
		<p class="eyebrow dark"><?php esc_html_e( 'The SECE framework', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'One programme, four pillars', 'haramain-retreats' ); ?></h2>
		<p class="section-intro"><?php esc_html_e( 'Spiritual, Educational, Cultural and Entertainment & Enrichment shape every day in Makkah and Madinah — balancing worship, learning, heritage and friendship.', 'haramain-retreats' ); ?></p>
	</div>
	<div class="program-links">
		<a class="program-link reveal" href="<?php echo esc_url( home_url( '/spiritual-program/' ) ); ?>">
			<span class="pct">35%</span>
			<h3><?php esc_html_e( 'Spiritual', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Salah, du\'a, dhikr, Qur\'an reflection, character and personal spiritual journals.', 'haramain-retreats' ); ?></p>
			<span class="arrow"><?php esc_html_e( 'Explore Spiritual', 'haramain-retreats' ); ?> →</span>
		</a>
		<a class="program-link reveal" href="<?php echo esc_url( home_url( '/educational-program/' ) ); ?>">
			<span class="pct">30%</span>
			<h3><?php esc_html_e( 'Educational', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Seerah, Islamic history, practical Arabic, quizzes and research projects.', 'haramain-retreats' ); ?></p>
			<span class="arrow"><?php esc_html_e( 'Explore Educational', 'haramain-retreats' ); ?> →</span>
		</a>
		<a class="program-link reveal" href="<?php echo esc_url( home_url( '/cultural-program/' ) ); ?>">
			<span class="pct">20%</span>
			<h3><?php esc_html_e( 'Cultural', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Historical sites, museums, heritage, calligraphy, traditional food and local markets.', 'haramain-retreats' ); ?></p>
			<span class="arrow"><?php esc_html_e( 'Explore Cultural', 'haramain-retreats' ); ?> →</span>
		</a>
		<a class="program-link reveal" href="<?php echo esc_url( home_url( '/entertainment-program/' ) ); ?>">
			<span class="pct">15%</span>
			<h3><?php esc_html_e( 'Entertainment & Enrichment', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Sports, team-building, storytelling, and creative workshops that build friendship.', 'haramain-retreats' ); ?></p>
			<span class="arrow"><?php esc_html_e( 'Explore Entertainment', 'haramain-retreats' ); ?> →</span>
		</a>
	</div>
</section>

<section class="section sand">
	<div class="wrap">
		<div class="section-head reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'How the 10 days are balanced', 'haramain-retreats' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Makkah 3 days · Madinah 7 days', 'haramain-retreats' ); ?></h2>
			<p class="section-intro"><?php esc_html_e( 'A thoughtful distribution of worship, learning, heritage and enrichment across the two holy cities — with age-appropriate pacing and care.', 'haramain-retreats' ); ?></p>
		</div>
		<div class="card-grid two">
			<article class="city-card reveal">
				<span class="city-label"><?php esc_html_e( 'Makkah Al-Mukarramah', 'haramain-retreats' ); ?></span>
				<h3><?php esc_html_e( 'Makkah — 3 days', 'haramain-retreats' ); ?></h3>
				<ul>
					<li><strong><?php esc_html_e( 'Spiritual:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Worship, reflection and prayer', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Educational:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'History of Makkah and revelation', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Cultural:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Heritage visits', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Entertainment & Enrichment:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Light group activities', 'haramain-retreats' ); ?></li>
				</ul>
				<a class="card-link" href="<?php echo esc_url( home_url( '/spiritual-program/' ) ); ?>"><?php esc_html_e( 'Explore the Spiritual programme', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
			</article>
			<article class="city-card reveal">
				<span class="city-label"><?php esc_html_e( 'Al-Madinah Al-Munawwarah', 'haramain-retreats' ); ?></span>
				<h3><?php esc_html_e( 'Madinah — 7 days', 'haramain-retreats' ); ?></h3>
				<ul>
					<li><strong><?php esc_html_e( 'Spiritual:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Worship, Qur\'an and Islamic character', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Educational:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Seerah and Arabic language', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Cultural:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Museums, historical sites and Saudi culture', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Entertainment & Enrichment:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Sports, competitions and creative projects', 'haramain-retreats' ); ?></li>
				</ul>
				<a class="card-link" href="<?php echo esc_url( home_url( '/educational-program/' ) ); ?>"><?php esc_html_e( 'Explore the Educational programme', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
			</article>
		</div>
	</div>
</section>

<section class="section wrap">
	<div class="section-head reveal">
		<p class="eyebrow dark"><?php esc_html_e( 'Peace of mind for parents', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'Built in from the start', 'haramain-retreats' ); ?></h2>
		<p class="section-intro"><?php esc_html_e( 'The programme is designed for young people and the parents who trust us with them. Care, supervision and age-appropriate learning are woven through every activity.', 'haramain-retreats' ); ?></p>
	</div>
	<div class="trust-grid reveal" aria-label="<?php esc_attr_e( 'Safeguarding and care commitments', 'haramain-retreats' ); ?>">
		<span><?php esc_html_e( 'Safeguarding', 'haramain-retreats' ); ?></span>
		<span><?php esc_html_e( 'Supervised movement', 'haramain-retreats' ); ?></span>
		<span><?php esc_html_e( 'Adequate rest', 'haramain-retreats' ); ?></span>
		<span><?php esc_html_e( 'Hydration', 'haramain-retreats' ); ?></span>
		<span><?php esc_html_e( 'Parental consent', 'haramain-retreats' ); ?></span>
		<span><?php esc_html_e( 'Age-appropriate learning', 'haramain-retreats' ); ?></span>
	</div>
	<p class="trust-note reveal"><?php esc_html_e( 'Full safeguarding details are available on request. Dates, fees and inclusions are shared only when confirmed in writing.', 'haramain-retreats' ); ?></p>
	<p class="reveal" style="display:flex;gap:.9rem;flex-wrap:wrap;">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/term-dates-prices/' ) ); ?>"><?php esc_html_e( 'Term Dates & Prices', 'haramain-retreats' ); ?></a>
		<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'Read FAQs', 'haramain-retreats' ); ?></a>
	</p>
</section>
<?php get_footer(); ?>
