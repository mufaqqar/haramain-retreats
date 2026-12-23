<?php
/* Template Name: Historical Sites */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$data = hr_default_sites(); ?>
<section class="page-hero">
	<div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Heritage & Discovery', 'haramain-retreats' ); ?></p>
		<h1><?php esc_html_e( 'Historical Sites', 'haramain-retreats' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Places students may learn about and visit as part of the cultural pillar. Final itinerary is subject to programme scheduling, access and safeguarding.', 'haramain-retreats' ); ?></p>
	</div>
</section>
<section class="section wrap">
	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { echo '<div class="prose narrow reveal" style="margin-bottom:2rem;">'; the_content(); echo '</div>'; } endwhile; ?>
	<?php foreach ( $data as $key => $city ) : ?>
		<div id="<?php echo esc_attr( $key ); ?>" class="city-block reveal">
			<p class="eyebrow dark"><?php echo 'makkah' === $key ? esc_html__( 'Makkah', 'haramain-retreats' ) : esc_html__( 'Madinah', 'haramain-retreats' ); ?></p>
			<h2 class="section-title"><?php echo esc_html( $city['label'] ); ?></h2>
			<p class="section-intro"><?php echo esc_html( $city['intro'] ); ?></p>
			<?php
			$custom = new WP_Query( array(
				'post_type'      => 'historical_site',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
				'tax_query'      => array( array( 'taxonomy' => 'site_city', 'field' => 'slug', 'terms' => $key ) ),
			) );
			if ( $custom->have_posts() ) : ?>
				<div class="site-grid">
					<?php $i = 1; while ( $custom->have_posts() ) : $custom->the_post(); ?>
						<article class="site-card">
							<span class="site-num"><?php echo esc_html( (string) $i++ ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php if ( has_excerpt() ) { the_excerpt(); } ?>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="site-grid">
					<?php foreach ( $city['sites'] as $i => $site ) : ?>
						<article class="site-card">
							<span class="site-num"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
							<h3><?php echo esc_html( $site ); ?></h3>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
	<p class="small notice-inline"><?php esc_html_e( 'To edit these in WordPress: add Historical Sites in the dashboard and assign City = makkah or madinah. Once any are added for a city, they replace the default list for that city. Visits are indicative and subject to scheduling, access and safeguarding.', 'haramain-retreats' ); ?></p>
</section>
<?php get_footer(); ?>
