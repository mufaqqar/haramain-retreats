<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon.png' ); ?>" type="image/png">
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
			<?php
			$svg_logo = get_template_directory_uri() . '/assets/images/haramain-retreats-logo.svg';
			if ( file_exists( get_template_directory() . '/assets/images/haramain-retreats-logo.svg' ) ) : ?>
				<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Haramain Retreats home', 'haramain-retreats' ); ?>">
					<img src="<?php echo esc_url( $svg_logo ); ?>" alt="<?php esc_attr_e( 'Haramain Retreats', 'haramain-retreats' ); ?>" width="220" height="56">
				</a>
			<?php elseif ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand-text" href="<?php echo esc_url( home_url( '/' ) ); ?>">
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

