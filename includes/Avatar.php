<?php
/**
 * The provider's picture as the avatar, when the owner switches it on.
 *
 * @package NHRRob\SocialLogin
 */

namespace NHRRob\SocialLogin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Avatar Class
 *
 * The picture's address is kept at sign-in. The server sends nothing
 * anywhere; visitors' browsers load the picture from the provider.
 */
class Avatar {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_filter( 'pre_get_avatar_data', [ $this, 'avatar' ], 10, 2 );
	}

	/**
	 * Use the provider's picture for a user who has one.
	 *
	 * @param array $args        Avatar arguments.
	 * @param mixed $id_or_email User ID, email, WP_User, WP_Post or WP_Comment.
	 * @return array
	 */
	public function avatar( $args, $id_or_email ) {
		if ( ! Settings::value( 'use_avatar' ) ) {
			return $args;
		}

		$user_id = self::user_id( $id_or_email );
		$picture = $user_id ? (string) get_user_meta( $user_id, Accounts::META_PICTURE, true ) : '';

		if ( '' !== $picture ) {
			$args['url']          = $picture;
			$args['found_avatar'] = true;
		}

		return $args;
	}

	/**
	 * The user behind what get_avatar() was given.
	 *
	 * @param mixed $id_or_email User ID, email, WP_User, WP_Post or WP_Comment.
	 * @return int 0 when it is not a user.
	 */
	private static function user_id( $id_or_email ) {
		if ( is_numeric( $id_or_email ) ) {
			return (int) $id_or_email;
		}

		if ( $id_or_email instanceof \WP_User ) {
			return (int) $id_or_email->ID;
		}

		if ( $id_or_email instanceof \WP_Post ) {
			return (int) $id_or_email->post_author;
		}

		if ( $id_or_email instanceof \WP_Comment ) {
			return (int) $id_or_email->user_id;
		}

		if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
			$user = get_user_by( 'email', $id_or_email );

			return $user ? (int) $user->ID : 0;
		}

		return 0;
	}
}
