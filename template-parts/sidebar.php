<?php
/**
 * @package kuaieat
 */

$places = kuaieat_recent_places();
$tags   = kuaieat_used_terms( 'post_tag', 24 );
if ( ! $places && ! $tags ) {
	return;
}
?>
<aside class="side" aria-label="翻找记录">
	<?php if ( $tags ) : ?>
		<section class="note-card widget" style="--tilt:-.6deg">
			<h2 class="card-title card-title--sub"><span class="card-title__text">标签</span></h2>
			<ul class="tags tags--cloud" aria-label="标签">
				<?php foreach ( $tags as $term ) : ?>
					<li><a class="tag" href="<?php echo esc_url( kuaieat_tag_link( $term->term_id ) ); ?>" data-kuaieat-link>#<?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $places ) : ?>
		<section class="note-card widget" style="--tilt:.9deg">
			<svg class="widget__clip" viewBox="0 0 24 42" aria-hidden="true"><use href="#i-clip"/></svg>
			<h2 class="card-title card-title--sub"><span class="card-title__text">最近记到的地方</span></h2>
			<ul class="place-list">
				<?php foreach ( $places as $place ) : ?>
					<?php $url = add_query_arg( array( 's' => rawurlencode( $place['query'] ), 'post_type' => 'kuaieat_record' ), home_url( '/' ) ); ?>
					<li><a class="place-list__name link-btn" href="<?php echo esc_url( $url ); ?>" data-kuaieat-link><svg class="icon-pin" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $place['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</aside>
