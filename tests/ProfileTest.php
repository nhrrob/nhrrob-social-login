<?php
namespace NHRRob\SocialLogin\Tests;

use NHRRob\SocialLogin\Accounts;
use NHRRob\SocialLogin\Login;
use NHRRob\SocialLogin\Profile;
use NHRRob\SocialLogin\Providers;
use PHPUnit\Framework\TestCase;
use WP_Mock;

/**
 * A link or unlink comes back to the screen that shows the user's accounts:
 * My account for a WooCommerce customer.
 */
class ProfileTest extends TestCase {

	const ACCOUNT = 'https://shop.test/my-account/edit-account/';
	const PROFILE = 'https://shop.test/wp-admin/profile.php';

	/**
	 * Whether the current user may edit posts: false for a customer.
	 *
	 * @var bool
	 */
	private $staff = false;

	protected function setUp(): void {
		WP_Mock::setUp();
		WP_Mock::userFunction( 'get_current_user_id' )->andReturn( 7 );
		WP_Mock::userFunction( 'get_users' )->andReturn( [] );
		WP_Mock::userFunction( 'admin_url' )->andReturnUsing(
			function ( $path ) {
				return 'https://shop.test/wp-admin/' . $path;
			}
		);
		WP_Mock::userFunction( 'add_query_arg' )->andReturnUsing(
			function ( $key, $value, $url ) {
				return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $key . '=' . $value;
			}
		);
		WP_Mock::userFunction( 'wc_get_account_endpoint_url' )->andReturn( self::ACCOUNT );
		WP_Mock::userFunction( 'current_user_can' )->andReturnUsing(
			function ( $capability ) {
				return 'edit_posts' === $capability ? $this->staff : true;
			}
		);
		// Every way out ends in a redirect and exit: stop at the redirect.
		WP_Mock::userFunction( 'wp_safe_redirect' )->andReturnUsing(
			function ( $url ) {
				throw new \RuntimeException( $url );
			}
		);
		WP_Mock::userFunction( 'wp_unslash' )->andReturnArg( 0 );
		WP_Mock::userFunction( 'sanitize_key' )->andReturnArg( 0 );
		WP_Mock::userFunction( 'absint' )->andReturnUsing( 'intval' );
	}

	protected function tearDown(): void {
		$_GET = [];
		WP_Mock::tearDown();
	}

	private function link( $user_id ) {
		try {
			Profile::link( $user_id, Providers::get( 'google' ), [ 'sub' => 'google-1' ] );
		} catch ( \RuntimeException $redirect ) {
			return $redirect->getMessage();
		}
	}

	private function unlink( $user_id = 7 ) {
		$_GET = [
			'user_id'  => (string) $user_id,
			'provider' => 'google',
		];

		try {
			( new Profile() )->unlink();
		} catch ( \RuntimeException $redirect ) {
			return $redirect->getMessage();
		}
	}

	private function no_link_yet() {
		WP_Mock::userFunction( 'get_user_meta' )->andReturn( '' );
		WP_Mock::userFunction( 'update_user_meta' )->once()->with( 7, Login::META_SUB, 'google-1' );
	}

	public function testACustomersLinkComesBackToMyAccount() {
		$this->no_link_yet();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=linked', $this->link( 7 ) );
	}

	public function testAnAuthorsLinkComesBackToTheProfile() {
		$this->staff = true;
		$this->no_link_yet();

		$this->assertSame( self::PROFILE . '?nhrrob_social_login_notice=linked', $this->link( 7 ) );
	}

	public function testALinkStartedByAnotherUserIsRefused() {
		WP_Mock::userFunction( 'update_user_meta' )->never();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=link_failed', $this->link( 8 ) );
	}

	public function testACustomersUnlinkComesBackToMyAccount() {
		$this->can_edit( 7, 'google-1', '' );
		WP_Mock::userFunction( 'delete_user_meta' )->once()->with( 7, Login::META_SUB );

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=unlinked', $this->unlink() );
	}

	public function testUnlinkingAnotherUserComesBackToTheirScreen() {
		$this->can_edit( 9, 'google-1', '' );
		WP_Mock::userFunction( 'delete_user_meta' )->once()->with( 9, Login::META_SUB );

		$this->assertSame( 'https://shop.test/wp-admin/user-edit.php?user_id=9&nhrrob_social_login_notice=unlinked', $this->unlink( 9 ) );
	}

	public function testTheLastWayInStays() {
		$this->can_edit( 7, 'google-1', '1' );
		WP_Mock::userFunction( 'delete_user_meta' )->never();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=unlink_last', $this->unlink() );
	}

	private function can_edit( $id, $sub, $no_password ) {
		WP_Mock::userFunction( 'check_admin_referer' )->once()->with( 'nhrrob_social_login_unlink_' . $id . '_google' );
		WP_Mock::userFunction( 'get_user_meta' )->andReturnUsing(
			function ( $user_id, $key ) use ( $sub, $no_password ) {
				$meta = [
					Login::META_SUB         => $sub,
					Accounts::META_PASSWORD => $no_password,
				];

				return isset( $meta[ $key ] ) ? $meta[ $key ] : '';
			}
		);
	}
}
