<?php
// The Two Factor plugin's class, as far as Login uses it.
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

	use NHRRob\SocialLogin\Login;
	use PHPUnit\Framework\TestCase;
	use WP_Mock;

	/**
	 * No sign-in here logs in someone with two-factor switched on, since a
	 * login here skips the code, unless the site lets them in with a provider.
	 */
	class TwoFactorTest extends TestCase {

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

		private function settings( $stored ) {
			WP_Mock::userFunction( '__' )->andReturnArg( 0 );
			WP_Mock::userFunction( 'get_option' )->andReturn( $stored );
			WP_Mock::passthruFunction( 'sanitize_text_field' );
			WP_Mock::passthruFunction( 'sanitize_textarea_field' );
			WP_Mock::passthruFunction( 'sanitize_key' );
			WP_Mock::passthruFunction( 'esc_url_raw' );
		}

		public function test_a_new_account_may_log_in() {
			$this->assertTrue( Login::allowed( false ) );
			$this->assertTrue( Login::allowed( null ) );
		}

		public function test_a_user_without_two_factor_may_log_in() {
			$this->assertTrue( Login::allowed( $this->user( 1 ) ) );
		}

		public function test_a_user_with_two_factor_may_not() {
			\Two_Factor_Core::$using = [ 1 ];

			$this->assertFalse( Login::allowed( $this->user( 1 ) ) );
			$this->assertTrue( Login::allowed( $this->user( 2 ) ) );
		}

		public function test_the_setting_lets_them_in_with_a_provider_but_not_by_email() {
			\Two_Factor_Core::$using = [ 1 ];
			$this->settings( [ 'allow_2fa_users' => true ] );

			$this->assertTrue( Login::allowed( $this->user( 1 ), 'google' ) );
			$this->assertFalse( Login::allowed( $this->user( 1 ), 'email' ) );
			$this->assertFalse( Login::allowed( $this->user( 1 ) ) );
		}

		public function test_the_setting_is_off_by_default() {
			\Two_Factor_Core::$using = [ 1 ];
			$this->settings( [] );

			$this->assertFalse( Login::allowed( $this->user( 1 ), 'google' ) );
		}

		public function test_the_filter_has_the_last_word_over_the_setting() {
			\Two_Factor_Core::$using = [ 1 ];
			$this->settings( [ 'allow_2fa_users' => true ] );
			$user = $this->user( 1 );
			WP_Mock::onFilter( 'nhrrob_social_login_allowed' )->with( true, $user )->reply( false );

			$this->assertFalse( Login::allowed( $user, 'google' ) );
		}

		public function test_another_two_factor_plugin_can_say_no() {
			$user = $this->user( 3 );
			WP_Mock::onFilter( 'nhrrob_social_login_allowed' )->with( true, $user )->reply( false );

			$this->assertFalse( Login::allowed( $user ) );
		}
	}
}
