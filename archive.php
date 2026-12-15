<?php
/**
 * @package kuaieat
 */

get_header();

$eyebrow = '归档';
$title   = wp_strip_all_tags( get_the_archive_title() );
$active  = null;
$term    = get_queried_object();

if ( is_post_type_archive( 'kuaieat_record' ) ) {
	$eyebrow = '全部记录';
	$title   = '吃过的都在这儿';
	$active  = '';
} elseif ( is_category() ) {
	$eyebrow = '按分类看';
	$title   = single_cat_title( '', false );
	$active  = $term instanceof WP_Term ? $term->slug : null;
} elseif ( is_tag() ) {
	$eyebrow = '按标签看';
	$title   = '#' . single_tag_title( '', false );
}

get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'eyebrow'     => $eyebrow,
		'title'       => $title,
		'description' => term_description(),
		'show_tabs'   => is_post_type_archive( 'kuaieat_record' ) || is_category(),
		'active_cat'  => $active,
	)
);

get_footer();
