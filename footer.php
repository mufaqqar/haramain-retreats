<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
</main>
<section class="cta-band" aria-labelledby="cta-heading">
	<div class="wrap cta-inner">
		<div>
			<p class="eyebrow dark"><?php esc_html_e( 'Next steps', 'haramain-retreats' ); ?></p>
			<h2 id="cta-heading"><?php esc_html_e( 'Arrange a conversation with our team', 'haramain-retreats' ); ?></h2>
			<p><?php esc_html_e( 'Questions about the programme, safeguarding, dates or suitability for your child? Register your interest and we will be in touch when details are confirmed.', 'haramain-retreats' ); ?></p>
		</div>
		<a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register Interest', 'haramain-retreats' ); ?></a>
	</div>
</section>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<p class="footer-brand">Haramain Retreats</p>
			<p class="footer-tagline"><?php esc_html_e( 'Haramain Youth Development Programme — a 10-day journey of faith, learning, discovery and friendship in Makkah and Madinah.', 'haramain-retreats' ); ?></p>
			<div class="footer-meta">
				<p><strong><?php esc_html_e( 'For UK Muslim students aged 12–15', 'haramain-retreats' ); ?></strong></p>
				<p><?php esc_html_e( 'Makkah (3 days) · Madinah (7 days)', 'haramain-retreats' ); ?></p>
				<?php $email = hr_option( 'hr_email', '' ); if ( $email ) : ?>
					<p><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
				<?php else : ?>
					<p class="small" style="color:#b7cdc2;"><?php esc_html_e( 'Contact email: to be confirmed (set in Customizer).', 'haramain-retreats' ); ?></p>
				<?php endif; ?>
				<?php $phone = hr_option( 'hr_phone', '' ); if ( $phone ) : ?>
					<p><?php echo esc_html( $phone ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div>
			<span class="footer-heading"><?php esc_html_e( 'Programme', 'haramain-retreats' ); ?></span>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-menu', 'depth' => 1 ) );
			} else {
				echo '<ul class="footer-menu">';
				foreach ( array( 'About us', 'Programme', 'Dates & Prices', 'Historical Sites', 'FAQs', 'Safeguarding', 'Booking', 'Contact us', 'Contact / Apply' ) as $title ) {
					$p = get_page_by_title( $title );
					if ( $p ) { echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $title ) . '</a></li>'; }
				}
				echo '</ul>';
			}
			?>
		</div>
		<div>
			<span class="footer-heading"><?php esc_html_e( 'Important', 'haramain-retreats' ); ?></span>
			<p class="footer-note"><?php esc_html_e( 'Dates, fees and inclusions are published only once confirmed. Safeguarding, parental consent and supervised movement are built into the programme. Historical site visits are subject to scheduling, access and safeguarding.', 'haramain-retreats' ); ?></p>
		</div>
	</div>
	<div class="wrap footer-bottom">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · HaramainRetreats.co.uk</p>
		<p><?php esc_html_e( 'Faith · Learning · Discovery', 'haramain-retreats' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

