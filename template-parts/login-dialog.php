<?php
/**
 * Login prompt for visitors who want to add a record.
 *
 * @package kuaieat
 */

if ( is_user_logged_in() ) {
	return;
}

$login_url = wp_login_url( kuaieat_add_url() );
?>
<dialog class="modal" data-kuaieat-login aria-labelledby="login-title">
	<span class="tape modal__tape" aria-hidden="true"></span>
	<div class="modal__scroll">
		<button type="button" class="modal__close" data-login-close aria-label="关闭">×</button>
		<h2 class="modal__title" id="login-title">先登录，再记一笔</h2>
		<p class="modal__status">登录后就可以继续记录。</p>
		<p class="modal__fallback">
			<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( $login_url ); ?>">去登录</a>
			<button type="button" class="link-btn" data-login-close>先逛逛</button>
		</p>
	</div>
</dialog>
