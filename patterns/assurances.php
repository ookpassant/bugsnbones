<?php
/**
 * Title: Assurances — delivery, collection, packing
 * Slug: bugs-bones/assurances
 * Categories: bugs-bones, text
 * Description: A quiet strip of four practical promises, for the foot of the homepage or a product page.
 * Keywords: delivery, shipping, collection, returns, trust
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_points = array(
	array(
		'head' => __( 'Packed like glass, because it is', 'bugs-bones' ),
		'body' => __( 'Double-boxed with corner protection. If a frame arrives damaged, it is replaced or refunded — send a photo and that is the end of it.', 'bugs-bones' ),
	),
	array(
		'head' => __( 'Tracked UK delivery', 'bugs-bones' ),
		'body' => __( 'Free on orders over £50. Most pieces are posted within two working days; commissions take longer and you will be told how long.', 'bugs-bones' ),
	),
	array(
		'head' => __( 'Collect from Lydney', 'bugs-bones' ),
		'body' => __( 'Choose collection at checkout and pick up free of charge, by arrangement. Please email before travelling.', 'bugs-bones' ),
	),
	array(
		'head' => __( 'Ask anything first', 'bugs-bones' ),
		'body' => __( 'Want a closer photo, exact dimensions, or to know whether a piece suits a child’s room? Email and you will get a straight answer.', 'bugs-bones' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"bone","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:separator {"className":"is-style-bb-dotted"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-bb-dotted"/>
	<!-- /wp:separator -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
	<div class="wp-block-group">
	<?php foreach ( $bb_points as $bb_point ) : ?>

		<!-- wp:group {"style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.0625rem","lineHeight":"1.35"}}} -->
			<h3 class="wp-block-heading" style="font-size:1.0625rem;line-height:1.35"><?php echo esc_html( $bb_point['head'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="font-size:0.9375rem;line-height:1.7"><?php echo esc_html( $bb_point['body'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
