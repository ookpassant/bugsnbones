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

	if ( ! $product->managing_stock() || ! $product->is_in_stock() || bugs_bones_is_multiple( $product ) ) {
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
function bugs_bones_add_to_cart_text( $text = '', $product = null ): string {
	// A sold piece cannot be added to anything; its button just opens the page.
	if ( $product instanceof WC_Product && ! $product->is_in_stock() ) {
		return __( 'Take a look', 'bugs-bones' );
	}

	return __( 'Add to basket', 'bugs-bones' );
}
add_filter( 'woocommerce_product_add_to_cart_text', 'bugs_bones_add_to_cart_text', 20, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', 'bugs_bones_add_to_cart_text', 20, 2 );

/**
 * Sold-out pieces: a kinder, more accurate message than "Out of stock".
 */
function bugs_bones_availability_text( string $availability, WC_Product $product ): string {
	$multiple = bugs_bones_is_multiple( $product );

	if ( ! $product->is_in_stock() ) {
		if ( $multiple ) {
			return __( 'Sold out for now. Get in touch if you would like to know when more are due.', 'bugs-bones' );
		}

		return bugs_bones_recently_sold( $product )
			? __( 'You missed it — this piece has just sold. Commissions welcome for something similar.', 'bugs-bones' )
			: __( 'This piece has found a home. Commissions welcome for something similar.', 'bugs-bones' );
	}

	if ( $product->managing_stock() && 1 === (int) $product->get_stock_quantity() ) {
		/*
		 * A unique piece already says "one of a kind" just above, so
		 * WooCommerce's "1 in stock" underneath is noise. For something made
		 * in batches, the last one is worth pointing out.
		 */
		return $multiple ? __( 'Last one in stock', 'bugs-bones' ) : '';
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

/* -------------------------------------------------------------------------
 * Sold pieces: "You missed it" for a week, then out of the shop.
 *
 * Nearly everything here is a one-off, so "out of stock" really means "sold".
 * (The exceptions, things made in batches, are handled by
 * bugs_bones_is_multiple() and simply show "Sold out for now".)
 * A piece that has just sold stays on show for a week, greyed, with a "You
 * missed it" badge: it shows the shop is alive and nudges people to be
 * quicker next time. After a week it is taken out of the shop, category
 * pages and search. Its own page stays reachable, so old links and anything
 * shared on social media still lead somewhere sensible.
 *
 * It keys off stock status, however that changes: an order on the website,
 * an edit in WordPress, or a sale in Square POS arriving through the sync.
 *
 * If WooCommerce's own "Hide out of stock items from the catalog" setting is
 * on, pieces vanish the moment they sell and none of this is ever seen.
 * ---------------------------------------------------------------------- */

/**
 * Is this something made in batches, rather than a one-off?
 *
 * Most of the shop is one-of-a-kind, and the theme talks about it that way:
 * "One of a kind", "You missed it", gone from the shop a week after it
 * sells. None of that is true of stickers, badges or kits, which sell out
 * and come back. A product counts as a multiple if any of these holds:
 *
 *   - it has ever had more than one in stock (remembered, so it still
 *     counts once the last one has gone);
 *   - it is in the Kits or Accessories category;
 *   - it carries the product tag "multiple".
 */
function bugs_bones_is_multiple( WC_Product $product ): bool {
	$id       = $product->get_id();
	$multiple = (bool) $product->get_meta( '_bb_multiple' );

	if ( ! $multiple && $product->managing_stock() && (int) $product->get_stock_quantity() > 1 ) {
		$multiple = true;
	}

	if ( ! $multiple ) {
		$categories = (array) apply_filters( 'bugs_bones_multiple_categories', array( 'kits', 'accessories' ) );
		$multiple   = has_term( $categories, 'product_cat', $id ) || has_term( 'multiple', 'product_tag', $id );
	}

	return (bool) apply_filters( 'bugs_bones_is_multiple', $multiple, $product );
}

/**
 * Remember that a product has been stocked in quantity.
 *
 * @param WC_Product $product The product whose stock just changed.
 */
function bugs_bones_remember_multiple( $product ): void {
	if ( $product instanceof WC_Product && (int) $product->get_stock_quantity() > 1 && ! $product->get_meta( '_bb_multiple' ) ) {
		update_post_meta( $product->get_id(), '_bb_multiple', 1 );
	}
}
add_action( 'woocommerce_product_set_stock', 'bugs_bones_remember_multiple' );

/**
 * How many days a sold piece stays visible.
 */
function bugs_bones_sold_visible_days(): int {
	return max( 0, (int) apply_filters( 'bugs_bones_sold_visible_days', 7 ) );
}

/**
 * When a piece sold, as a timestamp. 0 if it is in stock.
 */
function bugs_bones_sold_at( WC_Product $product ): int {
	if ( $product->is_in_stock() ) {
		return 0;
	}

	$sold = (int) $product->get_meta( '_bb_sold_at' );

	if ( ! $sold ) {
		// Sold before this theme was keeping track: the last change is the best guess.
		$modified = $product->get_date_modified();
		$sold     = $modified ? $modified->getTimestamp() : time();
	}

	return $sold;
}

function bugs_bones_recently_sold( WC_Product $product ): bool {
	if ( bugs_bones_is_multiple( $product ) ) {
		return false; // Sold out, not gone for good.
	}

	$sold = bugs_bones_sold_at( $product );

	return $sold && $sold > time() - bugs_bones_sold_visible_days() * DAY_IN_SECONDS;
}

/**
 * Note the moment a piece sells, and undo everything if it is restocked.
 *
 * @param int        $product_id Product ID.
 * @param string     $status     New stock status.
 * @param WC_Product $product    The product.
 */
function bugs_bones_track_sold( $product_id, $status, $product = null ): void {
	$product_id = (int) $product_id;

	if ( 'outofstock' === $status ) {
		if ( ! get_post_meta( $product_id, '_bb_sold_at', true ) ) {
			update_post_meta( $product_id, '_bb_sold_at', time() );
		}
		return;
	}

	delete_post_meta( $product_id, '_bb_sold_at' );

	// Back in stock: put it back in the shop, but only if it was this code that hid it.
	if ( get_post_meta( $product_id, '_bb_hidden_when_sold', true ) ) {
		delete_post_meta( $product_id, '_bb_hidden_when_sold' );

		$fresh = wc_get_product( $product_id );
		if ( $fresh && 'hidden' === $fresh->get_catalog_visibility() ) {
			$fresh->set_catalog_visibility( 'visible' );
			$fresh->save();
		}
	}
}
add_action( 'woocommerce_product_set_stock_status', 'bugs_bones_track_sold', 10, 3 );

/**
 * Take pieces that sold more than a week ago out of the shop.
 *
 * Runs at most once an hour, at the start of an ordinary page load rather
 * than on WordPress's scheduler: the scheduler only fires after a visit, so
 * the visitor who triggered it would still be shown the stale shop.
 */
function bugs_bones_hide_long_sold(): void {
	if ( get_transient( 'bugs_bones_sold_sweep' ) ) {
		return;
	}
	set_transient( 'bugs_bones_sold_sweep', 1, HOUR_IN_SECONDS );

	$cutoff = time() - bugs_bones_sold_visible_days() * DAY_IN_SECONDS;
	$sold   = wc_get_products( array(
		'status'       => 'publish',
		'stock_status' => 'outofstock',
		'visibility'   => 'visible',
		'limit'        => 200,
	) );

	foreach ( $sold as $product ) {
		if ( bugs_bones_is_multiple( $product ) ) {
			continue; // Things made in batches wait in the shop for their restock.
		}

		if ( ! $product->get_meta( '_bb_sold_at' ) ) {
			// Pin the best-guess date down, so later edits or syncs cannot keep moving it.
			update_post_meta( $product->get_id(), '_bb_sold_at', bugs_bones_sold_at( $product ) );
		}

		if ( bugs_bones_sold_at( $product ) <= $cutoff ) {
			$product->set_catalog_visibility( 'hidden' );
			$product->update_meta_data( '_bb_hidden_when_sold', 1 );
			$product->save();
		}
	}
}
add_action( 'wp_loaded', 'bugs_bones_hide_long_sold' );

/**
 * The badge, on product cards and on the product's own page.
 */
function bugs_bones_missed_it_badge(): void {
	global $product;

	if ( ! $product instanceof WC_Product || $product->is_in_stock() ) {
		return;
	}

	if ( bugs_bones_is_multiple( $product ) ) {
		echo '<span class="bb-missed bb-missed--soldout">' . esc_html__( 'Sold out for now', 'bugs-bones' ) . '</span>';
	} elseif ( bugs_bones_recently_sold( $product ) ) {
		echo '<span class="bb-missed">' . esc_html__( 'You missed it', 'bugs-bones' ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'bugs_bones_missed_it_badge', 9 );
add_action( 'woocommerce_before_single_product_summary', 'bugs_bones_missed_it_badge', 9 );
