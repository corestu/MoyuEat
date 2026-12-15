<?php
/**
 * @package kuaieat
 */

$post_id   = (int) get_the_ID();
$index     = $args['index'] ?? 0;
$tilts     = array( '-.8deg', '.7deg', '.5deg' );
$tilt      = $tilts[ $index ] ?? '0deg';
$is_record = 'kuaieat_record' === get_post_type( $post_id );
$protected = post_password_required( $post_id );
$kind      = $protected ? null : kuaieat_primary_term( $post_id, 'category' );
$place     = $is_record && ! $protected ? kuaieat_record_place( $post_id ) : '';
$stamp     = $is_record && ! $protected ? kuaieat_stamp( $post_id ) : null;
$tags      = $protected ? array() : get_the_tags( $post_id );
$excerpt   = $protected ? '这条记录需要密码。' : kuaieat_excerpt( $post_id );
$photos    = $is_record && ! $protected ? kuaieat_photos( $post_id ) : array();
$can_edit  = $is_record && (bool) get_edit_post_link( $post_id );
?>
<article <?php post_class( 'note-card feed-card' . ( $photos ? ' feed-card--wide' : '' ) ); ?> style="--tilt: <?php echo esc_attr( $tilt ); ?>">
	<span class="tape tape--tr" aria-hidden="true"></span>
	<div class="card-main">
		<div class="card-meta">
			<?php if ( $kind ) : ?>
				<?php if ( $is_record ) : ?>
					<a class="kind kind--<?php echo esc_attr( kuaieat_term_tone( $kind->term_id ) ); ?>" href="<?php echo esc_url( kuaieat_category_url( $kind->term_id ) ); ?>" data-kuaieat-link><?php echo esc_html( $kind->name ); ?></a>
				<?php else : ?>
					<span class="kind kind--<?php echo esc_attr( kuaieat_term_tone( $kind->term_id ) ); ?>"><?php echo esc_html( $kind->name ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
			<time class="card-time" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( kuaieat_time_label( $post_id ) ); ?></time>
		</div>
		<h2 class="card-title">
			<a class="card-title__text" href="<?php the_permalink(); ?>"<?php echo $is_record ? ' data-kuaieat-link' : ''; ?>><?php the_title(); ?></a>
		</h2>
		<?php if ( $place ) : ?>
			<p class="card-place"><svg class="icon-pin" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $place ); ?></p>
		<?php endif; ?>
		<?php if ( $tags ) : ?>
			<ul class="tags card-tags" aria-label="标签">
				<?php foreach ( $tags as $tag ) : ?>
					<?php $tag_link = kuaieat_tag_link( $tag->term_id, $is_record ); ?>
					<?php if ( $tag_link ) : ?>
						<li><a class="tag" href="<?php echo esc_url( $tag_link ); ?>" data-kuaieat-link>#<?php echo esc_html( $tag->name ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $excerpt ) : ?>
			<p class="card-text"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
		<?php if ( $stamp || $can_edit ) : ?>
			<footer class="card-foot">
				<?php if ( $stamp ) : ?>
					<span class="stamp stamp--<?php echo esc_attr( $stamp['class'] ); ?>"><?php echo esc_html( $stamp['label'] ); ?></span>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<?php if ( $can_edit ) : ?>
					<span class="card-actions">
						<a class="link-btn" href="<?php echo esc_url( (string) get_edit_post_link( $post_id ) ); ?>" data-edit-record="<?php echo esc_attr( $post_id ); ?>">改一下</a>
					</span>
				<?php endif; ?>
			</footer>
		<?php endif; ?>
	</div>
	<?php if ( $photos ) : ?>
		<div class="card-media">
			<?php kuaieat_render_photos( $post_id, $photos, true, 0 === $index ); ?>
		</div>
	<?php endif; ?>
</article>
