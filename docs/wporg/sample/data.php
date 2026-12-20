<?php
/**
 * Sample settings with made-up credentials, a reader and a post with her
 * comment, for `wp eval-file` on the throwaway site the listing screenshots
 * are taken on. Never use it on a real site.
 *
 * @package NHRRob\SocialLogin
 */

use NHRRob\SocialLogin\Providers;
use NHRRob\SocialLogin\Settings;

$nhrrob_social_login_options = [
	'create_accounts' => true,
	'magic_link'      => true,
	'verified_mark'   => true,
	'signup_redirect' => home_url( '/welcome/' ),
];

foreach ( Providers::all() as $nhrrob_social_login_id => $nhrrob_social_login_provider ) {
	$nhrrob_social_login_options[ $nhrrob_social_login_id . '_enabled' ] = true;

	foreach ( array_keys( $nhrrob_social_login_provider->fields() ) as $nhrrob_social_login_field ) {
		$nhrrob_social_login_options[ $nhrrob_social_login_id . '_' . $nhrrob_social_login_field ] = 'sample-' . str_replace( '_', '-', $nhrrob_social_login_field );
	}
}

update_option( Settings::OPTION, $nhrrob_social_login_options );

$nhrrob_social_login_sara = wp_insert_user(
	[
		'user_login'   => 'sara',
		'user_email'   => 'sara@example.com',
		'user_pass'    => wp_generate_password(),
		'display_name' => 'Sara',
		'role'         => 'subscriber',
	]
);

update_user_meta( $nhrrob_social_login_sara, 'nhrrob_social_login_google_sub', 'sample' );
update_user_meta( 1, 'nhrrob_social_login_google_sub', 'sample-1' );
update_user_meta( 1, 'nhrrob_social_login_github_sub', 'sample-1' );

$nhrrob_social_login_post = wp_insert_post(
	[
		'post_title'   => 'A slow Sunday breakfast',
		'post_name'    => 'breakfast',
		'post_content' => '<!-- wp:paragraph --><p>Eggs, good bread and nowhere to be.</p><!-- /wp:paragraph -->',
		'post_status'  => 'publish',
	]
);

wp_insert_comment(
	[
		'comment_post_ID'      => $nhrrob_social_login_post,
		'user_id'              => $nhrrob_social_login_sara,
		'comment_author'       => 'Sara',
		'comment_author_email' => 'sara@example.com',
		'comment_content'      => 'Made this today. The bread tip is a good one, thank you!',
		'comment_approved'     => 1,
	]
);
