<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_add_url() {
	return admin_url( 'post-new.php?post_type=kuaieat_record' );
}

function kuaieat_category_url( $term_id = 0 ) {
	$url = get_post_type_archive_link( 'kuaieat_record' );
	return $term_id ? add_query_arg( 'food_category', (int) $term_id, $url ) : $url;
}

function kuaieat_archive_category() {
	$id = get_query_var( 'food_category' );
	if ( ! is_scalar( $id ) || ! absint( $id ) ) {
		return null;
	}

	$term = get_term( absint( $id ), 'category' );
	return $term instanceof WP_Term ? $term : null;
}

function kuaieat_tag_link( $term_id, $record_only = true ) {
	$link = get_tag_link( (int) $term_id );
	if ( is_wp_error( $link ) || ! $link ) {
		return '';
	}
	return $record_only ? add_query_arg( 'post_type', 'kuaieat_record', $link ) : $link;
}

function kuaieat_time_label( $post_id ) {
	$format = get_the_date( 'Y', $post_id ) === wp_date( 'Y' ) ? 'n月j日' : 'Y年n月j日';
	return get_the_date( $format, $post_id );
}

function kuaieat_primary_term( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return is_wp_error( $terms ) || empty( $terms ) ? null : $terms[0];
}

function kuaieat_record_place( $post_id ) {
	$place = get_post_meta( $post_id, '_kuaieat_place', true );
	$extra = get_post_meta( $post_id, '_kuaieat_place_extra', true );
	return implode( ' · ', array_filter( array( $place, $extra ), 'strlen' ) );
}

function kuaieat_recent_places( $limit = 4 ) {
	$ids = get_posts(
		array(
			'post_type'           => 'kuaieat_record',
			'post_status'         => 'publish',
			'has_password'        => false,
			'posts_per_page'      => 24,
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
		)
	);

	update_meta_cache( 'post', $ids );
	$places = array();
	foreach ( $ids as $id ) {
		$label = kuaieat_record_place( $id );
		if ( '' === $label || isset( $places[ $label ] ) ) {
			continue;
		}

		$places[ $label ] = array(
			'label' => $label,
			'query' => get_post_meta( $id, '_kuaieat_place_extra', true ) ?: get_post_meta( $id, '_kuaieat_place', true ),
		);
		if ( count( $places ) >= $limit ) {
			break;
		}
	}

	return $places;
}

function kuaieat_stamp( $post_id ) {
	$key     = (string) get_post_meta( $post_id, '_kuaieat_stamp', true );
	$options = kuaieat_stamp_options();
	return $options[ $key ] ?? null;
}

function kuaieat_photos( $post_id ) {
	return kuaieat_sanitize_photos( get_post_meta( $post_id, '_kuaieat_photos', true ) );
}

function kuaieat_excerpt( $post_id, $chars = 90 ) {
	$post = get_post( $post_id );
	$text = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, get_bloginfo( 'charset' ) );
	return wp_html_excerpt( $text, $chars, '…' );
}

function kuaieat_photo_image( $url, $class, $alt, $eager = false ) {
	?>
	<img class="<?php echo esc_attr( $class ); ?>" src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="360" height="360" loading="<?php echo $eager ? 'eager' : 'lazy'; ?>" decoding="async">
	<?php
}

function kuaieat_render_photos( $post_id, $urls, $cover = false, $eager = false ) {
	if ( ! $urls ) {
		return;
	}

	$count = count( $urls );
	$title = wp_strip_all_tags( get_the_title( $post_id ) );
	if ( $cover || 1 === $count ) {
		$href = $cover ? get_permalink( $post_id ) : $urls[0];
		?>
		<figure class="polaroid">
			<span class="tape tape--polaroid" aria-hidden="true"></span>
			<a class="polaroid__img" href="<?php echo esc_url( $href ); ?>"<?php if ( $cover ) : ?> data-kuaieat-link<?php else : ?> target="_blank" rel="noopener"<?php endif; ?> aria-label="<?php echo esc_attr( $cover ? get_the_title( $post_id ) . '，' . $count . ' 张照片' : '查看原图（新窗口）' ); ?>">
				<?php kuaieat_photo_image( $urls[0], 'polaroid__photo', $title . ( $cover ? '的封面照片' : '的照片' ), $eager ); ?>
			</a>
			<?php if ( $cover && $count > 1 ) : ?>
				<figcaption><?php echo esc_html( $count . ' 张照片' ); ?></figcaption>
			<?php endif; ?>
		</figure>
		<?php
		return;
	}
	?>
	<div class="photo-grid" role="group" aria-label="<?php echo esc_attr( $count . ' 张照片' ); ?>">
		<?php foreach ( $urls as $index => $url ) : ?>
			<a class="tile" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( '查看第 ' . ( $index + 1 ) . ' 张原图（新窗口）' ); ?>">
				<?php kuaieat_photo_image( $url, 'tile__img', $title . '的第 ' . ( $index + 1 ) . ' 张照片', $eager && 0 === $index ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

function kuaieat_used_terms( $taxonomy, $limit = 0 ) {
	global $wpdb;

	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT tt.term_id
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
			INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			WHERE tt.taxonomy = %s AND p.post_type = 'kuaieat_record'
			AND p.post_status = 'publish' AND p.post_password = ''",
			$taxonomy
		)
	);

	if ( ! $ids ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'include'    => $ids,
			'hide_empty' => false,
			'number'     => $limit,
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

function kuaieat_term_tone( $term_id ) {
	return ( (int) $term_id % 4 ) + 1;
}

function kuaieat_category_tabs( $active = 0 ) {
	$terms = kuaieat_used_terms( 'category' );
	if ( ! $terms ) {
		return;
	}

	$all = 0 === $active;
	?>
	<nav class="tabs" aria-label="按分类浏览">
		<a class="tab<?php echo $all ? ' is-on' : ''; ?>" href="<?php echo esc_url( kuaieat_category_url() ); ?>" data-kuaieat-link<?php echo $all ? ' aria-current="page"' : ''; ?>>全部</a>
		<?php foreach ( $terms as $term ) : ?>
			<?php $is_on = $active === (int) $term->term_id; ?>
			<a class="tab<?php echo $is_on ? ' is-on' : ''; ?>" href="<?php echo esc_url( kuaieat_category_url( $term->term_id ) ); ?>" data-kuaieat-link<?php echo $is_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

function kuaieat_pager() {
	$query = $GLOBALS['wp_query'];
	if ( $query->max_num_pages < 2 ) {
		return;
	}

	$links = paginate_links(
		array(
			'mid_size'  => 1,
			'prev_text' => '← 上一页',
			'next_text' => '下一页 →',
			'type'      => 'array',
		)
	);

	if ( $links ) {
		echo '<nav class="pager" aria-label="分页">';
		foreach ( $links as $link ) {
			echo $link; // phpcs:ignore WordPress.Security.EscapeOutput -- paginate_links 生成
		}
		echo '</nav>';
	}
}
