</main>
<footer class="site-footer" style="background:#222;color:#fff;padding:24px;text-align:center;">
	<?php
	wp_nav_menu( array(
		'theme_location' => 'footer',
		'container'      => false,
		'fallback_cb'    => false,
	) );
	?>
	<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> - Thème Zehouani</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
