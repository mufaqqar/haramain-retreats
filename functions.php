<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'HR_VERSION', '1.0.0' );
require_once get_template_directory() . '/inc/default-data.php';

function hr_setup() {
	load_theme_textdomain( 'haramain-retreats', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 90, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'haramain-retreats' ),
		'footer'  => __( 'Footer Menu', 'haramain-retreats' ),
	) );
}
add_action( 'after_setup_theme', 'hr_setup' );

function hr_assets() {
	wp_enqueue_style( 'hr-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'hr-main', get_template_directory_uri() . '/assets/css/main.css', array(), HR_VERSION );
	wp_enqueue_script( 'hr-main', get_template_directory_uri() . '/assets/js/main.js', array(), HR_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'hr_assets' );

function hr_option( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

function hr_customizer( $wp_customize ) {
	$wp_customize->add_section( 'hr_site', array( 'title' => __( 'Haramain Retreats Settings', 'haramain-retreats' ), 'priority' => 30 ) );
	$fields = array(
		'hr_announcement'          => array( 'Announcement bar text', 'Applications of interest are now open for the Haramain Youth Development Programme.' ),
		'hr_phone'                 => array( 'Phone (display)', '' ),
		'hr_email'                 => array( 'Contact email', '' ),
		'hr_hero_title'            => array( 'Homepage hero title', '10 Days of Faith, Learning, Discovery and Friendship' ),
		'hr_hero_text'             => array( 'Homepage hero text', 'A Haramain youth development programme in Makkah and Madinah for UK Muslim students aged 12–15 — returning home with stronger faith, identity, confidence, independence and social responsibility.' ),
		'hr_dates_note'            => array( 'Dates & Prices note', 'Term dates and fees are available once confirmed. Register your interest and we will contact you as soon as they are released.' ),
		'hr_fee_note'              => array( 'What the fee includes (only add confirmed items)', '' ),
		'hr_safeguarding_contact'  => array( 'Safeguarding contact name/role', '' ),
		'hr_term_dates'            => array( 'Term dates (editable)', '' ),
		'hr_fee_amount'            => array( 'Fee amount (editable)', '' ),
		'hr_scholarship_info'      => array( 'Scholarships / bursaries info (editable)', '' ),
		'hr_apply_url'             => array( 'Apply / register-interest URL (leave blank for Contact page)', '' ),
		'hr_deposit_info'          => array( 'Deposit and payment details (editable)', '' ),
	);
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting( $key, array( 'default' => $field[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $field[0], 'section' => 'hr_site', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'hr_customizer' );

/* Editable content types: Historical Sites + FAQs (fall back to client data if empty). */
function hr_post_types() {
	register_post_type( 'historical_site', array(
		'labels' => array( 'name' => 'Historical Sites', 'singular_name' => 'Historical Site' ),
		'public' => true, 'has_archive' => true, 'menu_icon' => 'dashicons-location-alt',
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite' => array( 'slug' => 'historical-site' ), 'show_in_rest' => true,
	) );
	register_taxonomy( 'site_city', 'historical_site', array(
		'labels' => array( 'name' => 'City', 'singular_name' => 'City' ),
		'public' => true, 'hierarchical' => true, 'show_in_rest' => true,
		'rewrite' => array( 'slug' => 'site-city' ),
	) );
	register_post_type( 'hr_faq', array(
		'labels' => array( 'name' => 'FAQs', 'singular_name' => 'FAQ' ),
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-editor-help',
		'supports' => array( 'title', 'editor', 'page-attributes' ), 'show_in_rest' => true,
	) );
}
add_action( 'init', 'hr_post_types' );

/* Create starter pages once on activation. Disable with add_filter('hr_create_pages','__return_false'). */
function hr_activate() {
	if ( ! apply_filters( 'hr_create_pages', true ) ) { return; }
	$pages = array(
		'Home' => '', 'Programme' => 'template-programme.php',
		'Term Dates & Fees' => 'template-dates-prices.php',
		'Historical Sites' => 'template-sites.php',
		'FAQs' => 'template-faqs.php', 'Safeguarding' => '',
		'Contact / Apply' => 'template-contact.php',
		'Privacy Policy' => '',
	);
	$home_id = 0;
	foreach ( $pages as $title => $template ) {
		$existing = get_page_by_title( $title );
		if ( $existing ) { $id = $existing->ID; }
		else {
			$id = wp_insert_post( array( 'post_title' => $title, 'post_type' => 'page', 'post_status' => 'publish', 'post_content' => '' ) );
		}
		if ( $id && $template ) { update_post_meta( $id, '_wp_page_template', $template ); }
		if ( 'Home' === $title ) { $home_id = $id; }
	}
	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hr_activate' );

function hr_apply_url() {
	$url = hr_option( 'hr_apply_url', '' );
	if ( $url ) { return $url; }
	foreach ( array( 'Contact / Apply', 'Admissions' ) as $title ) {
		$page = get_page_by_path( sanitize_title( $title ) );
		if ( ! $page ) { $page = get_page_by_title( $title ); }
		if ( $page ) { return get_permalink( $page ); }
	}
	return home_url( '/contact-apply/' );
}

function hr_excerpt_length() { return 24; }
add_filter( 'excerpt_length', 'hr_excerpt_length' );

/* Enquiry form handler (no plugin needed; requires working wp_mail / SMTP). */
function hr_handle_enquiry() {
	if ( ! isset( $_POST['hr_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hr_nonce'] ) ), 'hr_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', wp_get_referer() ) ); exit;
	}
	if ( ! empty( $_POST['hr_website'] ) ) { wp_safe_redirect( home_url( '/' ) ); exit; } // honeypot
	$name  = sanitize_text_field( wp_unslash( $_POST['parent_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$age   = sanitize_text_field( wp_unslash( $_POST['child_age'] ?? '' ) );
	$msg   = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$to    = hr_option( 'hr_email', get_option( 'admin_email' ) );
	$body  = "Parent/guardian: $name\nEmail: $email\nPhone: $phone\nChild age: $age\n\nMessage:\n$msg";
	$sent  = wp_mail( $to, 'Haramain Retreats enquiry â€” ' . $name, $body, array( 'Reply-To: ' . $email ) );
	wp_safe_redirect( add_query_arg( 'enquiry', $sent ? 'sent' : 'error', wp_get_referer() ) ); exit;
}
add_action( 'admin_post_nopriv_hr_enquiry', 'hr_handle_enquiry' );
add_action( 'admin_post_hr_enquiry', 'hr_handle_enquiry' );

function hr_sites_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'city' => 'makkah' ), $atts );
	$data = hr_default_sites();
	$key  = isset( $data[ $atts['city'] ] ) ? $atts['city'] : 'makkah';
	ob_start();
	echo '<div class="site-grid">';
	foreach ( $data[ $key ]['sites'] as $i => $site ) {
		echo '<article class="site-card"><span>' . esc_html( $i + 1 ) . '</span><h3>' . esc_html( $site ) . '</h3></article>';
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'haramain_sites', 'hr_sites_shortcode' );