<?php
/* Template Name: Historical Sites */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Heritage & Discovery', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Places & Seerah', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Place-based learning connecting sites to Seerah and subjects. Final itinerary is subject to programme scheduling, access and safeguarding.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose narrow reveal" style="margin-bottom:2rem;">'; the_content(); echo '</div>'; } endwhile; ?>
	<div class="site-grid-container">
		<?php
		$data = hr_default_sites();
		if ( isset( $data['makkah'] ) ) {
			echo '<div class="city-block"><p class="eyebrow dark">Makkah</h2><h2 class="section-title">' . esc_html( $data['makkah']['label'] ) . '</h2><p class="section-intro">' . esc_html( $data['makkah']['intro'] ) . '</p><div class="site-grid">' . "\n";
			$i = 1;
			foreach ( $data['makkah']['sites'] as $site ) {
				echo '<article class="site-card"><span class="site-num">' . esc_html( $i ) . '</span><h3>' . esc_html( $site ) . '</h3></article>' . "\n";
				$i++;
			}
			echo '</div></div>' . "\n";
		}
		if ( isset( $data['madinah'] ) ) {
			echo '<div class="city-block"><p class="eyebrow dark">Madinah</h2><h2 class="section-title">' . esc_html( $data['madinah']['label'] ) . '</h2><p class="section-intro">' . esc_html( $data['madinah']['intro'] ) . '</p><div class="site-grid">' . "\n";
			$i = 1;
			foreach ( $data['madinah']['sites'] as $site ) {
				echo '<article class="site-card"><span class="site-num">' . esc_html( $i ) . '</span><h3>' . esc_html( $site ) . '</h3></article>' . "\n";
				$i++;
			}
			echo '</div></div>' . "\n";
		}
		?>
	</div>
	<p class="small notice-inline"><?php esc_html_e( 'These sites are the default educational resource. Once Historical Site pages are added and assigned to a city in WordPress, those pages will replace these default cards for that city. All visits are indicative and subject to scheduling, access and safeguarding.', 'haramain-retreats' ); ?></p>
</section>
<?php get_footer(); ?>