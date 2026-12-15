<?php
/**
 * Default search and social metadata for the catalogue.
 *
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_register_seo() {
	$has_plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ||
		defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
	if ( ! apply_filters( 'kuaieat_seo_enabled', ! $has_plugin ) ) {
		return;
	}

	add_filter( 'document_title_parts', 'kuaieat_seo_title' );
	add_filter( 'wp_robots', 'kuaieat_seo_robots' );
	add_action( 'wp_head', 'kuaieat_seo_head', 5 );
}
add_action( 'after_setup_theme', 'kuaieat_register_seo' );

function kuaieat_seo_title( $parts ) {
	if ( ! is_post_type_archive( 'kuaieat_record' ) || is_search() || is_404() ) {
		return $parts;
	}
	$term = ( is_category() || is_tag() ) ? get_queried_object() : kuaieat_archive_category();
	$parts['title'] = $term instanceof WP_Term ? esc_html( $term->name ) : '全部记录';
	return $parts;
}

function kuaieat_seo_robots( $robots ) {
	if ( is_preview() || ( is_singular( 'kuaieat_record' ) && '' !== get_post_field( 'post_password', get_queried_object_id() ) ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
}

function kuaieat_seo_archive_url( $base ) {
	$page = max( 1, (int) get_query_var( 'paged' ), is_front_page() ? (int) get_query_var( 'page' ) : 0 );
	if ( 1 === $page ) {
		return $base;
	}

	// Keep pagination and the canonical route's filters, dropping tracking parameters.
	$pagination = get_pagenum_link( $page, false );
	wp_parse_str( (string) wp_parse_url( $base, PHP_URL_QUERY ), $args );
	wp_parse_str( (string) wp_parse_url( $pagination, PHP_URL_QUERY ), $page_args );
	if ( isset( $page_args['paged'] ) ) {
		$args['paged'] = $page;
	}
	$path = explode( '?', $pagination, 2 )[0];
	return $args ? add_query_arg( $args, $path ) : $path;
}

function kuaieat_seo_text( $text, $length = 150 ) {
	$text = html_entity_decode( wp_strip_all_tags( $text, true ), ENT_QUOTES, get_bloginfo( 'charset' ) );
	return wp_html_excerpt( trim( preg_replace( '/\s+/u', ' ', $text ) ?? $text ), $length, '…' );
}

function kuaieat_seo_head() {
	if ( is_search() || is_404() || is_preview() || is_embed() || is_feed() ) {
		return;
	}

	$url         = '';
	$description = '';
	$photos      = array();
	$record      = null;
	$site_name   = get_bloginfo( 'name' );

	if ( is_front_page() ) {
		$url         = is_singular() ? wp_get_canonical_url( get_queried_object_id() ) : kuaieat_seo_archive_url( home_url( '/' ) );
		$description = get_bloginfo( 'description' ) ?: '记录吃过的菜、店和地点。按分类、标签或关键词翻阅饮食图鉴。';
	} elseif ( is_category() || is_tag() ) {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term ) {
			return;
		}
		$base = get_term_link( $term );
		if ( is_wp_error( $base ) || ! $base ) {
			return;
		}
		if ( 'kuaieat_record' === get_query_var( 'post_type' ) ) {
			$base = add_query_arg( 'post_type', 'kuaieat_record', $base );
		}
		$url         = kuaieat_seo_archive_url( $base );
		$description = $term->description ?: '浏览「' . $term->name . '」' . ( is_tag() ? '标签' : '分类' ) . '下的记录。';
	} elseif ( is_post_type_archive( 'kuaieat_record' ) ) {
		$category    = kuaieat_archive_category();
		$url         = kuaieat_seo_archive_url( kuaieat_category_url( $category ? $category->term_id : 0 ) );
		$description = $category ? ( $category->description ?: '浏览「' . $category->name . '」分类下的饮食记录。' ) : '翻阅全部饮食记录，按分类、标签、菜名或地点查找。';
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status || '' !== $post->post_password ) {
			return;
		}
		$url         = wp_get_canonical_url( $post );
		$description = kuaieat_excerpt( $post->ID, 150 );
		if ( 'kuaieat_record' === $post->post_type ) {
			$record = $post;
			$photos = kuaieat_photos( $post->ID );
			if ( '' === trim( $description ) ) {
				$description = implode( ' · ', array_filter( array( get_the_title( $post ), kuaieat_record_place( $post->ID ), $site_name ), 'strlen' ) );
			}
		}
	}

	if ( ! $url ) {
		return;
	}

	$description = kuaieat_seo_text( $description );
	// WordPress already prints the canonical link for singular requests.
	if ( ! is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	$metadata = array(
		'og:type'        => $record ? 'article' : 'website',
		'og:title'       => kuaieat_seo_text( wp_get_document_title(), 150 ),
		'og:description' => $description,
		'og:url'         => $url,
		'og:site_name'   => $site_name,
		'og:image'       => $photos[0] ?? '',
	);
	foreach ( $metadata as $property => $value ) {
		if ( '' !== $value ) {
			echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $value ) . '">' . "\n";
		}
	}
	echo '<meta name="twitter:card" content="' . ( $photos ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	if ( $record ) {
		$author = get_the_author_meta( 'display_name', (int) $record->post_author );
		$schema = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'headline'         => kuaieat_seo_text( get_the_title( $record ) ),
			'description'      => $description,
			'mainEntityOfPage' => $url,
			'datePublished'    => get_the_date( DATE_W3C, $record ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $record ),
			'author'           => $author ? array( '@type' => 'Person', 'name' => $author ) : null,
			'image'            => $photos,
		);
		$json = wp_json_encode( array_filter( $schema ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		if ( $json ) {
			echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Safe JSON for a script element.
		}
	}
}
