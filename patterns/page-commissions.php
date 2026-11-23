<?php
/**
 * Title: Page — Commissions
 * Slug: bugs-bones/page-commissions
 * Categories: bugs-bones, page, contact
 * Block Types: core/post-content
 * Post Types: page
 * Description: A commissions page with what is possible, rough prices, how it works, and a place to drop in a quote form.
 * Keywords: commission, custom, bespoke, quote, enquiry
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_steps = array(
	array( __( 'Tell us the idea', 'bugs-bones' ), __( 'A species, a colour, a room it has to suit, a budget. Photographs of the space help more than you would think.', 'bugs-bones' ) ),
	array( __( 'You get an honest answer', 'bugs-bones' ), __( 'What is possible, what it will cost and roughly how long. Some species cannot be sourced ethically, and you will be told so.', 'bugs-bones' ) ),
	array( __( 'Half now, half on approval', 'bugs-bones' ), __( 'A deposit covers the specimen and frame. You see photographs before the piece is sealed, and nothing is final until you are happy.', 'bugs-bones' ) ),
	array( __( 'Posted or collected', 'bugs-bones' ), __( 'Most commissions take two to four weeks. Longer if a particular specimen has to be found.', 'bugs-bones' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"backgroundColor":"parchment","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-parchment-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
	<p class="bb-kicker has-rule has-specimen-color has-text-color">Commissions</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 4rem)"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
	<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);font-size:clamp(2.5rem, 5vw, 4rem)">Ask for something made for you.</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.65"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"specimen"} -->
	<p class="has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:1.25rem;line-height:1.65">Memorial pieces, wedding and anniversary gifts, a species that means something to you, or a frame built to fit an awkward wall. Quotes are free and there is no obligation after one.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">How it works</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
	<?php
	$bb_i = 0;
	foreach ( $bb_steps as $bb_step ) :
		++$bb_i;
		?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"#14110d1f","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group" style="border-top-color:#14110d1f;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem","letterSpacing":"0.2em","fontWeight":"500"},"color":{"text":"#8E3B2C"}}} -->
			<p class="has-text-color" style="color:#8E3B2C;font-size:0.8125rem;font-weight:500;letter-spacing:0.2em">0<?php echo (int) $bb_i; ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0.4rem"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.25rem"}}} -->
				<h3 class="wp-block-heading" style="font-size:1.25rem"><?php echo esc_html( $bb_step[0] ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.75"}},"textColor":"specimen"} -->
				<p class="has-specimen-color has-text-color" style="line-height:1.75"><?php echo esc_html( $bb_step[1] ); ?></p>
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

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"bone","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"level":2,"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Get a quote</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.75"}},"textColor":"specimen"} -->
	<p class="has-text-align-center has-specimen-color has-text-color" style="line-height:1.75">Tell us what you have in mind and you will get a reply within a couple of days.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|40"}},"border":{"width":"1px","color":"#14110d1f"}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"34rem"}} -->
	<div class="wp-block-group has-border-color has-white-background-color has-background" style="border-color:#14110d1f;border-width:1px;margin-top:var(--wp--preset--spacing--40);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}},"textColor":"specimen"} -->
		<p class="has-text-align-center has-specimen-color has-text-color" style="font-size:0.9375rem;line-height:1.7"><strong>Add your form here.</strong> Install a form plugin, build a form with the fields Name, Email, Phone, What you have in mind, and Budget, then replace this paragraph with that plugin's block or shortcode.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.9375rem"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
		<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--30);font-size:0.9375rem">Or email <a href="mailto:boneybones10@outlook.com">boneybones10@outlook.com</a> directly.</p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
