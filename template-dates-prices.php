<?php
/* Template Name: Dates & Prices */
get_header(); ?>
<section class="page-hero"><div class="wrap">
<p class="eyebrow">Haramain Youth Development Programme</p>
<h1>Dates &amp; Prices</h1>
<p class="lead"><?php echo esc_html( hr_option( 'hr_dates_note', 'Dates and fees are to be confirmed. Register your interest and we will contact you as soon as they are released.' ) ); ?></p>
</div></section>
<section class="section wrap narrow">
	<div class="tabs" role="tablist">
		<a class="tab active" href="#dates">Dates &amp; Prices</a>
		<a class="tab" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">FAQs</a>
		<a class="tab" href="<?php echo esc_url( hr_apply_url() ); ?>">Contact</a>
	</div>
	<div id="dates" class="accordion">
		<details open>
			<summary>Haramain Youth Development Programme: Ages 12–15 | Dates &amp; Prices</summary>
			<div class="table-scroll"><table>
				<tr><th>Start date</th><th>End date</th><th>Duration</th><th>Fee</th></tr>
				<tr><td>To be confirmed</td><td>To be confirmed</td><td>10 days — Makkah 3 days, Madinah 7 days</td><td>To be confirmed</td></tr>
			</table></div>
			<p><a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>">Register Interest</a></p>
			<p class="small">Replace this row in <code>template-dates-prices.php</code> — or ask your developer to add a Dates custom post type — only when the client confirms dates and fees in writing.</p>
		</details>
	</div>
	<h2>What the fee includes</h2>
	<?php $fee = hr_option( 'hr_fee_note', '' ); if ( $fee ) : ?>
		<p><?php echo esc_html( $fee ); ?></p>
	<?php else : ?>
		<p>Fee inclusions are to be confirmed by Haramain Retreats. Items such as tuition/programme delivery, accommodation, meals, excursions, airport transfers, visa, flights and travel insurance should only be listed here once confirmed.</p>
	<?php endif; ?>
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
</section>
<?php get_footer(); ?>
