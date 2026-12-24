<?php
/* Template Name: Admissions */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Haramain Youth Development Programme', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Admissions', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'The programme is exclusive and places are limited. Students must apply to be part of it — here is how the admissions process works.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<div class="prose reveal">
		<p class="eyebrow dark"><?php esc_html_e( 'Eligibility', 'haramain-retreats' ); ?></p>
		<h2><?php esc_html_e( 'Who can apply', 'haramain-retreats' ); ?></h2>
		<p><?php esc_html_e( 'The programme is open to UK Muslim students aged 12–15. It is an education and development programme — not a holiday, and places are limited and offered by application only.', 'haramain-retreats' ); ?></p>
	</div>

	<div class="section-head reveal" style="margin-top:2.5rem;">
		<p class="eyebrow dark"><?php esc_html_e( 'How to apply', 'haramain-retreats' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'Five steps to a place', 'haramain-retreats' ); ?></h2>
	</div>
	<div class="accordion reveal">
		<details open>
			<summary><?php esc_html_e( '1. Register interest', 'haramain-retreats' ); ?></summary>
			<p><?php esc_html_e( 'Complete the short form below. This does not commit you to anything — it simply lets us know you would like to be considered.', 'haramain-retreats' ); ?></p>
		</details>
		<details>
			<summary><?php esc_html_e( '2. Application form', 'haramain-retreats' ); ?></summary>
			<p><?php esc_html_e( 'We will send you the full application form to complete with details about the student.', 'haramain-retreats' ); ?></p>
		</details>
		<details>
			<summary><?php esc_html_e( '3. Parent conversation / interview', 'haramain-retreats' ); ?></summary>
			<p><?php esc_html_e( 'A short conversation with parents/guardians to discuss the programme, expectations and suitability, and to answer any questions.', 'haramain-retreats' ); ?></p>
		</details>
		<details>
			<summary><?php esc_html_e( '4. Offer of a place', 'haramain-retreats' ); ?></summary>
			<p><?php esc_html_e( 'Successful applicants are offered a place in writing. Places are limited, so early application is encouraged.', 'haramain-retreats' ); ?></p>
		</details>
		<details>
			<summary><?php esc_html_e( '5. Enrolment, consent & safeguarding forms', 'haramain-retreats' ); ?></summary>
			<p><?php esc_html_e( 'Once a place is accepted, parents complete the enrolment, consent and safeguarding forms before the programme begins.', 'haramain-retreats' ); ?></p>
		</details>
	</div>

	<div class="prose reveal" style="margin-top:2.5rem;">
		<h2><?php esc_html_e( 'Application checklist', 'haramain-retreats' ); ?></h2>
		<p><?php esc_html_e( 'To apply you will need the following to hand:', 'haramain-retreats' ); ?></p>
		<ul>
			<li><?php esc_html_e( 'Student details (full name, date of birth, age 12–15)', 'haramain-retreats' ); ?></li>
			<li><?php esc_html_e( 'Parent / guardian details (name, email, phone/WhatsApp)', 'haramain-retreats' ); ?></li>
			<li><?php esc_html_e( 'School and year group', 'haramain-retreats' ); ?></li>
			<li><?php esc_html_e( 'Medical / dietary notes (shared only with the safeguarding team)', 'haramain-retreats' ); ?></li>
			<li><?php esc_html_e( 'Parental consent', 'haramain-retreats' ); ?></li>
		</ul>
	</div>

	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose reveal" style="margin-top:1.5rem;">'; the_content(); echo '</div>'; } endwhile; ?>

	<div class="reveal" style="margin-top:2rem;">
		<p><a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Start your application', 'haramain-retreats' ); ?></a></p>
	</div>
</section>
<?php get_footer(); ?>