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
				<a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a>
				<a class="btn btn-outline-light btn-large" href="<?php echo esc_url( home_url( '/programme/' ) ); ?>"><?php esc_html_e( 'Explore the Programme', 'haramain-retreats' ); ?></a>
			</div>
			<ul class="hero-points" aria-label="<?php esc_attr_e( 'Programme highlights', 'haramain-retreats' ); ?>">
				<li><?php esc_html_e( 'Makkah — 3 days', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Madinah — 7 days', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'SECE framework', 'haramain-retreats' ); ?></li>
				<li><?php esc_html_e( 'Safeguarding built in', 'haramain-retreats' ); ?></li>
			</ul>
		</div>
		<div class="hero-card reveal" aria-label="<?php esc_attr_e( 'Programme summary', 'haramain-retreats' ); ?>">
			<p class="hero-card-kicker"><?php esc_html_e( 'Your journey starts here', 'haramain-retreats' ); ?></p>
			<h2><?php esc_html_e( 'More than Umrah.', 'haramain-retreats' ); ?><br><?php esc_html_e( 'More than sightseeing.', 'haramain-retreats' ); ?></h2>
			<p><?php esc_html_e( 'A carefully structured 10-day journey helping young British Muslims grow in faith, identity, confidence, independence and social responsibility.', 'haramain-retreats' ); ?></p>
			<dl class="hero-stats">
				<div><dt>10</dt><dd><?php esc_html_e( 'Days in the Haramain', 'haramain-retreats' ); ?></dd></div>
				<div><dt>2</dt><dd><?php esc_html_e( 'Holy cities', 'haramain-retreats' ); ?></dd></div>
				<div><dt>12–15</dt><dd><?php esc_html_e( 'Age group', 'haramain-retreats' ); ?></dd></div>
				<div><dt>4</dt><dd><?php esc_html_e( 'SECE pillars', 'haramain-retreats' ); ?></dd></div>
			</dl>
		</div>
	</div>
</section>

<section class="section wrap">
	<div class="section-head reveal">
		<p class="eyebrow dark"><?php esc_html_e( 'Designed to grow with you', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'One programme, four pillars', 'haramain-retreats' ); ?></h2>
		<p class="section-intro"><?php esc_html_e( 'Our SECE framework — Spiritual, Educational, Cultural and Entertainment & Enrichment — shapes every day in Makkah and Madinah, balancing worship, learning, heritage and friendship.', 'haramain-retreats' ); ?></p>
	</div>
	<div class="card-grid four">
		<article class="pillar reveal">
			<div class="pillar-top">
				<div class="pillar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3v4M8 7h8l-1 4H9L8 7Z"/><path d="M12 11v7M8 21h8"/></svg></div>
				<span class="pct">35%</span>
			</div>
			<h3><?php esc_html_e( 'S — Spiritual', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Faith and identity: Umrah, Salah, du\'a and dhikr, Qur\'an recitation and reflection, Islamic character, Muslim identity in the UK and personal spiritual journals.', 'haramain-retreats' ); ?></p>
		</article>
		<article class="pillar reveal">
			<div class="pillar-top">
				<div class="pillar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 4.5h10a2 2 0 0 1 2 2V20H7a2 2 0 0 0-2 2V4.5Z"/><path d="M5 18.5A2.5 2.5 0 0 1 7.5 16H17"/></svg></div>
				<span class="pct">30%</span>
			</div>
			<h3><?php esc_html_e( 'E — Educational', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Knowledge and skills: Seerah, Islamic history and civilisation, practical Arabic, quizzes, research projects and the responsibilities of young Muslims.', 'haramain-retreats' ); ?></p>
		</article>
		<article class="pillar reveal">
			<div class="pillar-top">
				<div class="pillar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 20h18M5 20V9l7-5 7 5v11"/><path d="M9 20v-6h6v6"/></svg></div>
				<span class="pct">20%</span>
			</div>
			<h3><?php esc_html_e( 'C — Cultural', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Heritage and discovery: historical sites, museums, Saudi culture and hospitality, Arabic calligraphy, traditional food, local markets and the heritage of Makkah and Madinah.', 'haramain-retreats' ); ?></p>
		</article>
		<article class="pillar reveal">
			<div class="pillar-top">
				<div class="pillar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z"/></svg></div>
				<span class="pct">15%</span>
			</div>
			<h3><?php esc_html_e( 'E — Entertainment', 'haramain-retreats' ); ?></h3>
			<p><?php esc_html_e( 'Fun and friendship: sports and recreation, team-building challenges, storytelling competitions and creative workshops that build confidence and belonging.', 'haramain-retreats' ); ?></p>
		</article>
	</div>
</section>

<section class="section sand">
	<div class="wrap">
		<div class="section-head reveal">
			<p class="eyebrow dark"><?php esc_html_e( 'Makkah 3 days · Madinah 7 days', 'haramain-retreats' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'How the 10 days are balanced', 'haramain-retreats' ); ?></h2>
			<p class="section-intro"><?php esc_html_e( 'A thoughtful distribution of worship, learning, heritage and enrichment across the two holy cities — with age-appropriate pacing and care.', 'haramain-retreats' ); ?></p>
		</div>
		<div class="card-grid two">
			<article class="city-card reveal">
				<span class="city-label"><?php esc_html_e( 'Makkah Al-Mukarramah', 'haramain-retreats' ); ?></span>
				<h3><?php esc_html_e( 'Makkah — 3 days', 'haramain-retreats' ); ?></h3>
				<ul>
					<li><strong><?php esc_html_e( 'Spiritual:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Umrah, worship and reflection', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Educational:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'History of Makkah and revelation', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Cultural:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Historical heritage visits', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Entertainment:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Light group activities', 'haramain-retreats' ); ?></li>
				</ul>
				<a class="card-link" href="<?php echo esc_url( home_url( '/historical-sites/#makkah' ) ); ?>"><?php esc_html_e( 'Explore Makkah historical sites', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
			</article>
			<article class="city-card reveal">
				<span class="city-label"><?php esc_html_e( 'Al-Madinah Al-Munawwarah', 'haramain-retreats' ); ?></span>
				<h3><?php esc_html_e( 'Madinah — 7 days', 'haramain-retreats' ); ?></h3>
				<ul>
					<li><strong><?php esc_html_e( 'Spiritual:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Worship, Qur\'an and Islamic character', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Educational:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Seerah and Arabic language', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Cultural:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Museums, historical sites and Saudi culture', 'haramain-retreats' ); ?></li>
					<li><strong><?php esc_html_e( 'Entertainment:', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Sports, competitions and creative projects', 'haramain-retreats' ); ?></li>
				</ul>
				<a class="card-link" href="<?php echo esc_url( home_url( '/historical-sites/#madinah' ) ); ?>"><?php esc_html_e( 'Explore Madinah historical sites', 'haramain-retreats' ); ?> <span aria-hidden="true">→</span></a>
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
	<p class="trust-note reveal"><?php esc_html_e( 'Full safeguarding details will be published once approved by the client. Dates, fees and inclusions are shared only when confirmed in writing.', 'haramain-retreats' ); ?></p>
	<p class="reveal" style="display:flex;gap:.9rem;flex-wrap:wrap;">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/dates-prices/' ) ); ?>"><?php esc_html_e( 'Dates & Prices', 'haramain-retreats' ); ?></a>
		<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'Read FAQs', 'haramain-retreats' ); ?></a>
	</p>
</section>
<?php get_footer(); ?>
