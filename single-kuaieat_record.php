<?php
/**
 * @package kuaieat
 */

get_header();
?>
<main id="main" class="site-main" data-kuaieat-view>
	<?php
	while ( have_posts() ) :
		the_post();

		$post_id   = (int) get_the_ID();
		$protected = post_password_required( $post_id );
		$kind      = $protected ? null : kuaieat_primary_term( $post_id, 'category' );
		$place     = $protected ? '' : kuaieat_record_place( $post_id );
		$stamp     = $protected ? null : kuaieat_stamp( $post_id );
		$tags      = $protected ? array() : get_the_tags( $post_id );
		$can_edit  = (bool) get_edit_post_link( $post_id );
		?>
		<article <?php post_class( 'container single-wrap' ); ?>>
			<p class="single-back"><a class="link-btn" href="<?php echo esc_url( kuaieat_category_url() ); ?>" data-kuaieat-link>← 全部记录</a></p>
			<div class="note-card note-card--static single-card">
				<span class="tape tape--tr" aria-hidden="true"></span>
				<div class="card-meta">
					<?php if ( $kind ) : ?>
						<a class="kind kind--<?php echo esc_attr( kuaieat_term_tone( $kind->term_id ) ); ?>" href="<?php echo esc_url( kuaieat_category_url( $kind->term_id ) ); ?>" data-kuaieat-link><?php echo esc_html( $kind->name ); ?></a>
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
								<li><a class="tag" href="<?php echo esc_url( $tag_link ); ?>" data-kuaieat-link>#<?php echo esc_html( $tag->name ); ?></a></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $protected || '' !== trim( get_post_field( 'post_content', $post_id ) ) ) : ?>
					<div class="card-text prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php if ( ! $protected ) : ?>
					<?php kuaieat_render_photos( $post_id, kuaieat_photos( $post_id ), false, true ); ?>
				<?php endif; ?>
				<?php if ( $stamp || $can_edit ) : ?>
					<footer class="card-foot">
						<?php if ( $stamp ) : ?>
							<span class="stamp stamp--<?php echo esc_attr( $stamp['class'] ); ?>"><?php echo esc_html( $stamp['label'] ); ?></span>
						<?php else : ?>
							<span></span>
						<?php endif; ?>
						<span class="card-actions">
							<?php if ( $can_edit ) : ?>
								<a class="link-btn" href="<?php echo esc_url( (string) get_edit_post_link( $post_id ) ); ?>" data-edit-record="<?php echo esc_attr( $post_id ); ?>">改一下</a>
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
