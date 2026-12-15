<?php
/**
 * @package kuaieat
 */

if ( ! current_user_can( 'edit_posts' ) ) {
	return;
}
?>
<form class="composer quick-add" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-quick-add>
	<input type="hidden" name="action" value="kuaieat_quick_add">
	<?php wp_nonce_field( 'kuaieat_quick_add', 'kuaieat_nonce', false ); ?>
	<label class="screen-reader-text" for="quick-add-title">今天吃了什么？</label>
	<input id="quick-add-title" class="field" type="text" name="title" placeholder="今天吃了什么？比如：楼下牛肉面，加了个蛋…" required maxlength="80" autocomplete="off">
	<button class="btn-doodle btn-doodle--sm" type="submit">记下</button>
	<p class="composer__msg" data-quick-add-msg role="status" aria-live="polite"></p>
</form>
