<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="announcement">
	<p><?php echo esc_html( hr_option( 'hr_announcement', 'Applications of interest are now open for the Haramain Youth Development Programme.' ) ); ?>
	<a href="<?php echo esc_url( hr_apply_url() ); ?>">Register interest</a></p>
</div>
<header class="site-header">
	<div class="wrap header-inner">
		<div class="brand">
			<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
				<a class="brand-text" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark" aria-hidden="true">۞</span>
					<span><strong>Haramain</strong><small>Retreats</small></span>
				</a>
			<?php } ?>
		</div>
		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav">Menu</button>
		<nav id="primary-nav" class="primary-nav" aria-label="Primary">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'menu' ) );
			} else {
				echo '<ul class="menu">';
				foreach ( array( 'Programme', 'Dates & Prices', 'Historical Sites', 'FAQs', 'Safeguarding' ) as $title ) {
					$p = get_page_by_title( $title );
					if ( $p ) { echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $title ) . '</a></li>'; }
				}
				echo '</ul>';
			}
			?>
			<a class="btn btn-gold" href="<?php echo esc_url( hr_apply_url() ); ?>">Apply / Enquire</a>
		</nav>
	</div>
</header>
<main id="main">
