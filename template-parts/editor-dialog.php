<?php
/**
 * Lightweight shell for the front-end editor.
 *
 * @package kuaieat
 */

if ( ! current_user_can( 'edit_posts' ) ) {
	return;
}
?>
<dialog class="modal" data-kuaieat-editor aria-labelledby="editor-title"
	data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'kuaieat_editor' ) ); ?>"
	data-script="<?php echo esc_url( kuaieat_asset_url( 'js/publish.js' ) ); ?>"
	data-photos-script="<?php echo esc_url( kuaieat_asset_url( 'js/photos.js' ) ); ?>"
	data-style="<?php echo esc_url( kuaieat_asset_url( 'css/modal.css' ) ); ?>">
	<span class="tape modal__tape" aria-hidden="true"></span>
	<div class="modal__scroll">
		<button type="button" class="modal__close" data-editor-close aria-label="关闭">×</button>
		<h2 class="modal__title" id="editor-title" data-editor-title>记一笔</h2>
		<p class="modal__status" data-editor-status role="status"></p>
		<p class="modal__fallback" data-editor-fallback hidden>
			<button type="button" class="btn-doodle btn-doodle--sm" data-editor-retry>重试</button>
			<a class="link-btn" href="<?php echo esc_url( kuaieat_add_url() ); ?>" data-wp-editor>到后台编辑</a>
		</p>
		<div data-editor-content></div>
	</div>
</dialog>
