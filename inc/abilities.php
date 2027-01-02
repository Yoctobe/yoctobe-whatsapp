<?php
/**
 * Abilities (WordPress 6.9 and later): a connected assistant can read and change this plugin's settings,
 * through the same checks as the settings page. Only users who can manage options may run them.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_abilities_api_categories_init', function () {
	wp_register_ability_category(
		'yoctobe-whatsapp',
		array(
			'label'       => 'Yoctobe WhatsApp',
			'description' => 'Settings of the WhatsApp panel.',
		)
	);
} );

add_action( 'wp_abilities_api_init', function () {
	$can  = function () {
		return current_user_can( 'manage_options' );
	};
	$meta = function ( $readonly ) {
		return array(
			'public'       => true,
			'show_in_rest' => true,
			'mcp'          => array( 'public' => true ),
			'annotations'  => array(
				'readonly'    => $readonly,
				'destructive' => false,
				'idempotent'  => true,
			),
		);
	};

	wp_register_ability(
		'yoctobe-whatsapp/get-settings',
		array(
			'label'               => 'Get WhatsApp panel settings',
			'description'         => 'Returns the saved settings of the WhatsApp panel (number, name, site code, buttons, texts, colours, behaviour, links), with the built-in texts, the preset names, the plugin version and whether the panel is showing. Changes nothing.',
			'category'            => 'yoctobe-whatsapp',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(),
				'additionalProperties' => false,
				'default'              => array(),
			),
			'output_schema'       => array( 'type' => 'object' ),
			'execute_callback'    => 'ywa_ability_get',
			'permission_callback' => $can,
			'meta'                => $meta( true ),
		)
	);

	wp_register_ability(
		'yoctobe-whatsapp/update-settings',
		array(
			'label'               => 'Update WhatsApp panel settings',
			'description'         => 'Changes settings of the WhatsApp panel and clears the page cache so visitors see the change at once. Give only the keys to change in "settings"; every other setting is kept. Keys: number (digits with country code), brand, code, accent, accent_text, launch_bg, launch_text (hex colours), launch_style (pill or icon), position (right or left), logo, icon, slots_url, track_url, alt_url_en, alt_url_fr (addresses), talk_url (shared address of the Rayan BI voice agent; empty hides it), talk_form_en, talk_form_fr (addresses of the Rayan BI forms that receive the name, email and phone), talk_call (true or false: also offer a WhatsApp call), privacy_url (address), auto (pages, all or none), scroll (10 to 100), exit, post_cta, qr (true or false), hide (one address part per line), intents (the full list of buttons, each with key, icon, label_en, label_fr, msg_en, msg_fr), t_en and t_fr (text overrides by name; an empty text goes back to the built-in one). "preset" loads the name, site code, panel colour and buttons of a preset. With no input it only clears the page cache. Call get-settings first to see the current values.',
			'category'            => 'yoctobe-whatsapp',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'settings' => array(
						'type'                 => 'object',
						'description'          => 'Only the settings to change.',
						'additionalProperties' => true,
					),
					'preset'   => array(
						'type'        => 'string',
						'enum'        => array_keys( ywa_presets() ),
						'description' => 'Optional preset to load.',
					),
				),
				'additionalProperties' => false,
				'default'              => array(),
			),
			'output_schema'       => array( 'type' => 'object' ),
			'execute_callback'    => 'ywa_ability_update',
			'permission_callback' => $can,
			'meta'                => $meta( false ),
		)
	);
} );

function ywa_ability_state() {
	$s = ywa_get( true );
	return array(
		'version'  => YWA_VER,
		'showing'  => '' !== $s['number'],
		'settings' => $s,
	);
}

function ywa_ability_get() {
	$out                  = ywa_ability_state();
	$out['builtin_texts'] = array(
		'en' => ywa_builtin( 'en' ),
		'fr' => ywa_builtin( 'fr' ),
	);
	$out['presets']       = array_keys( ywa_presets() );
	$out['icons']         = YWA_ICONS;
	return $out;
}

function ywa_ability_update( $input = array() ) {
	$input   = rest_sanitize_object( $input );
	$set     = isset( $input['settings'] ) ? rest_sanitize_object( $input['settings'] ) : array();
	$new     = ywa_get( true );
	$before  = $new;
	$ignored = array();
	foreach ( $set as $k => $v ) {
		if ( ! array_key_exists( $k, $before ) ) {
			$ignored[] = (string) $k;
		} elseif ( 't_en' === $k || 't_fr' === $k ) {
			$new[ $k ] = array_merge( (array) $before[ $k ], rest_sanitize_object( $v ) );
		} elseif ( 'intents' === $k ) {
			$new[ $k ] = array_map( 'rest_sanitize_object', rest_sanitize_array( $v ) );
		} elseif ( is_scalar( $v ) ) {
			$new[ $k ] = is_bool( $v ) ? (int) $v : $v;
		} else {
			$ignored[] = (string) $k;
		}
	}
	if ( ! empty( $input['preset'] ) ) {
		$new['load'] = (string) $input['preset'];
	}
	$clean = ywa_sanitize( $new );
	update_option( 'ywa_settings', $clean );
	$out                  = ywa_ability_state();
	$out['changed']       = $out['settings'] != $before; // phpcs:ignore
	$out['ignored']       = $ignored;
	$out['cache_cleared'] = ywa_purge_cache();
	return $out;
}
