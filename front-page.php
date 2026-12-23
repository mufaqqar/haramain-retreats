<?php get_header(); ?>
<section class="hero">
	<div class="wrap hero-grid">
		<div>
			<p class="eyebrow">Haramain Youth Development Programme · Ages 12–15</p>
			<h1><?php echo esc_html( hr_option( 'hr_hero_title', '10 Days of Faith, Learning, Discovery and Friendship' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( hr_option( 'hr_hero_text', 'A Haramain youth development programme in Makkah and Madinah for UK Muslim students aged 12–15.' ) ); ?></p>
			<div class="hero-actions">
				<a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>">Register Interest</a>
				<a class="btn btn-outline-light btn-large" href="<?php echo esc_url( home_url( '/programme/' ) ); ?>">Explore the Programme</a>
			</div>
			<ul class="hero-points">
				<li>Makkah — 3 days</li><li>Madinah — 7 days</li><li>SECE framework</li>
			</ul>
		</div>
		<div class="hero-card" aria-label="Programme summary">
			<p class="hero-card-kicker">Your journey starts here</p>
			<h2>More than Umrah.<br>More than sightseeing.</h2>
			<p>Young British Muslims return home with a stronger sense of faith, identity, confidence, independence and social responsibility.</p>
			<dl>
				<div><dt>10</dt><dd>days</dd></div>
				<div><dt>2</dt><dd>holy cities</dd></div>
				<div><dt>12–15</dt><dd>age group</dd></div>
				<div><dt>4</dt><dd>SECE pillars</dd></div>
			</dl>
		</div>
	</div>
</section>

<section class="section wrap">
	<p class="eyebrow dark">Designed to grow with you</p>
	<h2 class="section-title">One programme, four pillars</h2>
	<p class="section-intro">Our SECE framework — Spiritual, Educational, Cultural and Entertainment &amp; Enrichment — is the foundation for 10 days in the Haramain.</p>
	<div class="card-grid four">
		<article class="pillar"><span>35%</span><h3>S — Spiritual</h3><p>Faith and identity: Umrah, Salah, du'a and dhikr, Qur'an recitation and reflection, Islamic character, Muslim identity in the UK and personal spiritual journals.</p></article>
		<article class="pillar"><span>30%</span><h3>E — Educational</h3><p>Knowledge and skills: Seerah, Islamic history and civilisation, practical Arabic, quizzes, research projects and the responsibilities of young Muslims.</p></article>
		<article class="pillar"><span>20%</span><h3>C — Cultural</h3><p>Heritage and discovery: historical sites, museums, Saudi culture and hospitality, Arabic calligraphy, traditional food, local markets and the heritage of Makkah and Madinah.</p></article>
		<article class="pillar"><span>15%</span><h3>E — Entertainment</h3><p>Fun and friendship: sports and recreation, team-building challenges, storytelling competitions and creative workshops.</p></article>
	</div>
</section>

<section class="section sand">
	<div class="wrap">
		<p class="eyebrow dark">Makkah 3 days · Madinah 7 days</p>
		<h2 class="section-title">How the 10 days are balanced</h2>
		<div class="card-grid two">
			<article class="city-card"><h3>Makkah — 3 days</h3><ul><li><strong>Spiritual:</strong> Umrah, worship and reflection</li><li><strong>Educational:</strong> History of Makkah and revelation</li><li><strong>Cultural:</strong> Historical heritage visits</li><li><strong>Entertainment:</strong> Light group activities</li></ul><a href="<?php echo esc_url( home_url( '/historical-sites/#makkah' ) ); ?>">Makkah historical sites →</a></article>
			<article class="city-card"><h3>Madinah — 7 days</h3><ul><li><strong>Spiritual:</strong> Worship, Qur'an and Islamic character</li><li><strong>Educational:</strong> Seerah and Arabic language</li><li><strong>Cultural:</strong> Museums, historical sites and Saudi culture</li><li><strong>Entertainment:</strong> Sports, competitions and creative projects</li></ul><a href="<?php echo esc_url( home_url( '/historical-sites/#madinah' ) ); ?>">Madinah historical sites →</a></article>
		</div>
	</div>
</section>

<section class="section wrap">
	<h2 class="section-title">Built in from the start</h2>
	<div class="trust-grid">
		<span>Safeguarding</span><span>Supervised movement</span><span>Adequate rest</span>
		<span>Hydration</span><span>Parental consent</span><span>Age-appropriate learning</span>
	</div>
	<p class="center"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/dates-prices/' ) ); ?>">Dates &amp; Prices</a>
	<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">Read FAQs</a></p>
</section>
<?php get_footer(); ?>
