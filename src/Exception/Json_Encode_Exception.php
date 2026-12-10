<?php
/**
 * Thrown when entity JSON encoding fails.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

namespace CodeSoup\Artifact\Exception;

/**
 * Runtime exception for wp_json_encode failures on entity payloads.
 */
class Json_Encode_Exception extends \RuntimeException {
}