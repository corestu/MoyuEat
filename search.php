<?php
/**
 * @package kuaieat
 */

get_header();

$search = get_search_query( false );
get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'title'       => '' !== $search ? '搜索「' . $search . '」' : '搜索记录',
		'show_search' => true,
	)
);

get_footer();
