<?php get_header(); ?>

<div class="container" style="max-width:1200px;margin:0 auto;padding:24px;">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Aucun contenu trouvé.', 'zehouani-theme' ); ?></p>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
