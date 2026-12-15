<?php
/**
 * @package kuaieat
 */

get_header();

$eyebrow = '归档';
$title   = wp_strip_all_tags( get_the_archive_title() );
$active  = 0;
$term    = get_queried_object();

if ( is_category() ) {
	$eyebrow = '按分类看';
	$title   = single_cat_title( '', false );
	$active  = $term instanceof WP_Term ? (int) $term->term_id : 0;
} elseif ( is_tag() ) {
	$eyebrow = '按标签看';
	$title   = '#' . single_tag_title( '', false );
} elseif ( is_post_type_archive( 'kuaieat_record' ) ) {
	$eyebrow = '';
	$title   = '全部记录';
	$filter  = get_query_var( 'food_category' );
	$active  = is_scalar( $filter ) ? absint( $filter ) : 0;
	if ( $active ) {
		$category = get_term( $active, 'category' );
		$title    = $category instanceof WP_Term ? $category->name : $title;
	}
}

get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'eyebrow'     => $eyebrow,
		'title'       => $title,
		'description' => term_description(),
		'show_tabs'   => ! is_tag() && ( is_post_type_archive( 'kuaieat_record' ) || is_category() ),
		'show_search' => is_post_type_archive( 'kuaieat_record' ) || is_tag() || is_category(),
		'active_cat'  => $active,
	)
);

get_footer();
