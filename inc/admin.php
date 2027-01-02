<?php
/**
 * Settings page: Settings > WhatsApp panel.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	register_setting(
		'ywa',
		'ywa_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ywa_sanitize',
			'default'           => array(),
		)
	);
} );

add_action( 'admin_menu', function () {
	add_options_page( __( 'WhatsApp panel', 'yoctobe-whatsapp' ), __( 'WhatsApp panel', 'yoctobe-whatsapp' ), 'manage_options', 'yoctobe-whatsapp', 'ywa_admin_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( YWA_FILE ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=yoctobe-whatsapp' ) ) . '">' . esc_html__( 'Settings', 'yoctobe-whatsapp' ) . '</a>' );
	return $links;
} );

add_action( 'admin_notices', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'plugins' === $screen->id && current_user_can( 'manage_options' ) && '' === ywa_get()['number'] ) {
		echo '<div class="notice notice-info"><p>' . wp_kses_post( sprintf(
			/* translators: %s: link to the settings page */
			__( 'Yoctobe WhatsApp stays hidden until it has a number. <a href="%s">Add the WhatsApp number</a>.', 'yoctobe-whatsapp' ),
			esc_url( admin_url( 'options-general.php?page=yoctobe-whatsapp' ) )
		) ) . '</p></div>';
	}
} );

function ywa_admin_text( $name, $value, $attrs = '' ) {
	printf( '<input type="text" class="regular-text" name="ywa_settings%s" value="%s" %s>', esc_attr( $name ), esc_attr( $value ), $attrs ); // phpcs:ignore
}

function ywa_admin_check( $key, $label ) {
	$s = ywa_get();
	printf( '<label><input type="checkbox" name="ywa_settings[%1$s]" value="1" %2$s> %3$s</label>', esc_attr( $key ), checked( ! empty( $s[ $key ] ), true, false ), esc_html( $label ) );
}

function ywa_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s       = ywa_get();
	$presets = ywa_presets();
	$labels  = array(
		'trust'       => __( 'Line under the name', 'yoctobe-whatsapp' ),
		'question'    => __( 'Question above the buttons', 'yoctobe-whatsapp' ),
		'launcher'    => __( 'Launcher label', 'yoctobe-whatsapp' ),
		'slot'        => __( 'Free slot label', 'yoctobe-whatsapp' ),
		'slot_msg'    => __( 'Slot wording in the message', 'yoctobe-whatsapp' ),
		'qr'          => __( 'Text beside the QR code', 'yoctobe-whatsapp' ),
		'alt'         => __( 'Link for visitors without WhatsApp', 'yoctobe-whatsapp' ),
		'cta_title'   => __( 'Block under posts: title', 'yoctobe-whatsapp' ),
		'cta_text'    => __( 'Block under posts: text', 'yoctobe-whatsapp' ),
		'panel_label' => __( 'Name read by screen readers', 'yoctobe-whatsapp' ),
		'close'       => __( 'Close button', 'yoctobe-whatsapp' ),
		'talk'        => __( 'Voice agent: button and title', 'yoctobe-whatsapp' ),
		'talk_text'   => __( 'Voice agent: line under the title', 'yoctobe-whatsapp' ),
		'talk_name'   => __( 'Voice agent: name', 'yoctobe-whatsapp' ),
		'talk_email'  => __( 'Voice agent: email', 'yoctobe-whatsapp' ),
		'talk_phone'  => __( 'Voice agent: phone', 'yoctobe-whatsapp' ),
		'talk_here'   => __( 'Voice agent: talk on the page', 'yoctobe-whatsapp' ),
		'talk_call'   => __( 'Voice agent: call on WhatsApp', 'yoctobe-whatsapp' ),
		'talk_note'   => __( 'Voice agent: privacy note', 'yoctobe-whatsapp' ),
		'talk_policy' => __( 'Voice agent: privacy link', 'yoctobe-whatsapp' ),
		'talk_wait'   => __( 'Voice agent: while it opens', 'yoctobe-whatsapp' ),
		'talk_scan'   => __( 'Voice agent: text under the call QR code', 'yoctobe-whatsapp' ),
		'talk_back'   => __( 'Voice agent: back', 'yoctobe-whatsapp' ),
	);
	$example = $s['code'] . '-' . $s['intents'][0]['key'] . '-EN-128';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'WhatsApp panel', 'yoctobe-whatsapp' ); ?></h1>
		<?php if ( '' === $s['number'] ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'Nothing shows on the site until a WhatsApp number is saved here.', 'yoctobe-whatsapp' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'ywa' ); ?>

			<h2><?php esc_html_e( 'Number and site', 'yoctobe-whatsapp' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ywa-number"><?php esc_html_e( 'WhatsApp number', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[number]', $s['number'], 'id="ywa-number" inputmode="numeric" placeholder="447000000000"' ); ?>
					<p class="description"><?php esc_html_e( 'The business number with the booking assistant, with country code, digits only.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-brand"><?php esc_html_e( 'Name in the panel', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[brand]', $s['brand'], 'id="ywa-brand"' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-code"><?php esc_html_e( 'Site code', 'yoctobe-whatsapp' ); ?></label></th>
					<td><input type="text" id="ywa-code" class="small-text" name="ywa_settings[code]" value="<?php echo esc_attr( $s['code'] ); ?>" maxlength="6" style="text-transform:uppercase">
					<p class="description">
						<?php
						/* translators: %s: example reference code */
						echo esc_html( sprintf( __( 'Two to six capital letters or digits. It starts every reference code, for example %s (site, button, language, page number).', 'yoctobe-whatsapp' ), $example ) );
						?>
					</p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-load"><?php esc_html_e( 'Load a preset', 'yoctobe-whatsapp' ); ?></label></th>
					<td><select id="ywa-load" name="ywa_settings[load]">
						<option value=""><?php esc_html_e( 'Keep what is below', 'yoctobe-whatsapp' ); ?></option>
						<?php foreach ( $presets as $id => $p ) : ?>
						<option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $p['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php esc_html_e( 'On save, a preset replaces the name, the site code, the panel colour and the buttons. Everything else is kept.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Buttons', 'yoctobe-whatsapp' ); ?></h2>
			<p><?php esc_html_e( 'The first button is the main one: it is highlighted, and the free slot and the phone prompt use it. Empty a row to remove it. The reference code is added to the message for you.', 'yoctobe-whatsapp' ); ?></p>
			<table class="widefat striped" style="max-width:1200px">
				<thead><tr>
					<th style="width:110px"><?php esc_html_e( 'Key', 'yoctobe-whatsapp' ); ?></th>
					<th style="width:110px"><?php esc_html_e( 'Icon', 'yoctobe-whatsapp' ); ?></th>
					<th><?php esc_html_e( 'Label and message, English', 'yoctobe-whatsapp' ); ?></th>
					<th><?php esc_html_e( 'Label and message, French', 'yoctobe-whatsapp' ); ?></th>
				</tr></thead>
				<tbody>
				<?php
				for ( $i = 0; $i < YWA_MAX_INTENTS; $i++ ) :
					$it = isset( $s['intents'][ $i ] ) ? $s['intents'][ $i ] : array();
					$g  = function ( $k ) use ( $it ) {
						return isset( $it[ $k ] ) ? $it[ $k ] : '';
					};
					$n  = '[intents][' . $i . ']';
					?>
					<tr>
						<td><input type="text" name="ywa_settings<?php echo esc_attr( $n ); ?>[key]" value="<?php echo esc_attr( $g( 'key' ) ); ?>" maxlength="12" style="width:100%;text-transform:uppercase" aria-label="<?php esc_attr_e( 'Key', 'yoctobe-whatsapp' ); ?>"></td>
						<td><select name="ywa_settings<?php echo esc_attr( $n ); ?>[icon]" aria-label="<?php esc_attr_e( 'Icon', 'yoctobe-whatsapp' ); ?>">
							<?php foreach ( YWA_ICONS as $ic ) : ?>
							<option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $g( 'icon' ), $ic ); ?>><?php echo esc_html( $ic ); ?></option>
							<?php endforeach; ?>
						</select></td>
						<?php foreach ( array( 'en', 'fr' ) as $l ) : ?>
						<td>
							<input type="text" name="ywa_settings<?php echo esc_attr( $n ); ?>[label_<?php echo esc_attr( $l ); ?>]" value="<?php echo esc_attr( $g( 'label_' . $l ) ); ?>" style="width:100%" placeholder="<?php esc_attr_e( 'Button label', 'yoctobe-whatsapp' ); ?>">
							<input type="text" name="ywa_settings<?php echo esc_attr( $n ); ?>[msg_<?php echo esc_attr( $l ); ?>]" value="<?php echo esc_attr( $g( 'msg_' . $l ) ); ?>" style="width:100%;margin-top:4px" placeholder="<?php esc_attr_e( 'Message WhatsApp opens with', 'yoctobe-whatsapp' ); ?>">
						</td>
						<?php endforeach; ?>
					</tr>
				<?php endfor; ?>
				</tbody>
			</table>

			<h2><?php esc_html_e( 'Voice agent', 'yoctobe-whatsapp' ); ?></h2>
			<p><?php esc_html_e( 'Adds a button to the panel. The visitor leaves a name, an email address and, if they wish, a phone number, then talks with the agent on the page or calls it on WhatsApp.', 'yoctobe-whatsapp' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ywa-talk-url"><?php esc_html_e( 'Agent address', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[talk_url]', $s['talk_url'], 'id="ywa-talk-url" placeholder="https://"' ); ?>
					<p class="description"><?php esc_html_e( 'In Rayan BI, open the voice agent and copy the line under "Or share its address". Change it here at any time. Empty hides the button.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-talk-en"><?php esc_html_e( 'Form for the details, English', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[talk_form_en]', $s['talk_form_en'], 'id="ywa-talk-en" placeholder="https://"' ); ?>
					<p class="description"><?php echo wp_kses_post( __( 'Address of a Rayan BI form, without captcha, whose questions have the keys <code>first_name</code>, <code>email</code> and <code>phone</code>. It creates the contact, so the agent knows who is talking. With no form at all, the agent opens without asking for details.', 'yoctobe-whatsapp' ) ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-talk-fr"><?php esc_html_e( 'Form for the details, French', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[talk_form_fr]', $s['talk_form_fr'], 'id="ywa-talk-fr" placeholder="https://"' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'WhatsApp call', 'yoctobe-whatsapp' ); ?></th>
					<td><?php ywa_admin_check( 'talk_call', __( 'Also offer to call the agent on the WhatsApp number above (it must accept calls). On desktop, a QR code opens the call on a phone.', 'yoctobe-whatsapp' ) ); ?></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-privacy"><?php esc_html_e( 'Privacy policy', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[privacy_url]', $s['privacy_url'], 'id="ywa-privacy" placeholder="' . esc_attr( (string) get_privacy_policy_url() ) . '"' ); ?>
					<p class="description"><?php esc_html_e( 'Linked under the form. Empty uses the page chosen in Settings > Privacy.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Behaviour', 'yoctobe-whatsapp' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ywa-auto"><?php esc_html_e( 'Open by itself', 'yoctobe-whatsapp' ); ?></label></th>
					<td><select id="ywa-auto" name="ywa_settings[auto]">
						<option value="pages" <?php selected( $s['auto'], 'pages' ); ?>><?php esc_html_e( 'On pages only (products, pricing, contact), not on blog posts', 'yoctobe-whatsapp' ); ?></option>
						<option value="all" <?php selected( $s['auto'], 'all' ); ?>><?php esc_html_e( 'Everywhere', 'yoctobe-whatsapp' ); ?></option>
						<option value="none" <?php selected( $s['auto'], 'none' ); ?>><?php esc_html_e( 'Never: only when the visitor clicks', 'yoctobe-whatsapp' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Once per visit, and never again after the visitor closes it. On phones a small prompt appears above the button instead of the whole panel.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-scroll"><?php esc_html_e( 'After scrolling', 'yoctobe-whatsapp' ); ?></label></th>
					<td><input type="number" id="ywa-scroll" class="small-text" name="ywa_settings[scroll]" value="<?php echo esc_attr( $s['scroll'] ); ?>" min="10" max="100" step="5"> %</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Also', 'yoctobe-whatsapp' ); ?></th>
					<td><fieldset>
						<?php ywa_admin_check( 'exit', __( 'Open when a desktop visitor moves the mouse up to leave the page', 'yoctobe-whatsapp' ) ); ?><br>
						<?php ywa_admin_check( 'post_cta', __( 'Add the block with the buttons under each blog post', 'yoctobe-whatsapp' ) ); ?><br>
						<?php ywa_admin_check( 'qr', __( 'Show a QR code on desktop, to continue on a phone', 'yoctobe-whatsapp' ) ); ?>
					</fieldset></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-position"><?php esc_html_e( 'Corner', 'yoctobe-whatsapp' ); ?></label></th>
					<td><select id="ywa-position" name="ywa_settings[position]">
						<option value="right" <?php selected( $s['position'], 'right' ); ?>><?php esc_html_e( 'Bottom right', 'yoctobe-whatsapp' ); ?></option>
						<option value="left" <?php selected( $s['position'], 'left' ); ?>><?php esc_html_e( 'Bottom left', 'yoctobe-whatsapp' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-hide"><?php esc_html_e( 'Hide on these addresses', 'yoctobe-whatsapp' ); ?></label></th>
					<td><textarea id="ywa-hide" name="ywa_settings[hide]" rows="3" class="large-text code" placeholder="/checkout/"><?php echo esc_textarea( $s['hide'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'One part of an address per line. The panel, the block and the shortcode stay off any page whose address contains one of them.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Colours', 'yoctobe-whatsapp' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				foreach ( array(
					'accent'      => __( 'Panel colour', 'yoctobe-whatsapp' ),
					'accent_text' => __( 'Text on the panel colour', 'yoctobe-whatsapp' ),
					'launch_bg'   => __( 'Launcher colour', 'yoctobe-whatsapp' ),
					'launch_text' => __( 'Launcher text and icon', 'yoctobe-whatsapp' ),
				) as $k => $label ) :
					?>
				<tr>
					<th scope="row"><label for="ywa-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></label></th>
					<td><input type="color" id="ywa-<?php echo esc_attr( $k ); ?>" name="ywa_settings[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( $s[ $k ] ); ?>"></td>
				</tr>
				<?php endforeach; ?>
			</table>

			<h2><?php esc_html_e( 'Texts', 'yoctobe-whatsapp' ); ?></h2>
			<p><?php esc_html_e( 'Leave a box empty to use the built-in text shown in grey.', 'yoctobe-whatsapp' ); ?></p>
			<table class="widefat striped" style="max-width:1200px">
				<thead><tr><th style="width:240px"></th><th><?php esc_html_e( 'English', 'yoctobe-whatsapp' ); ?></th><th><?php esc_html_e( 'French', 'yoctobe-whatsapp' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( $labels as $k => $label ) : ?>
					<tr>
						<td><?php echo esc_html( $label ); ?></td>
						<?php foreach ( array( 'en', 'fr' ) as $l ) : ?>
						<td><input type="text" style="width:100%" name="ywa_settings[t_<?php echo esc_attr( $l ); ?>][<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( isset( $s[ 't_' . $l ][ $k ] ) ? $s[ 't_' . $l ][ $k ] : '' ); ?>" placeholder="<?php echo esc_attr( ywa_builtin( $l )[ $k ] ); ?>" aria-label="<?php echo esc_attr( $label . ' (' . $l . ')' ); ?>"></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<h2><?php esc_html_e( 'Links and connections', 'yoctobe-whatsapp' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ywa-alt-en"><?php esc_html_e( 'Contact page, English', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[alt_url_en]', $s['alt_url_en'], 'id="ywa-alt-en" placeholder="' . esc_attr( home_url( '/contact/' ) ) . '"' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-alt-fr"><?php esc_html_e( 'Contact page, French', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[alt_url_fr]', $s['alt_url_fr'], 'id="ywa-alt-fr"' ); ?>
					<p class="description"><?php esc_html_e( 'For visitors without WhatsApp. Empty uses the English one.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-logo"><?php esc_html_e( 'Logo in the panel', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[logo]', $s['logo'], 'id="ywa-logo" placeholder="https://"' ); ?>
					<p class="description"><?php esc_html_e( 'Address of a square image. Empty uses the site icon.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-icon"><?php esc_html_e( 'Launcher icon', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[icon]', $s['icon'], 'id="ywa-icon" placeholder="https://"' ); ?>
					<p class="description"><?php esc_html_e( 'Address of your own icon, for example the official WhatsApp one from their brand page. It is shown as it is, never recoloured. Empty uses a plain chat bubble.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-launch-style"><?php esc_html_e( 'Launcher shape', 'yoctobe-whatsapp' ); ?></label></th>
					<td><select id="ywa-launch-style" name="ywa_settings[launch_style]">
						<option value="pill" <?php selected( $s['launch_style'], 'pill' ); ?>><?php esc_html_e( 'Coloured button with the icon and the label', 'yoctobe-whatsapp' ); ?></option>
						<option value="icon" <?php selected( $s['launch_style'], 'icon' ); ?>><?php esc_html_e( 'Your icon alone, with no background', 'yoctobe-whatsapp' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'The second choice needs a launcher icon above.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-slots"><?php esc_html_e( 'Free slots address', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[slots_url]', $s['slots_url'], 'id="ywa-slots" placeholder="https://"' ); ?>
					<p class="description"><?php echo wp_kses_post( __( 'Optional. An address that answers <code>{"slots":["2027-01-05T10:00:00Z"]}</code>. The panel then shows the next free slot, and one tap asks for it.', 'yoctobe-whatsapp' ) ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ywa-track"><?php esc_html_e( 'Click log address', 'yoctobe-whatsapp' ); ?></label></th>
					<td><?php ywa_admin_text( '[track_url]', $s['track_url'], 'id="ywa-track" placeholder="https://"' ); ?>
					<p class="description"><?php esc_html_e( 'Optional. Each click is posted here with its reference code, page and campaign, and the code gets four extra characters so a booking can be matched to its click.', 'yoctobe-whatsapp' ); ?></p></td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Using it', 'yoctobe-whatsapp' ); ?></h2>
		<ul class="ul-disc">
			<li><?php echo wp_kses_post( __( 'Block with every button: <code>[yoctobe_whatsapp]</code>. One button: <code>[yoctobe_whatsapp intent="KEY" label="Your label"]</code>.', 'yoctobe-whatsapp' ) ); ?></li>
			<li><?php echo wp_kses_post( __( 'Any link or menu item that points to <code>#whatsapp</code> opens the panel, and one to <code>#talk</code> opens it on the voice agent.', 'yoctobe-whatsapp' ) ); ?></li>
			<li><?php echo wp_kses_post( __( 'Google Analytics receives <code>whatsapp_open</code> and <code>whatsapp_click</code>. Mark <code>whatsapp_click</code> as a key event to count conversions.', 'yoctobe-whatsapp' ) ); ?></li>
			<li>
				<?php
				/* translators: 1: installed version, 2: last update line */
				echo esc_html( sprintf( __( 'Version %1$s. Updates install themselves from GitHub. %2$s', 'yoctobe-whatsapp' ), YWA_VER, (string) get_option( 'ywa_update_log', '' ) ) );
				?>
			</li>
		</ul>
	</div>
	<?php
}
