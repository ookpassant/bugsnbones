<?php
/**
 * Bugs & Bones — theme functions.
 *
 * A block theme, so most of the design lives in theme.json and the templates.
 * This file only wires up the things a block theme still needs PHP for:
 * stylesheets, WooCommerce support, custom block styles and pattern
 * categories.
 *
 * @package BugsBones
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BUGS_BONES_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function bugs_bones_setup(): void {
	load_theme_textdomain( 'bugs-bones', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// The editor should look like the front end.
	add_editor_style( array( 'style.css', 'assets/css/woocommerce.css' ) );

	/*
	 * WooCommerce.
	 *
	 * The gallery features need explicit opt-in or the product page falls back
	 * to a plain stack of images — poor for specimens, where people want to
	 * look closely at wing detail and frame condition.
	 */
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 1200,
		'product_grid'          => array(
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 3,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'bugs_bones_setup' );

/**
 * Front-end stylesheets.
 *
 * Core does not reliably enqueue a block theme's style.css across versions,
 * so it is enqueued here, guarded so it can never load twice.
 */
function bugs_bones_enqueue_styles(): void {
	if ( ! wp_style_is( 'bugs-bones-style', 'enqueued' ) ) {
		wp_enqueue_style(
			'bugs-bones-style',
			get_stylesheet_uri(),
			array(),
			BUGS_BONES_VERSION
		);
	}

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'bugs-bones-woocommerce',
			get_template_directory_uri() . '/assets/css/woocommerce.css',
			array( 'bugs-bones-style' ),
			BUGS_BONES_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'bugs_bones_enqueue_styles' );

/**
 * Custom block styles.
 *
 * Registered in PHP rather than hard-coded into patterns so they appear as
 * named options in the editor sidebar and can be applied to any block.
 */
function bugs_bones_register_block_styles(): void {
	register_block_style( 'core/button', array(
		'name'  => 'bb-link',
		'label' => __( 'Quiet link', 'bugs-bones' ),
	) );

	register_block_style( 'core/separator', array(
		'name'  => 'bb-dotted',
		'label' => __( 'Dotted rule', 'bugs-bones' ),
	) );

	register_block_style( 'core/separator', array(
		'name'  => 'bb-hairline',
		'label' => __( 'Hairline', 'bugs-bones' ),
	) );

	register_block_style( 'core/image', array(
		'name'  => 'bb-frame',
		'label' => __( 'Mounted frame', 'bugs-bones' ),
	) );

	register_block_style( 'core/group', array(
		'name'  => 'bb-frame',
		'label' => __( 'Mounted frame', 'bugs-bones' ),
	) );
}
add_action( 'init', 'bugs_bones_register_block_styles' );

/**
 * Pattern category, so the theme's sections group together in the inserter.
 */
function bugs_bones_register_pattern_category(): void {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category( 'bugs-bones', array(
		'label'       => __( 'Bugs & Bones', 'bugs-bones' ),
		'description' => __( 'Sections built for the Bugs & Bones shop.', 'bugs-bones' ),
	) );
}
add_action( 'init', 'bugs_bones_register_pattern_category', 9 );

/**
 * The mounted-frame image style needs a wrapper class on the figure.
 */
function bugs_bones_frame_style_class( string $block_content, array $block ): string {
	if ( empty( $block['attrs']['className'] ) ) {
		return $block_content;
	}

	if ( false === strpos( $block['attrs']['className'], 'is-style-bb-frame' ) ) {
		return $block_content;
	}

	return str_replace( 'is-style-bb-frame', 'is-style-bb-frame bb-frame', $block_content );
}
add_filter( 'render_block_core/image', 'bugs_bones_frame_style_class', 10, 2 );
add_filter( 'render_block_core/group', 'bugs_bones_frame_style_class', 10, 2 );

/**
 * Load WooCommerce-specific adjustments only when the plugin is active, so
 * the theme still works (as a brochure site) if WooCommerce is switched off.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require_once get_template_directory() . '/inc/woocommerce.php';
}
