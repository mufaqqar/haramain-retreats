<?php
/* Template Name: Contact / Apply */
get_header(); ?>
<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Register interest</p>
        <h1>Contact / Apply</h1>
        <p class="lead">Tell us about your child and we will share dates, fees and next steps as soon as they are
            confirmed.</p>
    </div>
</section>
<section class="section wrap narrow">
    <?php if ( isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'] ) : ?><p class="notice success">Thank you — your
        enquiry has been sent.</p><?php endif; ?>
    <?php if ( isset( $_GET['enquiry'] ) && 'error' === $_GET['enquiry'] ) : ?><p class="notice error">Sorry, the
        enquiry could not be sent. Please email us
        directly<?php echo hr_option( 'hr_email', '' ) ? ' at ' . esc_html( hr_option( 'hr_email', '' ) ) : ''; ?>.</p>
    <?php endif; ?>
    <?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
    <form class="enquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="hr_enquiry">
        <?php wp_nonce_field( 'hr_enquiry', 'hr_nonce' ); ?>
        <p class="hp"><label>Leave blank<input type="text" name="hr_website" tabindex="-1" autocomplete="off"></label>
        </p>
        <label>Parent / guardian name *<input required name="parent_name" type="text" autocomplete="name"></label>
        <label>Email *<input required name="email" type="email" autocomplete="email"></label>
        <label>Phone<input name="phone" type="tel" autocomplete="tel"></label>
        <label>Child's age (12–15)<input name="child_age" type="number" min="12" max="15"></label>
        <label>Message<textarea name="message" rows="6"
                placeholder="Questions about the programme, dates, safeguarding or suitability…"></textarea></label>
        <label class="check"><input required type="checkbox"> I am the parent/guardian and I consent to being contacted
            about this programme.</label>
        <button class="btn btn-gold btn-large" type="submit">Send Enquiry</button>
        <p class="small">This form emails the site admin / Customizer contact email. Install an SMTP plugin and test
            delivery before launch. Do not collect passport, medical or payment details through this form.</p>
    </form>
</section>
<?php get_footer(); ?>