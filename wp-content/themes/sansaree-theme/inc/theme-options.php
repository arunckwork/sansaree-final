<?php
/**
 * Theme Options Page Setup
 * 
 * Provides Theme Options support via ACF PRO if available,
 * or native WordPress Admin Options pages if using ACF Free / no plugin.
 *
 * @package sansaree
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Helper function to get theme option values.
 * Checks ACF Options page first, falls back to native WP options.
 *
 * @param string $name Option key without prefix.
 * @param mixed  $default Default value if option is empty.
 * @return mixed
 */
function sansaree_get_option($name, $default = '')
{
	if (function_exists('get_field')) {
		$acf_val = get_field($name, 'option');
		if (!empty($acf_val)) {
			return $acf_val;
		}
	}
	return get_option('sansaree_' . $name, $default);
}



/**
 * Native WordPress Admin Menu Page fallback for ACF Free
 */
add_action('admin_menu', 'sansaree_register_native_theme_options');
function sansaree_register_native_theme_options()
{
	add_menu_page(
		__('Theme Options', 'sansaree'),
		__('Theme Options', 'sansaree'),
		'manage_options',
		'theme-general-settings',
		'sansaree_render_general_options_page',
		'dashicons-admin-generic',
		60
	);

	add_submenu_page(
		'theme-general-settings',
		__('Theme General Settings', 'sansaree'),
		__('General Settings', 'sansaree'),
		'manage_options',
		'theme-general-settings',
		'sansaree_render_general_options_page'
	);


	add_submenu_page(
		'theme-general-settings',
		__('Footer Settings', 'sansaree'),
		__('Footer Settings', 'sansaree'),
		'manage_options',
		'theme-footer-settings',
		'sansaree_render_footer_options_page'
	);
}

add_action('admin_init', 'sansaree_register_theme_settings');
function sansaree_register_theme_settings()
{
	// General Settings
	register_setting('sansaree_general_group', 'sansaree_phone');
	register_setting('sansaree_general_group', 'sansaree_email');
	register_setting('sansaree_general_group', 'sansaree_contact_email', array(
		'sanitize_callback' => 'sanitize_email',
	));
	register_setting('sansaree_general_group', 'sansaree_address');

	// Header Settings - Announcements Repeater Array
	register_setting('sansaree_header_group', 'sansaree_announcements', array(
		'type' => 'array',
		'sanitize_callback' => 'sansaree_sanitize_announcements',
		'default' => array(),
	));

	// Footer Settings
	register_setting('sansaree_footer_group', 'sansaree_footer_copyright');
	register_setting('sansaree_footer_group', 'sansaree_footer_about');
}


/**
 * Render General Settings Page
 */
function sansaree_render_general_options_page()
{
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Theme General Settings', 'sansaree'); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields('sansaree_general_group');
			do_settings_sections('sansaree_general_group');
			?>
			<table class="form-table">
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Phone Number', 'sansaree'); ?></th>
					<td><input type="text" name="sansaree_phone"
							value="<?php echo esc_attr(get_option('sansaree_phone')); ?>" class="regular-text" /></td>
				</tr>
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Email Address', 'sansaree'); ?></th>
					<td><input type="email" name="sansaree_email"
							value="<?php echo esc_attr(get_option('sansaree_email')); ?>" class="regular-text" /></td>
				</tr>
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Contact Form Recipient Email', 'sansaree'); ?></th>
					<td>
						<input type="email" name="sansaree_contact_email"
							value="<?php echo esc_attr(get_option('sansaree_contact_email')); ?>" class="regular-text"
							placeholder="<?php echo esc_attr(get_option('admin_email')); ?>" />
						<p class="description">
							<?php esc_html_e('Messages from the Contact Us form will be sent here. Leave blank to use the General Email Address or WordPress Admin Email.', 'sansaree'); ?>
						</p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Address', 'sansaree'); ?></th>
					<td><textarea name="sansaree_address" class="large-text"
							rows="3"><?php echo esc_textarea(get_option('sansaree_address')); ?></textarea></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}


/**
 * Render Footer Settings Page
 */
function sansaree_render_footer_options_page()
{
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Footer Settings', 'sansaree'); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields('sansaree_footer_group');
			do_settings_sections('sansaree_footer_group');
			?>
			<table class="form-table">
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Footer About Text', 'sansaree'); ?></th>
					<td><textarea name="sansaree_footer_about" class="large-text"
							rows="4"><?php echo esc_textarea(get_option('sansaree_footer_about')); ?></textarea></td>
				</tr>
				<tr valign="top">
					<th scope="row"><?php esc_html_e('Copyright Text', 'sansaree'); ?></th>
					<td><input type="text" name="sansaree_footer_copyright"
							value="<?php echo esc_attr(get_option('sansaree_footer_copyright')); ?>" class="large-text" />
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}


