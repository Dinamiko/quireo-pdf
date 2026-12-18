<?php

declare( strict_types=1 );

namespace Quireo\QuireoPdf\Tests\Unit;

use Quireo\QuireoPdf\Export\TemplateHierarchy;
use PHPUnit\Framework\TestCase;

class TemplateHierarchyTest extends TestCase {

	public function test_most_specific_first(): void {
		$this->assertSame(
			[
				'quireo-pdf/print-post-hello-world.php',
				'quireo-pdf/print-post-42.php',
				'quireo-pdf/print-post.php',
				'quireo-pdf/print.php',
			],
			TemplateHierarchy::candidates( 'post', 'hello-world', 42 )
		);
	}

	public function test_empty_slug_is_skipped(): void {
		$this->assertSame(
			[
				'quireo-pdf/print-page-7.php',
				'quireo-pdf/print-page.php',
				'quireo-pdf/print.php',
			],
			TemplateHierarchy::candidates( 'page', '', 7 )
		);
	}

	public function test_encoded_slug_tries_decoded_then_encoded(): void {
		$this->assertSame(
			[
				'quireo-pdf/print-post-café.php',
				'quireo-pdf/print-post-caf%c3%a9.php',
				'quireo-pdf/print-post-3.php',
				'quireo-pdf/print-post.php',
				'quireo-pdf/print.php',
			],
			TemplateHierarchy::candidates( 'post', 'caf%c3%a9', 3 )
		);
	}

	public function test_without_post_type_only_generic(): void {
		$this->assertSame(
			[ 'quireo-pdf/print.php' ],
			TemplateHierarchy::candidates( '', 'slug', 1 )
		);
	}

	public function test_header_and_footer_names(): void {
		$this->assertSame(
			[
				'quireo-pdf/header-post-hello-world.php',
				'quireo-pdf/header-post-42.php',
				'quireo-pdf/header-post.php',
				'quireo-pdf/header.php',
			],
			TemplateHierarchy::candidates( 'post', 'hello-world', 42, 'header' )
		);
		$this->assertSame(
			[ 'quireo-pdf/footer-page.php', 'quireo-pdf/footer.php' ],
			TemplateHierarchy::candidates( 'page', '', 0, 'footer' )
		);
	}

	public function test_unknown_name_falls_back_to_print(): void {
		$this->assertSame(
			[ 'quireo-pdf/print.php' ],
			TemplateHierarchy::candidates( '', '', 0, '../evil' )
		);
	}
}
