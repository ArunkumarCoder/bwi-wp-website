<?php
/**
 * Portfolio: custom post type, project types and case study fields.
 * Archive: /portfolio/  Single: /portfolio/{slug}/
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'portfolio',
			array(
				'labels'       => array(
					'name'          => 'Portfolio',
					'singular_name' => 'Project',
					'add_new_item'  => 'Add New Project',
					'edit_item'     => 'Edit Project',
					'all_items'     => 'All Projects',
				),
				'public'       => true,
				'has_archive'  => 'portfolio',
				'rewrite'      => array( 'slug' => 'portfolio', 'with_front' => false ),
				'menu_icon'    => 'dashicons-portfolio',
				'menu_position' => 21,
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
				'show_in_rest' => true,
			)
		);
		register_taxonomy(
			'project_type',
			'portfolio',
			array(
				'labels'            => array( 'name' => 'Project Types', 'singular_name' => 'Project Type' ),
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
			)
		);
	}
);

/**
 * Case study fields.
 */
function bwi_project_fields() {
	return array(
		'_bwi_status'   => array( 'Project status label', 'text', 'Shown on cards, e.g. "Concept project", "Demo" or "Client project". Only use "Client project" for real client work.' ),
		'_bwi_tech'     => array( 'Technologies', 'text', 'Comma-separated, e.g. WordPress, PHP, JavaScript' ),
		'_bwi_summary'  => array( 'Short summary', 'textarea', 'One or two sentences for cards and the case study introduction.' ),
		'_bwi_problem'  => array( 'Business problem', 'textarea', '' ),
		'_bwi_solution' => array( 'Solution', 'textarea', '' ),
		'_bwi_features' => array( 'Key features', 'textarea', 'One feature per line.' ),
		'_bwi_outcomes' => array( 'Verified outcomes', 'textarea', 'Leave empty unless the results are verified. One outcome per line.' ),
		'_bwi_url'      => array( 'Live URL (optional)', 'url', '' ),
		'_bwi_image'    => array( 'Bundled artwork file', 'text', 'Used when no featured image is set. File name in the theme assets/img folder.' ),
	);
}

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'bwi_project', 'Case study details', 'bwi_render_project_box', 'portfolio', 'normal', 'high' );
	}
);

/**
 * Render the case study meta box.
 *
 * @param WP_Post $post Post.
 */
function bwi_render_project_box( $post ) {
	wp_nonce_field( 'bwi_project_save', 'bwi_project_nonce' );
	echo '<table class="form-table" role="presentation">';
	foreach ( bwi_project_fields() as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'textarea' === $f[1] ) {
			echo '<textarea class="large-text" rows="4" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
		} else {
			echo '<input class="regular-text" type="' . esc_attr( $f[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		if ( $f[2] ) {
			echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action(
	'save_post_portfolio',
	function ( $post_id ) {
		if ( ! isset( $_POST['bwi_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bwi_project_nonce'] ) ), 'bwi_project_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( bwi_project_fields() as $key => $f ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore
			$val = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : ( 'url' === $f[1] ? esc_url_raw( $raw ) : sanitize_text_field( $raw ) );
			update_post_meta( $post_id, $key, $val );
		}
	}
);

/**
 * Split a multi-line field into an array.
 */
function bwi_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}
