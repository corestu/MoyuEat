<?php
/**
 * @package kuaieat
 */

get_header();

if ( is_front_page() && is_home() ) {
	$records = $GLOBALS['wp_query'];
} else {
	$paged   = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$records = new WP_Query(
		array(
			'post_type'           => 'kuaieat_record',
			'post_status'         => 'publish',
			'posts_per_page'      => KUAIEAT_PER_PAGE,
			'paged'               => $paged,
			'ignore_sticky_posts' => true,
		)
	);
}

$stats        = kuaieat_month_stats();
$places_total = kuaieat_places_count();
$tags_total   = kuaieat_count_terms( 'post_tag' );
?>
<main id="main" class="site-main">
	<section class="hero container">
		<div class="hero__copy">
			<p class="eyebrow">个人饮食手账 · 只记自己吃过的</p>
			<h1 class="hero__title">把吃过的，<span class="scribble">随手记下来<svg class="scribble__line" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 7 Q 8 1 14 7 T 26 7 T 38 7 T 50 7 T 62 7 T 74 7 T 86 7 T 98 7 T 110 7 T 118 7" stroke="#4ecdc4" vector-effect="non-scaling-stroke"/></svg></span></h1>
			<p class="hero__lead">记下<strong>吃了什么</strong>、<strong>在哪儿吃的</strong>、<strong>当时怎么想</strong>。不是探店，也不是减肥计划。</p>
			<ul class="hero__facts">
				<li>已记 <?php echo esc_html( $stats['total'] ); ?> 条</li>
				<li><?php echo esc_html( $places_total ); ?> 个地方</li>
				<li><?php echo esc_html( $tags_total ); ?> 个标签</li>
			</ul>
		</div>
		<aside class="hero__note" aria-label="今日便签">
			<span class="tape tape--hero" aria-hidden="true"></span>
			<p class="hero__note-label">TODAY · <?php echo esc_html( wp_date( 'n月j日' ) ); ?></p>
			<p class="hero__note-text">今天也<br>好好吃饭了。</p>
			<p class="hero__note-sign">— 快吃</p>
		</aside>
	</section>

	<section class="container home-actions" aria-label="记一笔与筛选">
		<?php get_template_part( 'template-parts/composer' ); ?>
		<?php kuaieat_category_tabs( '' ); ?>
	</section>

	<div class="container home-layout">
		<div class="home-main">
			<?php get_template_part( 'template-parts/feed-loop', null, array( 'query' => $records ) ); ?>
			<?php kuaieat_pager( $records ); ?>
		</div>
		<?php get_template_part( 'template-parts/sidebar' ); ?>
	</div>
</main>
<?php
get_footer();
