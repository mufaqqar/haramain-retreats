<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'haramain-retreats' ); ?></a>
<div class="announcement">
	<p><?php echo esc_html( hr_option( 'hr_announcement', 'Applications of interest are now open for the Haramain Youth Development Programme.' ) ); ?>
	<a href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Register interest', 'haramain-retreats' ); ?></a></p>
</div>
<header class="site-header">
	<div class="wrap header-inner">
		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand-text" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Haramain Retreats home', 'haramain-retreats' ); ?>">
					<span class="brand-mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 3L13.8 8.2L19 10L13.8 11.8L12 17L10.2 11.8L5 10L10.2 8.2L12 3Z" fill="currentColor" opacity=".9"/>
							<path d="M12 7.2C9.2 7.2 7 9.5 7 12.3V18H17V12.3C17 9.5 14.8 7.2 12 7.2Z" stroke="currentColor" stroke-width="1.2"/>
							<path d="M9 18V20M15 18V20M7 18H17" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
						</svg>
					</span>
					<span><strong>Haramain</strong><small><?php esc_html_e( 'Retreats', 'haramain-retreats' ); ?></small></span>
				</a>
			<?php endif; ?>
		</div>
		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Open menu', 'haramain-retreats' ); ?>">
			<span class="nav-toggle-lines" aria-hidden="true"><span></span><span></span><span></span></span>
			<span class="nav-toggle-label"><?php esc_html_e( 'Menu', 'haramain-retreats' ); ?></span>
		</button>
		<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'haramain-retreats' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => false,
				) );
			} else {
				echo '<ul class="menu">';
				$fallback = array( 'About us', 'Programme', 'Spiritual program', 'Educational program', 'Cultural program', 'Entertainment program', 'Dates & Prices', 'Historical Sites', 'FAQs', 'Safeguarding', 'Booking', 'Contact us', 'Contact / Apply' );
				$seen = array();
				foreach ( $fallback as $title ) {
					$p = get_page_by_path( sanitize_title( $title ) );
					if ( ! $p ) { $p = get_page_by_title( $title ); }
					if ( $p && ! isset( $seen[ $p->ID ] ) ) {
						$seen[ $p->ID ] = true;
						echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
					}
				}
				echo '</ul>';
			}
			?>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>"><?php esc_html_e( 'Apply / Enquire', 'haramain-retreats' ); ?></a>
		</nav>
	</div>
</header>
<main id="main">

