<?php
/**
 * PHPUnit bootstrap.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

require dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/tmp/wordpress/' );
}