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

		$tags = get_the_tags();
		?>
		<article <?php post_class( 'container single-wrap' ); ?>>
			<p class="single-back"><a class="link-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">← 回到图鉴</a></p>
			<div class="note-card note-card--static single-card">
				<span class="tape tape--tr" aria-hidden="true"></span>
				<div class="card-meta">
					<time class="card-time" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?></time>
				</div>
				<h1 class="card-title single-title"><span class="card-title__text"><?php the_title(); ?></span></h1>
				<?php if ( $tags ) : ?>
					<ul class="tags card-tags" aria-label="标签">
						<?php foreach ( $tags as $tag ) : ?>
							<?php $tag_link = kuaieat_tag_link( $tag->term_id, false ); ?>
							<?php if ( $tag_link ) : ?>
								<li><a class="tag" href="<?php echo esc_url( $tag_link ); ?>">#<?php echo esc_html( $tag->name ); ?></a></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="card-text prose"><?php the_content(); ?></div>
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
