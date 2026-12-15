<?php
/**
 * @package kuaieat
 */

if ( ! current_user_can( 'edit_posts' ) ) {
	return;
}

$kuaieat_cats   = get_terms(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
		'orderby'    => 'name',
	)
);
$kuaieat_stamps = kuaieat_stamp_options();
?>
<dialog class="modal" id="publish-modal" data-publish-modal aria-labelledby="publish-heading">
	<span class="tape modal__tape" aria-hidden="true"></span>
	<div class="modal__scroll">
		<button type="button" class="modal__close" data-publish-close aria-label="关掉">×</button>
		<header class="modal__head">
			<div>
				<p class="eyebrow" data-publish-eyebrow>记一笔</p>
				<h2 class="modal__title" id="publish-heading" data-publish-heading>吃了什么？</h2>
				<p class="modal__sub">只写名字也能记下；其余之后慢慢补。</p>
			</div>
		</header>
		<form class="publish-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-publish-form>
			<input type="hidden" name="action" value="kuaieat_publish">
			<input type="hidden" name="record_id" value="">
			<?php wp_nonce_field( 'kuaieat_publish', 'kuaieat_publish_nonce', false ); ?>
			<div class="publish-field publish-field--full">
				<label class="publish-field__label" for="publish-title">吃了什么</label>
				<input id="publish-title" class="field" type="text" name="title" placeholder="比如：楼下牛肉面，加了个蛋…" required maxlength="80" autocomplete="off">
			</div>
			<div class="publish-field">
				<label class="publish-field__label" for="publish-place">地点</label>
				<input id="publish-place" class="field" type="text" name="place" placeholder="比如：公司楼下、城西" maxlength="60" autocomplete="off">
			</div>
			<div class="publish-field">
				<label class="publish-field__label" for="publish-place-extra">店铺 / 补充</label>
				<input id="publish-place-extra" class="field" type="text" name="place_extra" placeholder="店名、摊位、楼层…选填" maxlength="80" autocomplete="off">
			</div>
			<div class="publish-field">
				<label class="publish-field__label" for="publish-category">分类</label>
				<select id="publish-category" class="field" name="category">
					<option value="">不分类</option>
					<?php if ( ! is_wp_error( $kuaieat_cats ) ) : ?>
						<?php foreach ( $kuaieat_cats as $kuaieat_cat ) : ?>
							<option value="<?php echo esc_attr( $kuaieat_cat->term_id ); ?>"><?php echo esc_html( $kuaieat_cat->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="publish-field">
				<label class="publish-field__label" for="publish-tags">标签</label>
				<input id="publish-tags" class="field" type="text" name="tags" placeholder="空格或逗号分开，如：面食 热乎" autocomplete="off">
			</div>
			<div class="publish-field publish-field--full">
				<label class="publish-field__label" for="publish-content">随记</label>
				<textarea id="publish-content" class="field field--area" name="content" rows="3" placeholder="当时怎么想的，随便写两句…"></textarea>
			</div>
			<div class="publish-field publish-field--full publish-photos">
				<span class="publish-field__label" id="publish-photos-label">图片（最多 9 张外链）</span>
				<div data-photos data-max="9" aria-labelledby="publish-photos-label">
					<input type="hidden" name="photos" value="[]" data-photos-input>
					<ul class="publish-photos__list" data-photos-list></ul>
					<div class="publish-photos__row">
						<input type="url" class="field publish-photos__url" data-photos-url placeholder="粘贴图片外链，如 https://…" aria-label="图片外链" autocomplete="off">
						<button type="button" class="btn-doodle btn-doodle--sm btn-doodle--soft" data-photos-add>加进去</button>
					</div>
					<p class="publish-photos__tip" data-photos-count>已添加 0 / 9 张 · 拖拽缩略图调整顺序</p>
					<p class="publish-photos__msg" data-photos-msg role="status" aria-live="polite"></p>
				</div>
			</div>
			<div class="publish-field publish-field--full">
				<span class="publish-field__label" id="publish-stamp-label">味觉印章</span>
				<div class="stamp-picker" role="radiogroup" aria-labelledby="publish-stamp-label">
					<label class="stamp-picker__item">
						<input type="radio" name="stamp" value="" checked>
						<span class="stamp stamp--none">不盖章</span>
					</label>
					<?php foreach ( $kuaieat_stamps as $kuaieat_key => $kuaieat_stamp ) : ?>
						<label class="stamp-picker__item">
							<input type="radio" name="stamp" value="<?php echo esc_attr( $kuaieat_key ); ?>">
							<span class="stamp stamp--<?php echo esc_attr( $kuaieat_stamp['class'] ); ?>"><?php echo esc_html( $kuaieat_stamp['label'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="publish-foot">
				<p class="publish-foot__msg" data-publish-msg role="status" aria-live="polite"></p>
				<div class="publish-foot__actions">
					<a class="link-btn link-btn--danger" href="#" data-publish-delete data-confirm="删掉这条记录？" hidden>删掉这条</a>
					<button type="button" class="link-btn" data-publish-close>先不记</button>
					<button type="submit" class="btn-doodle btn-doodle--sm" data-publish-submit>记下</button>
				</div>
			</div>
		</form>
	</div>
</dialog>
