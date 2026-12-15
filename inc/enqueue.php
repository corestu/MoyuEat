<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_asset_url( $file ) {
	return add_query_arg( 'ver', KUAIEAT_VERSION, get_template_directory_uri() . '/assets/' . $file );
}

function kuaieat_enqueue_assets() {
	$uri = get_template_directory_uri() . '/assets';
	$previous = array();
	foreach ( array( 'tokens', 'base', 'components', 'layout' ) as $layer ) {
		$handle = 'kuaieat-' . $layer;
		wp_enqueue_style( $handle, $uri . '/css/' . $layer . '.css', $previous, KUAIEAT_VERSION );
		$previous = array( $handle );
	}
	wp_enqueue_script( 'kuaieat-app', $uri . '/js/app.js', array(), KUAIEAT_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'kuaieat_enqueue_assets' );

function kuaieat_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'kuaieat_record' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$uri = get_template_directory_uri() . '/assets';
	wp_enqueue_style( 'kuaieat-admin', $uri . '/css/admin.css', array(), KUAIEAT_VERSION );
	wp_enqueue_script( 'kuaieat-photos', $uri . '/js/photos.js', array(), KUAIEAT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'kuaieat_admin_assets' );
