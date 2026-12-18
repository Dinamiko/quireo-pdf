<?php
/**
 * PDF page footer.
 *
 * The dompdf.js engine cannot repeat HTML on every page, so this markup is never displayed. The exporter
 * reads it and draws it on each PDF page: every non-empty `[data-quireo-pdf-slot]` becomes one line of
 * text (left, center or right), styled with the element's computed color, font-size, font-weight
 * and font-style. Text is plain: inline markup inside a slot is flattened.
 *
 * Themes can override this file. The first match wins (child theme, then parent theme):
 *
 *   quireo-pdf/footer-{post_type}-{slug}.php
 *   quireo-pdf/footer-{post_type}-{id}.php
 *   quireo-pdf/footer-{post_type}.php
 *   quireo-pdf/footer.php
 *
 * Keep the `data-quireo-pdf-region="footer"` wrapper. `${currentPage}` and `${totalPages}` are
 * replaced on every page.
 *
 * Variables from PrintEndpoint::render_regions():
 *
 * @var \WP_Post              $post     Post being exported.
 * @var array                 $settings Plugin settings.
 * @var string                $region   `footer`.
 * @var array<string, string> $slots    Slot texts (left, center, right), {placeholders} resolved.
 *
 * @package Quireo\QuireoPdf
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="quireo-pdf-region" data-quireo-pdf-region="footer">
	<?php foreach ( $slots as $quireo_pdf_position => $quireo_pdf_text ) : ?>
		<span data-quireo-pdf-slot="<?php echo esc_attr( $quireo_pdf_position ); ?>"><?php echo esc_html( $quireo_pdf_text ); ?></span>
	<?php endforeach; ?>
</div>
