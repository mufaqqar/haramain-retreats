</main>
<section class="cta-band">
	<div class="wrap cta-inner">
		<div>
			<h2>Arrange a conversation with our team</h2>
			<p>Questions about the programme, safeguarding, dates or suitability for your child? Register your interest and we will be in touch.</p>
		</div>
		<a class="btn btn-gold btn-large" href="<?php echo esc_url( hr_apply_url() ); ?>">Register Interest</a>
	</div>
</section>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<p class="footer-brand">Haramain Retreats</p>
			<p>Haramain Youth Development Programme<br>Makkah (3 days) · Madinah (7 days)<br>UK Muslim students aged 12–15</p>
			<?php if ( hr_option( 'hr_email', '' ) ) : ?><p><a href="mailto:<?php echo esc_attr( hr_option( 'hr_email', '' ) ); ?>"><?php echo esc_html( hr_option( 'hr_email', '' ) ); ?></a></p><?php endif; ?>
			<?php if ( hr_option( 'hr_phone', '' ) ) : ?><p><?php echo esc_html( hr_option( 'hr_phone', '' ) ); ?></p><?php endif; ?>
		</div>
		<nav aria-label="Footer">
			<?php if ( has_nav_menu( 'footer' ) ) { wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-menu' ) ); } ?>
		</nav>
		<div>
			<p><strong>Important</strong></p>
			<p>Dates, fees and inclusions are published only once confirmed. Safeguarding, parental consent and supervised movement are built into the programme.</p>
		</div>
	</div>
	<div class="wrap footer-bottom">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · HaramainRetreats.co.uk</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
