<?php
/**
 * Abstract_Entity tests.
 *
 * @package CodeSoup\Artifact
 */

declare( strict_types=1 );

namespace CodeSoup\Artifact\Tests;

use Brain\Monkey;
use CodeSoup\Artifact\Tests\Fixtures\Book_Entity;
use PHPUnit\Framework\TestCase;

final class EntityTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_to_array_includes_schema_version(): void {
		Monkey\Functions\when( 'wp_json_encode' )->alias( static fn( $data ) => json_encode( $data ) );
		Monkey\Functions\when( 'sanitize_text_field' )->returnArg();
		Monkey\Functions\when( 'sanitize_key' )->returnArg();
		Monkey\Functions\when( '__' )->returnArg();

		$book = Book_Entity::from_array(
			array(
				'title'  => 'River Town',
				'isbn'   => '978-0',
				'status' => 'publish',
			)
		);

		$payload = $book->to_array();

		$this->assertSame( 1, $payload['schema_version'] );
		$this->assertSame( 'River Town', $payload['title'] );
	}

	public function test_list_snapshot_only_includes_configured_keys(): void {
		Monkey\Functions\when( 'sanitize_text_field' )->returnArg();
		Monkey\Functions\when( 'sanitize_key' )->returnArg();

		$book = Book_Entity::from_array(
			array(
				'title'  => 'Harbor',
				'isbn'   => '123',
				'status' => 'draft',
			)
		);

		$snapshot = $book->to_list_snapshot();

		$this->assertArrayHasKey( 'title', $snapshot );
		$this->assertArrayHasKey( 'status', $snapshot );
		$this->assertArrayNotHasKey( 'isbn', $snapshot );
	}

	public function test_from_post_for_list_prefers_excerpt(): void {
		Monkey\Functions\when( 'sanitize_text_field' )->returnArg();
		Monkey\Functions\when( 'sanitize_key' )->returnArg();

		$post                = new \WP_Post();
		$post->ID            = 42;
		$post->post_content  = (string) json_encode(
			array(
				'schema_version' => 1,
				'title'          => 'Full payload',
				'isbn'           => '999',
				'status'         => 'publish',
			)
		);
		$post->post_excerpt  = '{"title":"List only","status":"draft"}';

		$book = Book_Entity::from_post_for_list( $post );

		$this->assertSame( 'List only', $book->get_data()['title'] );
		$this->assertSame( 'draft', $book->get_data()['status'] );
	}
}