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
			<h1>找不到这个页面</h1>
			<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-kuaieat-link>回到图鉴</a>
		</div>
	</div>
</main>
<?php
get_footer();
