<?php
// The Two Factor plugin's class, as far as MagicLink uses it.
namespace {
	if ( ! class_exists( 'Two_Factor_Core' ) ) {
		class Two_Factor_Core {
			public static $using = [];

			public static function is_user_using_two_factor( $user_id ) {
				return in_array( $user_id, self::$using, true );
			}
		}
	}
}

namespace NHRRob\SocialLogin\Tests {

	use NHRRob\SocialLogin\MagicLink;
	use PHPUnit\Framework\TestCase;
	use WP_Mock;

	/**
	 * Sign-in links never log in someone with two-factor switched on, since a
	 * login here skips the code.
	 */
	class MagicLinkTest extends TestCase {

		protected function setUp(): void {
			WP_Mock::setUp();
			\Two_Factor_Core::$using = [];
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

		public function test_a_user_without_two_factor_may_use_a_link() {
			$this->assertTrue( MagicLink::may_use( $this->user( 1 ) ) );
		}

		public function test_a_user_with_two_factor_may_not() {
			\Two_Factor_Core::$using = [ 1 ];

			$this->assertFalse( MagicLink::may_use( $this->user( 1 ) ) );
			$this->assertTrue( MagicLink::may_use( $this->user( 2 ) ) );
		}

		public function test_another_two_factor_plugin_can_say_no() {
			$user = $this->user( 3 );
			WP_Mock::onFilter( 'nhrrob_social_login_link_allowed' )->with( true, $user )->reply( false );

			$this->assertFalse( MagicLink::may_use( $user ) );
		}
	}
}
