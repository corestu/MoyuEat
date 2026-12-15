<?php
/**
 * @package kuaieat
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow'     => '',
		'title'       => '',
		'description' => '',
		'show_tabs'   => false,
		'active_cat'  => 0,
		'show_search' => false,
	)
);

$total_found = (int) $GLOBALS['wp_query']->found_posts;
?>
<main id="main" class="site-main" data-kuaieat-view>
<div class="archive-head container">
	<?php if ( $args['eyebrow'] ) : ?>
		<p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
	<?php endif; ?>
	<h1 class="archive-title"><?php echo esc_html( $args['title'] ); ?></h1>
	<p class="archive-meta">共 <?php echo esc_html( $total_found ); ?> 条</p>
	<?php if ( $args['description'] ) : ?>
		<div class="archive-desc"><?php echo wp_kses_post( $args['description'] ); ?></div>
	<?php endif; ?>
	<?php
	if ( $args['show_search'] ) {
		get_search_form();
	}
	if ( $args['show_tabs'] ) {
		kuaieat_category_tabs( $args['active_cat'] );
	}
	?>
</div>
<div class="container home-layout">
	<div class="home-main">
		<?php get_template_part( 'template-parts/feed-loop' ); ?>
		<?php kuaieat_pager(); ?>
	</div>
	<?php get_template_part( 'template-parts/sidebar' ); ?>
</div>
</main>
