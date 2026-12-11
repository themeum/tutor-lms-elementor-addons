<?php


/**
 * @param null $template
 *
 * @return mixed|void
 *
 * @since v.1.0.0
 */

if ( ! function_exists( 'etlms_get_template' ) ) {
	function etlms_get_template( $template = null ) {
		$template = str_replace( '.', DIRECTORY_SEPARATOR, $template );

		$template_dir      = apply_filters( 'etlms_template_dir', ETLMS_DIR_PATH );
		$template_location = trailingslashit( $template_dir ) . "templates/{$template}.php";
		return apply_filters( 'etlms_get_template_path', $template_location, $template );
	}
}

if ( ! function_exists( 'camel2dashed' ) ) {
	function camel2dashed( $camelStr ) {
		$string = preg_replace( '/([a-zA-Z])(?=[A-Z])/', '$1-', $camelStr );
		$string = strtolower( ltrim( $string, '\\' ) );
		return $string;
	}
}

if ( ! function_exists( 'setup_course_data' ) ) {
	function setup_course_data() {
		global $wpdb, $post;
		$post_author = get_current_user_id();
		$course_id   = $wpdb->get_var( $wpdb->prepare( "SELECT ID from $wpdb->posts where post_status = 'publish' and post_type = %s and post_author = %d", tutor()->course_post_type, $post_author ) );

		if ( $course_id ) {
			$post = get_post( $course_id );
			setup_postdata( $post );
			return true;
		}
		return false;
	}
}

if( ! function_exists( 'setup_bundle_data' )){
	function setup_bundle_data(){
		global $wpdb,$post;
		$bundle_author = get_current_user_id();
		$bundle_id	= $wpdb->get_var($wpdb->prepare("SELECT ID from $wpdb->posts where post_status ='publish' and post_type = %s and post_author = %d",'course-bundle',$bundle_author));
		if($bundle_id){
			$get_bundle = get_post($bundle_id);
			setup_postdata($get_bundle);
			return true;
		}
		return false;
	}
}

if(!function_exists('etlms_get_bundle')){
	function etlms_get_bundle(){
		global $post;
		$bundle_id        = $post->ID;
		$bundle_post_type = 'course-bundle';

		if ( is_single() && $post->post_type == $bundle_post_type ) {
			return true;
		}

		if ( $post->post_type == 'elementor_library' ) {
			$is_tutor_template = get_post_meta( $post->ID, '_tutor_lms_elementor_template_id', true );
			if ( $is_tutor_template ) {
				return setup_bundle_data();
			}
		}

		if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
			$elementor_bundle_id = \Elementor\Plugin::instance()->editor->get_post_id();
			if ( $post->post_type == $bundle_post_type && $course_id === $elementor_bundle_id ) {
				return true;
			}
			return setup_bundle_data();
		}

		return false;
	}
}

if ( ! function_exists( 'etlms_get_course' ) ) {
	function etlms_get_course() {
		global $post;
		$course_id        = $post->ID;
		$course_post_type = tutor()->course_post_type;

		if ( is_single() && $post->post_type == $course_post_type ) {
			return true;
		}

		if ( $post->post_type == 'elementor_library' ) {
			$is_tutor_template = get_post_meta( $post->ID, '_tutor_lms_elementor_template_id', true );
			if ( $is_tutor_template ) {
				return setup_course_data();
			}
		}

		if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
			$elementor_course_id = \Elementor\Plugin::instance()->editor->get_post_id();
			if ( $post->post_type == $course_post_type && $course_id === $elementor_course_id ) {
				return true;
			}
			return setup_course_data();
		}

		return false;
	}
}

if ( ! function_exists( 'etlms_get_old_course_description' ) ) {
	/**
	 * Course description kept before Elementor replaces post_content.
	 *
	 * @since 4.0.3
	 *
	 * @param int $post_id Course or bundle ID. Current editor post when empty.
	 *
	 * @return string
	 */
	function etlms_get_old_course_description( $post_id = 0 ) {
		if ( ! class_exists( '\TUTOR\Course' ) || ! defined( '\TUTOR\Course::ELEMENTOR_OLD_POST_CONTENT_META' ) ) {
			return '';
		}

		if ( ! $post_id ) {
			if ( isset( $_REQUEST['editor_post_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$post_id = (int) $_REQUEST['editor_post_id']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			} elseif ( isset( $_GET['post'], $_GET['action'] ) && 'elementor' === $_GET['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$post_id = (int) $_GET['post']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			} else {
				$post_id = (int) get_the_ID();
			}
		}

		if ( ! $post_id ) {
			return '';
		}

		$description = get_post_meta( $post_id, \TUTOR\Course::ELEMENTOR_OLD_POST_CONTENT_META, true );

		return is_string( $description ) ? $description : '';
	}
}

if ( ! function_exists( 'etlms_course_categories' ) ) {
	function etlms_course_categories() {
		$course_categories      = array();
		$course_categories_term = tutils()->get_course_categories_term();
		foreach ( $course_categories_term as $term ) {
			$course_categories[ $term->term_id ] = $term->name;
		}

		return $course_categories;
	}
}

if ( ! function_exists( 'etlms_course_authors' ) ) {
	function etlms_course_authors() {
		$course_authors = array();
		$authors        = get_users( array( 'role__in' => array( 'author', tutor()->instructor_role ) ) );
		foreach ( $authors as $author ) {
			$course_authors[ $author->ID ] = $author->display_name;
		}

		return $course_authors;
	}
}
