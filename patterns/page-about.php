<?php
/**
 * Title: Page — About
 * Slug: bugs-bones/page-about
 * Categories: bugs-bones, page
 * Block Types: core/post-content
 * Post Types: page
 * Description: A ready-made About page: opening statement, the story, how the work is made, and an invitation to commission.
 * Keywords: about, story, studio, maker
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_uri = get_template_directory_uri();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"backgroundColor":"parchment","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-parchment-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
	<p class="bb-kicker has-rule has-specimen-color has-text-color">About</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 4rem)"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
	<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);font-size:clamp(2.5rem, 5vw, 4rem)">A small workshop for small, overlooked things.</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.65"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"specimen"} -->
	<p class="has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:1.25rem;line-height:1.65">Bugs &amp; Bones makes framed entomology, glass domes and bone curiosities from a workshop in Lydney, on the edge of the Forest of Dean.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.8"}}} -->
	<p style="font-size:1.125rem;line-height:1.8">It started the way these things usually do — with picking something up off a path. A hawk moth on a doorstep, perfectly intact. A jaw bone bleached white in a hedgerow. Things most people step over without seeing.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}}} -->
	<p style="line-height:1.8">Put one of those under glass, label it properly and hang it on a wall, and something changes. People stop. They lean in. They ask what it is, and then they tell you about the stag beetle they found as a child and never forgot. That reaction is the whole point of the work.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}}} -->
	<p style="line-height:1.8">Everything is made by hand, in small numbers, and almost nothing is repeated exactly. Wings sit at slightly different angles. Frames get chosen for the specimen rather than the other way round. If you buy a piece, it is the only one like it.</p>
	<!-- /wp:paragraph -->

	<!-- wp:quote {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
	<blockquote class="wp-block-quote" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph -->
	<p>Nothing here was killed to be sold. The craft is in what you do with something after its life is over.</p>
	<!-- /wp:paragraph --></blockquote>
	<!-- /wp:quote -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-bb-frame"} -->
		<figure class="wp-block-image size-large is-style-bb-frame"><img src="<?php echo esc_url( $bb_uri ); ?>/assets/images/story-beetlejuice.jpg" alt="<?php esc_attr_e( 'A beetle arranged inside a glass dome', 'bugs-bones' ); ?>"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-bb-frame"} -->
		<figure class="wp-block-image size-large is-style-bb-frame"><img src="<?php echo esc_url( $bb_uri ); ?>/assets/images/hero-pinning.jpg" alt="<?php esc_attr_e( 'Butterflies pinned out on a setting board', 'bugs-bones' ); ?>"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:pattern {"slug":"bugs-bones/sourcing-process"} /-->
<!-- wp:pattern {"slug":"bugs-bones/commission-cta"} /-->
