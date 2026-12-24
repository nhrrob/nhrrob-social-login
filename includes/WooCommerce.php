<?php
/**
 * The buttons on WooCommerce's My account login and register forms, and
 * above its checkout login notice, and "Sign-in accounts" under My account's
 * Account details. Its hooks only fire when WooCommerce is active, so there
 * is no dependency on it.
 *
 * @package NHRRob\SocialLogin
 */

namespace NHRRob\SocialLogin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Class
 *
 * A sign-in from these forms comes back to the same page, and a new account
 * gets WooCommerce's customer role (Accounts::new_role()).
 */
class WooCommerce {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'woocommerce_login_form_start', [ $this, 'buttons' ] );
		add_action( 'woocommerce_register_form_start', [ $this, 'register_buttons' ] );
		// The login notice is at priority 10.
		add_action( 'woocommerce_before_checkout_form', [ $this, 'buttons' ], 9 );
		add_action( 'woocommerce_before_edit_account_form', [ $this, 'notice' ] );
		add_action( 'woocommerce_after_edit_account_form', [ $this, 'accounts' ] );
	}

	/**
	 * "Sign-in accounts" under Account details, since WooCommerce keeps
	 * customers out of the dashboard, and so off the profile screen.
	 *
	 * @return void
	 */
	public function accounts() {
		Buttons::enqueue_style();
		Profile::accounts( wp_get_current_user(), wc_get_account_endpoint_url( 'edit-account' ), 'shop_table' );
	}

	/**
	 * The message after a link or unlink there.
	 *
	 * @return void
	 */
	public function notice() {
		$message = Profile::message();

		if ( $message ) {
			wc_print_notice( esc_html( $message[1] ), $message[0] );
		}
	}

	/**
	 * The buttons, for a visitor who is not logged in.
	 *
	 * @return void
	 */
	public function buttons() {
		if ( is_user_logged_in() ) {
			return;
		}

		$html = Buttons::render( Shortcode::current_url(), 'woocommerce' );

		if ( '' !== $html ) {
			Buttons::enqueue_style();
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Buttons::render().
		}
	}

	/**
	 * On the register form only when new accounts are allowed.
	 *
	 * @return void
	 */
	public function register_buttons() {
		if ( Settings::create_accounts() ) {
			$this->buttons();
		}
	}
}
