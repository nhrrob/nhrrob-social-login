<?php
namespace NHRRob\SocialLogin\Tests;

use NHRRob\SocialLogin\MagicLink;
use PHPUnit\Framework\TestCase;
use WP_Mock;

/**
 * Sign-in links never log in someone who can manage the site.
 */
class MagicLinkTest extends TestCase {

	protected function setUp(): void {
		WP_Mock::setUp();
	}

	protected function tearDown(): void {
		WP_Mock::tearDown();
	}

	private function user( $id ) {
		$user     = new \stdClass();
		$user->ID = $id;
		return $user;
	}

	public function test_a_new_account_may_use_a_link() {
		$this->assertTrue( MagicLink::may_use( false ) );
		$this->assertTrue( MagicLink::may_use( null ) );
	}

	public function test_a_reader_may_use_a_link() {
		$reader = $this->user( 2 );
		WP_Mock::userFunction( 'user_can' )->with( $reader, 'manage_options' )->andReturn( false );

		$this->assertTrue( MagicLink::may_use( $reader ) );
	}

	public function test_an_administrator_may_not() {
		$admin = $this->user( 1 );
		WP_Mock::userFunction( 'user_can' )->with( $admin, 'manage_options' )->andReturn( true );

		$this->assertFalse( MagicLink::may_use( $admin ) );
	}
}
