<?php
/**
 * Host plugin paths and i18n context for artifact admin templates.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

namespace CodeSoup\Artifact\Contracts;

/**
 * Minimal plugin surface required by Abstract_Entity_Admin.
 */
interface Plugin_Context_Interface {

	/**
	 * Absolute filesystem path to the host plugin root (trailing slash optional).
	 */
	public function get_plugin_base_path(): string;

	/**
	 * Text domain for admin strings.
	 */
	public function get_text_domain(): string;
}