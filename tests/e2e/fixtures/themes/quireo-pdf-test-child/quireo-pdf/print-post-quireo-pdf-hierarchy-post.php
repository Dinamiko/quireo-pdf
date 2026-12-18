<?php
/**
 * E2E fixture: print template for the post with the slug quireo-pdf-hierarchy-post.
 *
 * @package Quireo\QuireoPdf
 */

defined( 'ABSPATH' ) || exit;

$quireo_pdf_width = sprintf( '--quireo-pdf-content-width: %dpx; --quireo-pdf-gutter: %dpx', (int) $geometry['content_px'], (int) $geometry['gutter_px'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<title><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class( $body_classes ); ?>>
	<p class="quireo-pdf-status" role="status" aria-live="polite"></p>
	<article class="entry-content quireo-pdf-article" style="<?php echo esc_attr( $quireo_pdf_width ); ?>">
		<p class="quireo-pdf-test-template">print-post-quireo-pdf-hierarchy-post.php</p>
		<h1><?php echo wp_kses_post( $title ); ?></h1>
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</article>
	<?php wp_footer(); ?>
</body>
</html>
