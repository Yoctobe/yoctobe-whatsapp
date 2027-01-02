<?php
/**
 * Settings, presets and texts. A text left empty uses the built-in English or French one.
 */
defined( 'ABSPATH' ) || exit;

const YWA_ICONS       = array( 'calendar', 'tag', 'chat', 'plug', 'code', 'question' );
const YWA_MAX_INTENTS = 5;

/** One preset per site. Each button has a short key (it goes into the reference code), a label and the message WhatsApp opens with. */
function ywa_presets() {
	$site = trim( wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ) );
	$site = '' !== $site ? $site : 'us';
	return array(
		'yoctobe'   => array(
			'name'        => 'Yoctobe',
			'brand'       => 'Yoctobe',
			'code'        => 'YB',
			'accent'      => '#475569',
			'accent_text' => '#ffffff',
			'intents'     => array(
				array(
					'key'      => 'BOOK',
					'icon'     => 'calendar',
					'label_en' => 'Book a free discovery call',
					'label_fr' => 'Réserver un appel découverte gratuit',
					'msg_en'   => "Hi, I'd like to book a free discovery call with Yoctobe.",
					'msg_fr'   => 'Bonjour, je souhaite réserver un appel découverte gratuit avec Yoctobe.',
				),
				array(
					'key'      => 'DATA',
					'icon'     => 'plug',
					'label_en' => 'Data integration, automation and AI',
					'label_fr' => 'Intégration de données, automatisation et IA',
					'msg_en'   => 'Hi, I have a data integration or automation project to discuss.',
					'msg_fr'   => "Bonjour, j'ai un projet d'intégration de données ou d'automatisation à discuter.",
				),
				array(
					'key'      => 'PRODUCT',
					'icon'     => 'tag',
					'label_en' => 'Promed HIS or Prolab LIS demo',
					'label_fr' => 'Démo Promed HIS ou Prolab LIS',
					'msg_en'   => "Hi, I'd like a free demo of Promed HIS or Prolab LIS.",
					'msg_fr'   => 'Bonjour, je souhaite une démo gratuite de Promed HIS ou Prolab LIS.',
				),
				array(
					'key'      => 'CUSTOM',
					'icon'     => 'code',
					'label_en' => 'Custom healthcare software',
					'label_fr' => 'Logiciel de santé sur mesure',
					'msg_en'   => 'Hi, I need custom healthcare software built.',
					'msg_fr'   => "Bonjour, j'ai besoin d'un logiciel de santé sur mesure.",
				),
			),
		),
		'promed'    => array(
			'name'        => 'Promed HIS',
			'brand'       => 'Promed HIS',
			'code'        => 'PM',
			'accent'      => '#42836a',
			'accent_text' => '#ffffff',
			'intents'     => array(
				array(
					'key'      => 'DEMO',
					'icon'     => 'calendar',
					'label_en' => 'Book a free demo',
					'label_fr' => 'Réserver une démo gratuite',
					'msg_en'   => "Hi, I'd like a free demo of Promed HIS.",
					'msg_fr'   => 'Bonjour, je souhaite une démo gratuite de Promed HIS.',
				),
				array(
					'key'      => 'PRICE',
					'icon'     => 'tag',
					'label_en' => 'Get pricing',
					'label_fr' => 'Obtenir les tarifs',
					'msg_en'   => "Hi, I'd like pricing for Promed HIS.",
					'msg_fr'   => 'Bonjour, je souhaite connaître les tarifs de Promed HIS.',
				),
				array(
					'key'      => 'ASK',
					'icon'     => 'chat',
					'label_en' => 'Ask an expert',
					'label_fr' => 'Poser une question à un expert',
					'msg_en'   => 'Hi, I have a question about Promed HIS.',
					'msg_fr'   => "Bonjour, j'ai une question sur Promed HIS.",
				),
			),
		),
		'prolab'    => array(
			'name'        => 'Prolab LIS',
			'brand'       => 'Prolab LIS',
			'code'        => 'PL',
			'accent'      => '#42836a',
			'accent_text' => '#ffffff',
			'intents'     => array(
				array(
					'key'      => 'DEMO',
					'icon'     => 'calendar',
					'label_en' => 'Book a free demo',
					'label_fr' => 'Réserver une démo gratuite',
					'msg_en'   => "Hi, I'd like a free demo of Prolab LIS.",
					'msg_fr'   => 'Bonjour, je souhaite une démo gratuite de Prolab LIS.',
				),
				array(
					'key'      => 'ANALYSER',
					'icon'     => 'plug',
					'label_en' => 'Connect my analysers',
					'label_fr' => 'Connecter mes automates',
					'msg_en'   => "Hi, I'd like to connect my lab analysers to Prolab LIS.",
					'msg_fr'   => 'Bonjour, je souhaite connecter les automates de mon laboratoire à Prolab LIS.',
				),
				array(
					'key'      => 'PRICE',
					'icon'     => 'tag',
					'label_en' => 'Get pricing',
					'label_fr' => 'Obtenir les tarifs',
					'msg_en'   => "Hi, I'd like pricing for Prolab LIS.",
					'msg_fr'   => 'Bonjour, je souhaite connaître les tarifs de Prolab LIS.',
				),
			),
		),
		'blackflow' => array(
			'name'        => 'BlackFlow',
			'brand'       => 'BlackFlow',
			'code'        => 'BF',
			'accent'      => '#111111',
			'accent_text' => '#ffffff',
			'intents'     => array(
				array(
					'key'      => 'CALL',
					'icon'     => 'calendar',
					'label_en' => 'Book a free consultation',
					'label_fr' => 'Réserver une consultation gratuite',
					'msg_en'   => "Hi, I'd like to book a free consultation with BlackFlow.",
					'msg_fr'   => 'Bonjour, je souhaite réserver une consultation gratuite avec BlackFlow.',
				),
				array(
					'key'      => 'BUILD',
					'icon'     => 'code',
					'label_en' => 'Build custom software',
					'label_fr' => 'Développer un logiciel sur mesure',
					'msg_en'   => 'Hi, I have a software project to discuss with BlackFlow.',
					'msg_fr'   => "Bonjour, j'ai un projet logiciel à discuter avec BlackFlow.",
				),
				array(
					'key'      => 'ASK',
					'icon'     => 'chat',
					'label_en' => 'Ask an engineer',
					'label_fr' => 'Poser une question à un ingénieur',
					'msg_en'   => 'Hi, I have a technical question for BlackFlow.',
					'msg_fr'   => "Bonjour, j'ai une question technique pour BlackFlow.",
				),
			),
		),
		'generic'   => array(
			'name'        => 'Other site',
			'brand'       => $site,
			'code'        => ywa_code( $site, 2 ) ?: 'WA',
			'accent'      => '#475569',
			'accent_text' => '#ffffff',
			'intents'     => array(
				array(
					'key'      => 'CALL',
					'icon'     => 'calendar',
					'label_en' => 'Book a free call',
					'label_fr' => 'Réserver un appel gratuit',
					'msg_en'   => "Hi, I'd like to book a free call with " . $site . '.',
					'msg_fr'   => 'Bonjour, je souhaite réserver un appel gratuit avec ' . $site . '.',
				),
				array(
					'key'      => 'QUOTE',
					'icon'     => 'tag',
					'label_en' => 'Get a quote',
					'label_fr' => 'Obtenir un devis',
					'msg_en'   => "Hi, I'd like a quote.",
					'msg_fr'   => 'Bonjour, je souhaite un devis.',
				),
				array(
					'key'      => 'ASK',
					'icon'     => 'chat',
					'label_en' => 'Ask a question',
					'label_fr' => 'Poser une question',
					'msg_en'   => 'Hi, I have a question.',
					'msg_fr'   => "Bonjour, j'ai une question.",
				),
			),
		),
	);
}

/** Capital letters and digits only, as used in reference codes. */
function ywa_code( $s, $max ) {
	return substr( preg_replace( '/[^A-Z0-9]+/', '', strtoupper( remove_accents( (string) $s ) ) ), 0, $max );
}

/** The preset that fits this site's address. */
function ywa_guess_preset() {
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	foreach ( array( 'promed', 'prolab', 'blackflow', 'yoctobe' ) as $p ) {
		if ( false !== strpos( $host, $p ) ) {
			return $p;
		}
	}
	return 'generic';
}

function ywa_defaults() {
	$all = ywa_presets();
	$p   = $all[ ywa_guess_preset() ];
	return array(
		'number'      => '',
		'brand'       => $p['brand'],
		'code'        => $p['code'],
		'accent'      => $p['accent'],
		'accent_text' => $p['accent_text'],
		'launch_bg'   => '#25d366',
		'launch_text' => '#073b2a',
		'launch_style' => 'pill',
		'position'    => 'right',
		'logo'        => '',
		'icon'        => '',
		'intents'     => $p['intents'],
		'auto'        => 'pages',
		'scroll'      => 50,
		'exit'        => 1,
		'post_cta'    => 1,
		'qr'          => 1,
		'hide'        => '',
		'slots_url'   => '',
		'track_url'   => '',
		'alt_url_en'  => '',
		'alt_url_fr'  => '',
		'talk_url'     => '',
		'talk_form_en' => '',
		'talk_form_fr' => '',
		'talk_call'    => 1,
		'privacy_url'  => '',
		't_en'        => array(),
		't_fr'        => array(),
	);
}

/** Built-in texts. */
function ywa_builtin( $lang ) {
	$t = array(
		'en' => array(
			'trust'       => 'Replies in under a minute',
			'question'    => 'What do you need?',
			'launcher'    => 'WhatsApp',
			'slot'        => 'Next free slot',
			'slot_msg'    => 'Preferred time',
			'qr'          => 'Or scan to continue on your phone',
			'alt'         => 'No WhatsApp? Use the contact form',
			'cta_title'   => 'Prefer to talk it through?',
			'cta_text'    => 'Message us on WhatsApp. Replies in under a minute.',
			'panel_label' => 'Contact us on WhatsApp',
			'close'       => 'Close',
			'talk'        => 'Talk to our AI assistant',
			'talk_text'   => 'Ask out loud. It answers at once and can book a meeting for you.',
			'talk_name'   => 'Name',
			'talk_email'  => 'Email',
			'talk_phone'  => 'Phone (optional)',
			'talk_here'   => 'Talk here',
			'talk_call'   => 'Call on WhatsApp',
			'talk_note'   => 'We keep your details and a written copy of the conversation to answer you. The sound is never kept.',
			'talk_policy' => 'Privacy policy',
			'talk_wait'   => 'One moment...',
			'talk_scan'   => 'Scan with your phone to call the assistant on WhatsApp.',
			'talk_back'   => 'Back',
		),
		'fr' => array(
			'trust'       => "Réponse en moins d'une minute",
			'question'    => 'De quoi avez-vous besoin ?',
			'launcher'    => 'WhatsApp',
			'slot'        => 'Prochain créneau libre',
			'slot_msg'    => 'Créneau souhaité',
			'qr'          => 'Ou scannez pour continuer sur votre téléphone',
			'alt'         => 'Pas de WhatsApp ? Utilisez le formulaire de contact',
			'cta_title'   => "Envie d'en parler ?",
			'cta_text'    => "Écrivez-nous sur WhatsApp. Réponse en moins d'une minute.",
			'panel_label' => 'Nous contacter sur WhatsApp',
			'close'       => 'Fermer',
			'talk'        => 'Parler à notre assistant IA',
			'talk_text'   => 'Posez vos questions à voix haute. Il répond tout de suite et peut réserver un rendez-vous.',
			'talk_name'   => 'Nom',
			'talk_email'  => 'E-mail',
			'talk_phone'  => 'Téléphone (facultatif)',
			'talk_here'   => 'Parler ici',
			'talk_call'   => 'Appeler sur WhatsApp',
			'talk_note'   => "Nous conservons vos coordonnées et une copie écrite de la conversation pour vous répondre. Le son n'est jamais conservé.",
			'talk_policy' => 'Politique de confidentialité',
			'talk_wait'   => 'Un instant...',
			'talk_scan'   => "Scannez avec votre téléphone pour appeler l'assistant sur WhatsApp.",
			'talk_back'   => 'Retour',
		),
	);
	return isset( $t[ $lang ] ) ? $t[ $lang ] : $t['en'];
}

/** Saved settings on top of the defaults. */
function ywa_get( $fresh = false ) {
	static $s = null;
	if ( null === $s || $fresh ) {
		$d     = ywa_defaults();
		$saved = get_option( 'ywa_settings', array() );
		$s     = wp_parse_args( is_array( $saved ) ? $saved : array(), $d );
		if ( empty( $s['intents'] ) || ! is_array( $s['intents'] ) ) {
			$s['intents'] = $d['intents'];
		}
		$s['intents'] = array_values( $s['intents'] );
	}
	return $s;
}
add_action( 'update_option_ywa_settings', 'ywa_flush', 10, 0 );
add_action( 'add_option_ywa_settings', 'ywa_flush', 10, 0 );
function ywa_flush() {
	ywa_get( true );
	ywa_purge_cache();
}

/** Page caches keep the old panel in the pages they stored: empty them when the settings change. Returns the caches cleared. */
function ywa_purge_cache() {
	$done = array();
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
		$done[] = 'WP Super Cache';
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$done[] = 'WP Rocket';
	}
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' );
		$done[] = 'LiteSpeed Cache';
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
		$done[] = 'W3 Total Cache';
	}
	if ( isset( $GLOBALS['wp_fastest_cache'] ) && method_exists( $GLOBALS['wp_fastest_cache'], 'deleteCache' ) ) {
		$GLOBALS['wp_fastest_cache']->deleteCache( true );
		$done[] = 'WP Fastest Cache';
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
		$done[] = 'SiteGround';
	}
	do_action( 'ywa_purge_cache' );
	return $done;
}

/** Language of the page: fr for French, en for everything else. */
function ywa_lang() {
	$l = function_exists( 'pll_current_language' ) ? (string) pll_current_language( 'slug' ) : '';
	if ( '' === $l ) {
		$l = (string) apply_filters( 'wpml_current_language', '' );
	}
	if ( '' === $l ) {
		$l = (string) determine_locale();
	}
	return (string) apply_filters( 'ywa_lang', 0 === strpos( strtolower( $l ), 'fr' ) ? 'fr' : 'en' );
}

function ywa_text( $key, $lang = null ) {
	$lang = $lang ? $lang : ywa_lang();
	$s    = ywa_get();
	$own  = isset( $s[ 't_' . $lang ][ $key ] ) ? trim( (string) $s[ 't_' . $lang ][ $key ] ) : '';
	if ( '' !== $own ) {
		return $own;
	}
	$b = ywa_builtin( $lang );
	return isset( $b[ $key ] ) ? $b[ $key ] : '';
}

/** A button's label or message in one language, falling back to the other language. */
function ywa_intent_text( $intent, $field, $lang ) {
	$other = 'fr' === $lang ? 'en' : 'fr';
	$v     = isset( $intent[ $field . '_' . $lang ] ) ? trim( (string) $intent[ $field . '_' . $lang ] ) : '';
	if ( '' === $v && isset( $intent[ $field . '_' . $other ] ) ) {
		$v = trim( (string) $intent[ $field . '_' . $other ] );
	}
	return $v;
}

function ywa_sanitize( $in ) {
	$in      = is_array( $in ) ? $in : array();
	$d       = ywa_defaults();
	$presets = ywa_presets();
	$out     = array();

	// "+44 (0)7312 131009" and "0044 7312 131009" both become 447312131009.
	$number        = preg_replace( '/\D+/', '', str_replace( '(0)', '', isset( $in['number'] ) ? (string) $in['number'] : '' ) );
	$number        = substr( preg_replace( '/^00/', '', $number ), 0, 15 );
	$out['number'] = strlen( $number ) >= 8 ? $number : '';
	$brand         = sanitize_text_field( isset( $in['brand'] ) ? $in['brand'] : '' );
	$out['brand']  = '' !== $brand ? $brand : $d['brand'];
	$code          = ywa_code( isset( $in['code'] ) ? $in['code'] : '', 6 );
	$out['code']   = strlen( $code ) >= 2 ? $code : $d['code'];

	foreach ( array( 'accent', 'accent_text', 'launch_bg', 'launch_text' ) as $k ) {
		$c         = sanitize_hex_color( isset( $in[ $k ] ) ? $in[ $k ] : '' );
		$out[ $k ] = $c ? $c : $d[ $k ];
	}
	$out['position']     = isset( $in['position'] ) && 'left' === $in['position'] ? 'left' : 'right';
	$out['launch_style'] = isset( $in['launch_style'] ) && 'icon' === $in['launch_style'] ? 'icon' : 'pill';
	foreach ( array( 'logo', 'icon', 'slots_url', 'track_url', 'alt_url_en', 'alt_url_fr', 'talk_url', 'talk_form_en', 'talk_form_fr', 'privacy_url' ) as $k ) {
		$out[ $k ] = esc_url_raw( isset( $in[ $k ] ) ? trim( (string) $in[ $k ] ) : '', array( 'http', 'https' ) );
	}
	$out['auto']   = isset( $in['auto'] ) && in_array( $in['auto'], array( 'pages', 'all', 'none' ), true ) ? $in['auto'] : $d['auto'];
	$out['scroll'] = min( 100, max( 10, isset( $in['scroll'] ) ? (int) $in['scroll'] : $d['scroll'] ) );
	foreach ( array( 'exit', 'post_cta', 'qr', 'talk_call' ) as $k ) {
		$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
	}
	$out['hide'] = sanitize_textarea_field( isset( $in['hide'] ) ? $in['hide'] : '' );

	$out['intents'] = array();
	$seen           = array();
	foreach ( isset( $in['intents'] ) && is_array( $in['intents'] ) ? array_slice( array_values( $in['intents'] ), 0, YWA_MAX_INTENTS ) : array() as $n => $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$it = array();
		foreach ( array( 'label_en', 'label_fr', 'msg_en', 'msg_fr' ) as $f ) {
			$it[ $f ] = sanitize_text_field( isset( $row[ $f ] ) ? $row[ $f ] : '' );
		}
		if ( '' === $it['label_en'] . $it['label_fr'] ) {
			continue;
		}
		if ( '' === $it['msg_en'] . $it['msg_fr'] ) {
			$it['msg_en'] = $it['label_en'];
			$it['msg_fr'] = $it['label_fr'];
		}
		$key = ywa_code( isset( $row['key'] ) ? $row['key'] : '', 12 );
		if ( '' === $key ) {
			$key = ywa_code( strtok( '' !== $it['label_en'] ? $it['label_en'] : $it['label_fr'], ' ' ), 12 );
		}
		if ( '' === $key || isset( $seen[ $key ] ) ) {
			$key = ( '' === $key ? 'I' : substr( $key, 0, 10 ) ) . ( $n + 1 );
		}
		$seen[ $key ]     = 1;
		$it['key']        = $key;
		$it['icon']       = isset( $row['icon'] ) && in_array( $row['icon'], YWA_ICONS, true ) ? $row['icon'] : 'chat';
		$out['intents'][] = $it;
	}
	if ( ! $out['intents'] ) {
		$out['intents'] = $d['intents'];
	}

	foreach ( array( 'en', 'fr' ) as $lang ) {
		$out[ 't_' . $lang ] = array();
		foreach ( array_keys( ywa_builtin( 'en' ) ) as $k ) {
			$v = sanitize_text_field( isset( $in[ 't_' . $lang ][ $k ] ) ? $in[ 't_' . $lang ][ $k ] : '' );
			if ( '' !== $v ) {
				$out[ 't_' . $lang ][ $k ] = $v;
			}
		}
	}

	$load = isset( $in['load'] ) ? (string) $in['load'] : '';
	if ( isset( $presets[ $load ] ) ) {
		foreach ( array( 'brand', 'code', 'accent', 'accent_text', 'intents' ) as $k ) {
			$out[ $k ] = $presets[ $load ][ $k ];
		}
	}
	return $out;
}

function ywa_activate() {
	if ( false === get_option( 'ywa_settings', false ) ) {
		add_option( 'ywa_settings', ywa_defaults(), '', true );
	}
	ywa_purge_cache();
}
