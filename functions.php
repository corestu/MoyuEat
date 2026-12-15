<?php
/**
 * moyu.eat 饮食图鉴主题入口
 *
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kuaieat_theme = wp_get_theme();

define( 'KUAIEAT_VERSION', $kuaieat_theme->get( 'Version' ) ? $kuaieat_theme->get( 'Version' ) : '0.1.0' );
define( 'KUAIEAT_PER_PAGE', 12 );
define( 'KUAIEAT_DIR', get_template_directory() );

require_once KUAIEAT_DIR . '/inc/setup.php';
require_once KUAIEAT_DIR . '/inc/post-types.php';
require_once KUAIEAT_DIR . '/inc/meta.php';
require_once KUAIEAT_DIR . '/inc/template-tags.php';
require_once KUAIEAT_DIR . '/inc/seo.php';
require_once KUAIEAT_DIR . '/inc/front-actions.php';
require_once KUAIEAT_DIR . '/inc/enqueue.php';
