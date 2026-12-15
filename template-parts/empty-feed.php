<?php
/**
 * @package kuaieat
 */
?>
<div class="note-card note-card--static feed__empty">
	<svg class="food-doodle" viewBox="0 0 64 64" aria-hidden="true"><use href="#d-noodle"/></svg>
	<h2>还没记下任何一条</h2>
	<p>从今天吃了什么开始，一句话也行；地点、标签和照片可以之后慢慢补。</p>
	<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( kuaieat_add_url() ); ?>"<?php echo current_user_can( 'edit_posts' ) ? ' data-publish-open' : ''; ?>><?php echo current_user_can( 'edit_posts' ) ? '记一笔' : '登录后记一笔'; ?></a>
</div>
