<?php
/**
 * @package kuaieat
 */
?>
<footer class="footer">
	<div class="container footer__inner">
		<p class="footer__brand"><span class="footer__brand-name">摸鱼小窝</span><span class="footer__domain">moyu.eat</span></p>
		<p class="footer__copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <a class="link-btn" href="https://moyu.plus/" target="_blank" rel="author noopener">摸鱼大王</a> 版权所有</p>
	</div>
</footer>
<p class="nav-status" role="status" data-kuaieat-nav-status></p>
<?php get_template_part( 'template-parts/editor-dialog' ); ?>
<?php if ( ! is_user_logged_in() ) : ?>
	<?php get_template_part( 'template-parts/login-dialog' ); ?>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
