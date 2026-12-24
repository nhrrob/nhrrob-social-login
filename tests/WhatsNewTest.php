<?php
namespace NHRRob\SocialLogin\Tests;

use NHRRob\SocialLogin\Settings;
use NHRRob\SocialLogin\WhatsNew;
use PHPUnit\Framework\TestCase;
use WP_Mock;

/**
 * The "New in" card, read from the real readme.txt. The bootstrap sets the
 * version to 0.4.0.
 */
class WhatsNewTest extends TestCase {

	protected function setUp(): void {
		WP_Mock::setUp();
		WP_Mock::userFunction( 'get_current_user_id' )->andReturn( 7 );
	}

	protected function tearDown(): void {
		WP_Mock::tearDown();
	}

	private function user_saw( $version ) {
		WP_Mock::userFunction( 'get_user_meta' )->with( 7, WhatsNew::META, true )->andReturn( $version );
	}

	private function expect_kept_as_seen( $times ) {
		WP_Mock::userFunction( 'update_user_meta' )->times( $times )->with( 7, WhatsNew::META, '0.4.0' );
	}

	public function test_every_linked_line_is_in_the_changelog() {
		foreach ( WhatsNew::TARGETS as $version => $targets ) {
			$this->assertCount( count( $targets ), WhatsNew::lines( '', $version ), "A line linked for $version is not in readme.txt" );
		}
	}

	public function test_every_target_is_in_the_app() {
		$app = '';
		foreach ( glob( dirname( __DIR__ ) . '/admin/src/screens/*.js' ) as $file ) {
			$app .= file_get_contents( $file );
		}

		foreach ( WhatsNew::TARGETS as $targets ) {
			foreach ( $targets as $target ) {
				$id = str_replace( [ 'nhrrob-social-login-', 'provider-google' ], [ '', 'provider-' ], $target[1] );
				$this->assertStringContainsString( "id={ P + '" . $id . "'", $app );
			}
		}
	}

	public function test_lines_since_the_version_seen_newest_first() {
		$lines = WhatsNew::lines( '0.3.4', '0.4.0' );

		$this->assertSame( [ 'extras', 'setup' ], array_column( $lines, 'screen' ) );
		$this->assertStringStartsWith( 'Button layout, under Extras:', $lines[0]['text'] );
		$this->assertCount( 1, WhatsNew::lines( '0.3.5', '0.4.0' ) );
		$this->assertCount( 1, WhatsNew::lines( '0.3.4', '0.3.6' ) );
		$this->assertSame( [], WhatsNew::lines( '0.4.0', '0.4.0' ) );
	}

	public function test_the_card_starts_at_the_version_seen() {
		$this->user_saw( '0.3.4' );
		$this->expect_kept_as_seen( 0 );

		$card = WhatsNew::card();

		$this->assertSame( '0.3.4', $card['since'] );
		$this->assertCount( 2, $card['lines'] );
	}

	public function test_an_existing_site_without_a_version_seen_gets_the_current_one() {
		$this->user_saw( '' );
		$this->expect_kept_as_seen( 0 );
		WP_Mock::userFunction( 'get_option' )->with( Settings::OPTION )->andReturn( [] );

		$card = WhatsNew::card();

		$this->assertSame( '', $card['since'] );
		$this->assertCount( 1, $card['lines'] );
	}

	public function test_no_card_on_a_new_install() {
		$this->user_saw( '' );
		$this->expect_kept_as_seen( 1 );
		WP_Mock::userFunction( 'get_option' )->with( Settings::OPTION )->andReturn( false );

		$this->assertNull( WhatsNew::card() );
	}

	public function test_no_card_once_closed() {
		$this->user_saw( '0.4.0' );
		$this->expect_kept_as_seen( 0 );

		$this->assertNull( WhatsNew::card() );
	}

	public function test_nothing_to_show_moves_the_version_seen() {
		$this->user_saw( '0.9.0' );
		$this->expect_kept_as_seen( 1 );

		$this->assertNull( WhatsNew::card() );
	}
}
