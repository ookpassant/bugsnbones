<?php
/**
 * Title: Where specimens come from — numbered steps
 * Slug: bugs-bones/sourcing-process
 * Categories: bugs-bones, text
 * Description: A dark band explaining sourcing and the making process in four numbered steps.
 * Keywords: ethics, sourcing, process, how it is made, about
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_steps = array(
	array(
		'n'    => '01',
		'head' => __( 'Nothing is killed for this', 'bugs-bones' ),
		'body' => __( 'Specimens come from captive-bred stock, licensed breeders and insects that reached the end of a natural life. Bones are found, or sourced from animals that died of natural causes.', 'bugs-bones' ),
	),
	array(
		'n'    => '02',
		'head' => __( 'Relaxed and set by hand', 'bugs-bones' ),
		'body' => __( 'A dried insect is brittle. Each one spends days in a humidity chamber until the wings move again, then is pinned out on a setting board and left to dry in position.', 'bugs-bones' ),
	),
	array(
		'n'    => '03',
		'head' => __( 'Mounted to last', 'bugs-bones' ),
		'body' => __( 'Pieces are mounted on acid-free board in a sealed frame or dome, so colours hold and nothing gets in. Keep it out of direct sunlight and it will outlive all of us.', 'bugs-bones' ),
	),
	array(
		'n'    => '04',
		'head' => __( 'Named properly', 'bugs-bones' ),
		'body' => __( 'Everything is labelled with its common and scientific name, because a thing is easier to love once you know what to call it.', 'bugs-bones' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"shadowbox","textColor":"bone","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-bone-color has-shadowbox-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bb-kicker has-rule","style":{"color":{"text":"#b2a795"}}} -->
		<p class="bb-kicker has-rule has-text-color" style="color:#b2a795">Honest about the material</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"style":{"color":{"text":"#FAF6EE"}}} -->
		<h2 class="wp-block-heading has-text-color" style="color:#FAF6EE">The question everybody asks first</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"bb-measure","style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.75"},"color":{"text":"#c9c0b0"},"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
		<p class="bb-measure has-text-color" style="color:#c9c0b0;margin-top:var(--wp--preset--spacing--20);font-size:1.125rem;line-height:1.75">It is a fair question, and the answer should be easy to find rather than buried in an FAQ. So here it is, start to finish.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group">
	<?php foreach ( $bb_steps as $bb_step ) : ?>

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"#FAF6EE3d","width":"1px"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="border-top-color:#FAF6EE3d;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)">

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem","letterSpacing":"0.2em","fontWeight":"500"},"color":{"text":"#B07A2E"}}} -->
			<p class="has-text-color" style="color:#B07A2E;font-size:0.8125rem;font-weight:500;letter-spacing:0.2em"><?php echo esc_html( $bb_step['n'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.25"},"color":{"text":"#FAF6EE"}}} -->
			<h3 class="wp-block-heading has-text-color" style="color:#FAF6EE;font-size:1.25rem;line-height:1.25"><?php echo esc_html( $bb_step['head'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"},"color":{"text":"#c9c0b0"}}} -->
			<p class="has-text-color" style="color:#c9c0b0;font-size:0.9375rem;line-height:1.7"><?php echo esc_html( $bb_step['body'] ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
