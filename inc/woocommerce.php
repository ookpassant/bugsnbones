<?php
/**
 * WooCommerce adjustments for Bugs & Bones.
 *
 * Loaded from functions.php only when WooCommerce is active.
 *
 * Most of this exists because the shop sells one-off specimens rather than
 * stocked goods: almost every frame is the only one of its kind, so the
 * default "In stock" / "Only 1 left" language reads as scarcity marketing
 * when it is simply the truth about a hand-made piece.
 *
 * @package BugsBones
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shop listing: 12 per page, 3 across.
 */
function bugs_bones_loop_columns(): int {
	return 3;
}
add_filter( 'loop_shop_columns', 'bugs_bones_loop_columns', 20 );

function bugs_bones_products_per_page(): int {
	return 12;
}
add_filter( 'loop_shop_per_page', 'bugs_bones_products_per_page', 20 );

/**
 * Four related products in a single row, so the "Similar items" strip matches
 * the one the Square site had.
 */
function bugs_bones_related_products_args( array $args ): array {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'bugs_bones_related_products_args', 20 );

/**
 * Product gallery thumbnails, four across under the main image.
 */
function bugs_bones_gallery_thumbnail_columns(): int {
	return 4;
}
add_filter( 'woocommerce_product_thumbnails_columns', 'bugs_bones_gallery_thumbnail_columns' );

/**
 * Drop the default shop sidebar — the collection reads better full width.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Sale badge: "Sale" rather than a percentage, in the theme's voice.
 */
function bugs_bones_sale_flash(): string {
	return '<span class="onsale">' . esc_html__( 'Reduced', 'bugs-bones' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'bugs_bones_sale_flash', 20 );

/**
 * One-of-a-kind notice.
 *
 * When a product is managed stock with exactly one left, say so in the
 * theme's own words. Specimens genuinely are unique, and telling people
 * plainly avoids the "sold out" disappointment the Square site generated.
 */
function bugs_bones_unique_piece_notice(): void {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	if ( ! $product->managing_stock() || ! $product->is_in_stock() ) {
		return;
	}

	if ( 1 !== (int) $product->get_stock_quantity() ) {
		return;
	}

	printf(
		'<p class="bb-unique-notice"><span class="bb-unique-notice__mark" aria-hidden="true"></span>%s</p>',
		esc_html__( 'One of a kind — once this piece is gone, the next will never be quite the same.', 'bugs-bones' )
	);
}
add_action( 'woocommerce_single_product_summary', 'bugs_bones_unique_piece_notice', 25 );

/**
 * Reassurance under the add-to-cart button: how it ships, and that local
 * collection from Lydney is available.
 *
 * Edit the wording in Appearance > Editor if it changes, or translate it.
 */
function bugs_bones_after_add_to_cart(): void {
	$points = array(
		__( 'Packed by hand in protective boxes — frames travel safely.', 'bugs-bones' ),
		__( 'Tracked UK delivery, or collect free from Lydney.', 'bugs-bones' ),
		__( 'Questions about a piece? Email boneybones10@outlook.com', 'bugs-bones' ),
	);

	echo '<ul class="bb-reassurance">';
	foreach ( $points as $point ) {
		echo '<li>' . esc_html( $point ) . '</li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'bugs_bones_after_add_to_cart', 10 );

/**
 * Breadcrumb separator and wrapper, matched to the theme's typography.
 */
function bugs_bones_breadcrumb_defaults( array $args ): array {
	$args['delimiter']   = '<span class="bb-breadcrumb__sep" aria-hidden="true">/</span>';
	$args['wrap_before'] = '<nav class="woocommerce-breadcrumb bb-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'bugs-bones' ) . '">';
	$args['wrap_after']  = '</nav>';
	$args['home']        = __( 'Home', 'bugs-bones' );

	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'bugs_bones_breadcrumb_defaults' );

/**
 * "Add to basket" rather than "Add to cart" — the shop is British and the
 * Square site used "Basket".
 */
function bugs_bones_add_to_cart_text(): string {
	return __( 'Add to basket', 'bugs-bones' );
}
add_filter( 'woocommerce_product_add_to_cart_text', 'bugs_bones_add_to_cart_text', 20 );
add_filter( 'woocommerce_product_single_add_to_cart_text', 'bugs_bones_add_to_cart_text', 20 );

/**
 * Sold-out pieces: a kinder, more accurate message than "Out of stock".
 */
function bugs_bones_availability_text( string $availability, WC_Product $product ): string {
	if ( ! $product->is_in_stock() ) {
		return __( 'This piece has found a home. Commissions welcome for something similar.', 'bugs-bones' );
	}

	/*
	 * A single unique piece already says "one of a kind" just above, so
	 * WooCommerce's "1 in stock" underneath is noise. Drop it and let the
	 * theme's own notice carry the message.
	 */
	if ( $product->managing_stock() && 1 === (int) $product->get_stock_quantity() ) {
		return '';
	}

	return $availability;
}
add_filter( 'woocommerce_get_availability_text', 'bugs_bones_availability_text', 20, 2 );

/**
 * Tidy the checkout: no company field, and "Notes" prompts for the things
 * this shop actually needs to know.
 */
function bugs_bones_checkout_fields( array $fields ): array {
	if ( isset( $fields['billing']['billing_company'] ) ) {
		unset( $fields['billing']['billing_company'] );
	}

	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['placeholder'] = __( 'Gift message, delivery notes, or a collection time if you are picking up from Lydney.', 'bugs-bones' );
		$fields['order']['order_comments']['label']       = __( 'Order notes', 'bugs-bones' );
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'bugs_bones_checkout_fields' );

/**
 * Use the theme's own placeholder rather than WooCommerce's grey square.
 */
function bugs_bones_placeholder_image( string $src ): string {
	$local = get_template_directory() . '/assets/images/placeholder.svg';

	if ( file_exists( $local ) ) {
		return get_template_directory_uri() . '/assets/images/placeholder.svg';
	}

	return $src;
}
add_filter( 'woocommerce_placeholder_img_src', 'bugs_bones_placeholder_image' );
