<?php
/**
 * Front-end editor requests.
 *
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_editor_check_nonce() {
	if ( ! check_ajax_referer( 'kuaieat_editor', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => '页面已过期，请刷新后再试。' ), 403 );
	}
}

function kuaieat_editor_input( $name ) {
	return isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
}

function kuaieat_editor_record( $id, $capability ) {
	$post = get_post( $id );
	if ( ! $post || 'kuaieat_record' !== $post->post_type || 'trash' === $post->post_status ) {
		wp_send_json_error( array( 'message' => '找不到这条记录。' ), 404 );
	}
	if ( ! current_user_can( $capability, $id ) ) {
		wp_send_json_error( array( 'message' => '你没有操作这条记录的权限。' ), 403 );
	}
	return $post;
}

function kuaieat_editor_form() {
	kuaieat_editor_check_nonce();

	$id   = absint( kuaieat_editor_input( 'id' ) );
	$post = $id ? kuaieat_editor_record( $id, 'edit_post' ) : null;
	if ( ! $post && ! current_user_can( 'publish_posts' ) ) {
		wp_send_json_error( array( 'message' => '你没有发布记录的权限。' ), 403 );
	}

	ob_start();
	get_template_part( 'template-parts/publish-form', null, array( 'record' => $post ) );
	wp_send_json_success( array( 'form' => ob_get_clean() ) );
}
add_action( 'wp_ajax_kuaieat_editor', 'kuaieat_editor_form' );

function kuaieat_editor_tag_names( $id ) {
	$tags = get_the_terms( $id, 'post_tag' );
	return $tags && ! is_wp_error( $tags ) ? wp_list_pluck( $tags, 'name' ) : array();
}

function kuaieat_editor_save() {
	kuaieat_editor_check_nonce();

	$id   = absint( kuaieat_editor_input( 'id' ) );
	$post = $id ? kuaieat_editor_record( $id, 'edit_post' ) : null;
	if ( ! $post && ! current_user_can( 'publish_posts' ) ) {
		wp_send_json_error( array( 'message' => '你没有发布记录的权限。' ), 403 );
	}

	$raw_title = kuaieat_editor_input( 'title' );
	$title     = $post && $raw_title === $post->post_title ? $raw_title : sanitize_text_field( $raw_title );
	if ( '' === trim( $title ) ) {
		wp_send_json_error( array( 'message' => '请填写食物名称。' ), 400 );
	}
	if ( ( ! $post || $title !== $post->post_title ) && mb_strlen( $title ) > 80 ) {
		wp_send_json_error( array( 'message' => '名称最多写 80 个字。' ), 400 );
	}

	$data = array(
		'post_title' => $title,
	);
	$content = str_replace( array( "\r\n", "\r" ), "\n", kuaieat_editor_input( 'content' ) );
	if ( ! $post || $content !== str_replace( array( "\r\n", "\r" ), "\n", $post->post_content ) ) {
		$data['post_content'] = wp_kses_post( $content );
	}

	$category = absint( kuaieat_editor_input( 'category' ) );
	$current  = $id ? kuaieat_primary_term( $id, 'category' ) : null;
	if ( $category !== ( $current ? (int) $current->term_id : 0 ) ) {
		if ( ! current_user_can( 'assign_categories' ) || ( $category && ! term_exists( $category, 'category' ) ) ) {
			wp_send_json_error( array( 'message' => '这个分类无法使用。' ), 400 );
		}
		$data['post_category'] = $category ? array( $category ) : array();
	}

	$raw_tags = kuaieat_editor_input( 'tags' );
	if ( $raw_tags !== implode( '，', $id ? kuaieat_editor_tag_names( $id ) : array() ) ) {
		if ( ! current_user_can( get_taxonomy( 'post_tag' )->cap->assign_terms ) ) {
			wp_send_json_error( array( 'message' => '你没有设置标签的权限。' ), 403 );
		}
		$tags = array_map( 'sanitize_text_field', preg_split( '/[,，、]+/u', $raw_tags ) ?: array() );
		$data['tax_input']['post_tag'] = array_values( array_unique( array_filter( $tags, 'strlen' ) ) );
	}

	$stamp   = sanitize_key( kuaieat_editor_input( 'stamp' ) );
	$options = kuaieat_stamp_options();
	$photos  = kuaieat_photos_from_request( kuaieat_editor_input( 'photos' ) );

	$data['meta_input'] = array(
		'_kuaieat_place'       => kuaieat_sanitize_place_field( kuaieat_editor_input( 'place' ), 60 ),
		'_kuaieat_place_extra' => kuaieat_sanitize_place_field( kuaieat_editor_input( 'place_extra' ), 80 ),
		'_kuaieat_stamp'       => isset( $options[ $stamp ] ) ? $stamp : '',
		'_kuaieat_photos'      => $photos,
	);

	if ( $post ) {
		$data['ID'] = $id;
		$result     = wp_update_post( wp_slash( $data ), true );
	} else {
		$data['post_type']   = 'kuaieat_record';
		$data['post_status'] = 'publish';
		$data['meta_input']  = array_filter( $data['meta_input'], static function ( $value ) {
			return '' !== $value && array() !== $value;
		} );
		$result = wp_insert_post( wp_slash( $data ), true );
	}

	if ( is_wp_error( $result ) || ! $result ) {
		wp_send_json_error( array( 'message' => '保存失败，请重试。' ), 500 );
	}

	wp_send_json_success( array( 'permalink' => get_permalink( $result ) ) );
}
add_action( 'wp_ajax_kuaieat_publish', 'kuaieat_editor_save' );

function kuaieat_editor_trash() {
	kuaieat_editor_check_nonce();
	$id = absint( kuaieat_editor_input( 'id' ) );
	if ( ! $id ) {
		wp_send_json_error( array( 'message' => '找不到这条记录。' ), 404 );
	}

	kuaieat_editor_record( $id, 'delete_post' );
	if ( ! wp_trash_post( $id ) ) {
		wp_send_json_error( array( 'message' => '删除失败，请重试。' ), 500 );
	}
	wp_send_json_success( array( 'archive' => kuaieat_category_url() ) );
}
add_action( 'wp_ajax_kuaieat_trash_record', 'kuaieat_editor_trash' );
