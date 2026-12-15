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

?>
<main id="main" class="site-main" data-kuaieat-view>
	<section class="hero container">
		<h1 class="hero__title"><span class="hl">摸鱼大王的饮食图鉴</span></h1>
		<p class="hero__lead">摸鱼之余，吃顿好的。</p>
		<?php get_search_form(); ?>
	</section>

	<div class="container home-layout">
		<div class="home-main">
			<?php kuaieat_category_tabs( 0 ); ?>
			<?php get_template_part( 'template-parts/feed-loop', null, array( 'query' => $records ) ); ?>
			<?php
			// WordPress owns pagination for the latest-posts homepage and the archive.
			if ( $records === $GLOBALS['wp_query'] ) {
				kuaieat_pager();
			} elseif ( $records->max_num_pages > 1 ) {
				?>
				<p class="pager"><a class="page-numbers" href="<?php echo esc_url( get_post_type_archive_link( 'kuaieat_record' ) ); ?>">浏览全部记录 →</a></p>
				<?php
			}
			?>
		</div>
		<?php get_template_part( 'template-parts/sidebar' ); ?>
	</div>
</main>
<?php
get_footer();
