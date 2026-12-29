<?php
/**
 * Demo content: one recipe page, set as the homepage, that shows what the PDF looks like.
 *
 * Run inside the wp-env `cli` container (see `npm run demo:seed` / `npm run demo:clean`):
 *
 *     wp eval-file bin/demo-content/demo.php seed          # block theme demo (Twenty Twenty-Five)
 *     wp eval-file bin/demo-content/demo.php seed classic  # classic theme demo (Twenty Twenty-One)
 *     wp eval-file bin/demo-content/demo.php clean         # remove everything this script created
 *
 * `seed` cleans first, then activates the theme and creates the content. Both demos have the
 * same content, made of core blocks only.
 *
 * Every object it creates is tagged with the `_quireo_pdf_demo` meta, so `clean` never touches
 * other content. Options it changes are backed up and restored by `clean`.
 *
 * Block markup lives in `content/*.html` and images in `images/`. Placeholders resolved at seed
 * time: `{{img:key:id}}`, `{{img:key:url}}`, `{{img:key:alt}}`.
 *
 * @package Quireo\QuireoPdf
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * Creates and removes the demo content.
 */
final class Quireo_Pdf_Demo_Content {

	private const META       = '_quireo_pdf_demo';
	private const BACKUP     = 'quireo_pdf_demo_backup';
	private const THEMES     = [
		'block'   => 'twentytwentyfive',
		'classic' => 'twentytwentyone',
	];
	private const SITE_TITLE = 'Quireo Demo';

	/**
	 * Post types `clean` looks for. Older versions of the demo also created synced patterns,
	 * templates and a category, so `clean` still removes those.
	 */
	private const POST_TYPES = [ 'post', 'page', 'attachment', 'wp_block', 'wp_template' ];

	/**
	 * Images: key => [ file in images/, title, alt text ].
	 */
	private const IMAGES = [
		'soup' => [ 'soup.jpg', 'Roasted tomato soup', 'Bowl of tomato soup with basil and a swirl of cream, next to two tomatoes and a slice of bread' ],
		'logo' => [ 'logo.png', 'Quireo PDF logo', 'Quireo PDF' ],
	];

	/**
	 * Posts and pages: key => [ type, title, content file ].
	 */
	private const ITEMS = [
		'recipe' => [ 'page', 'Roasted tomato soup', 'page-recipe.html' ],
	];

	/**
	 * Key of the ITEMS page used as the homepage.
	 */
	private const FRONT_PAGE = 'recipe';

	/**
	 * Plugin settings of the demo (`header_logo_id` is added at seed time). All the header and
	 * footer slots are listed because Settings::sanitize() empties the missing ones.
	 */
	private const SETTINGS = [
		'post_types'          => [ 'post', 'page' ],
		'paper'               => 'a4',
		'margin_mm'           => 15,
		'show_title'          => true,
		'show_featured_image' => false,
		'font_body'           => 'noto-sans',
		'font_heading'        => '',
		'header_logo_height'  => 32,
		'header_left'         => '',
		'header_center'       => '',
		'header_right'        => '{title}',
		'footer_left'         => '{site}',
		'footer_center'       => '',
		'footer_right'        => 'Page ${currentPage} / ${totalPages}',
		'header_spacing_mm'   => 8,
		'header_font_size'    => 12,
		'footer_font_size'    => 10,
		'hf_color'            => '#666666',
		'hf_skip_first_page'  => false,
	];

	/**
	 * Created attachments, for placeholder replacement: image key => ID.
	 *
	 * @var array<string, int>
	 */
	private array $images = [];

	/**
	 * Demo flavour: `block` or `classic`.
	 *
	 * @var string
	 */
	private string $mode = 'block';

	/**
	 * Directory of this script.
	 *
	 * @var string
	 */
	private string $dir;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->dir = __DIR__;
	}

	/**
	 * Entry point.
	 *
	 * @param string $command `seed` or `clean`.
	 * @param string $mode    `block` (default) or `classic`, for `seed`.
	 */
	public function run( string $command, string $mode = 'block' ): void {
		if ( ! isset( self::THEMES[ $mode ] ) ) {
			WP_CLI::error( "Unknown demo '{$mode}'. Use 'block' or 'classic'." );
		}
		$this->mode = $mode;

		// Content is trusted (it is ours); keep iframes, inline styles, etc.
		kses_remove_filters();
		wp_set_current_user(
			(int) ( get_users(
				[
					'role'   => 'administrator',
					'number' => 1,
					'fields' => 'ID',
				]
			)[0] ?? 0 )
		);

		switch ( $command ) {
			case 'clean':
				$this->clean();
				break;
			case 'seed':
				$this->clean();
				$this->seed();
				break;
			default:
				WP_CLI::error( "Unknown command '{$command}'. Use 'seed' or 'clean'." );
		}
	}

	/**
	 * Remove every object tagged with the demo meta and restore the backed-up options.
	 */
	private function clean(): void {
		$ids = get_posts(
			[
				'post_type'        => self::POST_TYPES,
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'meta_key'         => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'suppress_filters' => false,
			]
		);
		foreach ( $ids as $id ) {
			if ( 'attachment' === get_post_type( $id ) ) {
				wp_delete_attachment( $id, true );
			} else {
				wp_delete_post( $id, true );
			}
		}

		$terms = get_terms(
			[
				'taxonomy'   => 'category',
				'hide_empty' => false,
				'meta_key'   => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'fields'     => 'ids',
			]
		);
		foreach ( is_array( $terms ) ? $terms : [] as $term_id ) {
			wp_delete_term( (int) $term_id, 'category' );
		}

		$backup = get_option( self::BACKUP );
		if ( is_array( $backup ) ) {
			foreach ( $backup as $name => $value ) {
				if ( null === $value ) {
					delete_option( $name );
				} else {
					update_option( $name, $value );
				}
			}
			delete_option( self::BACKUP );
		}

		WP_CLI::success( sprintf( 'Removed %d demo objects.', count( $ids ) + count( is_array( $terms ) ? $terms : [] ) ) );
	}

	/**
	 * Create all demo content.
	 */
	private function seed(): void {
		$theme = self::THEMES[ $this->mode ];
		if ( get_stylesheet() !== $theme ) {
			if ( ! wp_get_theme( $theme )->exists() ) {
				WP_CLI::error( "Theme '{$theme}' is not installed." );
			}
			switch_theme( $theme );
			WP_CLI::log( "Activated {$theme}." );
		}

		$this->backup_options( [ 'blogname', 'quireo_pdf_settings', 'show_on_front', 'page_on_front' ] );

		foreach ( self::IMAGES as $key => $image ) {
			$this->images[ $key ] = $this->create_image( ...$image );
		}

		$ids = [];
		foreach ( self::ITEMS as $key => [ $type, $title, $file ] ) {
			$ids[ $key ] = $this->insert(
				[
					'post_type'    => $type,
					'post_title'   => $title,
					'post_content' => $this->content( $file ),
				]
			);
		}

		$settings = get_option( 'quireo_pdf_settings', [] );
		$settings = array_merge( is_array( $settings ) ? $settings : [], self::SETTINGS );

		$settings['header_logo_id'] = $this->images['logo'];
		update_option( 'quireo_pdf_settings', $settings );
		update_option( 'blogname', self::SITE_TITLE );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids[ self::FRONT_PAGE ] );

		WP_CLI::success( sprintf( 'Demo content (%s theme) ready: %s', $this->mode, home_url( '/' ) ) );
	}

	/**
	 * Save the current values of options this script changes (only once, so re-seeding keeps the originals).
	 *
	 * @param string[] $names Option names.
	 */
	private function backup_options( array $names ): void {
		if ( false !== get_option( self::BACKUP ) ) {
			return;
		}
		$backup = [];
		foreach ( $names as $name ) {
			$value           = get_option( $name, null );
			$backup[ $name ] = false === $value ? null : $value;
		}
		update_option( self::BACKUP, $backup, false );
	}

	/**
	 * Insert a published post and tag it.
	 *
	 * @param array<string, mixed> $args wp_insert_post() arguments.
	 * @return int Post ID.
	 */
	private function insert( array $args ): int {
		$id = wp_insert_post( wp_slash( $args + [ 'post_status' => 'publish' ] ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id );
		}
		update_post_meta( $id, self::META, 1 );
		return $id;
	}

	/**
	 * Read a content file and resolve its placeholders.
	 *
	 * @param string $file File name in content/.
	 * @return string Block markup.
	 */
	private function content( string $file ): string {
		return (string) preg_replace_callback(
			'/\{\{img:([a-z0-9_-]+):(id|url|alt)\}\}/',
			function ( array $m ): string {
				[ $placeholder, $key, $field ] = $m;
				if ( ! isset( $this->images[ $key ] ) ) {
					WP_CLI::error( "Unresolved placeholder {$placeholder}." );
				}
				return match ( $field ) {
					'id'  => (string) $this->images[ $key ],
					'url' => (string) wp_get_attachment_url( $this->images[ $key ] ),
					'alt' => esc_attr( self::IMAGES[ $key ][2] ),
				};
			},
			$this->read( 'content/' . $file )
		);
	}

	/**
	 * Read a file that ships with the demo.
	 *
	 * @param string $file Path relative to this script.
	 * @return string File contents.
	 */
	private function read( string $file ): string {
		$path = $this->dir . '/' . $file;
		if ( ! is_readable( $path ) ) {
			WP_CLI::error( "Missing demo file {$path}." );
		}
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		return (string) file_get_contents( $path );
	}

	/**
	 * Add an image from images/ to the media library.
	 *
	 * @param string $file  File name in images/.
	 * @param string $title Attachment title.
	 * @param string $alt   Alt text.
	 * @return int Attachment ID.
	 */
	private function create_image( string $file, string $title, string $alt ): int {
		$mime = (string) wp_check_filetype( $file )['type'];
		$id   = $this->attach( "quireo-pdf-demo-{$file}", $this->read( 'images/' . $file ), $title, $mime );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );

		return $id;
	}

	/**
	 * Upload a file and add it to the media library, tagged as demo content.
	 *
	 * @param string $name  File name.
	 * @param string $data  File contents.
	 * @param string $title Attachment title.
	 * @param string $mime  MIME type.
	 * @return int Attachment ID.
	 */
	private function attach( string $name, string $data, string $title, string $mime ): int {
		$upload = wp_upload_bits( $name, null, $data );
		if ( ! empty( $upload['error'] ) ) {
			WP_CLI::error( $upload['error'] );
		}

		$id = wp_insert_attachment(
			[
				'post_title'     => $title,
				'post_mime_type' => $mime,
				'post_status'    => 'inherit',
			],
			$upload['file'],
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id );
		}
		update_post_meta( $id, self::META, 1 );

		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );

		return $id;
	}
}

( new Quireo_Pdf_Demo_Content() )->run( (string) ( $args[0] ?? 'seed' ), (string) ( $args[1] ?? 'block' ) );
