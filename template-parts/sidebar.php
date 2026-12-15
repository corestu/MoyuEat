<?php
/**
 * @package kuaieat
 */

$stats  = kuaieat_month_stats();
$places = kuaieat_top_places( 4 );
$tags   = kuaieat_top_tags( 11 );

$max_t = 0;
$min_t = PHP_INT_MAX;
foreach ( $tags as $term ) {
	$max_t = max( $max_t, (int) $term->count );
	$min_t = min( $min_t, (int) $term->count );
}
if ( empty( $tags ) ) {
	$min_t = 0;
}
?>
<aside class="side" aria-label="小结">
	<article class="note-card widget" style="--tilt:-.8deg">
		<h2 class="card-title card-title--sub"><span class="card-title__text">这个月</span></h2>
		<?php if ( $stats['count'] > 0 ) : ?>
			<p class="stat-big"><span class="stat-big__pre">记了</span><span class="circled"><?php echo esc_html( $stats['count'] ); ?> 顿<svg class="circled__ring" viewBox="0 0 120 56" preserveAspectRatio="none" aria-hidden="true"><path d="M92 5 C 60 2 20 5 6 20 C -6 36 26 50 60 51 C 90 52 114 42 115 28 C 115 20 110 14 104 10" vector-effect="non-scaling-stroke"/></svg></span></p>
			<ul class="stat-list">
				<?php if ( $stats['tag'] ) : ?>
					<li><span><?php echo esc_html( $stats['tag']['term']->name ); ?></span><span class="stat-list__val"><?php echo esc_html( $stats['tag']['count'] ); ?> 次 · 吃得最多</span></li>
				<?php endif; ?>
				<?php if ( $stats['place'] ) : ?>
					<li><span><?php echo esc_html( kuaieat_place_label( $stats['place']['term'] ) ); ?></span><span class="stat-list__val"><?php echo esc_html( $stats['place']['count'] ); ?> 次 · 去得最勤</span></li>
				<?php endif; ?>
				<li><span>全部记录</span><span class="stat-list__val">共 <?php echo esc_html( $stats['total'] ); ?> 顿</span></li>
			</ul>
			<p class="stat-foot"><?php echo esc_html( $stats['range'] ); ?></p>
		<?php else : ?>
			<p class="stat-empty">这个月还没开张，记下第一顿就会出现在这里。</p>
		<?php endif; ?>
	</article>

	<?php if ( $places ) : ?>
		<article class="note-card widget" style="--tilt:.9deg">
			<svg class="widget__clip" viewBox="0 0 24 42" aria-hidden="true"><use href="#i-clip"/></svg>
			<h2 class="card-title card-title--sub"><span class="card-title__text">常去的地方</span></h2>
			<ul class="place-list">
				<?php
				foreach ( $places as $term ) :
					$link = get_term_link( $term );
					if ( is_wp_error( $link ) ) {
						continue;
					}
					?>
					<li>
						<a class="place-list__name" href="<?php echo esc_url( $link ); ?>"><svg class="icon-pin" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( kuaieat_place_label( $term ) ); ?></a>
						<span class="place-list__count"><?php echo esc_html( (int) $term->count ); ?> 次</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</article>
	<?php endif; ?>

	<?php if ( $tags ) : ?>
		<article class="note-card widget" style="--tilt:-.6deg">
			<h2 class="card-title card-title--sub"><span class="card-title__text">常吃的标签</span></h2>
			<ul class="tags tags--cloud" aria-label="标签云">
				<?php
				foreach ( $tags as $term ) :
					$link = kuaieat_tag_link( $term->term_id );
					if ( ! $link ) {
						continue;
					}
					$size = kuaieat_tag_size( (int) $term->count, $max_t, $min_t );
					?>
					<li><a class="tag tag--<?php echo esc_attr( $size ); ?>" href="<?php echo esc_url( $link ); ?>">#<?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<p class="stat-foot">字号越大，这阵子出现得越多；颜色轮流取黄与青。</p>
		</article>
	<?php endif; ?>
</aside>
