<?php
/**
 * Title: Reviews — what people say
 * Slug: bugs-bones/reviews
 * Categories: bugs-bones, testimonials, text
 * Description: Three quote cards for customer reviews, set like specimen labels.
 * Keywords: reviews, testimonials, quotes, feedback, stars
 * Viewport width: 1400
 *
 * The quotes below are PLACEHOLDERS, written so they cannot be mistaken for
 * real customer words. Replace them with genuine reviews — the Facebook page
 * and Square order feedback are the obvious sources — before the site goes
 * live. Publishing invented reviews as if they were real is both dishonest
 * and, in the UK, a breach of consumer protection law.
 *
 * Once real WooCommerce reviews start arriving, this whole section can be
 * swapped for the live "All Reviews" block. The README explains how.
 *
 * @package BugsBones
 */

$bb_reviews = array(
	array(
		'quote'  => __( 'Paste a real review here. Two or three lines works best — the ones that mention how a piece looked when it was unwrapped are the most persuasive.', 'bugs-bones' ),
		'name'   => __( 'Customer name', 'bugs-bones' ),
		'detail' => __( 'Piece they bought', 'bugs-bones' ),
	),
	array(
		'quote'  => __( 'A second real review goes here. Reviews that answer a worry — whether it arrived safely, whether it suited a child’s room — do more work than general praise.', 'bugs-bones' ),
		'name'   => __( 'Customer name', 'bugs-bones' ),
		'detail' => __( 'Piece they bought', 'bugs-bones' ),
	),
	array(
		'quote'  => __( 'A third real review here. If someone has commissioned a piece, their words are worth putting in this last slot.', 'bugs-bones' ),
		'name'   => __( 'Customer name', 'bugs-bones' ),
		'detail' => __( 'Commission', 'bugs-bones' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"bone","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
		<p class="bb-kicker has-rule has-specimen-color has-text-color">What people say</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Sent to people who stop and look</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"22rem"}} -->
	<div class="wp-block-group">
	<?php foreach ( $bb_reviews as $bb_review ) : ?>

		<!-- wp:group {"className":"bb-review","style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"width":"1px","color":"#14110d1f"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
		<div class="wp-block-group bb-review has-border-color has-white-background-color has-background" style="border-color:#14110d1f;border-width:1px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">

			<!-- wp:paragraph {"className":"bb-stars"} -->
			<p class="bb-stars"><span aria-hidden="true">★★★★★</span><span class="screen-reader-text"><?php esc_html_e( 'Rated 5 out of 5', 'bugs-bones' ); ?></span></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.6","fontStyle":"italic","fontWeight":"400"}},"fontFamily":"heading"} -->
			<p class="has-heading-font-family" style="font-size:1.125rem;font-style:italic;font-weight:400;line-height:1.6">“<?php echo esc_html( $bb_review['quote'] ); ?>”</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0.2rem","padding":{"top":"var:preset|spacing|20"}},"border":{"top":{"color":"#14110d14","width":"1px"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group" style="border-top-color:#14110d14;border-top-width:1px;padding-top:var(--wp--preset--spacing--20)">
				<!-- wp:paragraph {"className":"bb-kicker"} -->
				<p class="bb-kicker"><?php echo esc_html( $bb_review['name'] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem","fontStyle":"italic"}},"textColor":"specimen"} -->
				<p class="has-specimen-color has-text-color" style="font-size:0.9375rem;font-style:italic"><?php echo esc_html( $bb_review['detail'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
