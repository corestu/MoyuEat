<?php
/**
 * @package kuaieat
 */

get_header();

get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'title' => '最新文章',
	)
);

get_footer();
