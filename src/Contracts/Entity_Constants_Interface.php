<?php
/**
 * Declares persistence and admin identifiers for an artifact post type.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

namespace CodeSoup\Artifact\Contracts;

/**
 * Implement on a constants class per custom post type.
 *
 * Implementing classes should also define POST_TYPE and SCHEMA_VERSION class constants.
 */
interface Entity_Constants_Interface {

	/**
	 * Capability required to edit posts of this type.
	 */
	public const CAPABILITY_EDIT = 'edit_posts';

	/**
	 * Map of post meta keys to document field keys used for WP_Query filters.
	 *
	 * @return array<string, string> Meta key => field key in entity data.
	 */
	public static function searchable_meta_map(): array;

	/**
	 * Document keys stored in post_excerpt JSON for list tables.
	 *
	 * @return list<string>
	 */
	public static function list_snapshot_keys(): array;

	/**
	 * Admin labels for the post type.
	 *
	 * @return array<string, string> Must include post_type_singular and post_type_plural.
	 */
	public static function get_labels(): array;
}