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
}
add_action( 'after_setup_theme', 'kuaieat_setup' );

function kuaieat_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_front_page() && $query->is_home() ) {
		$query->set( 'post_type', 'kuaieat_record' );
		$query->set( 'posts_per_page', KUAIEAT_PER_PAGE );
	}

	if ( $query->is_category() || $query->is_tag() ) {
		$query->set( 'post_type', array( 'post', 'kuaieat_record' ) );
	}

	if (
		$query->is_post_type_archive( 'kuaieat_record' )
		|| $query->is_category()
		|| $query->is_tag()
	) {
		$query->set( 'posts_per_page', KUAIEAT_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'kuaieat_archive_query' );

function kuaieat_search_place_meta( $search, $query ) {
	if ( ! $query->is_main_query() || ! $query->is_search() || '' === (string) $query->get( 's' ) || '' === $search ) {
		return $search;
	}

	global $wpdb;

	$like   = '%' . $wpdb->esc_like( $query->get( 's' ) ) . '%';
	$exists = $wpdb->prepare(
		"EXISTS (SELECT 1 FROM {$wpdb->postmeta} kpm WHERE kpm.post_id = {$wpdb->posts}.ID AND kpm.meta_key IN ('_kuaieat_place','_kuaieat_place_extra') AND kpm.meta_value LIKE %s)",
		$like
	);

	$start = strpos( $search, '(' );
	if ( false === $start ) {
		return $search;
	}

	$depth = 0;
	$quote = false;
	$len   = strlen( $search );

	for ( $i = $start; $i < $len; $i++ ) {
		$char = $search[ $i ];

		if ( $quote ) {
			if ( '\\' === $char ) {
				$i++;
				continue;
			}
			if ( "'" === $char ) {
				$quote = false;
			}
			continue;
		}

		if ( "'" === $char ) {
			$quote = true;
		} elseif ( '(' === $char ) {
			$depth++;
		} elseif ( ')' === $char ) {
			$depth--;
			if ( 0 === $depth ) {
				return substr( $search, 0, $i ) . ' OR ' . $exists . substr( $search, $i );
			}
		}
	}

	return $search;
}
add_filter( 'posts_search', 'kuaieat_search_place_meta', 10, 2 );

function kuaieat_maybe_flush_rewrites() {
	if ( KUAIEAT_VERSION === get_option( 'kuaieat_rewrite_version' ) ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'kuaieat_rewrite_version', KUAIEAT_VERSION );
}
add_action( 'init', 'kuaieat_maybe_flush_rewrites', 99 );

function kuaieat_nav_fallback() {
	?>
	<ul class="topnav__list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">时间线</a></li>
		<li><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'kuaieat_record' ) ); ?>">全部记录</a></li>
	</ul>
	<?php
}
