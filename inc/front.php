<?php
/**
 * What the visitor sees: the launcher, the panel, the block under posts and the shortcode.
 * Every button is a real WhatsApp link, so it still works when the script is delayed or blocked.
 */
defined( 'ABSPATH' ) || exit;

function ywa_icon( $name ) {
	$d = array(
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'tag'      => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.2"/>',
		'chat'     => '<path d="M4 5h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1h-8l-5 4v-4H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/>',
		'plug'     => '<path d="M9 3v5M15 3v5M6 8h12v3a6 6 0 0 1-12 0zM12 17v4"/>',
		'code'     => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 5l-3 14"/>',
		'question' => '<circle cx="12" cy="12" r="9"/><path d="M9.6 9.5a2.5 2.5 0 1 1 3.6 2.2c-.8.5-1.2 1-1.2 1.8M12 17h.01"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'chevron'  => '<path d="M9 6l6 6-6 6"/>',
		'mic'      => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A15 15 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
		'back'     => '<path d="M15 6l-6 6 6 6"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'bubble'   => '<path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.6-1.2A9 9 0 1 0 12 3z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>',
	);
	$p = isset( $d[ $name ] ) ? $d[ $name ] : $d['chat'];
	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/** Whether the panel shows on this page. Call it once the page is known (wp_enqueue_scripts or later). */
function ywa_on() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	$s  = ywa_get();
	$on = '' !== $s['number'] && ! is_admin() && ! is_feed() && ! is_embed();
	if ( $on && '' !== trim( $s['hide'] ) ) {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
		foreach ( preg_split( '/\R+/', $s['hide'] ) as $part ) {
			$part = trim( $part );
			if ( '' !== $part && false !== strpos( $uri, $part ) ) {
				$on = false;
				break;
			}
		}
	}
	$on = (bool) apply_filters( 'ywa_show', $on );
	return $on;
}

function ywa_page_id() {
	return is_singular() ? (int) get_queried_object_id() : 0;
}

/** Reference code read by the assistant: site, button, language, page. Example: PM-DEMO-FR-128 */
function ywa_ref( $intent, $lang ) {
	$s = ywa_get();
	return $s['code'] . '-' . $intent['key'] . '-' . strtoupper( $lang ) . '-' . ywa_page_id();
}

function ywa_link( $intent, $lang ) {
	$s = ywa_get();
	return 'https://wa.me/' . $s['number'] . '?text=' . rawurlencode( ywa_intent_text( $intent, 'msg', $lang ) . ' (ref ' . ywa_ref( $intent, $lang ) . ')' );
}

function ywa_button( $i, $place, $label = '' ) {
	$s    = ywa_get();
	$lang = ywa_lang();
	$it   = $s['intents'][ $i ];
	return '<a class="ywa-int' . ( 0 === $i ? ' ywa-int--main' : '' ) . '" href="' . esc_url( ywa_link( $it, $lang ) ) . '" target="_blank" rel="noopener nofollow" data-ywa-i="' . (int) $i . '" data-ywa-p="' . esc_attr( $place ) . '">'
		. ywa_icon( $it['icon'] ) . '<span class="ywa-int-t">' . esc_html( '' !== $label ? $label : ywa_intent_text( $it, 'label', $lang ) ) . '</span>' . ywa_icon( 'chevron' ) . '</a>';
}

function ywa_buttons( $place ) {
	$h = '';
	foreach ( array_keys( ywa_get()['intents'] ) as $i ) {
		$h .= ywa_button( $i, $place );
	}
	return $h;
}

/** Stays hidden until the script has read a free slot from the slots address. */
function ywa_slot_link( $place ) {
	$s = ywa_get();
	if ( '' === $s['slots_url'] ) {
		return '';
	}
	return '<a class="ywa-slot" hidden href="' . esc_url( ywa_link( $s['intents'][0], ywa_lang() ) ) . '" target="_blank" rel="noopener nofollow" data-ywa-i="0" data-ywa-slot data-ywa-p="' . esc_attr( $place ) . '-slot">'
		. ywa_icon( 'clock' ) . '<span>' . esc_html( ywa_text( 'slot' ) ) . ( 'fr' === ywa_lang() ? '&nbsp;: ' : ': ' ) . '<b></b></span></a>';
}

function ywa_cta( $title, $text, $place ) {
	return '<div class="ywa-cta"><div class="ywa-cta-t"><p class="ywa-cta-h">' . esc_html( $title ) . '</p><p class="ywa-cta-s">' . esc_html( $text ) . '</p></div><div class="ywa-cta-b">'
		. ywa_buttons( $place ) . ywa_slot_link( $place ) . '</div></div>';
}

/** Whether the panel may open by itself on this page. */
function ywa_auto() {
	$s = ywa_get();
	if ( 'all' === $s['auto'] ) {
		return true;
	}
	return 'pages' === $s['auto'] && is_page();
}

function ywa_config() {
	$s       = ywa_get();
	$lang    = ywa_lang();
	$intents = array();
	foreach ( $s['intents'] as $it ) {
		$intents[] = array(
			'k' => $it['key'],
			'm' => ywa_intent_text( $it, 'msg', $lang ),
		);
	}
	return array(
		'n'       => $s['number'],
		'code'    => $s['code'],
		'lang'    => $lang,
		'id'      => ywa_page_id(),
		'intents' => $intents,
		'auto'    => ywa_auto(),
		'scroll'  => (int) $s['scroll'],
		'exit'    => (bool) $s['exit'],
		'qr'      => $s['qr'] ? YWA_URL . 'assets/qr.min.js?ver=' . YWA_VER : '',
		'slots'   => $s['slots_url'],
		'track'   => $s['track_url'],
		'slotMsg' => ywa_text( 'slot_msg' ),
		'talk'    => '' === $s['talk_url'] ? null : array(
			'u' => $s['talk_url'],
			'f' => ywa_talk_form( $lang ),
			'q' => $s['talk_call'] ? YWA_URL . 'assets/qr.min.js?ver=' . YWA_VER : '',
		),
	);
}

/** Address of the form that receives the visitor's details before a talk. Each language falls back to the other one. */
function ywa_talk_form( $lang ) {
	$s = ywa_get();
	$o = 'fr' === $lang ? 'en' : 'fr';
	return '' !== $s[ 'talk_form_' . $lang ] ? $s[ 'talk_form_' . $lang ] : $s[ 'talk_form_' . $o ];
}

/** The button that opens the voice agent. Without the script it is a plain link to the agent's own page. */
function ywa_talk_button() {
	$s = ywa_get();
	if ( '' === $s['talk_url'] ) {
		return '';
	}
	return '<a class="ywa-int ywa-int--talk" href="' . esc_url( $s['talk_url'] ) . '" target="_blank" rel="noopener nofollow" data-ywa-talk>'
		. ywa_icon( 'mic' ) . '<span class="ywa-int-t">' . esc_html( ywa_text( 'talk' ) ) . '</span>' . ywa_icon( 'chevron' ) . '</a>';
}

/** The details form, then the place where the agent opens. Both stay hidden until the visitor asks for them. */
function ywa_talk_views() {
	$s = ywa_get();
	if ( '' === $s['talk_url'] ) {
		return '';
	}
	$policy = '' !== $s['privacy_url'] ? $s['privacy_url'] : (string) get_privacy_policy_url();
	$back   = '<button type="button" class="ywa-back">' . ywa_icon( 'back' ) . '<span>' . esc_html( ywa_text( 'talk_back' ) ) . '</span></button>';
	$field  = function ( $name, $type, $label, $auto, $required ) {
		return '<label class="ywa-f"><span>' . esc_html( $label ) . '</span><input type="' . $type . '" name="' . $name . '" autocomplete="' . $auto . '" maxlength="200"' . ( $required ? ' required' : '' ) . '></label>';
	};
	return '<form class="ywa-body ywa-talk" hidden>' . $back
		. '<p class="ywa-h">' . esc_html( ywa_text( 'talk' ) ) . '</p><p class="ywa-q">' . esc_html( ywa_text( 'talk_text' ) ) . '</p>'
		. $field( 'first_name', 'text', ywa_text( 'talk_name' ), 'name', true )
		. $field( 'email', 'email', ywa_text( 'talk_email' ), 'email', true )
		. $field( 'phone', 'tel', ywa_text( 'talk_phone' ), 'tel', false )
		. '<button type="submit" class="ywa-go" value="here">' . ywa_icon( 'mic' ) . '<span>' . esc_html( ywa_text( 'talk_here' ) ) . '</span></button>'
		. ( $s['talk_call'] ? '<button type="submit" class="ywa-go ywa-go--2" value="call">' . ywa_icon( 'phone' ) . '<span>' . esc_html( ywa_text( 'talk_call' ) ) . '</span></button>' : '' )
		. '<p class="ywa-note">' . esc_html( ywa_text( 'talk_note' ) ) . ( '' !== $policy ? ' <a href="' . esc_url( $policy ) . '" target="_blank" rel="noopener">' . esc_html( ywa_text( 'talk_policy' ) ) . '</a>' : '' ) . '</p></form>'
		. '<div class="ywa-body ywa-live" hidden>' . $back . '<p class="ywa-q ywa-wait" role="status">' . esc_html( ywa_text( 'talk_wait' ) ) . '</p><div class="ywa-stage" data-title="' . esc_attr( ywa_text( 'talk' ) ) . '"></div>'
		. '<div class="ywa-scan" hidden><div class="ywa-qr-img"></div><p class="ywa-q">' . esc_html( ywa_text( 'talk_scan' ) ) . '</p></div></div>';
}

/**
 * Some themes and security plugins send "Permissions-Policy: microphone=()", which also silences a voice agent
 * shown inside the page. Open the microphone for this site and the agent's address only, and keep the rest of the header.
 */
add_action( 'send_headers', function () {
	$s = ywa_get();
	$p = wp_parse_url( $s['talk_url'] );
	if ( '' === $s['number'] || empty( $p['scheme'] ) || empty( $p['host'] ) || headers_sent() || is_admin() ) {
		return;
	}
	$allow = 'microphone=(self "' . $p['scheme'] . '://' . $p['host'] . ( empty( $p['port'] ) ? '' : ':' . (int) $p['port'] ) . '")';
	$found = array();
	foreach ( headers_list() as $h ) {
		if ( 0 === stripos( $h, 'Permissions-Policy:' ) ) {
			$found[] = trim( substr( $h, 19 ) );
		}
	}
	$old = implode( ', ', $found );
	$new = preg_replace( '/\bmicrophone=(?:\([^)]*\)|[^,\s]+)/i', $allow, $old );
	if ( $new && $new !== $old ) {
		header( 'Permissions-Policy: ' . $new );
	}
}, 999 );

function ywa_assets() {
	if ( wp_style_is( 'ywa', 'enqueued' ) ) {
		return;
	}
	$s = ywa_get();
	wp_enqueue_style( 'ywa', YWA_URL . 'assets/chat.css', array(), YWA_VER );
	wp_add_inline_style( 'ywa', sprintf( ':root{--ywa-a:%s;--ywa-at:%s;--ywa-l:%s;--ywa-lt:%s}', $s['accent'], $s['accent_text'], $s['launch_bg'], $s['launch_text'] ) );
	wp_enqueue_script(
		'ywa',
		YWA_URL . 'assets/chat' . ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min' ) . '.js',
		array(),
		YWA_VER,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', function () {
	if ( ywa_on() ) {
		ywa_assets();
	}
} );

add_action( 'wp_footer', function () {
	if ( ! ywa_on() ) {
		return;
	}
	$s    = ywa_get();
	$lang = ywa_lang();
	$logo = '' !== $s['logo'] ? $s['logo'] : (string) get_site_icon_url( 96 );
	$alt  = '' !== $s[ 'alt_url_' . $lang ] ? $s[ 'alt_url_' . $lang ] : ( '' !== $s['alt_url_en'] ? $s['alt_url_en'] : home_url( '/contact/' ) );
	?>
<div id="ywa" class="ywa ywa--<?php echo esc_attr( $s['position'] ); ?>" data-ywa="<?php echo esc_attr( wp_json_encode( ywa_config() ) ); ?>">
	<div id="ywa-panel" class="ywa-panel" role="dialog" aria-label="<?php echo esc_attr( ywa_text( 'panel_label' ) ); ?>" hidden>
		<div class="ywa-head">
			<?php if ( '' !== $logo ) : ?>
			<img class="ywa-logo" src="<?php echo esc_url( $logo ); ?>" alt="" width="40" height="40" loading="lazy" decoding="async">
			<?php endif; ?>
			<div class="ywa-head-t"><strong><?php echo esc_html( $s['brand'] ); ?></strong><span><i></i><?php echo esc_html( ywa_text( 'trust' ) ); ?></span></div>
			<button type="button" class="ywa-x" aria-label="<?php echo esc_attr( ywa_text( 'close' ) ); ?>"><?php echo ywa_icon( 'close' ); // phpcs:ignore ?></button>
		</div>
		<div class="ywa-body ywa-home">
			<p class="ywa-q"><?php echo esc_html( ywa_text( 'question' ) ); ?></p>
			<?php echo ywa_buttons( 'panel' ) . ywa_talk_button() . ywa_slot_link( 'panel' ); // phpcs:ignore ?>
			<?php if ( $s['qr'] ) : ?>
			<div class="ywa-qr" hidden><div class="ywa-qr-img"></div><span><?php echo esc_html( ywa_text( 'qr' ) ); ?></span></div>
			<?php endif; ?>
			<a class="ywa-alt" href="<?php echo esc_url( $alt ); ?>"><?php echo esc_html( ywa_text( 'alt' ) ); ?></a>
		</div>
		<?php echo ywa_talk_views(); // phpcs:ignore ?>
	</div>
	<button type="button" class="ywa-teaser" hidden><?php echo esc_html( ywa_intent_text( $s['intents'][0], 'label', $lang ) ); ?></button>
	<a class="ywa-launch<?php echo 'icon' === $s['launch_style'] && '' !== $s['icon'] ? ' ywa-launch--icon' : ''; ?>" href="<?php echo esc_url( ywa_link( $s['intents'][0], $lang ) ); ?>" target="_blank" rel="noopener nofollow" aria-controls="ywa-panel" aria-label="<?php echo esc_attr( ywa_text( 'panel_label' ) ); ?>" data-ywa-i="0" data-ywa-p="launcher">
		<?php
		if ( '' !== $s['icon'] ) {
			echo '<img src="' . esc_url( $s['icon'] ) . '" alt="" width="60" height="60" decoding="async">';
		} else {
			echo ywa_icon( 'bubble' ); // phpcs:ignore
		}
		?>
		<span class="ywa-launch-t"><?php echo esc_html( ywa_text( 'launcher' ) ); ?></span>
	</a>
</div>
	<?php
}, 20 );

/** [yoctobe_whatsapp] shows the block with every button. [yoctobe_whatsapp intent="DEMO" label="Book my demo"] shows one button. */
add_shortcode( 'yoctobe_whatsapp', function ( $a ) {
	if ( ! ywa_on() ) {
		return '';
	}
	$a = shortcode_atts(
		array(
			'intent' => '',
			'label'  => '',
			'title'  => '',
			'text'   => '',
		),
		$a,
		'yoctobe_whatsapp'
	);
	ywa_assets();
	if ( '' !== $a['intent'] ) {
		foreach ( ywa_get()['intents'] as $i => $it ) {
			if ( 0 === strcasecmp( $it['key'], trim( $a['intent'] ) ) ) {
				return '<span class="ywa-one">' . ywa_button( $i, 'shortcode', sanitize_text_field( $a['label'] ) ) . '</span>';
			}
		}
		return '';
	}
	return ywa_cta( '' !== $a['title'] ? $a['title'] : ywa_text( 'cta_title' ), '' !== $a['text'] ? $a['text'] : ywa_text( 'cta_text' ), 'shortcode' );
} );

/** The same block under each blog post, once, and never inside an excerpt. */
add_filter( 'the_content', function ( $c ) {
	static $done = false;
	if ( $done || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || ! ywa_on() ) {
		return $c;
	}
	if ( ! ywa_get()['post_cta'] || post_password_required() || false !== strpos( $c, 'class="ywa-cta"' ) ) {
		return $c;
	}
	$done = true;
	return $c . ywa_cta( ywa_text( 'cta_title' ), ywa_text( 'cta_text' ), 'post' );
}, 50 );
