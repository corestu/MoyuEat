<?php
/**
 * @package kuaieat
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		$post_id   = (int) get_the_ID();
		$meal      = kuaieat_primary_term( $post_id, 'kuaieat_meal' );
		$place     = kuaieat_record_place( $post_id );
		$stamp     = kuaieat_stamp( $post_id );
		$tags      = get_the_tags( $post_id );
		$can_edit  = current_user_can( 'edit_post', $post_id );
		$can_trash = current_user_can( 'delete_post', $post_id );
		?>
		<article <?php post_class( 'container single-wrap' ); ?>>
			<p class="single-back"><a class="link-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">← 回到时间线</a></p>
			<div class="note-card note-card--static single-card">
				<span class="tape tape--tr" aria-hidden="true"></span>
				<div class="card-meta">
					<?php if ( $meal ) : ?>
						<span class="meal meal--<?php echo esc_attr( $meal->slug ); ?>"><?php echo esc_html( $meal->name ); ?></span>
					<?php endif; ?>
					<time class="card-time" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y年n月j日 H:i' ) ); ?></time>
				</div>
				<h1 class="card-title single-title"><span class="card-title__text"><?php the_title(); ?></span></h1>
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
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="card-text prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php kuaieat_render_photos( $post_id, true ); ?>
				<?php if ( $stamp || $can_edit || $can_trash ) : ?>
					<footer class="card-foot">
						<?php if ( $stamp ) : ?>
							<span class="stamp stamp--<?php echo esc_attr( $stamp['class'] ); ?>"><?php echo esc_html( $stamp['label'] ); ?></span>
						<?php else : ?>
							<span></span>
						<?php endif; ?>
						<span class="card-actions">
							<?php if ( $can_edit ) : ?>
								<a class="link-btn" href="<?php echo esc_url( (string) get_edit_post_link( $post_id ) ); ?>">改一下</a>
							<?php endif; ?>
							<?php if ( $can_trash ) : ?>
								<a class="link-btn" href="<?php echo esc_url( kuaieat_trash_url( $post_id ) ); ?>" data-confirm="删掉这条记录？">删掉</a>
							<?php endif; ?>
						</span>
					</footer>
				<?php endif; ?>
			</div>
			<?php
			the_post_navigation(
				array(
					'class'     => 'single-nav',
					'prev_text' => '← %title',
					'next_text' => '%title →',
				)
			);
			?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
