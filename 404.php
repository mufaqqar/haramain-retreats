<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<p class="eyebrow"><?php esc_html_e( 'Error 404', 'haramain-retreats' ); ?></p>
	<h1><?php esc_html_e( 'Page not found', 'haramain-retreats' ); ?></h1>
	<p class="lead"><?php esc_html_e( 'The page you are looking for may have moved or no longer exists.', 'haramain-retreats' ); ?></p>
</div></section>
<section class="section wrap narrow center">
	<p style="margin-bottom:1.5rem; color: var(--muted);"><?php esc_html_e( 'You can return home or explore the programme.', 'haramain-retreats' ); ?></p>
	<p style="display:flex;gap:.9rem;justify-content:center;flex-wrap:wrap;">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'haramain-retreats' ); ?></a>
		<a class="btn btn-outline" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Contact us', 'haramain-retreats' ); ?></a>
	</p>
</section>
<?php get_footer(); ?>
