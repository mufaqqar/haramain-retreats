<?php
/* Template Name: Dates & Prices */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Haramain Youth Development Programme', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Dates & Prices', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php echo esc_html( hr_option( 'hr_dates_note', 'Dates and fees are to be confirmed. Register your interest and we will contact you as soon as they are released.' ) ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<div class="tabs" aria-label="<?php esc_attr_e( 'Dates and prices navigation', 'haramain-retreats' ); ?>">
		<a class="tab active" href="#dates" aria-current="page"><?php esc_html_e( 'Dates & Prices', 'haramain-retreats' ); ?></a>
		<a class="tab" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'FAQs', 'haramain-retreats' ); ?></a>
		<a class="tab" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Contact', 'haramain-retreats' ); ?></a>
	</div>

	<div id="dates" class="accordion reveal">
		<details open>
			<summary><?php esc_html_e( 'Haramain Youth Development Programme: Ages 12–15 | Dates & Prices', 'haramain-retreats' ); ?></summary>
			<div class="table-scroll">
				<table>
					<thead>
						<tr>
							<th><?php esc_html_e( 'Start date', 'haramain-retreats' ); ?></th>
							<th><?php esc_html_e( 'End date', 'haramain-retreats' ); ?></th>
							<th><?php esc_html_e( 'Duration', 'haramain-retreats' ); ?></th>
							<th><?php esc_html_e( 'Fee', 'haramain-retreats' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><?php esc_html_e( 'To be confirmed', 'haramain-retreats' ); ?></td>
							<td><?php esc_html_e( 'To be confirmed', 'haramain-retreats' ); ?></td>
							<td><?php esc_html_e( '10 days — Makkah 3 days, Madinah 7 days', 'haramain-retreats' ); ?></td>
							<td><?php esc_html_e( 'To be confirmed', 'haramain-retreats' ); ?></td>
						</tr>
					</tbody>
				</table>
			</div>
			<p style="margin-top:1.25rem;"><a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a></p>
			<p class="small"><?php esc_html_e( 'Client confirmation required before publishing: replace this row only when dates and fees are confirmed in writing. Do not publish unconfirmed prices.', 'haramain-retreats' ); ?></p>
		</details>
	</div>

	<div class="reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Transparency', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'What the fee includes', 'haramain-retreats' ); ?></h2>
		<?php $fee = hr_option( 'hr_fee_note', '' ); if ( $fee ) : ?>
			<p class="muted"><?php echo esc_html( $fee ); ?></p>
		<?php else : ?>
			<div class="notice-inline">
				<p style="margin:0;"><strong><?php esc_html_e( 'To be confirmed by Haramain Retreats.', 'haramain-retreats' ); ?></strong> <?php esc_html_e( 'Items such as programme delivery, accommodation, meals, excursions, airport transfers, visa, flights and travel insurance should only be listed here once confirmed in writing.', 'haramain-retreats' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose reveal" style="margin-top:2rem;">'; the_content(); echo '</div>'; } endwhile; ?>
</section>
<?php get_footer(); ?>
