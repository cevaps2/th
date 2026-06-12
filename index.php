<?php
/**
 * Default template.
 *
 * @package TanHukuk
 */

get_header();
?>
<main id="primary" class="site-main default-content">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<article class="page-content">
				<h1><?php esc_html_e( 'İçerik Bulunamadı', 'tan-hukuk' ); ?></h1>
				<p><?php esc_html_e( 'Aradığınız sayfa henüz oluşturulmamış olabilir.', 'tan-hukuk' ); ?></p>
			</article>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
