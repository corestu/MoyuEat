<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_add_url() {
	$target = admin_url( 'post-new.php?post_type=kuaieat_record' );

	return current_user_can( 'edit_posts' ) ? $target : wp_login_url( $target );
}

function kuaieat_tilt( $index ) {
	$tilts = array( '-1.2deg', '1.1deg', '1.4deg', '-0.8deg', '0.9deg', '-1.4deg' );

	return $tilts[ $index % count( $tilts ) ];
}

function kuaieat_tag_link( $term_id ) {
	$link = get_tag_link( (int) $term_id );

	return is_wp_error( $link ) || ! $link ? '' : (string) $link;
}

function kuaieat_count_terms( $taxonomy ) {
	$count = wp_count_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);

	return is_wp_error( $count ) ? 0 : (int) $count;
}

function kuaieat_time_label( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$ts      = (int) get_post_time( 'U', true, $post_id );
	$now     = time();
	$day     = wp_date( 'Y-m-d', $ts );

	if ( $day === wp_date( 'Y-m-d', $now ) ) {
		return '今天 ' . wp_date( 'H:i', $ts );
	}

	if ( $day === wp_date( 'Y-m-d', $now - DAY_IN_SECONDS ) ) {
		return '昨天 ' . wp_date( 'H:i', $ts );
	}

	$format = wp_date( 'Y', $ts ) === wp_date( 'Y', $now ) ? 'n月j日 H:i' : 'Y年n月j日 H:i';

	return wp_date( $format, $ts );
}

function kuaieat_primary_term( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return null;
	}

	return $terms[0];
}

function kuaieat_record_place( $post_id ) {
	$parts = array();
	$place = (string) get_post_meta( (int) $post_id, '_kuaieat_place', true );
	$extra = (string) get_post_meta( (int) $post_id, '_kuaieat_place_extra', true );

	if ( '' !== $place ) {
		$parts[] = $place;
	}
	if ( '' !== $extra ) {
		$parts[] = $extra;
	}

	return implode( ' · ', $parts );
}

function kuaieat_places_count() {
	global $wpdb;

	return (int) $wpdb->get_var(
		"SELECT COUNT(DISTINCT pm.meta_value) FROM {$wpdb->postmeta} pm
		INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		WHERE pm.meta_key = '_kuaieat_place' AND pm.meta_value <> ''
		AND p.post_type = 'kuaieat_record' AND p.post_status = 'publish'"
	);
}

function kuaieat_recent_places( $limit = 4 ) {
	$ids = get_posts(
		array(
			'post_type'           => 'kuaieat_record',
			'post_status'         => 'publish',
			'posts_per_page'      => 24,
			'fields'              => 'ids',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);

	$labels = array();
	foreach ( $ids as $id ) {
		$label = kuaieat_record_place( (int) $id );
		if ( '' !== $label && ! in_array( $label, $labels, true ) ) {
			$labels[] = $label;
			if ( count( $labels ) >= $limit ) {
				break;
			}
		}
	}

	return $labels;
}

function kuaieat_stamp( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$key     = (string) get_post_meta( $post_id, '_kuaieat_stamp', true );
	$options = kuaieat_stamp_options();

	return ( '' !== $key && isset( $options[ $key ] ) ) ? $options[ $key ] : null;
}

function kuaieat_photos( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$urls    = get_post_meta( $post_id, '_kuaieat_photos', true );

	return is_array( $urls ) ? kuaieat_sanitize_photos( $urls ) : array();
}

function kuaieat_excerpt( $post_id = 0, $chars = 90 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$post    = get_post( $post_id );

	if ( ! $post ) {
		return '';
	}

	$text = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $text ) ) );

	if ( mb_strlen( $text ) > $chars ) {
		$text = rtrim( mb_substr( $text, 0, $chars ), '，。、；：' ) . '…';
	}

	return $text;
}

function kuaieat_render_photos( $post_id = 0, $link = false ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$urls    = kuaieat_photos( $post_id );

	if ( ! $urls ) {
		return;
	}

	if ( 1 === count( $urls ) ) {
		?>
		<figure class="polaroid">
			<span class="tape tape--polaroid" aria-hidden="true"></span>
			<div class="polaroid__img"><img class="polaroid__photo" src="<?php echo esc_url( $urls[0] ); ?>" alt="" loading="lazy"></div>
			<figcaption><?php echo esc_html( get_the_title( $post_id ) ); ?></figcaption>
		</figure>
		<?php
		return;
	}

	$urls = array_slice( $urls, 0, 9 );
	?>
	<div class="photo-grid" role="group" aria-label="<?php echo esc_attr( count( $urls ) . ' 张配图' ); ?>">
		<?php
		foreach ( $urls as $url ) :
			if ( $link ) :
				?>
				<a class="tile" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><img class="tile__img" src="<?php echo esc_url( $url ); ?>" alt="" loading="lazy"></a>
			<?php else : ?>
				<span class="tile"><img class="tile__img" src="<?php echo esc_url( $url ); ?>" alt="" loading="lazy"></span>
				<?php
			endif;
		endforeach;
		?>
	</div>
	<?php
}

function kuaieat_month_stats() {
	static $stats = null;

	if ( null !== $stats ) {
		return $stats;
	}

	global $wpdb;

	$start = current_time( 'Y-m-01 00:00:00' );
	$end   = current_time( 'mysql' );
	$count = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts} p
			WHERE p.post_type = 'kuaieat_record' AND p.post_status = 'publish'
			AND p.post_date >= %s AND p.post_date <= %s",
			$start,
			$end
		)
	);

	$month = (int) current_time( 'n' );
	$day   = (int) current_time( 'j' );

	$stats = array(
		'count' => $count,
		'total' => (int) wp_count_posts( 'kuaieat_record' )->publish,
		'range' => 1 === $day
			? sprintf( '%d 月 1 日', $month )
			: sprintf( '%1$d 月 1 日 – %1$d 月 %2$d 日', $month, $day ),
	);

	return $stats;
}

function kuaieat_used_tags( $limit = 24 ) {
	$terms = get_tags(
		array(
			'orderby'    => 'name',
			'order'      => 'ASC',
			'number'     => $limit,
			'hide_empty' => true,
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

function kuaieat_term_tone( $term_id ) {
	return ( (int) $term_id % 4 ) + 1;
}

function kuaieat_category_counts() {
	global $wpdb;

	$rows = $wpdb->get_results(
		"SELECT tt.term_id, COUNT(DISTINCT p.ID) AS c
		FROM {$wpdb->posts} p
		INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
		INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'category'
		WHERE p.post_type = 'kuaieat_record' AND p.post_status = 'publish'
		GROUP BY tt.term_id"
	);

	$counts = array();
	if ( $rows ) {
		foreach ( $rows as $row ) {
			$counts[ (int) $row->term_id ] = (int) $row->c;
		}
	}

	return $counts;
}

function kuaieat_category_tabs( $active = null ) {
	$used_ids = array_keys( array_filter( kuaieat_category_counts() ) );

	if ( ! $used_ids ) {
		return;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'include'    => $used_ids,
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);

	if ( is_wp_error( $terms ) || ! $terms ) {
		return;
	}

	$all = '' === $active;
	?>
	<nav class="tabs" aria-label="按分类筛选">
		<a class="tab<?php echo $all ? ' is-on' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $all ? ' aria-current="page"' : ''; ?>>全部</a>
		<?php
		foreach ( $terms as $term ) :
			$link = get_category_link( $term );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$is_on = $active === $term->slug;
			?>
			<a class="tab<?php echo $is_on ? ' is-on' : ''; ?>" href="<?php echo esc_url( $link ); ?>"<?php echo $is_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

function kuaieat_pager( $query = null ) {
	$query = $query instanceof WP_Query ? $query : $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return;
	}

	$current = max( 1, (int) $query->get( 'paged' ), (int) $query->get( 'page' ) );
	$big     = 999999999;
	$links   = paginate_links(
		array(
			'base'      => str_replace( (string) $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format'    => '?paged=%#%',
			'current'   => $current,
			'total'     => $total,
			'mid_size'  => 1,
			'prev_text' => '← 新的',
			'next_text' => '更早的 →',
			'type'      => 'array',
		)
	);

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="pager" aria-label="分页">';
	foreach ( $links as $link ) {
		echo $link; // phpcs:ignore WordPress.Security.EscapeOutput -- paginate_links 生成
	}
	echo '</nav>';
}
