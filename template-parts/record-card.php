<?php
/**
 * @package kuaieat
 */

$tilt      = isset( $args['tilt'] ) ? $args['tilt'] : '0deg';
$underline = ! empty( $args['underline'] );
$actions   = ! isset( $args['actions'] ) || $args['actions'];
$heading   = isset( $args['heading'] ) && in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h2';
$post_id   = (int) get_the_ID();
$kind      = kuaieat_primary_term( $post_id, 'category' );
$place     = kuaieat_record_place( $post_id );
$stamp     = kuaieat_stamp( $post_id );
$tags      = get_the_tags( $post_id );
$excerpt   = kuaieat_excerpt( $post_id );
$has_photos = ! empty( kuaieat_photos( $post_id ) );
$can_edit   = current_user_can( 'edit_post', $post_id );
$show_foot  = $stamp || ( $actions && $can_edit );
?>
<article <?php post_class( 'note-card feed-card' . ( $has_photos ? ' feed-card--wide' : '' ) ); ?> style="--tilt: <?php echo esc_attr( $tilt ); ?>">
	<span class="tape tape--tr" aria-hidden="true"></span>
	<div class="card-main">
		<div class="card-meta">
			<?php if ( $kind ) : ?>
				<span class="kind kind--<?php echo esc_attr( kuaieat_term_tone( $kind->term_id ) ); ?>"><?php echo esc_html( $kind->name ); ?></span>
			<?php endif; ?>
			<time class="card-time" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( kuaieat_time_label( $post_id ) ); ?></time>
		</div>
		<<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput -- 白名单标签 ?> class="card-title">
			<a class="card-title__text<?php echo $underline ? ' scribble' : ''; ?>" href="<?php the_permalink(); ?>"><?php the_title(); ?><?php if ( $underline ) : ?><svg class="scribble__line" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 7 Q 8 1 14 7 T 26 7 T 38 7 T 50 7 T 62 7 T 74 7 T 86 7 T 98 7 T 110 7 T 118 7" stroke="#4ecdc4" vector-effect="non-scaling-stroke"/></svg><?php endif; ?></a>
		</<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput -- 白名单标签 ?>>
		<?php if ( $place ) : ?>
			<p class="card-place"><svg class="icon-pin" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $place ); ?></p>
		<?php endif; ?>
		<?php if ( $tags ) : ?>
			<ul class="tags card-tags" aria-label="标签">
				<?php foreach ( $tags as $tag ) : ?>
					<?php $tag_link = kuaieat_tag_link( $tag->term_id ); ?>
					<?php if ( $tag_link ) : ?>
						<li><a class="tag" href="<?php echo esc_url( $tag_link ); ?>">#<?php echo esc_html( $tag->name ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $excerpt ) : ?>
			<p class="card-text"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
		<?php if ( $show_foot ) : ?>
			<footer class="card-foot">
				<?php if ( $stamp ) : ?>
					<span class="stamp stamp--<?php echo esc_attr( $stamp['class'] ); ?>"><?php echo esc_html( $stamp['label'] ); ?></span>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<?php if ( $actions && $can_edit ) : ?>
					<span class="card-actions">
						<a class="link-btn" href="<?php echo esc_url( (string) get_edit_post_link( $post_id ) ); ?>" data-edit-record="<?php echo esc_attr( $post_id ); ?>">改一下</a>
					</span>
				<?php endif; ?>
			</footer>
		<?php endif; ?>
	</div>
	<?php if ( $has_photos ) : ?>
		<div class="card-media">
			<?php kuaieat_render_photos( $post_id ); ?>
		</div>
	<?php endif; ?>
</article>
