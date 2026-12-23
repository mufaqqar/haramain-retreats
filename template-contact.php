<?php
/* Template Name: Contact / Apply */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Register interest', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Contact / Apply', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Tell us about your child and we will share dates, fees and next steps as soon as they are confirmed.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap narrow">
	<?php if ( isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'] ) : ?>
		<p class="notice success" role="status"><?php esc_html_e( 'Thank you — your enquiry has been sent. We will be in touch.', 'haramain-retreats' ); ?></p>
	<?php endif; ?>
	<?php if ( isset( $_GET['enquiry'] ) && 'error' === $_GET['enquiry'] ) : ?>
		<p class="notice error" role="alert">
			<?php esc_html_e( 'Sorry, the enquiry could not be sent. Please email us directly', 'haramain-retreats' ); ?>
			<?php $email = hr_option( 'hr_email', '' ); if ( $email ) : ?>
				<?php esc_html_e( 'at', 'haramain-retreats' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>.
			<?php else : ?>
				<?php esc_html_e( '(contact email to be confirmed in Customizer).', 'haramain-retreats' ); ?>
			<?php endif; ?>
		</p>
	<?php endif; ?>

	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose reveal" style="margin-bottom:1.5rem;">'; the_content(); echo '</div>'; } endwhile; ?>

	<form class="enquiry-form reveal" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="hr_enquiry">
		<?php wp_nonce_field( 'hr_enquiry', 'hr_nonce' ); ?>
		<p class="hp"><label><?php esc_html_e( 'Leave blank', 'haramain-retreats' ); ?><input type="text" name="hr_website" tabindex="-1" autocomplete="off"></label></p>

		<label><?php esc_html_e( 'Parent / guardian name *', 'haramain-retreats' ); ?><input required name="parent_name" type="text" autocomplete="name" placeholder="<?php esc_attr_e( 'Your full name', 'haramain-retreats' ); ?>"></label>
		<label><?php esc_html_e( 'Email address *', 'haramain-retreats' ); ?><input required name="email" type="email" autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'haramain-retreats' ); ?>"></label>
		<label><?php esc_html_e( 'Phone number', 'haramain-retreats' ); ?><input name="phone" type="tel" autocomplete="tel" placeholder="<?php esc_attr_e( 'Optional', 'haramain-retreats' ); ?>"></label>
		<label><?php esc_html_e( "Child's age (12–15)", 'haramain-retreats' ); ?><input name="child_age" type="number" min="12" max="15" placeholder="12–15"></label>
		<label><?php esc_html_e( 'Message', 'haramain-retreats' ); ?><textarea name="message" rows="6" placeholder="<?php esc_attr_e( 'Questions about the programme, dates, safeguarding or suitability…', 'haramain-retreats' ); ?>"></textarea></label>
		<label class="check"><input required type="checkbox" name="consent"> <span><?php esc_html_e( 'I am the parent/guardian and I consent to being contacted about this programme.', 'haramain-retreats' ); ?></span></label>
		<div>
			<button class="btn btn-gold btn-large" type="submit"><?php esc_html_e( 'Send Enquiry', 'haramain-retreats' ); ?></button>
		</div>
		<p class="small"><?php esc_html_e( 'This form emails the site admin / Customizer contact email. Install and test SMTP before launch. Please do not submit passport, medical or payment details through this form.', 'haramain-retreats' ); ?></p>
	</form>
</section>
<?php get_footer(); ?>
