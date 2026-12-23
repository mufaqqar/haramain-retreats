<?php
/* Template Name: Historical Sites */
get_header();
$data = hr_default_sites(); ?>
<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Heritage &amp; Discovery</p>
        <h1>Historical Sites</h1>
        <p class="lead">Places students may learn about and visit as part of the cultural pillar. Final itinerary is
            subject to programme scheduling, access and safeguarding.</p>
    </div>
</section>
<section class="section wrap">
    <?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) { the_content(); } endwhile; ?>
    <?php foreach ( $data as $key => $city ) : ?>
    <div id="<?php echo esc_attr( $key ); ?>" class="city-block">
        <h2 class="section-title"><?php echo esc_html( $city['label'] ); ?></h2>
        <p class="section-intro"><?php echo esc_html( $city['intro'] ); ?></p>
        <?php
			$custom = new WP_Query( array( 'post_type' => 'historical_site', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC',
				'tax_query' => array( array( 'taxonomy' => 'site_city', 'field' => 'slug', 'terms' => $key ) ) ) );
			if ( $custom->have_posts() ) : ?>
        <div class="site-grid">
            <?php $i = 1; while ( $custom->have_posts() ) : $custom->the_post(); ?>
            <article class="site-card"><span><?php echo esc_html( $i++ ); ?></span>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php the_excerpt(); ?>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <div class="site-grid">
            <?php foreach ( $city['sites'] as $i => $site ) : ?>
            <article class="site-card"><span><?php echo esc_html( $i + 1 ); ?></span>
                <h3><?php echo esc_html( $site ); ?></h3>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <p class="small">To edit these in WordPress: add Historical Sites in the dashboard and assign City = makkah or
        madinah. Once any are added for a city, they replace the default list for that city.</p>
</section>
<?php get_footer(); ?>