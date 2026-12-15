<?php
/**
 * @package kuaieat
 */
$can_publish = current_user_can( 'publish_posts' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/sprite' ); ?>
<a class="screen-reader-text" href="#main">跳到内容</a>
<header class="topbar">
	<div class="container topbar__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" data-kuaieat-link>
			<span class="brand__tape" aria-hidden="true"></span>
			<span class="brand__cn">摸鱼小窝</span>
			<span class="brand__en">moyu.eat</span>
		</a>
		<nav class="topnav" aria-label="主导航">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'topnav__list',
					'depth'          => 1,
					'fallback_cb'    => 'kuaieat_nav_fallback',
				)
			);
			?>
		</nav>
		<?php if ( $can_publish || ! is_user_logged_in() ) : ?>
			<a class="btn-doodle btn-doodle--sm" href="<?php echo esc_url( kuaieat_add_url() ); ?>"<?php if ( $can_publish ) : ?> data-publish-open<?php else : ?> target="_blank" rel="noopener"<?php endif; ?>>
				<svg class="btn-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3 v14 M3.5 10 h13" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
				记一笔
			</a>
		<?php endif; ?>
	</div>
</header>
