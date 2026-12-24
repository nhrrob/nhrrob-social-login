<?php
namespace NHRRob\SocialLogin\Tests;

use NHRRob\SocialLogin\Accounts;
use NHRRob\SocialLogin\Login;
use NHRRob\SocialLogin\Profile;
use NHRRob\SocialLogin\Providers;
use PHPUnit\Framework\TestCase;
use WP_Mock;

/**
 * A link or unlink comes back to the page it was started from, My account
 * for a WooCommerce customer, and never to another site.
 */
class ProfileTest extends TestCase {

	const ACCOUNT = 'https://shop.test/my-account/edit-account/';
	const PROFILE = 'https://shop.test/wp-admin/profile.php';

	protected function setUp(): void {
		WP_Mock::setUp();
		WP_Mock::userFunction( 'get_current_user_id' )->andReturn( 7 );
		WP_Mock::userFunction( 'get_users' )->andReturn( [] );
		WP_Mock::userFunction( 'admin_url' )->andReturnUsing(
			function ( $path ) {
				return 'https://shop.test/wp-admin/' . $path;
			}
		);
		WP_Mock::userFunction( 'wp_validate_redirect' )->andReturnUsing(
			function ( $url, $fallback ) {
				return 0 === strpos( $url, 'https://shop.test/' ) ? $url : $fallback;
			}
		);
		WP_Mock::userFunction( 'add_query_arg' )->andReturnUsing(
			function ( $key, $value, $url ) {
				return $url . '?' . $key . '=' . $value;
			}
		);
		// Every way out ends in a redirect and exit: stop at the redirect.
		WP_Mock::userFunction( 'wp_safe_redirect' )->andReturnUsing(
			function ( $url ) {
				throw new \RuntimeException( $url );
			}
		);
		WP_Mock::userFunction( 'wp_unslash' )->andReturnArg( 0 );
		WP_Mock::userFunction( 'esc_url_raw' )->andReturnArg( 0 );
		WP_Mock::userFunction( 'sanitize_key' )->andReturnArg( 0 );
		WP_Mock::userFunction( 'absint' )->andReturnUsing( 'intval' );
	}

	protected function tearDown(): void {
		$_GET = [];
		WP_Mock::tearDown();
	}

	private function link( $user_id, $back ) {
		try {
			Profile::link( $user_id, Providers::get( 'google' ), [ 'sub' => 'google-1' ], $back );
		} catch ( \RuntimeException $redirect ) {
			return $redirect->getMessage();
		}
	}

	private function unlink( $back ) {
		$_GET = [
			'user_id'     => '7',
			'provider'    => 'google',
			'redirect_to' => $back,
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

	public function testALinkComesBackToMyAccount() {
		$this->no_link_yet();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=linked', $this->link( 7, self::ACCOUNT ) );
	}

	/**
	 * @dataProvider elsewhere
	 */
	public function testALinkNeverLeavesTheSite( $back ) {
		$this->no_link_yet();

		$this->assertSame( self::PROFILE . '?nhrrob_social_login_notice=linked', $this->link( 7, $back ) );
	}

	public function elsewhere() {
		return [
			'no address'   => [ '' ],
			'another site' => [ 'https://evil.test/' ],
		];
	}

	public function testALinkStartedByAnotherUserIsRefused() {
		WP_Mock::userFunction( 'update_user_meta' )->never();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=link_failed', $this->link( 8, self::ACCOUNT ) );
	}

	public function testAnUnlinkComesBackToMyAccount() {
		$this->can_edit( 'google-1', '' );
		WP_Mock::userFunction( 'delete_user_meta' )->once()->with( 7, Login::META_SUB );

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=unlinked', $this->unlink( self::ACCOUNT ) );
	}

	public function testAnUnlinkNeverLeavesTheSite() {
		$this->can_edit( 'google-1', '' );
		WP_Mock::userFunction( 'delete_user_meta' );

		$this->assertSame( self::PROFILE . '?nhrrob_social_login_notice=unlinked', $this->unlink( 'https://evil.test/' ) );
	}

	public function testTheLastWayInStays() {
		$this->can_edit( 'google-1', '1' );
		WP_Mock::userFunction( 'delete_user_meta' )->never();

		$this->assertSame( self::ACCOUNT . '?nhrrob_social_login_notice=unlink_last', $this->unlink( self::ACCOUNT ) );
	}

	private function can_edit( $sub, $no_password ) {
		WP_Mock::userFunction( 'check_admin_referer' )->once()->with( 'nhrrob_social_login_unlink_7_google' );
		WP_Mock::userFunction( 'current_user_can' )->with( 'edit_user', 7 )->andReturn( true );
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
