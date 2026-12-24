<?php
/**
 * The "New in" card on the settings screen: what changed since the version
 * whose card this user closed last.
 *
 * @package NHRRob\SocialLogin
 */

namespace NHRRob\SocialLogin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WhatsNew Class
 *
 * The text comes from readme.txt's changelog, so it is written once. Only a
 * line listed in TARGETS is shown, with a link to its place in the app.
 */
class WhatsNew {

	/**
	 * User meta: the version whose card the user has seen.
	 */
	const META = 'nhrrob_social_login_seen_version';

	/**
	 * Per version, how a changelog line starts (without "Added:" and the
	 * like), and where it leads: the app's screen and the element's ID there,
	 * which has to be on the screen whatever the settings are.
	 */
	const TARGETS = [
		'0.4.0' => [
			'Button layout' => [ 'extras', 'nhrrob-social-login-button-layout' ],
		],
		'0.3.5' => [
			"Google's card" => [ 'setup', 'nhrrob-social-login-provider-google' ],
		],
	];

	/**
	 * The card for the current user, or null when there is nothing to show.
	 * The version is then kept as seen, so the next update has one to start from.
	 *
	 * @return array|null
	 */
	public static function card() {
		$seen = (string) get_user_meta( get_current_user_id(), self::META, true );

		if ( NHRROB_SOCIAL_LOGIN_VERSION === $seen ) {
			return null;
		}

		// No settings and no version seen: a new install, where everything is new.
		$new   = '' === $seen && false === get_option( Settings::OPTION );
		$lines = $new ? [] : self::lines( $seen, NHRROB_SOCIAL_LOGIN_VERSION );

		if ( ! $lines ) {
			self::seen();
			return null;
		}

		return [
			'since' => $seen,
			'lines' => $lines,
		];
	}

	/**
	 * Keep the current version as seen by the current user.
	 *
	 * @return void
	 */
	public static function seen() {
		update_user_meta( get_current_user_id(), self::META, NHRROB_SOCIAL_LOGIN_VERSION );
	}

	/**
	 * The linked changelog lines after one version, up to another, newest first.
	 *
	 * @param string $seen    The version seen last, or '' for the current one's lines only.
	 * @param string $current The current version.
	 * @return array Rows of text, screen and target.
	 */
	public static function lines( $seen, $current ) {
		$path    = dirname( __DIR__ ) . '/readme.txt';
		$readme  = is_readable( $path ) ? file( $path, FILE_IGNORE_NEW_LINES ) : []; // Some sites delete it.
		$version = '';
		$lines   = [];

		foreach ( $readme as $row ) {
			if ( preg_match( '/^= (\d[\d.]*)( - .+)? =$/', $row, $match ) ) {
				$version = $match[1];
				continue;
			}

			$wanted = '' === $seen
				? $version === $current
				: version_compare( $version, $seen, '>' ) && version_compare( $version, $current, '<=' );

			if ( ! $wanted || ! isset( self::TARGETS[ $version ] ) || 0 !== strpos( $row, '* ' ) ) {
				continue;
			}

			$text = preg_replace( '/^\* ((Added|Changed|Improved|Fixed): )?/', '', $row );

			foreach ( self::TARGETS[ $version ] as $start => $target ) {
				if ( 0 === strpos( $text, $start ) ) {
					$lines[] = [
						'text'   => $text,
						'screen' => $target[0],
						'target' => $target[1],
					];
				}
			}
		}

		return $lines;
	}
}
