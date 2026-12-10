<?php
/**
 * Test fixture constants.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

namespace CodeSoup\Artifact\Tests\Fixtures;

use CodeSoup\Artifact\Contracts\Entity_Constants_Interface;

class Book_Constants implements Entity_Constants_Interface {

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
			'post_type_singular' => 'Book',
			'post_type_plural'   => 'Books',
		);
	}
}