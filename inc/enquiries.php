<?php
/**
 * Enquiry forms: the contact form and the commission quote form.
 *
 * Built into the theme so there is no form plugin to install, configure or
 * keep updated, and so every enquiry is kept in WordPress as well as emailed.
 * A commission enquiry lost to a spam folder is lost income, so the email is
 * treated as a notification and the copy under "Enquiries" as the record.
 *
 * SPAM FILTERING works in layers, cheapest first. None needs a third-party
 * account; two optional ones switch on by themselves when available.
 *
 *   Refused outright (the sender is told to try again, so a real person who
 *   somehow trips one is never silently ignored):
 *     - no valid signed token: the form was never actually loaded
 *     - too many enquiries from one address in ten minutes
 *     - the Cloudflare Turnstile check failed (only if keys are configured)
 *
 *   Scored, and held back rather than emailed once the score reaches 3.
 *   Held enquiries sit under Enquiries > Held as spam for 30 days and can
 *   be released with one click, so a false alarm costs nothing:
 *     - hidden "leave this empty" field was filled in
 *     - sent within three seconds of the page being built
 *     - no sign of a real browser interacting with the form
 *     - links, link markup, or a web address where a name should be
 *     - words on the site's Disallowed Comment Keys list
 *     - the same message sent again within a day
 *     - Akismet calls it spam (only if the Akismet plugin is set up)
 *
 * The honeypot and the timer hold rather than refuse on purpose: browser
 * autofill occasionally fills hidden fields, and nobody should lose a
 * customer to that.
 *
 * @package BugsBones
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Seconds a person plausibly needs before a form can be submitted. */
const BUGS_BONES_ENQUIRY_MIN_SECONDS = 3;

/** How long a form stays valid after the page was built (allows for page caches). */
const BUGS_BONES_ENQUIRY_MAX_AGE = 604800; // 7 days.

/** Accepted submissions per address per ten minutes. */
const BUGS_BONES_ENQUIRY_RATE_LIMIT = 5;

/** Score at which an enquiry is held instead of emailed. */
const BUGS_BONES_ENQUIRY_HOLD_AT = 3;

/**
 * The forms the theme offers.
 *
 * @return array<string, array<string, mixed>>
 */
function bugs_bones_enquiry_types(): array {
	return array(
		'contact'    => array(
			'label'         => __( 'General enquiry', 'bugs-bones' ),
			'message_label' => __( 'Your message', 'bugs-bones' ),
			'button'        => __( 'Send message', 'bugs-bones' ),
			'budget'        => false,
			'thanks'        => __( 'Thank you — your message has been sent. You will get a reply by email, usually within a couple of days.', 'bugs-bones' ),
		),
		'commission' => array(
			'label'         => __( 'Commission enquiry', 'bugs-bones' ),
			'message_label' => __( 'What do you have in mind?', 'bugs-bones' ),
			'button'        => __( 'Ask for a quote', 'bugs-bones' ),
			'budget'        => true,
			'thanks'        => __( 'Thank you — your idea has been sent. You will get an honest answer by email, usually within a couple of days.', 'bugs-bones' ),
		),
	);
}

/* -------------------------------------------------------------------------
 * Storage
 * ---------------------------------------------------------------------- */

/**
 * Enquiries are a private post type: visible to administrators only, never
 * on the public site, in search, or in the REST API.
 */
function bugs_bones_enquiry_register(): void {
	$admin_only = 'manage_options';

	register_post_type( 'bb_enquiry', array(
		'labels'              => array(
			'name'               => __( 'Enquiries', 'bugs-bones' ),
			'singular_name'      => __( 'Enquiry', 'bugs-bones' ),
			'menu_name'          => __( 'Enquiries', 'bugs-bones' ),
			'edit_item'          => __( 'Enquiry', 'bugs-bones' ),
			'search_items'       => __( 'Search enquiries', 'bugs-bones' ),
			'not_found'          => __( 'No enquiries yet.', 'bugs-bones' ),
			'not_found_in_trash' => __( 'No enquiries in the bin.', 'bugs-bones' ),
			'all_items'          => __( 'All enquiries', 'bugs-bones' ),
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'menu_position'       => 26,
		'menu_icon'           => 'dashicons-email-alt',
		'supports'            => array( 'title' ),
		'map_meta_cap'        => false,
		'capabilities'        => array(
			'edit_post'              => $admin_only,
			'read_post'              => $admin_only,
			'delete_post'            => $admin_only,
			'edit_posts'             => $admin_only,
			'edit_others_posts'      => $admin_only,
			'edit_private_posts'     => $admin_only,
			'edit_published_posts'   => $admin_only,
			'publish_posts'          => $admin_only,
			'read_private_posts'     => $admin_only,
			'delete_posts'           => $admin_only,
			'delete_private_posts'   => $admin_only,
			'delete_published_posts' => $admin_only,
			'delete_others_posts'    => $admin_only,
			'create_posts'           => 'do_not_allow',
		),
	) );

	register_post_status( 'bb_spam', array(
		'label'                     => __( 'Held as spam', 'bugs-bones' ),
		'public'                    => false,
		'internal'                  => false,
		'protected'                 => true,
		'exclude_from_search'       => true,
		'show_in_admin_all_list'    => false,
		'show_in_admin_status_list' => true,
		/* translators: %s: number of enquiries. */
		'label_count'               => _n_noop( 'Held as spam <span class="count">(%s)</span>', 'Held as spam <span class="count">(%s)</span>', 'bugs-bones' ),
	) );
}
add_action( 'init', 'bugs_bones_enquiry_register' );

/* -------------------------------------------------------------------------
 * Tokens
 * ---------------------------------------------------------------------- */

/**
 * A signed timestamp. It proves the form was served by this site, and when.
 *
 * Deliberately not a WordPress nonce: nonces are tied to a 12-24 hour tick
 * and a logged-in user, and expire unpredictably on cached pages.
 */
function bugs_bones_enquiry_token( string $type, ?int $time = null ): string {
	$time = $time ?? time();

	return $time . '.' . substr( hash_hmac( 'sha256', $time . '|' . $type, wp_salt( 'nonce' ) ), 0, 24 );
}

/**
 * Age of a token in seconds, or null if it is not one of ours.
 */
function bugs_bones_enquiry_token_age( string $token, string $type ): ?int {
	if ( ! preg_match( '/^(\d{9,11})\.[a-f0-9]{24}$/', $token, $m ) ) {
		return null;
	}

	if ( ! hash_equals( bugs_bones_enquiry_token( $type, (int) $m[1] ), $token ) ) {
		return null;
	}

	return time() - (int) $m[1];
}

/**
 * What the browser script writes into the form once somebody touches it.
 */
function bugs_bones_enquiry_js_proof( string $token ): string {
	return strrev( (string) substr( $token, (int) strpos( $token, '.' ) + 1 ) );
}

/* -------------------------------------------------------------------------
 * Handling a submission
 * ---------------------------------------------------------------------- */

/**
 * Where enquiries are emailed. Settings > General has a field for it.
 */
function bugs_bones_enquiry_recipient(): string {
	$email = (string) get_option( 'bugs_bones_enquiry_email', '' );

	if ( ! is_email( $email ) ) {
		$email = (string) get_option( 'admin_email' );
	}

	return (string) apply_filters( 'bugs_bones_enquiry_recipient', $email );
}

/**
 * The sender's address, for rate limiting and the optional spam services.
 * Only REMOTE_ADDR is trusted; forwarded-for headers are trivially forged.
 */
function bugs_bones_enquiry_ip(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	return (string) apply_filters( 'bugs_bones_enquiry_ip', $ip );
}

/**
 * Turnstile is used only when both keys are defined in wp-config.php.
 */
function bugs_bones_enquiry_turnstile_enabled(): bool {
	return defined( 'BUGS_BONES_TURNSTILE_SITE_KEY' ) && defined( 'BUGS_BONES_TURNSTILE_SECRET_KEY' )
		&& BUGS_BONES_TURNSTILE_SITE_KEY && BUGS_BONES_TURNSTILE_SECRET_KEY;
}

/**
 * Ask Cloudflare whether the Turnstile challenge was passed.
 *
 * @return bool|null True passed, false failed, null if Cloudflare could not be reached.
 */
function bugs_bones_enquiry_turnstile_passed( string $response, string $ip ): ?bool {
	if ( '' === $response ) {
		return false;
	}

	$result = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
		'timeout' => 8,
		'body'    => array(
			'secret'   => BUGS_BONES_TURNSTILE_SECRET_KEY,
			'response' => $response,
			'remoteip' => $ip,
		),
	) );

	if ( is_wp_error( $result ) || 200 !== wp_remote_retrieve_response_code( $result ) ) {
		return null;
	}

	$data = json_decode( (string) wp_remote_retrieve_body( $result ), true );

	return is_array( $data ) && ! empty( $data['success'] );
}

/**
 * Ask Akismet, if the plugin is installed and has a key.
 */
function bugs_bones_enquiry_akismet_says_spam( array $values, string $ip ): bool {
	if ( ! class_exists( 'Akismet' ) || ! method_exists( 'Akismet', 'http_post' ) || ! Akismet::get_api_key() ) {
		return false;
	}

	$query = array(
		'blog'                 => home_url(),
		'blog_lang'            => get_locale(),
		'blog_charset'         => get_option( 'blog_charset' ),
		'user_ip'              => $ip,
		'user_agent'           => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
		'referrer'             => isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '',
		'comment_type'         => 'contact-form',
		'comment_author'       => $values['name'],
		'comment_author_email' => $values['email'],
		'comment_content'      => $values['message'],
	);

	$response = Akismet::http_post( Akismet::build_query( $query ), 'comment-check' );

	return is_array( $response ) && isset( $response[1] ) && 'true' === trim( (string) $response[1] );
}

/**
 * Score a submission. Returns the reasons it looks like spam, each with a weight.
 *
 * @return array<string, int> Reason => weight.
 */
function bugs_bones_enquiry_signals( array $values, array $raw, ?int $token_age, string $ip ): array {
	$signals = array();
	$message = $values['message'];

	if ( '' !== trim( (string) ( $raw['bb_reference'] ?? '' ) ) ) {
		$signals[ __( 'The hidden "leave this empty" field was filled in', 'bugs-bones' ) ] = 3;
	}

	if ( null !== $token_age && $token_age < BUGS_BONES_ENQUIRY_MIN_SECONDS ) {
		$signals[ __( 'Sent within seconds of the page loading', 'bugs-bones' ) ] = 3;
	}

	$token = (string) ( $raw['bb_token'] ?? '' );
	if ( ! hash_equals( bugs_bones_enquiry_js_proof( $token ), (string) ( $raw['bb_js'] ?? '' ) ) ) {
		$signals[ __( 'No sign of a real browser being used', 'bugs-bones' ) ] = 2;
	}

	$links = preg_match_all( '~https?://|www\.~i', $message );
	if ( $links >= 3 ) {
		$signals[ __( 'Three or more links in the message', 'bugs-bones' ) ] = 3;
	} elseif ( $links >= 1 ) {
		$signals[ __( 'A link in the message', 'bugs-bones' ) ] = 1;
	}

	if ( preg_match( '~\[url[=\]]|<a\s|href\s*=~i', (string) ( $raw['bb_message'] ?? '' ) ) ) {
		$signals[ __( 'Link markup in the message', 'bugs-bones' ) ] = 3;
	}

	if ( preg_match( '~https?://|www\.|\.[a-z]{2,6}/~i', $values['name'] ) ) {
		$signals[ __( 'A web address where the name should be', 'bugs-bones' ) ] = 3;
	}

	$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( wp_check_comment_disallowed_list( $values['name'], $values['email'], '', $message, $ip, $user_agent ) ) {
		$signals[ __( 'Contains a word from the Disallowed Comment Keys list', 'bugs-bones' ) ] = 3;
	}

	$fingerprint = 'bb_enq_dup_' . md5( strtolower( preg_replace( '/\s+/', ' ', $message ) ) );
	if ( get_transient( $fingerprint ) ) {
		$signals[ __( 'The same message was already sent today', 'bugs-bones' ) ] = 2;
	}
	set_transient( $fingerprint, 1, DAY_IN_SECONDS );

	if ( bugs_bones_enquiry_akismet_says_spam( $values, $ip ) ) {
		$signals[ __( 'Akismet identified it as spam', 'bugs-bones' ) ] = 3;
	}

	return (array) apply_filters( 'bugs_bones_enquiry_signals', $signals, $values );
}

/**
 * Email an enquiry to the shop. Returns whether WordPress accepted it for sending.
 */
function bugs_bones_enquiry_send( int $post_id ): bool {
	$post = get_post( $post_id );

	if ( ! $post || 'bb_enquiry' !== $post->post_type ) {
		return false;
	}

	$types = bugs_bones_enquiry_types();
	$type  = (string) get_post_meta( $post_id, '_bb_type', true );
	$label = $types[ $type ]['label'] ?? $types['contact']['label'];
	$name  = (string) get_post_meta( $post_id, '_bb_name', true );
	$email = (string) get_post_meta( $post_id, '_bb_email', true );
	$phone = (string) get_post_meta( $post_id, '_bb_phone', true );
	$money = (string) get_post_meta( $post_id, '_bb_budget', true );

	$lines   = array();
	$lines[] = sprintf( '%s: %s', __( 'From', 'bugs-bones' ), $name );
	$lines[] = sprintf( '%s: %s', __( 'Email', 'bugs-bones' ), $email );
	if ( '' !== $phone ) {
		$lines[] = sprintf( '%s: %s', __( 'Phone', 'bugs-bones' ), $phone );
	}
	if ( '' !== $money ) {
		$lines[] = sprintf( '%s: %s', __( 'Budget', 'bugs-bones' ), $money );
	}
	$lines[] = '';
	$lines[] = $post->post_content;
	$lines[] = '';
	$lines[] = '-- ';
	$lines[] = __( 'Reply to this email to answer them directly.', 'bugs-bones' );
	$lines[] = sprintf(
		/* translators: %s: admin URL. */
		__( 'A copy is kept on the website under Enquiries: %s', 'bugs-bones' ),
		admin_url( 'edit.php?post_type=bb_enquiry' )
	);

	// Strip anything that could break out of the header line.
	$reply_name = trim( preg_replace( '/[\r\n"<>,;:]+/', ' ', $name ) );
	$headers    = array( sprintf( 'Reply-To: "%s" <%s>', $reply_name, $email ) );

	$subject = sprintf( '[%s] %s — %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $label, $reply_name );
	$sent    = wp_mail( bugs_bones_enquiry_recipient(), $subject, implode( "\n", $lines ), $headers );

	update_post_meta( $post_id, '_bb_mail', $sent ? 'sent' : 'failed' );

	return (bool) $sent;
}

/**
 * Receive a submitted form.
 *
 * Runs on template_redirect so the page can either redirect (success) or
 * render again with the visitor's words still in the fields (problem).
 */
function bugs_bones_enquiry_handle(): void {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['bb_enquiry'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form; the signed token below is the check.
		return;
	}

	$raw   = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$raw   = array_map( static fn( $v ) => is_string( $v ) ? $v : '', $raw );
	$types = bugs_bones_enquiry_types();
	$type  = isset( $types[ $raw['bb_enquiry'] ] ) ? $raw['bb_enquiry'] : 'contact';

	$values = array(
		'name'    => mb_substr( sanitize_text_field( $raw['bb_name'] ?? '' ), 0, 100 ),
		'email'   => sanitize_email( $raw['bb_email'] ?? '' ),
		'phone'   => mb_substr( trim( preg_replace( '/[^0-9+() .\-]/', '', $raw['bb_phone'] ?? '' ) ), 0, 30 ),
		'budget'  => mb_substr( sanitize_text_field( $raw['bb_budget'] ?? '' ), 0, 60 ),
		'message' => mb_substr( sanitize_textarea_field( $raw['bb_message'] ?? '' ), 0, 5000 ),
	);

	$errors = array();
	$ip     = bugs_bones_enquiry_ip();

	// 1. Was the form really loaded from this site, and recently enough?
	$token_age = bugs_bones_enquiry_token_age( (string) ( $raw['bb_token'] ?? '' ), $type );

	if ( null === $token_age || $token_age < 0 ) {
		$errors['form'] = __( 'Something went wrong sending the form. Please try once more — your message is still below.', 'bugs-bones' );
	} elseif ( $token_age > BUGS_BONES_ENQUIRY_MAX_AGE ) {
		$errors['form'] = __( 'This page had been open for a long time, so the form timed out. Please press send again — your message is still below.', 'bugs-bones' );
	}

	// 2. Ordinary validation.
	if ( '' === $values['name'] ) {
		$errors['name'] = __( 'Please tell us your name.', 'bugs-bones' );
	}
	// An address that sanitising had to alter (line breaks, stray characters)
	// is refused rather than quietly "repaired" into a different address.
	if ( ! is_email( $values['email'] ) || trim( (string) ( $raw['bb_email'] ?? '' ) ) !== $values['email'] ) {
		$errors['email'] = __( 'Please enter an email address we can reply to.', 'bugs-bones' );
	}
	if ( mb_strlen( $values['message'] ) < 10 ) {
		$errors['message'] = __( 'Please write a little more, so we know how to help.', 'bugs-bones' );
	}

	// 3. Rate limit, counted only for forms that were genuinely loaded.
	if ( ! isset( $errors['form'] ) ) {
		$bucket = 'bb_enq_rate_' . md5( $ip . wp_salt( 'nonce' ) );
		$count  = (int) get_transient( $bucket );

		if ( $count >= BUGS_BONES_ENQUIRY_RATE_LIMIT ) {
			$errors['form'] = sprintf(
				/* translators: %s: email address. */
				__( 'That is a lot of messages in a short time. Please wait ten minutes, or email %s directly.', 'bugs-bones' ),
				bugs_bones_enquiry_recipient()
			);
		} elseif ( ! $errors ) {
			set_transient( $bucket, $count + 1, 10 * MINUTE_IN_SECONDS );
		}
	}

	// 4. Turnstile, when configured.
	$turnstile_unreachable = false;
	if ( ! $errors && bugs_bones_enquiry_turnstile_enabled() ) {
		$passed = bugs_bones_enquiry_turnstile_passed( (string) ( $raw['cf-turnstile-response'] ?? '' ), $ip );

		if ( false === $passed ) {
			$errors['form'] = __( 'Please complete the "I am human" check and send again.', 'bugs-bones' );
		} elseif ( null === $passed ) {
			$turnstile_unreachable = true;
		}
	}

	if ( $errors ) {
		$GLOBALS['bugs_bones_enquiry_result'] = array(
			'type'   => $type,
			'errors' => $errors,
			'values' => $values,
		);
		return;
	}

	// 5. Score it.
	$signals = bugs_bones_enquiry_signals( $values, $raw, $token_age, $ip );
	if ( $turnstile_unreachable ) {
		$signals[ __( 'The Turnstile check could not be verified', 'bugs-bones' ) ] = 2;
	}
	$score = array_sum( $signals );
	$held  = $score >= BUGS_BONES_ENQUIRY_HOLD_AT;

	// 6. Keep it.
	$post_id = wp_insert_post( array(
		'post_type'    => 'bb_enquiry',
		'post_status'  => $held ? 'bb_spam' : 'private',
		'post_title'   => sprintf( '%s — %s', $values['name'], $types[ $type ]['label'] ),
		'post_content' => $values['message'],
		'meta_input'   => array(
			'_bb_type'    => $type,
			'_bb_name'    => $values['name'],
			'_bb_email'   => $values['email'],
			'_bb_phone'   => $values['phone'],
			'_bb_budget'  => $types[ $type ]['budget'] ? $values['budget'] : '',
			'_bb_score'   => $score,
			'_bb_reasons' => array_keys( $signals ),
			'_bb_mail'    => $held ? 'held' : 'pending',
		),
	), true );

	if ( is_wp_error( $post_id ) ) {
		$GLOBALS['bugs_bones_enquiry_result'] = array(
			'type'   => $type,
			'errors' => array(
				'form' => sprintf(
					/* translators: %s: email address. */
					__( 'Sorry — the website could not save your message. Please email %s instead.', 'bugs-bones' ),
					bugs_bones_enquiry_recipient()
				),
			),
			'values' => $values,
		);
		return;
	}

	// 7. Tell the shop, unless it is being held.
	if ( ! $held ) {
		bugs_bones_enquiry_send( (int) $post_id );
	}

	// The visitor gets the same thanks either way; a spammer learns nothing.
	$back = is_singular() ? get_permalink( get_queried_object_id() ) : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'bb_sent', $type, $back ) . '#bb-enquiry' );
	exit;
}
add_action( 'template_redirect', 'bugs_bones_enquiry_handle' );

/* -------------------------------------------------------------------------
 * The form
 * ---------------------------------------------------------------------- */

/**
 * [bugs_bones_form] and [bugs_bones_form type="commission"].
 *
 * A shortcode rather than a block so that it can be dropped into any page
 * and still be generated fresh on every view: the token inside it has to be.
 */
function bugs_bones_enquiry_shortcode( $atts ): string {
	$atts  = shortcode_atts( array( 'type' => 'contact' ), $atts, 'bugs_bones_form' );
	$types = bugs_bones_enquiry_types();
	$type  = isset( $types[ $atts['type'] ] ) ? $atts['type'] : 'contact';
	$conf  = $types[ $type ];

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	if ( isset( $_GET['bb_sent'] ) && $type === sanitize_key( wp_unslash( $_GET['bb_sent'] ) ) ) {
		return '<div id="bb-enquiry" class="bb-form bb-form--sent" role="status"><p>' . esc_html( $conf['thanks'] ) . '</p></div>';
	}

	$result = $GLOBALS['bugs_bones_enquiry_result'] ?? null;
	$mine   = is_array( $result ) && $result['type'] === $type;
	$errors = $mine ? $result['errors'] : array();
	$values = $mine ? $result['values'] : array( 'name' => '', 'email' => '', 'phone' => '', 'budget' => '', 'message' => '' );
	$token  = bugs_bones_enquiry_token( $type );
	$id     = 'bb-' . $type;

	wp_enqueue_script( 'bugs-bones-enquiry' );
	if ( bugs_bones_enquiry_turnstile_enabled() ) {
		wp_enqueue_script( 'bugs-bones-turnstile' );
	}

	$field = static function ( string $key, string $label, string $control, bool $required ) use ( $errors, $id ): string {
		$error = isset( $errors[ $key ] ) ? '<span class="bb-form__error" id="' . esc_attr( "$id-$key-error" ) . '">' . esc_html( $errors[ $key ] ) . '</span>' : '';
		$note  = $required ? '' : ' <span class="bb-form__optional">' . esc_html__( '(optional)', 'bugs-bones' ) . '</span>';

		return '<p class="bb-form__field' . ( $error ? ' has-error' : '' ) . '"><label for="' . esc_attr( "$id-$key" ) . '">' . esc_html( $label ) . $note . '</label>' . $control . $error . '</p>';
	};

	$describe = static fn( string $key ): string => isset( $errors[ $key ] ) ? ' aria-invalid="true" aria-describedby="' . esc_attr( "$id-$key-error" ) . '"' : '';

	$html  = '<form id="bb-enquiry" class="bb-form" method="post" action="' . esc_url( remove_query_arg( 'bb_sent' ) ) . '#bb-enquiry" novalidate>';
	$html .= '<input type="hidden" name="bb_enquiry" value="' . esc_attr( $type ) . '">';
	$html .= '<input type="hidden" name="bb_token" value="' . esc_attr( $token ) . '">';
	$html .= '<input type="hidden" name="bb_js" value="">';

	if ( isset( $errors['form'] ) ) {
		$html .= '<p class="bb-form__alert" role="alert">' . esc_html( $errors['form'] ) . '</p>';
	} elseif ( $errors ) {
		$html .= '<p class="bb-form__alert" role="alert">' . esc_html__( 'Nearly there — please check the highlighted fields.', 'bugs-bones' ) . '</p>';
	}

	$html .= $field( 'name', __( 'Your name', 'bugs-bones' ), '<input type="text" id="' . esc_attr( "$id-name" ) . '" name="bb_name" value="' . esc_attr( $values['name'] ) . '" autocomplete="name" maxlength="100" required' . $describe( 'name' ) . '>', true );
	$html .= $field( 'email', __( 'Email', 'bugs-bones' ), '<input type="email" id="' . esc_attr( "$id-email" ) . '" name="bb_email" value="' . esc_attr( $values['email'] ) . '" autocomplete="email" maxlength="254" required' . $describe( 'email' ) . '>', true );
	$html .= $field( 'phone', __( 'Phone', 'bugs-bones' ), '<input type="tel" id="' . esc_attr( "$id-phone" ) . '" name="bb_phone" value="' . esc_attr( $values['phone'] ) . '" autocomplete="tel" maxlength="30">', false );

	if ( $conf['budget'] ) {
		$html .= $field( 'budget', __( 'Rough budget', 'bugs-bones' ), '<input type="text" id="' . esc_attr( "$id-budget" ) . '" name="bb_budget" value="' . esc_attr( $values['budget'] ) . '" maxlength="60" placeholder="' . esc_attr__( 'e.g. around £60', 'bugs-bones' ) . '">', false );
	}

	$html .= $field( 'message', $conf['message_label'], '<textarea id="' . esc_attr( "$id-message" ) . '" name="bb_message" rows="6" maxlength="5000" required' . $describe( 'message' ) . '>' . esc_textarea( $values['message'] ) . '</textarea>', true );

	// The honeypot. Hidden from people and from assistive technology; bots fill it in.
	$html .= '<p class="bb-form__reference" aria-hidden="true"><label for="' . esc_attr( "$id-reference" ) . '">' . esc_html__( 'Leave this field empty', 'bugs-bones' ) . '</label><input type="text" id="' . esc_attr( "$id-reference" ) . '" name="bb_reference" value="" tabindex="-1" autocomplete="off"></p>';

	if ( bugs_bones_enquiry_turnstile_enabled() ) {
		$html .= '<div class="cf-turnstile" data-sitekey="' . esc_attr( BUGS_BONES_TURNSTILE_SITE_KEY ) . '" data-theme="light"></div>';
	}

	$privacy = get_privacy_policy_url();
	$small   = esc_html__( 'Your details are only used to reply to you.', 'bugs-bones' );
	if ( $privacy ) {
		$small .= ' <a href="' . esc_url( $privacy ) . '">' . esc_html__( 'Privacy policy', 'bugs-bones' ) . '</a>';
	}

	$html .= '<p class="bb-form__actions"><button type="submit" class="wp-element-button">' . esc_html( $conf['button'] ) . '</button></p>';
	$html .= '<p class="bb-form__small">' . $small . '</p>';
	$html .= '</form>';

	return $html;
}
add_shortcode( 'bugs_bones_form', 'bugs_bones_enquiry_shortcode' );

/**
 * The script that records a real interaction, and Turnstile's when it is on.
 * Registered always, enqueued only on pages that show a form.
 */
function bugs_bones_enquiry_scripts(): void {
	wp_register_script( 'bugs-bones-enquiry', false, array(), BUGS_BONES_VERSION, true );
	wp_add_inline_script(
		'bugs-bones-enquiry',
		'document.querySelectorAll("form.bb-form").forEach(function(f){function mark(){var t=f.querySelector("[name=bb_token]"),j=f.querySelector("[name=bb_js]");if(t&&j&&!j.value){j.value=t.value.split(".")[1].split("").reverse().join("");}}["pointerdown","keydown","focusin","touchstart"].forEach(function(e){f.addEventListener(e,mark,{passive:true});});});'
	);

	// Nothing of Cloudflare's is even registered unless Turnstile is switched on.
	if ( bugs_bones_enquiry_turnstile_enabled() ) {
		wp_register_script( 'bugs-bones-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}
add_action( 'wp_enqueue_scripts', 'bugs_bones_enquiry_scripts' );

/**
 * A page that has just handled a submission, or is showing the thank-you,
 * must not be stored by a page cache.
 */
function bugs_bones_enquiry_no_cache(): void {
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $_GET['bb_sent'] ) || ! empty( $_POST['bb_enquiry'] ) ) {
		nocache_headers();
	}
}
add_action( 'template_redirect', 'bugs_bones_enquiry_no_cache', 1 );

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */

/**
 * Settings > General: where enquiries are emailed.
 */
function bugs_bones_enquiry_settings(): void {
	register_setting( 'general', 'bugs_bones_enquiry_email', array(
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_email',
		'default'           => '',
	) );

	add_settings_field(
		'bugs_bones_enquiry_email',
		__( 'Send website enquiries to', 'bugs-bones' ),
		static function (): void {
			printf(
				'<input type="email" class="regular-text ltr" id="bugs_bones_enquiry_email" name="bugs_bones_enquiry_email" value="%1$s" placeholder="%2$s"><p class="description">%3$s</p>',
				esc_attr( (string) get_option( 'bugs_bones_enquiry_email', '' ) ),
				esc_attr( (string) get_option( 'admin_email' ) ),
				esc_html__( 'Where the contact and commission forms are emailed. Leave empty to use the Administration Email Address above.', 'bugs-bones' )
			);
		},
		'general',
		'default',
		array( 'label_for' => 'bugs_bones_enquiry_email' )
	);
}
add_action( 'admin_init', 'bugs_bones_enquiry_settings' );

/**
 * List columns.
 */
function bugs_bones_enquiry_columns( array $columns ): array {
	return array(
		'cb'         => $columns['cb'] ?? '',
		'title'      => __( 'From', 'bugs-bones' ),
		'bb_contact' => __( 'Contact', 'bugs-bones' ),
		'bb_message' => __( 'Message', 'bugs-bones' ),
		'bb_status'  => __( 'Email', 'bugs-bones' ),
		'date'       => __( 'Received', 'bugs-bones' ),
	);
}
add_filter( 'manage_bb_enquiry_posts_columns', 'bugs_bones_enquiry_columns' );

function bugs_bones_enquiry_column( string $column, int $post_id ): void {
	if ( 'bb_contact' === $column ) {
		$email = (string) get_post_meta( $post_id, '_bb_email', true );
		$phone = (string) get_post_meta( $post_id, '_bb_phone', true );
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
		if ( '' !== $phone ) {
			echo '<br>' . esc_html( $phone );
		}
	} elseif ( 'bb_message' === $column ) {
		echo esc_html( wp_trim_words( (string) get_post_field( 'post_content', $post_id ), 28 ) );
	} elseif ( 'bb_status' === $column ) {
		$mail = (string) get_post_meta( $post_id, '_bb_mail', true );

		if ( 'bb_spam' === get_post_status( $post_id ) ) {
			echo '<strong>' . esc_html__( 'Held — not emailed', 'bugs-bones' ) . '</strong>';
			foreach ( (array) get_post_meta( $post_id, '_bb_reasons', true ) as $reason ) {
				echo '<br><span class="description">' . esc_html( (string) $reason ) . '</span>';
			}
		} elseif ( 'failed' === $mail ) {
			echo '<strong style="color:#b32d2e">' . esc_html__( 'Email failed to send', 'bugs-bones' ) . '</strong>';
		} else {
			esc_html_e( 'Emailed to you', 'bugs-bones' );
		}
	}
}
add_action( 'manage_bb_enquiry_posts_custom_column', 'bugs_bones_enquiry_column', 10, 2 );

/**
 * Row actions: nothing to quick-edit; held enquiries can be released.
 */
function bugs_bones_enquiry_row_actions( array $actions, WP_Post $post ): array {
	if ( 'bb_enquiry' !== $post->post_type ) {
		return $actions;
	}

	unset( $actions['inline hide-if-no-js'] );

	if ( 'bb_spam' === $post->post_status ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=bb_enquiry_release&enquiry=' . $post->ID ), 'bb_enquiry_release_' . $post->ID );

		$actions = array( 'bb_release' => '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Not spam — send it to me', 'bugs-bones' ) . '</a>' ) + $actions;
	}

	return $actions;
}
add_filter( 'post_row_actions', 'bugs_bones_enquiry_row_actions', 10, 2 );

function bugs_bones_enquiry_release(): void {
	$post_id = isset( $_GET['enquiry'] ) ? absint( $_GET['enquiry'] ) : 0;

	if ( ! current_user_can( 'manage_options' ) || ! $post_id || 'bb_enquiry' !== get_post_type( $post_id ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bugs-bones' ), 403 );
	}

	check_admin_referer( 'bb_enquiry_release_' . $post_id );

	wp_update_post( array(
		'ID'          => $post_id,
		'post_status' => 'private',
	) );
	bugs_bones_enquiry_send( $post_id );

	wp_safe_redirect( admin_url( 'edit.php?post_type=bb_enquiry' ) );
	exit;
}
add_action( 'admin_post_bb_enquiry_release', 'bugs_bones_enquiry_release' );

/**
 * The single-enquiry screen: the details, read-only, with a reply button.
 */
function bugs_bones_enquiry_meta_box(): void {
	add_meta_box( 'bb-enquiry-details', __( 'Enquiry', 'bugs-bones' ), static function ( WP_Post $post ): void {
		$email = (string) get_post_meta( $post->ID, '_bb_email', true );
		$rows  = array(
			__( 'Name', 'bugs-bones' )   => (string) get_post_meta( $post->ID, '_bb_name', true ),
			__( 'Email', 'bugs-bones' )  => $email,
			__( 'Phone', 'bugs-bones' )  => (string) get_post_meta( $post->ID, '_bb_phone', true ),
			__( 'Budget', 'bugs-bones' ) => (string) get_post_meta( $post->ID, '_bb_budget', true ),
		);

		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $rows as $label => $value ) {
			if ( '' !== $value ) {
				echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
			}
		}
		echo '<tr><th scope="row">' . esc_html__( 'Message', 'bugs-bones' ) . '</th><td>' . nl2br( esc_html( $post->post_content ) ) . '</td></tr>';
		echo '</tbody></table>';

		if ( is_email( $email ) ) {
			echo '<p><a class="button button-primary" href="mailto:' . esc_attr( $email ) . '">' . esc_html__( 'Reply by email', 'bugs-bones' ) . '</a></p>';
		}
	}, 'bb_enquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'bugs_bones_enquiry_meta_box' );

/**
 * Warn, on the Enquiries screen, if any email could not be sent.
 */
function bugs_bones_enquiry_mail_notice(): void {
	$screen = get_current_screen();

	if ( ! $screen || 'edit-bb_enquiry' !== $screen->id ) {
		return;
	}

	$failed = get_posts( array(
		'post_type'      => 'bb_enquiry',
		'post_status'    => 'private',
		'meta_key'       => '_bb_mail', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => 'failed', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
		'posts_per_page' => 50,
	) );

	if ( $failed ) {
		echo '<div class="notice notice-error"><p>' . esc_html( sprintf(
			/* translators: %d: number of enquiries. */
			_n(
				'%d enquiry below was saved here but could not be emailed to you. Your web host is not sending mail for the site — an SMTP plugin usually fixes that.',
				'%d enquiries below were saved here but could not be emailed to you. Your web host is not sending mail for the site — an SMTP plugin usually fixes that.',
				count( $failed ),
				'bugs-bones'
			),
			count( $failed )
		) ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'bugs_bones_enquiry_mail_notice' );

/**
 * Clear held spam after 30 days.
 */
function bugs_bones_enquiry_purge(): void {
	$old = get_posts( array(
		'post_type'      => 'bb_enquiry',
		'post_status'    => 'bb_spam',
		'date_query'     => array( array( 'before' => '30 days ago' ) ),
		'fields'         => 'ids',
		'posts_per_page' => 200,
	) );

	foreach ( $old as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}
}
add_action( 'bugs_bones_enquiry_purge', 'bugs_bones_enquiry_purge' );

function bugs_bones_enquiry_schedule(): void {
	if ( ! wp_next_scheduled( 'bugs_bones_enquiry_purge' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'bugs_bones_enquiry_purge' );
	}
}
add_action( 'init', 'bugs_bones_enquiry_schedule' );

function bugs_bones_enquiry_unschedule(): void {
	wp_clear_scheduled_hook( 'bugs_bones_enquiry_purge' );
}
add_action( 'switch_theme', 'bugs_bones_enquiry_unschedule' );
