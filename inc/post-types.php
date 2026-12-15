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
			'labels'       => array(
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
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'records',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-food',
			'menu_position' => 5,
			'supports'     => array( 'title', 'editor', 'author', 'revisions' ),
			'taxonomies'   => array( 'post_tag' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'kuaieat_meal',
		array( 'kuaieat_record' ),
		array(
			'labels'            => array(
				'name'          => '餐次',
				'singular_name' => '餐次',
				'menu_name'     => '餐次',
				'all_items'     => '所有餐次',
				'edit_item'     => '编辑餐次',
				'view_item'     => '查看餐次',
				'update_item'   => '更新餐次',
				'add_new_item'  => '添加餐次',
				'new_item_name' => '餐次名称',
				'search_items'  => '搜索餐次',
				'back_to_items' => '← 回到餐次',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'meal',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'kuaieat_place',
		array( 'kuaieat_record' ),
		array(
			'labels'            => array(
				'name'          => '地点',
				'singular_name' => '地点',
				'menu_name'     => '地点',
				'all_items'     => '所有地点',
				'edit_item'     => '编辑地点',
				'view_item'     => '查看地点',
				'update_item'   => '更新地点',
				'add_new_item'  => '添加地点',
				'new_item_name' => '地点名称',
				'parent_item'   => '上级地点',
				'search_items'  => '搜索地点',
				'back_to_items' => '← 回到地点',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'place',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'kuaieat_register_content' );

function kuaieat_seed_meal_terms() {
	$meals = array(
		'breakfast' => '早餐',
		'lunch'     => '午餐',
		'dinner'    => '晚餐',
		'snack'     => '加餐',
	);

	foreach ( $meals as $slug => $name ) {
		if ( ! term_exists( $slug, 'kuaieat_meal' ) ) {
			wp_insert_term( $name, 'kuaieat_meal', array( 'slug' => $slug ) );
		}
	}
}

function kuaieat_activate() {
	kuaieat_register_content();
	kuaieat_seed_meal_terms();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kuaieat_activate' );
