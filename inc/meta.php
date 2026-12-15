<?php
/**
 * @package kuaieat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kuaieat_stamp_options() {
	return array(
		'shuang'  => array(
			'label' => '吃爽了',
			'class' => 'red',
			'color' => '#ff6b6b',
		),
		'haixing' => array(
			'label' => '还行',
			'class' => 'teal',
			'color' => '#4ecdc4',
		),
		'qingdan' => array(
			'label' => '清淡',
			'class' => 'olive',
			'color' => '#a98d16',
		),
		'leile'   => array(
			'label' => '踩雷了',
			'class' => 'ink',
			'color' => '#2c2c2c',
		),
	);
}

function kuaieat_sanitize_photos( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$urls = array();
	foreach ( $value as $url ) {
		if ( ! is_string( $url ) ) {
			continue;
		}

		$url = trim( $url );
		if ( ! preg_match( '#^https?://#i', $url ) ) {
			continue;
		}

		$clean = esc_url_raw( $url, array( 'http', 'https' ) );
		if ( '' === $clean || in_array( $clean, $urls, true ) ) {
			continue;
		}

		$urls[] = $clean;
		if ( count( $urls ) >= 9 ) {
			break;
		}
	}

	return $urls;
}

function kuaieat_photos_from_request( $raw ) {
	if ( is_array( $raw ) ) {
		return kuaieat_sanitize_photos( $raw );
	}

	$raw  = (string) $raw;
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) ) {
		$data = preg_split( '/[\r\n,]+/', $raw );
	}

	return kuaieat_sanitize_photos( is_array( $data ) ? $data : array() );
}

function kuaieat_sanitize_place_field( $value, $max = 60 ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$value = trim( sanitize_text_field( (string) $value ) );

	return mb_substr( $value, 0, $max );
}

function kuaieat_register_meta() {
	$auth = function ( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	};

	register_post_meta(
		'kuaieat_record',
		'_kuaieat_stamp',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_key',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		'kuaieat_record',
		'_kuaieat_photos',
		array(
			'type'              => 'array',
			'single'            => true,
			'default'           => array(),
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			),
			'sanitize_callback' => 'kuaieat_sanitize_photos',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		'kuaieat_record',
		'_kuaieat_place',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		'kuaieat_record',
		'_kuaieat_place_extra',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => $auth,
		)
	);
}
add_action( 'init', 'kuaieat_register_meta' );

function kuaieat_add_meta_boxes() {
	add_meta_box( 'kuaieat-place', '地点', 'kuaieat_place_box', 'kuaieat_record', 'normal', 'high' );
	add_meta_box( 'kuaieat-stamp', '味觉印章', 'kuaieat_stamp_box', 'kuaieat_record', 'side', 'high' );
	add_meta_box( 'kuaieat-photos', '图片（外链，最多 9 张）', 'kuaieat_photos_box', 'kuaieat_record', 'normal', 'high' );
}
add_action( 'add_meta_boxes_kuaieat_record', 'kuaieat_add_meta_boxes' );

function kuaieat_place_box( $post ) {
	$place = (string) get_post_meta( $post->ID, '_kuaieat_place', true );
	$extra = (string) get_post_meta( $post->ID, '_kuaieat_place_extra', true );
	?>
	<div class="kuaieat-place">
		<p>
			<label for="kuaieat-place"><strong>地点</strong></label>
			<input type="text" id="kuaieat-place" class="widefat" name="kuaieat_place" value="<?php echo esc_attr( $place ); ?>" maxlength="60" placeholder="比如：公司楼下、城西">
		</p>
		<p>
			<label for="kuaieat-place-extra"><strong>店铺 / 补充</strong></label>
			<input type="text" id="kuaieat-place-extra" class="widefat" name="kuaieat_place_extra" value="<?php echo esc_attr( $extra ); ?>" maxlength="80" placeholder="店名、摊位、楼层…选填">
		</p>
		<p class="description">第二个框选填，可写店名、档口、楼层等补充信息。</p>
	</div>
	<?php
}

function kuaieat_stamp_box( $post ) {
	wp_nonce_field( 'kuaieat_record_meta', 'kuaieat_meta_nonce' );

	$current = (string) get_post_meta( $post->ID, '_kuaieat_stamp', true );
	$options = kuaieat_stamp_options();
	?>
	<fieldset class="kuaieat-radios">
		<legend class="screen-reader-text">味觉印章</legend>
		<label class="kuaieat-radio">
			<input type="radio" name="kuaieat_stamp" value=""<?php checked( '', $current ); ?>>
			<span class="kuaieat-dot kuaieat-dot--none"></span>不盖章
		</label>
		<?php foreach ( $options as $key => $option ) : ?>
			<label class="kuaieat-radio">
				<input type="radio" name="kuaieat_stamp" value="<?php echo esc_attr( $key ); ?>"<?php checked( $key, $current ); ?>>
				<span class="kuaieat-dot" style="background:<?php echo esc_attr( $option['color'] ); ?>"></span><?php echo esc_html( $option['label'] ); ?>
			</label>
		<?php endforeach; ?>
	</fieldset>
	<p class="description">每条最多一枚，也可以不盖。</p>
	<?php
}

function kuaieat_photos_box( $post ) {
	$urls = kuaieat_photos( $post->ID );
	?>
	<div class="kuaieat-photos" data-photos data-max="9">
		<input type="hidden" name="kuaieat_photos" value="<?php echo esc_attr( wp_json_encode( $urls ) ); ?>" data-photos-input>
		<ul class="kuaieat-photos__list" data-photos-list>
			<?php foreach ( $urls as $url ) : ?>
				<li data-url="<?php echo esc_url( $url ); ?>" draggable="true">
					<img src="<?php echo esc_url( $url ); ?>" alt="">
					<button type="button" class="kuaieat-photos__remove" aria-label="移除这张">×</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="kuaieat-photos__add">
			<input type="url" class="kuaieat-photos__url" data-photos-url placeholder="粘贴图片外链，如 https://…" aria-label="图片外链">
			<button type="button" class="button" data-photos-add>加进去</button>
		</div>
		<p class="kuaieat-photos__count" data-photos-count>已添加 <?php echo esc_html( count( $urls ) ); ?> / 9 张 · 拖拽缩略图调整顺序</p>
		<p class="kuaieat-photos__msg" data-photos-msg role="status" aria-live="polite"></p>
		<p class="description">只用外链图片：1 张显示为拍立得，2–9 张按顺序排九宫格。</p>
	</div>
	<?php
}

function kuaieat_save_record_meta( $post_id ) {
	if ( ! isset( $_POST['kuaieat_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_key( wp_unslash( $_POST['kuaieat_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'kuaieat_record_meta' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$stamp   = isset( $_POST['kuaieat_stamp'] ) ? sanitize_key( wp_unslash( $_POST['kuaieat_stamp'] ) ) : '';
	$options = kuaieat_stamp_options();
	if ( '' !== $stamp && isset( $options[ $stamp ] ) ) {
		update_post_meta( $post_id, '_kuaieat_stamp', $stamp );
	} else {
		delete_post_meta( $post_id, '_kuaieat_stamp' );
	}

	$place = isset( $_POST['kuaieat_place'] ) ? kuaieat_sanitize_place_field( wp_unslash( $_POST['kuaieat_place'] ), 60 ) : '';
	if ( '' !== $place ) {
		update_post_meta( $post_id, '_kuaieat_place', $place );
	} else {
		delete_post_meta( $post_id, '_kuaieat_place' );
	}

	$extra = isset( $_POST['kuaieat_place_extra'] ) ? kuaieat_sanitize_place_field( wp_unslash( $_POST['kuaieat_place_extra'] ), 80 ) : '';
	if ( '' !== $extra ) {
		update_post_meta( $post_id, '_kuaieat_place_extra', $extra );
	} else {
		delete_post_meta( $post_id, '_kuaieat_place_extra' );
	}

	$raw   = isset( $_POST['kuaieat_photos'] ) ? wp_unslash( $_POST['kuaieat_photos'] ) : '';
	$urls  = kuaieat_photos_from_request( $raw );
	if ( $urls ) {
		update_post_meta( $post_id, '_kuaieat_photos', $urls );
	} else {
		delete_post_meta( $post_id, '_kuaieat_photos' );
	}
}
add_action( 'save_post_kuaieat_record', 'kuaieat_save_record_meta' );
