<?php
/**
 * @package kuaieat
 */

get_header();

get_template_part(
	'template-parts/records-layout',
	null,
	array(
		'eyebrow'   => '最新',
		'title'     => '随手记下的',
		'show_tabs' => false,
	)
);

get_footer();
