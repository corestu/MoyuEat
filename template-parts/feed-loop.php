<?php
/**
 * @package kuaieat
 */

$query = isset( $args['query'] ) && $args['query'] instanceof WP_Query ? $args['query'] : $GLOBALS['wp_query'];
?>
<div class="feed">
	<?php if ( $query->have_posts() ) : ?>
		<?php
		$index = 0;
		while ( $query->have_posts() ) :
			$query->the_post();
			get_template_part(
				'template-parts/record-card',
				null,
				array(
					'tilt'      => kuaieat_tilt( $index ),
					'underline' => 0 === $index,
					'actions'   => true,
				)
			);
			$index++;
		endwhile;
		wp_reset_postdata();
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty-feed' ); ?>
	<?php endif; ?>
</div>
