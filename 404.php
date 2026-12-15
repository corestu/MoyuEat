<?php
/**
 * @package kuaieat
 */

get_header();
?>
<main id="main" class="site-main">
	<div class="container blank">
		<div class="note-card note-card--static blank__card">
			<svg class="food-doodle" viewBox="0 0 64 64" aria-hidden="true"><use href="#d-dumpling"/></svg>
			<h1>这口没吃到</h1>
			<p>这个页面不在了，回时间线看看今天吃了什么。</p>
			<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( home_url( '/' ) ); ?>">回到时间线</a>
		</div>
	</div>
</main>
<?php
get_footer();
