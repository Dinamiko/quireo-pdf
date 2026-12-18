<?php
/**
 * PDF page header.
 *
 * The dompdf.js engine cannot repeat HTML on every page, so this markup is never displayed. The exporter
 * reads it and draws it on each PDF page: every non-empty `[data-quireo-pdf-slot]` becomes one line of
 * text (left, center or right), styled with the element's computed color, font-size, font-weight
 * and font-style. `img.quireo-pdf-region-logo` becomes the logo at the left of the header, at its
 * `height` attribute (px). Text is plain: inline markup inside a slot is flattened.
 *
 * Themes can override this file. The first match wins (child theme, then parent theme):
 *
 *   quireo-pdf/header-{post_type}-{slug}.php
 *   quireo-pdf/header-{post_type}-{id}.php
 *   quireo-pdf/header-{post_type}.php
 *   quireo-pdf/header.php
 *
 * Keep the `data-quireo-pdf-region="header"` wrapper. `${currentPage}` and `${totalPages}` are
 * replaced on every page.
 *
 * Variables from PrintEndpoint::render_regions():
 *
 * @var \WP_Post                  $post     Post being exported.
 * @var array                     $settings Plugin settings.
 * @var string                    $region   `header`.
 * @var array<string, string>     $slots    Slot texts (left, center, right), {placeholders} resolved.
 * @var array<string, mixed>|null $logo     Logo (url, width, height, alt) or null.
 *
 * @package Quireo\QuireoPdf
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="quireo-pdf-region" data-quireo-pdf-region="header">
	<?php if ( $logo ) : ?>
		<img class="quireo-pdf-region-logo" src="<?php echo esc_url( $logo['url'] ); ?>" width="<?php echo (int) $logo['width']; ?>" height="<?php echo (int) $logo['height']; ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>">
	<?php endif; ?>
	<?php foreach ( $slots as $quireo_pdf_position => $quireo_pdf_text ) : ?>
		<span data-quireo-pdf-slot="<?php echo esc_attr( $quireo_pdf_position ); ?>"><?php echo esc_html( $quireo_pdf_text ); ?></span>
	<?php endforeach; ?>
</div>
