<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_enqueue_assets() {
	$ver = KUAIEAT_VERSION;
	$uri = get_template_directory_uri() . '/assets';

	wp_enqueue_style(
		'kuaieat-fonts',
		'https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Nunito:wght@400;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'kuaieat-tokens', $uri . '/css/tokens.css', array(), $ver );
	wp_enqueue_style( 'kuaieat-base', $uri . '/css/base.css', array( 'kuaieat-tokens' ), $ver );
	wp_enqueue_style( 'kuaieat-components', $uri . '/css/components.css', array( 'kuaieat-base' ), $ver );
	wp_enqueue_style( 'kuaieat-layout', $uri . '/css/layout.css', array( 'kuaieat-components' ), $ver );
	wp_enqueue_script( 'kuaieat-app', $uri . '/js/app.js', array(), $ver, true );

	if ( current_user_can( 'edit_posts' ) ) {
		wp_enqueue_style( 'kuaieat-modal', $uri . '/css/modal.css', array( 'kuaieat-layout' ), $ver );
		wp_enqueue_script( 'kuaieat-photos', $uri . '/js/photos.js', array(), $ver, true );
		wp_enqueue_script( 'kuaieat-publish', $uri . '/js/publish.js', array( 'kuaieat-photos' ), $ver, true );
		wp_localize_script(
			'kuaieat-publish',
			'kuaieatPublish',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'kuaieat_edit' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'kuaieat_enqueue_assets' );

function kuaieat_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	$urls[] = 'https://fonts.googleapis.com';
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $urls;
}
add_filter( 'wp_resource_hints', 'kuaieat_resource_hints', 10, 2 );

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
