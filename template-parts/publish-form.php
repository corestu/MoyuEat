<?php
/**
 * Editor fields rendered on demand, with current values for existing records.
 *
 * @package kuaieat
 */

$record     = $args['record'];
$id         = $record ? (int) $record->ID : 0;
$category   = $id ? kuaieat_primary_term( $id, 'category' ) : null;
$categories = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
$tags       = $id ? implode( '，', kuaieat_editor_tag_names( $id ) ) : '';
$stamp      = $id ? get_post_meta( $id, '_kuaieat_stamp', true ) : '';
$place      = $id ? get_post_meta( $id, '_kuaieat_place', true ) : '';
$place_more = $id ? get_post_meta( $id, '_kuaieat_place_extra', true ) : '';
$photos     = $id ? kuaieat_photos( $id ) : array();
?>
<form class="publish-form" data-publish-form>
	<input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
	<div class="publish-field publish-field--full">
		<label class="publish-field__label" for="publish-title">食物名称</label>
		<input id="publish-title" class="field" type="text" name="title" placeholder="比如：番茄牛肉面" value="<?php echo esc_attr( $record ? $record->post_title : '' ); ?>" required maxlength="<?php echo esc_attr( max( 80, $record ? mb_strlen( $record->post_title ) * 2 : 0 ) ); ?>">
	</div>
	<div class="publish-field">
		<label class="publish-field__label" for="publish-place">地点</label>
		<input id="publish-place" class="field" type="text" name="place" value="<?php echo esc_attr( $place ); ?>" maxlength="60">
	</div>
	<div class="publish-field">
		<label class="publish-field__label" for="publish-place-extra">店名或补充</label>
		<input id="publish-place-extra" class="field" type="text" name="place_extra" value="<?php echo esc_attr( $place_more ); ?>" maxlength="80">
	</div>
	<div class="publish-field">
		<label class="publish-field__label" for="publish-category">分类</label>
		<select id="publish-category" class="field" name="category">
			<option value="">不分类</option>
			<?php if ( ! is_wp_error( $categories ) ) : ?>
				<?php foreach ( $categories as $term ) : ?>
					<option value="<?php echo esc_attr( $term->term_id ); ?>"<?php selected( $term->term_id, $category ? $category->term_id : 0 ); ?>><?php echo esc_html( $term->name ); ?></option>
				<?php endforeach; ?>
			<?php endif; ?>
		</select>
	</div>
	<div class="publish-field">
		<label class="publish-field__label" for="publish-tags">标签</label>
		<input id="publish-tags" class="field" type="text" name="tags" placeholder="多个标签用逗号分开" value="<?php echo esc_attr( $tags ); ?>">
	</div>
	<div class="publish-field publish-field--full">
		<label class="publish-field__label" for="publish-content">随记</label>
		<textarea id="publish-content" class="field field--area" name="content" rows="3"><?php echo esc_textarea( $record ? $record->post_content : '' ); ?></textarea>
	</div>
	<div class="publish-field publish-field--full publish-photos">
		<span class="publish-field__label" id="publish-photos-label">照片</span>
		<div data-photos data-max="9" role="group" aria-labelledby="publish-photos-label">
			<input type="hidden" name="photos" value="<?php echo esc_attr( wp_json_encode( $photos ) ); ?>" data-photos-input>
			<ul class="publish-photos__list" data-photos-list></ul>
			<div class="publish-photos__row">
				<input type="text" inputmode="url" class="field publish-photos__url" data-photos-url placeholder="粘贴图片链接" aria-label="图片链接" autocomplete="off">
				<button type="button" class="btn-doodle btn-doodle--sm btn-doodle--soft" data-photos-add>添加</button>
			</div>
			<p class="publish-photos__tip" data-photos-count></p>
			<p class="publish-photos__msg" data-photos-msg role="status"></p>
		</div>
	</div>
	<div class="publish-field publish-field--full">
		<span class="publish-field__label" id="publish-stamp-label">印章</span>
		<div class="stamp-picker" role="radiogroup" aria-labelledby="publish-stamp-label">
			<label class="stamp-picker__item">
				<input type="radio" name="stamp" value=""<?php checked( '', $stamp ); ?>>
				<span class="stamp stamp--none">不盖章</span>
			</label>
			<?php foreach ( kuaieat_stamp_options() as $key => $option ) : ?>
				<label class="stamp-picker__item">
					<input type="radio" name="stamp" value="<?php echo esc_attr( $key ); ?>"<?php checked( $key, $stamp ); ?>>
					<span class="stamp stamp--<?php echo esc_attr( $option['class'] ); ?>"><?php echo esc_html( $option['label'] ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="publish-foot">
		<a class="link-btn" href="<?php echo esc_url( admin_url() ); ?>" target="_blank" rel="noopener">控制台</a>
		<p class="publish-foot__msg" data-publish-msg role="status"></p>
		<div class="publish-foot__actions">
			<?php if ( $id && current_user_can( 'delete_post', $id ) ) : ?>
				<button type="button" class="link-btn link-btn--danger" data-publish-delete>删掉这条</button>
			<?php endif; ?>
			<button type="button" class="link-btn" data-editor-close>取消</button>
			<button type="submit" class="btn-doodle btn-doodle--sm"><?php echo $id ? '保存' : '记下'; ?></button>
		</div>
	</div>
</form>
