<?php
/**
 * @package kuaieat
 */

get_header();

get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'eyebrow'     => '搜索',
		'title'       => '搜「' . get_search_query( false ) . '」',
		'show_search' => true,
	)
);

get_footer();
