<?php
/**
 * 前台「记下」与「删掉」动作
 *
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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

	$edit_url = admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );
	if ( $ajax ) {
		wp_send_json_success( array( 'editUrl' => $edit_url ) );
	}

	wp_safe_redirect( $edit_url );
	exit;
}
add_action( 'admin_post_kuaieat_quick_add', 'kuaieat_handle_quick_add' );

function kuaieat_trash_url( $post_id ) {
	return add_query_arg(
		array(
			'action'   => 'kuaieat_trash_record',
			'post'     => (int) $post_id,
			'_wpnonce' => wp_create_nonce( 'kuaieat_trash_' . (int) $post_id ),
		),
		admin_url( 'admin-post.php' )
	);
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

	$permalink = get_permalink( $post_id );
	wp_trash_post( $post_id );

	$back = wp_get_referer();
	if ( ! $back || untrailingslashit( $back ) === untrailingslashit( $permalink ) ) {
		$back = home_url( '/' );
	}

	wp_safe_redirect( $back );
	exit;
}
add_action( 'admin_post_kuaieat_trash_record', 'kuaieat_handle_trash_record' );

function kuaieat_parse_list( $raw ) {
	$parts = preg_split( '/[,，、\s]+/u', (string) $raw );
	$items = array();

	foreach ( $parts as $part ) {
		$part = sanitize_text_field( $part );
		if ( '' !== $part && ! in_array( $part, $items, true ) ) {
			$items[] = $part;
		}
	}

	return $items;
}

function kuaieat_handle_publish() {
	$ajax = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'XMLHttpRequest' === $_SERVER['HTTP_X_REQUESTED_WITH'];

	if ( ! current_user_can( 'edit_posts' ) ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => '没有权限' ), 403 );
		}
		wp_die( '没有权限', 403 );
	}

	$nonce = isset( $_POST['kuaieat_publish_nonce'] ) ? sanitize_key( wp_unslash( $_POST['kuaieat_publish_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'kuaieat_publish' ) ) {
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

	$content   = isset( $_POST['content'] ) ? wp_kses_post( wp_unslash( $_POST['content'] ) ) : '';
	$record_id = isset( $_POST['record_id'] ) ? absint( $_POST['record_id'] ) : 0;

	if ( $record_id ) {
		if ( 'kuaieat_record' !== get_post_type( $record_id ) || ! current_user_can( 'edit_post', $record_id ) ) {
			if ( $ajax ) {
				wp_send_json_error( array( 'message' => '没有权限' ), 403 );
			}
			wp_die( '没有权限', 403 );
		}

		$updated = wp_update_post(
			array(
				'ID'           => $record_id,
				'post_title'   => $title,
				'post_content' => $content,
			),
			true
		);

		if ( is_wp_error( $updated ) ) {
			if ( $ajax ) {
				wp_send_json_error( array( 'message' => '没改成，再试一次' ), 500 );
			}
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		$post_id = $record_id;
	} else {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'kuaieat_record',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $content,
				'post_author'  => get_current_user_id(),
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
	}

	$category = isset( $_POST['category'] ) ? absint( $_POST['category'] ) : 0;
	if ( $category && term_exists( $category, 'category' ) ) {
		wp_set_post_terms( $post_id, array( $category ), 'category' );
	} elseif ( $record_id ) {
		wp_set_post_terms( $post_id, array(), 'category' );
	}

	$place       = isset( $_POST['place'] ) ? kuaieat_sanitize_place_field( wp_unslash( $_POST['place'] ), 60 ) : '';
	$place_extra = isset( $_POST['place_extra'] ) ? kuaieat_sanitize_place_field( wp_unslash( $_POST['place_extra'] ), 80 ) : '';
	if ( '' !== $place ) {
		update_post_meta( $post_id, '_kuaieat_place', $place );
	} else {
		delete_post_meta( $post_id, '_kuaieat_place' );
	}
	if ( '' !== $place_extra ) {
		update_post_meta( $post_id, '_kuaieat_place_extra', $place_extra );
	} else {
		delete_post_meta( $post_id, '_kuaieat_place_extra' );
	}

	$tags = kuaieat_parse_list( isset( $_POST['tags'] ) ? wp_unslash( $_POST['tags'] ) : '' );
	wp_set_post_tags( $post_id, $tags, false );

	$stamp   = isset( $_POST['stamp'] ) ? sanitize_key( wp_unslash( $_POST['stamp'] ) ) : '';
	$options = kuaieat_stamp_options();
	if ( '' !== $stamp && isset( $options[ $stamp ] ) ) {
		update_post_meta( $post_id, '_kuaieat_stamp', $stamp );
	} else {
		delete_post_meta( $post_id, '_kuaieat_stamp' );
	}

	$raw    = isset( $_POST['photos'] ) ? wp_unslash( $_POST['photos'] ) : '';
	$photos = kuaieat_photos_from_request( $raw );
	if ( $photos ) {
		update_post_meta( $post_id, '_kuaieat_photos', $photos );
	} else {
		delete_post_meta( $post_id, '_kuaieat_photos' );
	}

	$permalink = get_permalink( $post_id );

	if ( $ajax ) {
		wp_send_json_success(
			array(
				'permalink' => $permalink,
				'editUrl'   => admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
			)
		);
	}

	wp_safe_redirect( $permalink );
	exit;
}
add_action( 'admin_post_kuaieat_publish', 'kuaieat_handle_publish' );

function kuaieat_handle_get_record() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => '没有权限' ), 403 );
	}

	$nonce = isset( $_POST['nonce'] ) ? sanitize_key( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'kuaieat_edit' ) ) {
		wp_send_json_error( array( 'message' => '页面过期了，刷新再试' ), 403 );
	}

	$post_id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	if ( ! $post_id || 'kuaieat_record' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => '没找到这条记录' ), 404 );
	}

	$post  = get_post( $post_id );
	$cats  = wp_get_post_terms( $post_id, 'category', array( 'fields' => 'ids' ) );
	$tags  = wp_get_post_terms( $post_id, 'post_tag', array( 'fields' => 'names' ) );
	$stamp = (string) get_post_meta( $post_id, '_kuaieat_stamp', true );

	wp_send_json_success(
		array(
			'id'          => (int) $post_id,
			'title'       => $post->post_title,
			'content'     => $post->post_content,
			'category'    => ( ! is_wp_error( $cats ) && $cats ) ? (int) $cats[0] : 0,
			'place'       => (string) get_post_meta( $post_id, '_kuaieat_place', true ),
			'place_extra' => (string) get_post_meta( $post_id, '_kuaieat_place_extra', true ),
			'tags'        => is_wp_error( $tags ) ? array() : $tags,
			'stamp'       => $stamp,
			'photos'      => kuaieat_photos( $post_id ),
			'deleteUrl'   => current_user_can( 'delete_post', $post_id ) ? kuaieat_trash_url( $post_id ) : '',
		)
	);
}
add_action( 'wp_ajax_kuaieat_get_record', 'kuaieat_handle_get_record' );
