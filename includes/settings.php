<?php
/**
 * Settings page (Settings > Daily Verse).
 *
 * @package AIDigitalWorksDailyVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'aidwdv_admin_menu' );
add_action( 'admin_init', 'aidwdv_admin_init' );

/**
 * Add the settings page.
 */
function aidwdv_admin_menu() {
	add_options_page(
		__( 'AI Digital Works Daily Verse', 'ai-digital-works-daily-verse' ),
		__( 'Daily Verse', 'ai-digital-works-daily-verse' ),
		'manage_options',
		'ai-digital-works-daily-verse',
		'aidwdv_settings_page'
	);
}

/**
 * Register the setting and its fields.
 */
function aidwdv_admin_init() {
	register_setting(
		'aidwdv_settings_group',
		'aidwdv_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aidwdv_sanitize_settings',
			'default'           => aidwdv_default_settings(),
		)
	);

	add_settings_section( 'aidwdv_main', '', '__return_false', 'ai-digital-works-daily-verse' );

	add_settings_field( 'aidwdv_translation', __( 'Translation', 'ai-digital-works-daily-verse' ), 'aidwdv_field_translation', 'ai-digital-works-daily-verse', 'aidwdv_main', array( 'label_for' => 'aidwdv_translation' ) );
	add_settings_field( 'aidwdv_style', __( 'Display style', 'ai-digital-works-daily-verse' ), 'aidwdv_field_style', 'ai-digital-works-daily-verse', 'aidwdv_main', array( 'label_for' => 'aidwdv_style' ) );
	add_settings_field( 'aidwdv_show_reference', __( 'Reference', 'ai-digital-works-daily-verse' ), 'aidwdv_field_show_reference', 'ai-digital-works-daily-verse', 'aidwdv_main', array( 'label_for' => 'aidwdv_show_reference' ) );
	add_settings_field( 'aidwdv_accent', __( 'Accent color', 'ai-digital-works-daily-verse' ), 'aidwdv_field_accent', 'ai-digital-works-daily-verse', 'aidwdv_main', array( 'label_for' => 'aidwdv_accent' ) );
}

/**
 * Sanitize the settings array.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function aidwdv_sanitize_settings( $input ) {
	$defaults = aidwdv_default_settings();
	$input    = is_array( $input ) ? $input : array();
	$clean    = array();

	$translation          = isset( $input['translation'] ) ? sanitize_key( $input['translation'] ) : '';
	$clean['translation'] = array_key_exists( $translation, aidwdv_translations() ) ? $translation : $defaults['translation'];

	$style          = isset( $input['style'] ) ? sanitize_key( $input['style'] ) : '';
	$clean['style'] = array_key_exists( $style, aidwdv_styles() ) ? $style : $defaults['style'];

	$clean['show_reference'] = empty( $input['show_reference'] ) ? 0 : 1;

	$accent          = isset( $input['accent'] ) ? sanitize_hex_color( $input['accent'] ) : '';
	$clean['accent'] = $accent ? $accent : '';

	return $clean;
}

/**
 * Translation field.
 */
function aidwdv_field_translation() {
	$settings = aidwdv_get_settings();
	echo '<select id="aidwdv_translation" name="aidwdv_settings[translation]">';
	foreach ( aidwdv_translations() as $value => $label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $value ), selected( $settings['translation'], $value, false ), esc_html( $label ) );
	}
	echo '</select>';
}

/**
 * Style field.
 */
function aidwdv_field_style() {
	$settings = aidwdv_get_settings();
	echo '<select id="aidwdv_style" name="aidwdv_settings[style]">';
	foreach ( aidwdv_styles() as $value => $label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $value ), selected( $settings['style'], $value, false ), esc_html( $label ) );
	}
	echo '</select>';
	echo '<p class="description">' . esc_html__( '"Inherit from theme" uses your theme\'s text color and background.', 'ai-digital-works-daily-verse' ) . '</p>';
}

/**
 * Show reference field.
 */
function aidwdv_field_show_reference() {
	$settings = aidwdv_get_settings();
	printf(
		'<label><input type="checkbox" id="aidwdv_show_reference" name="aidwdv_settings[show_reference]" value="1" %1$s /> %2$s</label>',
		checked( ! empty( $settings['show_reference'] ), true, false ),
		esc_html__( 'Show the reference (for example "John 3:16") under the verse', 'ai-digital-works-daily-verse' )
	);
}

/**
 * Accent color field.
 */
function aidwdv_field_accent() {
	$settings = aidwdv_get_settings();
	printf(
		'<input type="text" id="aidwdv_accent" name="aidwdv_settings[accent]" value="%1$s" class="regular-text" placeholder="#2f6f4f" pattern="#([0-9a-fA-F]{3}){1,2}" />',
		esc_attr( $settings['accent'] )
	);
	echo '<p class="description">' . esc_html__( 'Optional hex color for the quote bar and reference, for example #2f6f4f. Leave empty for the default.', 'ai-digital-works-daily-verse' ) . '</p>';
}

/**
 * Render the settings page.
 */
function aidwdv_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'aidwdv_settings_group' );
			do_settings_sections( 'ai-digital-works-daily-verse' );
			submit_button();
			?>
		</form>
		<h2><?php esc_html_e( 'How to show the verse', 'ai-digital-works-daily-verse' ); ?></h2>
		<ul class="ul-disc">
			<li><?php esc_html_e( 'Block editor: add the "Daily Verse" block.', 'ai-digital-works-daily-verse' ); ?></li>
			<li><?php esc_html_e( 'Widgets: add the "AI Digital Works Daily Verse" widget.', 'ai-digital-works-daily-verse' ); ?></li>
			<li>
				<?php esc_html_e( 'Anywhere else (page builders, classic editor):', 'ai-digital-works-daily-verse' ); ?>
				<code>[aidw_daily_verse]</code>
				<code>[aidw_daily_verse translation="web" style="dark" show_reference="no" title="Verse of the Day"]</code>
			</li>
		</ul>
		<h2><?php esc_html_e( "Today's verse", 'ai-digital-works-daily-verse' ); ?></h2>
		<div style="max-width:640px">
			<?php echo aidwdv_render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside aidwdv_render(). ?>
		</div>
	</div>
	<?php
}
