<?php
/**
 * Title: Hero — specimen label
 * Slug: bugs-bones/hero
 * Categories: bugs-bones, banner, featured
 * Description: Full-bleed workbench photograph with the shop's promise set in a specimen-label card.
 * Keywords: hero, banner, header, intro
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_uri = get_template_directory_uri();
?>
<!-- wp:cover {"url":"<?php echo esc_url( $bb_uri ); ?>/assets/images/hero-pinning.jpg","dimRatio":20,"customOverlayColor":"#14110D","isUserOverlayColor":true,"minHeight":88,"minHeightUnit":"vh","contentPosition":"center left","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40);min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-20 has-background-dim" style="background-color:#14110D"></span><img class="wp-block-cover__image-background" alt="Butterflies being set and pinned on a workbench" src="<?php echo esc_url( $bb_uri ); ?>/assets/images/hero-pinning.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

	<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"40rem","justifyContent":"left"}} -->
	<div class="wp-block-group">

		<!-- wp:group {"className":"bb-pin","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"width":"1px","color":"#00000014"},"shadow":"var:preset|shadow|lifted"},"backgroundColor":"bone","textColor":"ink","layout":{"type":"constrained"}} -->
		<div class="wp-block-group bb-pin has-border-color has-ink-color has-bone-background-color has-text-color has-background" style="border-color:#00000014;border-width:1px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);box-shadow:var(--wp--preset--shadow--lifted)">

			<!-- wp:paragraph {"className":"bb-kicker has-rule","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-rule has-specimen-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30)">Entomology &amp; curiosities · Est. Lydney</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.75rem)","lineHeight":"1.02"}}} -->
			<h1 class="wp-block-heading" style="font-size:clamp(2.5rem, 5vw, 3.75rem);line-height:1.02">Turning the overlooked into something beautiful.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.0625rem","lineHeight":"1.75"}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="font-size:1.0625rem;line-height:1.75">Moths, beetles, butterflies and bones — set, pinned and framed by hand in the Forest of Dean. Every piece is a small cabinet of curiosity, and almost every one is the only one of its kind.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/">Shop the collection</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/commissions/">Commission a piece</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
