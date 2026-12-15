<?php
/**
 * Theme support, catalogue routes and search.
 *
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
	register_nav_menus( array( 'primary' => '主导航' ) );
}
add_action( 'after_setup_theme', 'kuaieat_setup' );

function kuaieat_query_vars( $vars ) {
	$vars[] = 'food_category';
	return $vars;
}
add_filter( 'query_vars', 'kuaieat_query_vars' );

function kuaieat_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_front_page() && $query->is_home() ) {
		$query->set( 'post_type', 'kuaieat_record' );
		$query->set( 'posts_per_page', KUAIEAT_PER_PAGE );
		$query->set( 'ignore_sticky_posts', true );
	}

	if ( ( $query->is_category() || $query->is_tag() ) && ! $query->get( 'post_type' ) ) {
		$query->set( 'post_type', array( 'post', 'kuaieat_record' ) );
	}

	$is_catalogue = $query->is_post_type_archive( 'kuaieat_record' );
	$category     = $query->get( 'food_category' );
	if ( $is_catalogue && ! $query->is_search() && ! $query->is_category() && ! $query->is_tag() && is_scalar( $category ) && absint( $category ) ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy'         => 'category',
					'terms'            => absint( $category ),
					'include_children' => false,
				),
			)
		);
	}

	if ( $is_catalogue || $query->is_category() || $query->is_tag() ) {
		$query->set( 'posts_per_page', KUAIEAT_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'kuaieat_archive_query' );

function kuaieat_search_record_fields( $search, $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() || '' === $search ) {
		return $search;
	}

	$terms = $query->get( 'search_terms' );
	if ( empty( $terms ) ) {
		return $search;
	}
	foreach ( $terms as $term ) {
		if ( '-' === substr( $term, 0, 1 ) ) {
			return $search;
		}
	}

	global $wpdb;

	$like  = '%' . $wpdb->esc_like( implode( ' ', $terms ) ) . '%';
	$extra = $wpdb->prepare(
		"(EXISTS (
			SELECT 1 FROM {$wpdb->postmeta} pm
			WHERE pm.post_id = {$wpdb->posts}.ID
			AND pm.meta_key IN ('_kuaieat_place', '_kuaieat_place_extra')
			AND pm.meta_value LIKE %s
		) OR EXISTS (
			SELECT 1 FROM {$wpdb->term_relationships} tr
			INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
			WHERE tr.object_id = {$wpdb->posts}.ID AND tt.taxonomy IN ('category', 'post_tag')
			AND t.name LIKE %s
		))",
		$like,
		$like
	);

	return " AND ((1=1 {$search}) OR ({$wpdb->posts}.post_type = 'kuaieat_record' AND {$wpdb->posts}.post_password = '' AND {$extra})) ";
}
add_filter( 'posts_search', 'kuaieat_search_record_fields', 10, 2 );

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
		<li><a href="<?php echo esc_url( get_post_type_archive_link( 'kuaieat_record' ) ); ?>" data-kuaieat-link<?php echo is_post_type_archive( 'kuaieat_record' ) && ! is_search() ? ' aria-current="page"' : ''; ?>>全部记录</a></li>
	</ul>
	<?php
}
