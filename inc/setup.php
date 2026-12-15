<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => '主导航',
		)
	);

	add_image_size( 'kuaieat-tile', 640, 640, true );
}
add_action( 'after_setup_theme', 'kuaieat_setup' );

function kuaieat_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if (
		$query->is_post_type_archive( 'kuaieat_record' )
		|| $query->is_tax( array( 'kuaieat_meal', 'kuaieat_place' ) )
		|| $query->is_tag()
	) {
		$query->set( 'posts_per_page', KUAIEAT_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'kuaieat_archive_query' );

function kuaieat_nav_fallback() {
	?>
	<ul class="topnav__list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">时间线</a></li>
		<li><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'kuaieat_record' ) ); ?>">全部记录</a></li>
	</ul>
	<?php
}
