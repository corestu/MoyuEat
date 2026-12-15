<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_register_content() {
	register_post_type(
		'kuaieat_record',
		array(
			'labels'        => array(
				'name'               => '饮食记录',
				'singular_name'      => '记录',
				'menu_name'          => '饮食记录',
				'name_admin_bar'     => '记录',
				'add_new'            => '记一笔',
				'add_new_item'       => '记一笔',
				'new_item'           => '新记录',
				'edit_item'          => '改一下',
				'view_item'          => '看这条',
				'view_items'         => '查看记录',
				'all_items'          => '全部记录',
				'search_items'       => '搜记录',
				'not_found'          => '没找到记录',
				'not_found_in_trash' => '回收站里也没有',
				'archives'           => '记录归档',
				'item_published'     => '记录已发布',
				'item_updated'       => '记录已更新',
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array(
				'slug'       => 'records',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-food',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'author', 'revisions' ),
			'taxonomies'    => array( 'category', 'post_tag' ),
			'show_in_rest'  => true,
		)
	);
}
add_action( 'init', 'kuaieat_register_content' );

function kuaieat_activate() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kuaieat_activate' );
