<?php
/**
 * Title: Browse the collection — category tiles
 * Slug: bugs-bones/collection-grid
 * Categories: bugs-bones, call-to-action
 * Description: A grid of linked tiles, one per product category, each captioned like a drawer in a collection cabinet.
 * Keywords: categories, collection, shop, grid
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_uri = get_template_directory_uri();

$bb_tiles = array(
	array(
		'name'  => __( 'Butterflies', 'bugs-bones' ),
		'note'  => __( 'British &amp; exotic, framed', 'bugs-bones' ),
		'url'   => '/product-category/butterflies/',
		'image' => 'cat-butterflies.jpg',
		'alt'   => __( 'A blue butterfly mounted in a small black shadow-box frame', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Moths', 'bugs-bones' ),
		'note'  => __( 'Hawk moths &amp; natives', 'bugs-bones' ),
		'url'   => '/product-category/moths/',
		'image' => 'cat-moths.jpg',
		'alt'   => __( "A Death's Head hawk moth in a large frame", 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Beetles', 'bugs-bones' ),
		'note'  => __( 'Iridescence under glass', 'bugs-bones' ),
		'url'   => '/product-category/beetles/',
		'image' => 'cat-beetles.jpg',
		'alt'   => __( 'A longhorn beetle mounted on a white mount in a black frame', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Bones', 'bugs-bones' ),
		'note'  => __( 'Teeth, jaws &amp; skulls', 'bugs-bones' ),
		'url'   => '/product-category/bones/',
		'image' => 'cat-bones.jpg',
		'alt'   => __( 'Fox teeth set in small gilded frames', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Domes', 'bugs-bones' ),
		'note'  => __( 'Glass cloches, big and small', 'bugs-bones' ),
		'url'   => '/product-category/domes/',
		'image' => 'cat-domes.jpg',
		'alt'   => __( 'Two miniature glass domes holding butterfly wings on moss', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Insects, spiders &amp; scorpions', 'bugs-bones' ),
		'note'  => __( 'For the braver shelf', 'bugs-bones' ),
		'url'   => '/product-category/other-insects-spiders-scorpions/',
		'image' => 'cat-insects.jpg',
		'alt'   => __( 'A trilobite beetle mounted in a small frame', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Kits', 'bugs-bones' ),
		'note'  => __( 'Dissect, discover, learn', 'bugs-bones' ),
		'url'   => '/product-category/kits/',
		'image' => 'cat-kits.jpg',
		'alt'   => __( 'An owl pellet dissection kit laid out with its tools', 'bugs-bones' ),
	),
	array(
		'name'  => __( 'Accessories', 'bugs-bones' ),
		'note'  => __( 'Badges, pins &amp; small things', 'bugs-bones' ),
		'url'   => '/product-category/accessories/',
		'image' => 'cat-accessories.jpg',
		'alt'   => __( 'A wooden beetle badge', 'bugs-bones' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"bone","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
		<p class="bb-kicker has-rule has-specimen-color has-text-color">The drawers</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Browse the collection</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
	<div class="wp-block-group">
	<?php foreach ( $bb_tiles as $bb_tile ) : ?>

		<!-- wp:cover {"url":"<?php echo esc_url( $bb_uri . '/assets/images/' . $bb_tile['image'] ); ?>","alt":<?php echo wp_json_encode( $bb_tile['alt'] ); ?>,"dimRatio":100,"customGradient":"linear-gradient(180deg,rgba(20,17,13,0) 0%,rgba(20,17,13,0.06) 48%,rgba(20,17,13,0.74) 100%)","isUserOverlayColor":true,"minHeight":340,"contentPosition":"bottom left","className":"bb-category-tile","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-cover has-custom-content-position is-position-bottom-left bb-category-tile" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30);min-height:340px"><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $bb_tile['alt'] ); ?>" src="<?php echo esc_url( $bb_uri . '/assets/images/' . $bb_tile['image'] ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(180deg,rgba(20,17,13,0) 0%,rgba(20,17,13,0.06) 48%,rgba(20,17,13,0.74) 100%)"></span><div class="wp-block-cover__inner-container">

			<!-- wp:group {"style":{"spacing":{"blockGap":"0.35rem"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.375rem","lineHeight":"1.15"},"color":{"text":"#FAF6EE"}}} -->
				<h3 class="wp-block-heading has-text-color" style="color:#FAF6EE;font-size:1.375rem;line-height:1.15"><a class="bb-tile-link" href="<?php echo esc_url( $bb_tile['url'] ); ?>"><?php echo wp_kses_post( $bb_tile['name'] ); ?></a></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"bb-kicker","style":{"color":{"text":"#d8cfc0"}}} -->
				<p class="bb-kicker has-text-color" style="color:#d8cfc0"><?php echo wp_kses_post( $bb_tile['note'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

		</div></div>
		<!-- /wp:cover -->

	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
