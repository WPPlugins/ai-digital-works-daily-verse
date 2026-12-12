<?php
/**
 * Core functions: verse selection, rendering, assets, shortcode and block.
 *
 * @package AIDigitalWorksDailyVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings.
 *
 * @return array
 */
function aidwdv_default_settings() {
	return array(
		'translation'    => 'kjv',
		'style'          => 'light',
		'show_reference' => 1,
		'accent'         => '',
	);
}

/**
 * Saved settings merged with defaults.
 *
 * @return array
 */
function aidwdv_get_settings() {
	$saved = get_option( 'aidwdv_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, aidwdv_default_settings() );
}

/**
 * Supported translations.
 *
 * @return array Key => label.
 */
function aidwdv_translations() {
	return array(
		'kjv' => __( 'King James Version (KJV)', 'ai-digital-works-daily-verse' ),
		'web' => __( 'World English Bible (WEB)', 'ai-digital-works-daily-verse' ),
	);
}

/**
 * Supported display styles.
 *
 * @return array Key => label.
 */
function aidwdv_styles() {
	return array(
		'light'   => __( 'Light', 'ai-digital-works-daily-verse' ),
		'dark'    => __( 'Dark', 'ai-digital-works-daily-verse' ),
		'inherit' => __( 'Inherit from theme', 'ai-digital-works-daily-verse' ),
	);
}

/**
 * Built-in verse list.
 *
 * @return array List of array( reference, kjv, web ).
 */
function aidwdv_get_verses() {
	static $verses = null;
	if ( null === $verses ) {
		$verses = include AIDWDV_DIR . 'includes/verses.php';
	}
	return $verses;
}

/**
 * Day number (days since 1970-01-01) for the current date in the site's timezone.
 *
 * @return int
 */
function aidwdv_current_day_number() {
	$now  = new DateTimeImmutable( 'now', wp_timezone() );
	$days = (int) floor( gmmktime( 0, 0, 0, (int) $now->format( 'n' ), (int) $now->format( 'j' ), (int) $now->format( 'Y' ) ) / DAY_IN_SECONDS );

	/**
	 * Filters the day number used to pick the verse.
	 *
	 * @param int $days Days since 1970-01-01 in the site's timezone.
	 */
	return (int) apply_filters( 'aidwdv_day_number', $days );
}

/**
 * Verse for a given day number.
 *
 * @param int    $day         Day number.
 * @param string $translation Translation key.
 * @return array { reference, text }
 */
function aidwdv_get_verse( $day, $translation = 'kjv' ) {
	$verses = aidwdv_get_verses();
	$count  = count( $verses );
	$index  = ( ( $day % $count ) + $count ) % $count;
	$column = ( 'web' === $translation ) ? 2 : 1;
	return array(
		'reference' => $verses[ $index ][0],
		'text'      => $verses[ $index ][ $column ],
	);
}

/**
 * Normalise display options from shortcode, block or widget input.
 *
 * @param array $args Raw options.
 * @return array
 */
function aidwdv_normalize_args( $args ) {
	$settings = aidwdv_get_settings();
	$args     = is_array( $args ) ? $args : array();

	$translation = isset( $args['translation'] ) ? sanitize_key( $args['translation'] ) : '';
	if ( ! array_key_exists( $translation, aidwdv_translations() ) ) {
		$translation = $settings['translation'];
	}

	$style = isset( $args['style'] ) ? sanitize_key( $args['style'] ) : '';
	if ( ! array_key_exists( $style, aidwdv_styles() ) ) {
		$style = $settings['style'];
	}

	if ( isset( $args['show_reference'] ) && '' !== $args['show_reference'] && 'default' !== $args['show_reference'] ) {
		$show_reference = filter_var( $args['show_reference'], FILTER_VALIDATE_BOOLEAN );
	} else {
		$show_reference = ! empty( $settings['show_reference'] );
	}

	$title = isset( $args['title'] ) ? sanitize_text_field( $args['title'] ) : '';

	$level = isset( $args['heading_level'] ) ? absint( $args['heading_level'] ) : 2;
	if ( $level < 2 || $level > 6 ) {
		$level = 2;
	}

	$class = isset( $args['class'] ) ? implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $args['class'] ) ) ) : '';

	return array(
		'translation'    => $translation,
		'style'          => $style,
		'show_reference' => $show_reference,
		'title'          => $title,
		'heading_level'  => $level,
		'class'          => trim( $class ),
		'accent'         => sanitize_hex_color( $settings['accent'] ),
	);
}

/**
 * Register front-end assets.
 */
function aidwdv_register_assets() {
	wp_register_style( 'aidwdv-style', AIDWDV_URL . 'assets/css/ai-digital-works-daily-verse.css', array(), AIDWDV_VERSION );
	wp_register_script(
		'aidwdv-verses-kjv',
		AIDWDV_URL . 'assets/js/verses-kjv.js',
		array(),
		AIDWDV_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_register_script(
		'aidwdv-verses-web',
		AIDWDV_URL . 'assets/js/verses-web.js',
		array(),
		AIDWDV_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_register_script(
		'aidwdv-frontend',
		AIDWDV_URL . 'assets/js/frontend.js',
		array(),
		AIDWDV_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Render the verse markup.
 *
 * The server renders today's verse. A small deferred script re-checks the date in
 * the visitor's browser (using the site's timezone) and swaps in the right verse
 * when a full-page cache served an older copy of the page.
 *
 * @param array $args Display options.
 * @return string HTML.
 */
function aidwdv_render( $args = array() ) {
	$args  = aidwdv_normalize_args( $args );
	$day   = aidwdv_current_day_number();
	$verse = aidwdv_get_verse( $day, $args['translation'] );

	wp_enqueue_style( 'aidwdv-style' );
	wp_enqueue_script( 'aidwdv-verses-' . $args['translation'] );
	wp_enqueue_script( 'aidwdv-frontend' );

	$tz_string = wp_timezone_string();
	$offset    = (int) round( (float) get_option( 'gmt_offset', 0 ) * 60 );

	$classes = array( 'aidwdv', 'aidwdv--' . $args['style'] );
	if ( '' !== $args['class'] ) {
		$classes[] = $args['class'];
	}

	$style_attr = '';
	if ( $args['accent'] ) {
		$style_attr = '--aidwdv-accent:' . $args['accent'] . ';';
	}

	$labels = array(
		'kjv' => 'KJV',
		'web' => 'WEB',
	);

	ob_start();
	?>
	<figure class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $style_attr ? ' style="' . esc_attr( $style_attr ) . '"' : ''; ?> data-aidwdv-translation="<?php echo esc_attr( $args['translation'] ); ?>" data-aidwdv-tz="<?php echo esc_attr( $tz_string ); ?>" data-aidwdv-offset="<?php echo esc_attr( (string) $offset ); ?>" data-aidwdv-day="<?php echo esc_attr( (string) $day ); ?>">
		<?php if ( '' !== $args['title'] ) : ?>
			<?php
			printf(
				'<h%1$d class="aidwdv__title">%2$s</h%1$d>',
				(int) $args['heading_level'],
				esc_html( $args['title'] )
			);
			?>
		<?php endif; ?>
		<blockquote class="aidwdv__quote">
			<p class="aidwdv__text"><?php echo esc_html( $verse['text'] ); ?></p>
		</blockquote>
		<?php if ( $args['show_reference'] ) : ?>
			<figcaption class="aidwdv__caption">
				<cite class="aidwdv__ref"><?php echo esc_html( $verse['reference'] ); ?></cite>
				<span class="aidwdv__translation"><?php echo esc_html( $labels[ $args['translation'] ] ); ?></span>
			</figcaption>
		<?php endif; ?>
	</figure>
	<?php
	return (string) ob_get_clean();
}

/**
 * Shortcode handler: [aidw_daily_verse].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function aidwdv_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'translation'    => '',
			'style'          => '',
			'show_reference' => '',
			'title'          => '',
			'heading_level'  => 2,
			'class'          => '',
		),
		$atts,
		'aidw_daily_verse'
	);
	return aidwdv_render( $atts );
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function aidwdv_render_block( $attributes ) {
	$args = array(
		'translation'    => isset( $attributes['translation'] ) ? $attributes['translation'] : '',
		'style'          => isset( $attributes['displayStyle'] ) ? $attributes['displayStyle'] : '',
		'show_reference' => isset( $attributes['showReference'] ) ? $attributes['showReference'] : '',
		'title'          => isset( $attributes['title'] ) ? $attributes['title'] : '',
		'heading_level'  => isset( $attributes['headingLevel'] ) ? $attributes['headingLevel'] : 2,
		'class'          => isset( $attributes['className'] ) ? $attributes['className'] : '',
	);

	$html = aidwdv_render( $args );

	$wrapper = get_block_wrapper_attributes( array( 'class' => 'aidwdv-block' ) );
	return '<div ' . $wrapper . '>' . $html . '</div>';
}

/**
 * Init: assets, shortcode, block.
 */
function aidwdv_init() {
	aidwdv_register_assets();
	add_shortcode( 'aidw_daily_verse', 'aidwdv_shortcode' );
	register_block_type(
		AIDWDV_DIR . 'blocks/daily-verse',
		array(
			'render_callback' => 'aidwdv_render_block',
		)
	);
}

/**
 * Register the classic widget.
 */
function aidwdv_register_widget() {
	register_widget( 'Aidwdv_Widget' );
}

/**
 * Settings link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function aidwdv_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=ai-digital-works-daily-verse' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'ai-digital-works-daily-verse' ) . '</a>' );
	return $links;
}
