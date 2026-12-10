		<?php // #content wrapper removed — its role moved onto each template's outermost content element (.site-content). ?>
		<?php if ( ! ( function_exists( 'unysonplus_should_hide_site_footer' ) && unysonplus_should_hide_site_footer() ) ) : ?>
			<?php do_action( 'unysonplus_before_footer' ); ?>
				<?php unysonplus_render_site_footer(); ?>
			<?php do_action( 'unysonplus_after_footer' ); ?>
		<?php endif; ?>
	</div> <!-- #page -->
	<?php do_action( 'unysonplus_after' ); ?>
	<?php wp_footer(); ?>
	</body>
</html>
