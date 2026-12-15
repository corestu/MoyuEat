<?php
/**
 * 前台「记下」与「删掉」动作
 *
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_assign_meal_by_time( $post_id ) {
	$hour = (int) current_time( 'G' );

	if ( $hour >= 5 && $hour < 11 ) {
		$slug = 'breakfast';
	} elseif ( $hour >= 11 && $hour < 15 ) {
		$slug = 'lunch';
	} elseif ( $hour >= 17 && $hour < 22 ) {
		$slug = 'dinner';
	} else {
		$slug = 'snack';
	}

	$term = get_term_by( 'slug', $slug, 'kuaieat_meal' );
	if ( $term instanceof WP_Term ) {
		wp_set_object_terms( $post_id, array( (int) $term->term_id ), 'kuaieat_meal' );
	}
}

function kuaieat_handle_quick_add() {
	$ajax = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'XMLHttpRequest' === $_SERVER['HTTP_X_REQUESTED_WITH'];

	if ( ! current_user_can( 'edit_posts' ) ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => '没有权限' ), 403 );
		}
		wp_die( '没有权限', 403 );
	}

	$nonce = isset( $_POST['kuaieat_nonce'] ) ? sanitize_key( wp_unslash( $_POST['kuaieat_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'kuaieat_quick_add' ) ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => '页面过期了，刷新再试' ), 403 );
		}
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$title = isset( $_POST['title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['title'] ) ) ) : '';
	if ( '' === $title ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => '先写一句吃了什么' ), 400 );
		}
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'kuaieat_record',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_author' => get_current_user_id(),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => '没记上，再试一次' ), 500 );
		}
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	kuaieat_assign_meal_by_time( $post_id );

	$edit_url = admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );
	if ( $ajax ) {
		wp_send_json_success( array( 'editUrl' => $edit_url ) );
	}

	wp_safe_redirect( $edit_url );
	exit;
}
add_action( 'admin_post_kuaieat_quick_add', 'kuaieat_handle_quick_add' );

function kuaieat_trash_url( $post_id ) {
	$url = admin_url( 'admin-post.php?action=kuaieat_trash_record&post=' . (int) $post_id );

	return wp_nonce_url( $url, 'kuaieat_trash_' . (int) $post_id );
}

function kuaieat_handle_trash_record() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;

	if ( ! $post_id || ! current_user_can( 'delete_post', $post_id ) ) {
		wp_die( '没有权限', 403 );
	}

	check_admin_referer( 'kuaieat_trash_' . $post_id );

	if ( 'kuaieat_record' !== get_post_type( $post_id ) ) {
		wp_die( '无效记录', 400 );
	}

	wp_trash_post( $post_id );

	$back = wp_get_referer();
	wp_safe_redirect( $back ? $back : home_url( '/' ) );
	exit;
}
add_action( 'admin_post_kuaieat_trash_record', 'kuaieat_handle_trash_record' );
