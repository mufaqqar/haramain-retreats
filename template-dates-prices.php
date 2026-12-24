<?php
/* Template Name: Term Dates & Prices */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$hr_term_dates = trim( hr_option( 'hr_term_dates', '' ) );
$hr_fee_amount = trim( hr_option( 'hr_fee_amount', '' ) );
?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Haramain Youth Development Programme', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Term Dates & Fees', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php echo esc_html( hr_option( 'hr_dates_note', '2026/27 dates and fees will be published once confirmed. Register your interest and we will contact you as soon as they are released.' ) ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<div class="tabs" aria-label="<?php esc_attr_e( 'Dates and fees navigation', 'haramain-retreats' ); ?>">
		<a class="tab active" href="#dates" aria-current="page"><?php esc_html_e( 'Dates & Fees', 'haramain-retreats' ); ?></a>
		<a class="tab" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'FAQs', 'haramain-retreats' ); ?></a>
		<a class="tab" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Apply', 'haramain-retreats' ); ?></a>
	</div>

	<div id="dates" class="reveal" style="margin-top:2rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Cohort dates', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Programme dates', 'haramain-retreats' ); ?></h2>
		<?php if ( $hr_term_dates ) : ?>
			<p class="muted"><?php echo esc_html( $hr_term_dates ); ?></p>
		<?php else : ?>
			<div class="notice-inline">
				<p style="margin:0;"><?php esc_html_e( '2026/27 dates will be published once confirmed. The programme runs for 10 days — 3 days in Makkah and 7 days in Madinah.', 'haramain-retreats' ); ?></p>
			</div>
		<?php endif; ?>
		<div class="table-scroll">
			<table>
				<thead>
					<tr>
						<th><?php esc_html_e( 'Duration', 'haramain-retreats' ); ?></th>
						<th><?php esc_html_e( 'Location split', 'haramain-retreats' ); ?></th>
						<th><?php esc_html_e( 'Fee', 'haramain-retreats' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><?php esc_html_e( '10 days', 'haramain-retreats' ); ?></td>
						<td><?php esc_html_e( 'Makkah — 3 days · Madinah — 7 days', 'haramain-retreats' ); ?></td>
						<td><?php echo $hr_fee_amount ? esc_html( $hr_fee_amount ) : esc_html__( 'Published once confirmed', 'haramain-retreats' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
		<p style="margin-top:1.25rem;"><a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a></p>
	</div>

	<div class="reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Transparency', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'What the fee includes', 'haramain-retreats' ); ?></h2>
		<?php $fee = hr_option( 'hr_fee_note', '' ); if ( $fee ) : ?>
			<p class="muted"><?php echo esc_html( $fee ); ?></p>
		<?php else : ?>
			<div class="notice-inline">
				<p style="margin:0;"><?php esc_html_e( 'Full details of what the fee includes will be published here once confirmed.', 'haramain-retreats' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<div class="reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Paying for the programme', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Deposit & payments', 'haramain-retreats' ); ?></h2>
		<p class="muted"><?php esc_html_e( 'Details of the deposit, instalment options and payment schedule will be confirmed to parents as part of the offer of a place.', 'haramain-retreats' ); ?></p>
	</div>

	<div class="reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'Support', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Scholarships & bursaries', 'haramain-retreats' ); ?></h2>
		<?php $sch = hr_option( 'hr_scholarship_info', '' ); if ( $sch ) : ?>
			<p class="muted"><?php echo esc_html( $sch ); ?></p>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'Information about scholarships and bursaries will be published here once confirmed.', 'haramain-retreats' ); ?></p>
		<?php endif; ?>
	</div>
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose reveal" style="margin-top:2rem;">'; the_content(); echo '</div>'; } endwhile; ?>
</section>
<?php get_footer(); ?>