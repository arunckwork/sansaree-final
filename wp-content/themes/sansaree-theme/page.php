<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sansaree-theme
 */

get_header();

$sansaree_is_cart     = function_exists( 'is_cart' ) && is_cart();
$sansaree_is_checkout = function_exists( 'is_checkout' ) && is_checkout();

if ( $sansaree_is_cart || $sansaree_is_checkout ) :
	$sansaree_section_class = $sansaree_is_checkout ? 'sansaree-checkout-section' : 'sansaree-cart-section';
	?>
	<!-- page-title -->
	<div class="tf-page-title sansaree-shop-page-title">
		<div class="container-full">
			<div class="heading text-center"><?php the_title(); ?></div>
			<?php
			if ( function_exists( 'woocommerce_breadcrumb' ) ) {
				woocommerce_breadcrumb(
					array(
						'delimiter'   => '<li aria-hidden="true"><i class="icon-arrow-right"></i></li>',
						'wrap_before' => '<ul class="breadcrumbs d-flex align-items-center justify-content-center">',
						'wrap_after'  => '</ul>',
						'before'      => '<li>',
						'after'       => '</li>',
					)
				);
			}
			?>
		</div>
	</div>
	<!-- /page-title -->

	<main id="primary" class="site-main">
		<section class="flat-spacing-11 <?php echo esc_attr( $sansaree_section_class ); ?>">
			<div class="container">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</section>
	</main><!-- #main -->
	<?php
	get_footer();
	return;
endif;
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
