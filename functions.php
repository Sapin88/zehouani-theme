<?php
/**
 * Fonctions du thème Zehouani.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function zehouani_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Menu principal', 'zehouani-theme' ),
		'footer'  => __( 'Menu du pied de page', 'zehouani-theme' ),
	) );
}
add_action( 'after_setup_theme', 'zehouani_setup' );

function zehouani_scripts() {
	wp_enqueue_style( 'zehouani-style', get_stylesheet_uri(), array(), '0.1.0' );
}
add_action( 'wp_enqueue_scripts', 'zehouani_scripts' );
