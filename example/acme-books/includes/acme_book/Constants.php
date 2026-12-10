<?php
/**
 * Identifiers and projections for the acme_book post type.
 *
 * @author Vlado Bosnjak
 * @package AcmeBooks\AcmeBook
 */

declare( strict_types=1 );

namespace AcmeBooks\AcmeBook;

use CodeSoup\Artifact\Contracts\Entity_Constants_Interface;

defined( 'ABSPATH' ) || exit;

final class Constants implements Entity_Constants_Interface {

	public const POST_TYPE      = 'acme_book';
	public const SCHEMA_VERSION = 1;

	public static function searchable_meta_map(): array {
		return array(
			'_acme_book_isbn' => 'isbn',
		);
	}

	public static function list_snapshot_keys(): array {
		return array( 'title', 'status' );
	}

	public static function get_labels(): array {
		return array(
			'post_type_singular' => __( 'Book', 'acme-books' ),
			'post_type_plural'   => __( 'Books', 'acme-books' ),
		);
	}
}