<?php

$course_id          = get_the_ID();
$description        = '';
$widget_description = isset( $settings['about_section_description_text'] ) ? (string) $settings['about_section_description_text'] : '';
$from_widget        = '' !== trim( wp_strip_all_tags( $widget_description ) );

if ( $from_widget ) {
	$description = $widget_description;
}

// Elementor replaces post_content, so the course builder description is kept in this meta.
if ( ! $from_widget && class_exists( '\TUTOR\Course' ) && defined( '\TUTOR\Course::ELEMENTOR_OLD_POST_CONTENT_META' ) ) {
	$saved_description = get_post_meta( $course_id, \TUTOR\Course::ELEMENTOR_OLD_POST_CONTENT_META, true );
	if ( is_string( $saved_description ) ) {
		$description = $saved_description;
	}
}

if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
	$description = (string) get_post_field( 'post_content', $course_id, 'raw' );
}

$excerpt        = tutor_get_the_excerpt( $course_id );
$is_description = '' !== trim( wp_strip_all_tags( $description ) );
$string         = $is_description ? $description : $excerpt;
$is_enabled     = get_tutor_option( 'enable_course_about' );
$limit          = 100;
$has_show_more  = false;

if ( strlen( wp_strip_all_tags( (string) $string ) ) > $limit ) {
	$has_show_more = true;
}
?>

<?php if ( $is_enabled && '' !== trim( wp_strip_all_tags( (string) $string ) ) ) : ?>
	<div class='etlms-course-about tutor-mb-48'>
		<div class='<?php echo $has_show_more ? 'tutor-toggle-more-content tutor-toggle-more-collapsed' : ''; ?>' <?php echo $has_show_more ? "data-tutor-toggle-more-content data-toggle-height='200' style='height: 200px;'" : ''; ?>>
			<h2 class="tutor-course-details-heading tutor-fs-5 tutor-fw-bold tutor-color-black tutor-mb-12">
				<?php echo esc_html( $settings['about_section_title_text'] ); ?>
			</h2>

			<div class="tutor-course-details-content tutor-fs-6 tutor-color-secondary">
				<?php
				if ( $from_widget ) {
					$widget_text = false === strpos( $string, '<' ) ? wpautop( $string ) : $string;
					echo wp_kses_post( $widget_text );
				} elseif ( $is_description ) {
					echo wp_kses_post( $string );
				} else {
					echo esc_textarea( $string );
				}
				?>
			</div>
		</div>
		<?php if ( $has_show_more ) : ?>
			<a href="#" class="tutor-btn-show-more tutor-btn tutor-btn-ghost tutor-mt-32" data-tutor-toggle-more=".tutor-toggle-more-content">
				<span class="tutor-toggle-btn-icon tutor-icon tutor-icon-plus tutor-mr-8" area-hidden="true"></span>
				<span class="tutor-toggle-btn-text"><?php esc_html_e( 'Show More', 'tutor-lms-elementor-addons' ); ?></span>
			</a>
		<?php endif; ?>
	</div>
<?php endif; ?>