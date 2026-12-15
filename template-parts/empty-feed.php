<?php
/**
 * @package kuaieat
 */
?>
<div class="note-card note-card--static feed__empty">
	<svg class="food-doodle" viewBox="0 0 64 64" aria-hidden="true"><use href="#d-noodle"/></svg>
	<?php if ( is_search() ) : ?>
		<h2>没找到相关记录</h2>
		<p>可以换个菜名、店名或地点试试。</p>
	<?php elseif ( is_front_page() && ! is_paged() ) : ?>
		<h2>图鉴还是空的</h2>
		<?php if ( current_user_can( 'publish_posts' ) ) : ?>
			<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( kuaieat_add_url() ); ?>" data-publish-open>记第一条</a>
		<?php endif; ?>
	<?php else : ?>
		<h2>这里还没有记录</h2>
	<?php endif; ?>
	<?php if ( ! is_front_page() ) : ?>
		<a class="link-btn" href="<?php echo esc_url( kuaieat_category_url() ); ?>" data-kuaieat-link>浏览全部记录</a>
	<?php endif; ?>
</div>
