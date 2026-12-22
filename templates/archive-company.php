<?php
/**
 * The template for displaying company archives.
 *
 * @package MAS Companies For WP Job Manager
 */

$mas_wpjmc_archive_content = function () {
	do_action( 'company_before_loop_content' );

	if ( have_posts() ) {

		do_action( 'company_before_loop' );

		echo '<ul class="wpjmc-companies">';

		do_action( 'company_loop_start' );

		while ( have_posts() ) :
			the_post();

			do_action( 'company_loop' );

			get_job_manager_template_part( 'content', 'company' );

		endwhile; // End of the loop.

		do_action( 'company_loop_end' );

		echo '</ul>';

		do_action( 'company_after_loop' );

	} else {
		do_action( 'company_output_no_results' );
	}

	do_action( 'company_after_loop_content' );
};

if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) {
	$header_html = function_exists( 'do_blocks' )
		? do_blocks( '<!-- wp:template-part {"slug":"header"} /-->' )
		: '';

	$footer_html = function_exists( 'do_blocks' )
		? do_blocks( '<!-- wp:template-part {"slug":"footer"} /-->' )
		: '';
	?><!doctype html>
	<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php wp_head(); ?>
	</head>

	<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<div class="wp-site-blocks">
		<?php echo $header_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<main>
			<?php $mas_wpjmc_archive_content(); ?>
		</main>

		<?php echo $footer_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<?php wp_footer(); ?>
	</body>
	</html>
	<?php
	return;
}

get_header();

$mas_wpjmc_archive_content();

get_footer();
