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
		?>
		<article <?php post_class( 'container single-wrap' ); ?>>
			<div class="note-card note-card--static single-card">
				<h1 class="card-title single-title"><span class="card-title__text"><?php the_title(); ?></span></h1>
				<div class="card-text prose"><?php the_content(); ?></div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
