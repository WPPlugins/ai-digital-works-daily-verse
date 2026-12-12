<?php
/**
 * Classic widget.
 *
 * @package AIDigitalWorksDailyVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daily verse widget.
 */
class Aidwdv_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'aidwdv_daily_verse',
			__( 'AI Digital Works Daily Verse', 'ai-digital-works-daily-verse' ),
			array(
				'classname'                   => 'aidwdv-widget',
				'description'                 => __( 'A Bible verse that changes every day.', 'ai-digital-works-daily-verse' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Front-end output.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Widget settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );
		$title    = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup supplied by the theme's sidebar registration.
		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup supplied by the theme's sidebar registration.
		}
		echo aidwdv_render( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside aidwdv_render().
			array(
				'translation'    => $instance['translation'],
				'style'          => $instance['style'],
				'show_reference' => $instance['show_reference'],
			)
		);
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup supplied by the theme's sidebar registration.
	}

	/**
	 * Default widget settings.
	 *
	 * @return array
	 */
	private function defaults() {
		return array(
			'title'          => __( 'Verse of the Day', 'ai-digital-works-daily-verse' ),
			'translation'    => 'default',
			'style'          => 'default',
			'show_reference' => 'default',
		);
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Widget settings.
	 * @return string
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );
		$fields   = array(
			'translation'    => array_merge( array( 'default' => __( 'Site default', 'ai-digital-works-daily-verse' ) ), aidwdv_translations() ),
			'style'          => array_merge( array( 'default' => __( 'Site default', 'ai-digital-works-daily-verse' ) ), aidwdv_styles() ),
			'show_reference' => array(
				'default' => __( 'Site default', 'ai-digital-works-daily-verse' ),
				'1'       => __( 'Show', 'ai-digital-works-daily-verse' ),
				'0'       => __( 'Hide', 'ai-digital-works-daily-verse' ),
			),
		);
		$labels   = array(
			'translation'    => __( 'Translation:', 'ai-digital-works-daily-verse' ),
			'style'          => __( 'Display style:', 'ai-digital-works-daily-verse' ),
			'show_reference' => __( 'Reference:', 'ai-digital-works-daily-verse' ),
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'ai-digital-works-daily-verse' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>" />
		</p>
		<?php foreach ( $fields as $key => $options ) : ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"><?php echo esc_html( $labels[ $key ] ); ?></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>">
					<?php foreach ( $options as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $instance[ $key ], (string) $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
		<?php endforeach; ?>
		<?php
		return '';
	}

	/**
	 * Sanitize settings on save.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Old settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$clean          = array();
		$clean['title'] = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';

		$translation          = isset( $new_instance['translation'] ) ? sanitize_key( $new_instance['translation'] ) : 'default';
		$clean['translation'] = array_key_exists( $translation, aidwdv_translations() ) ? $translation : 'default';

		$style          = isset( $new_instance['style'] ) ? sanitize_key( $new_instance['style'] ) : 'default';
		$clean['style'] = array_key_exists( $style, aidwdv_styles() ) ? $style : 'default';

		$show                    = isset( $new_instance['show_reference'] ) ? sanitize_key( $new_instance['show_reference'] ) : 'default';
		$clean['show_reference'] = in_array( $show, array( '0', '1' ), true ) ? $show : 'default';

		return $clean;
	}
}
