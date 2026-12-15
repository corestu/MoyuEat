<?php
/**
 * @package kuaieat
 */

$stats  = kuaieat_month_stats();
$places = kuaieat_recent_places( 4 );
$tags   = kuaieat_used_tags( 24 );
?>
<aside class="side" aria-label="小结">
	<article class="note-card widget" style="--tilt:-.8deg">
		<h2 class="card-title card-title--sub"><span class="card-title__text">这个月</span></h2>
		<?php if ( $stats['count'] > 0 ) : ?>
			<p class="stat-big"><span class="stat-big__pre">记了</span><span class="circled"><?php echo esc_html( $stats['count'] ); ?> 笔<svg class="circled__ring" viewBox="0 0 120 56" preserveAspectRatio="none" aria-hidden="true"><path d="M92 5 C 60 2 20 5 6 20 C -6 36 26 50 60 51 C 90 52 114 42 115 28 C 115 20 110 14 104 10" vector-effect="non-scaling-stroke"/></svg></span></p>
			<ul class="stat-list">
				<li><span>全部记录</span><span class="stat-list__val">共 <?php echo esc_html( $stats['total'] ); ?> 笔</span></li>
			</ul>
			<p class="stat-foot"><?php echo esc_html( $stats['range'] ); ?></p>
		<?php else : ?>
			<p class="stat-empty">这个月还没记，想到什么就写一笔。</p>
		<?php endif; ?>
	</article>

	<?php if ( $places ) : ?>
		<article class="note-card widget" style="--tilt:.9deg">
			<svg class="widget__clip" viewBox="0 0 24 42" aria-hidden="true"><use href="#i-clip"/></svg>
			<h2 class="card-title card-title--sub"><span class="card-title__text">最近去的</span></h2>
			<ul class="place-list">
				<?php foreach ( $places as $place ) : ?>
					<li><span class="place-list__name"><svg class="icon-pin" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $place ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</article>
	<?php endif; ?>

	<?php if ( $tags ) : ?>
		<article class="note-card widget" style="--tilt:-.6deg">
			<h2 class="card-title card-title--sub"><span class="card-title__text">标签</span></h2>
			<ul class="tags tags--cloud" aria-label="标签">
				<?php
				foreach ( $tags as $term ) :
					$link = kuaieat_tag_link( $term->term_id );
					if ( ! $link ) {
						continue;
					}
					?>
					<li><a class="tag" href="<?php echo esc_url( $link ); ?>">#<?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<p class="stat-foot">点标签看同类的记录。</p>
		</article>
	<?php endif; ?>
</aside>
