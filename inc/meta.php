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

	$ids = array_values( array_unique( array_filter( array_map( 'absint', $value ) ) ) );

	return array_slice( $ids, 0, 9 );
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
					'items' => array( 'type' => 'integer' ),
				),
			),
			'sanitize_callback' => 'kuaieat_sanitize_photos',
			'auth_callback'     => $auth,
		)
	);
}
add_action( 'init', 'kuaieat_register_meta' );

function kuaieat_add_meta_boxes() {
	add_meta_box( 'kuaieat-stamp', '味觉印章', 'kuaieat_stamp_box', 'kuaieat_record', 'side', 'high' );
	add_meta_box( 'kuaieat-photos', '图片（最多 9 张）', 'kuaieat_photos_box', 'kuaieat_record', 'normal', 'high' );
}
add_action( 'add_meta_boxes_kuaieat_record', 'kuaieat_add_meta_boxes' );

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
	<p class="description">每顿最多一枚，也可以不盖。</p>
	<?php
}

function kuaieat_photos_box( $post ) {
	$ids = kuaieat_photos( $post->ID );
	?>
	<div class="kuaieat-photos" data-photos data-max="9">
		<input type="hidden" name="kuaieat_photos" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" data-photos-input>
		<ul class="kuaieat-photos__list" data-photos-list>
			<?php
			foreach ( $ids as $id ) :
				$thumb = wp_get_attachment_image_url( $id, 'thumbnail' );
				if ( ! $thumb ) {
					continue;
				}
				?>
				<li data-id="<?php echo esc_attr( $id ); ?>" data-url="<?php echo esc_url( $thumb ); ?>">
					<img src="<?php echo esc_url( $thumb ); ?>" alt="">
					<button type="button" class="kuaieat-photos__remove" aria-label="移除这张">×</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<button type="button" class="button" data-photos-add>选图片</button>
		<p class="description">按顺序排进九宫格：1 张显示为拍立得，2–9 张显示九宫格。</p>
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

	$raw = isset( $_POST['kuaieat_photos'] ) ? sanitize_text_field( wp_unslash( $_POST['kuaieat_photos'] ) ) : '';
	$ids = kuaieat_sanitize_photos( explode( ',', $raw ) );
	if ( $ids ) {
		update_post_meta( $post_id, '_kuaieat_photos', $ids );
	} else {
		delete_post_meta( $post_id, '_kuaieat_photos' );
	}
}
add_action( 'save_post_kuaieat_record', 'kuaieat_save_record_meta' );
