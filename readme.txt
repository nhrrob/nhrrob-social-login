=== NHR Social Login – AI-Ready Google, Apple & Email Login ===
Contributors: nhrrob
Tags: social login, google login, login, comments, magic link
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.5.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Log in and comment with Google, Apple, Microsoft and more, or a link by email. AI agents can check the setup, read-only.

== Description ==

🚀 [GitHub Repository](https://github.com/nhrrob/nhrrob-social-login) – Found a bug or have a feature request? Let us know!  
💬 [Slack Community](https://join.slack.com/t/nhrrob/shared_invite/zt-2m3nyrl1f-eKv7wwJzsiALcg0nY6~e0Q) – Got questions or just want to chat? Come hang out with us on Slack!  
📝 [Log in and comment with Google](https://nazmulrobin.com/blog/log-in-and-comment-with-google-nhr-social-login/) – how I use it on my own blog.

NHR Social Login adds "Continue with Google" (and Microsoft, Apple, GitHub, Facebook, X and LinkedIn) to the login form and above the comment form, so nobody has to type a password, or a name and email for every comment. It is AI-ready: on WordPress 6.9 and later, an AI agent or MCP client can check how sign-in is set up, read-only and without ever seeing a secret.

### How it works
- **Login form**: the buttons at the top of the form. It works on a moved login page too, such as the one NHR Secure sets up.
- **Comment form**: a visitor who is not logged in sees the buttons, and comes back to the same post, logged in.
- **Who gets in**: the user already linked to that account, or, when **New users** is on, a new account. An existing user links a provider on their profile screen first: a sign-in never takes over an account because the email address matches. Only email addresses the provider has verified are accepted.
- **Registration stays closed**: new accounts are made only through the plugin. WordPress's own registration form ("Anyone can register" under Settings → General) can stay off, which keeps it away from bots.
- **Two-factor**: users with two-factor switched on (NHR Secure or the Two Factor plugin) cannot sign in through this plugin, since it would skip their code; they log in with their password and code. A setting under Extras, off by default, lets them sign in with a provider: NHR Secure's code is then skipped, so whoever gets into the provider account gets in, while the Two Factor plugin still asks for its own code. Sign-in links by email stay refused. Every sign-in goes through WordPress's own `wp_signon()`, so security plugins' checks (lockouts, expired accounts) apply, and activity logs and login alerts record it.

### Everything in it
- **Seven providers**: Google, Microsoft (personal, work and school accounts), Apple, GitHub, Facebook, X and LinkedIn, each with its own on/off, credentials (best kept in `wp-config.php`) and redirect URI.
- **Sign-in links by email**, for readers without an account anywhere: a link that works once, for 15 minutes, with limits per address and per IP address. Users with two-factor switched on (NHR Secure or the Two Factor plugin) never get one, so their inbox alone is not a way past it.
- **Google One Tap**, on posts or on every page.
- **Profile screen**: see, link and unlink sign-in accounts, as long as another way in is left.
- **Role of new accounts**: Subscriber by default, or another role that can do no more than read.
- **Redirects** after logging in and after signing up.
- **Allowed email domains**, as a setting or the `NHRROB_SOCIAL_LOGIN_ALLOWED_DOMAINS` constant.
- **The provider's picture as the avatar**, off until you switch it on.
- **A verified mark** on comments from users who signed in with a provider.
- **An email to you** about each new account.
- **Button layout**: full-width buttons, a row of icons, or Automatic, which picks by how many providers are on.
- **Anywhere**: the "Social login buttons" block and the `[nhrrob_social_login]` shortcode, with `label` and `redirect`.
- **WooCommerce**: the buttons on My account and at checkout; new accounts get the Customer role.
- **Settings → Social Login**: a screen in light and dark for all of it.

### For AI agents and MCP clients
On WordPress 6.9 and later the plugin registers one read-only ability, `nhrrob-social-login/get-status`: which providers are on and set up, their redirect URIs, the options, and how many users are linked. It never returns a secret, an email address or a username.

== Installation ==

1. Install and activate the plugin from Plugins → Add New, or upload the zip under Plugins → Add New → Upload Plugin.
2. Go to **Settings → Social Login → Providers** and switch on a provider. Its card shows the redirect URI and links to the provider's console.
3. At the provider, create an app or OAuth client and add that redirect URI. For Google: APIs & Services → Credentials, an OAuth client ID of type "Web application", with `https://your-site/wp-admin/admin-post.php?action=nhrrob_social_login` ([step by step, in easy words](https://nazmulrobin.com/products/social-login/docs/google/)). The other providers use `https://your-site/nhrrob-social-login/callback/<provider>/`.
4. Add its credentials to `wp-config.php`, for example:
   `define( 'NHRROB_SOCIAL_LOGIN_GOOGLE_CLIENT_ID', '...' );`
   `define( 'NHRROB_SOCIAL_LOGIN_GOOGLE_CLIENT_SECRET', '...' );`
   Each card shows its constants. You can also type them on the screen, which stores them in the database.
5. To let new visitors comment as themselves, turn on **New users** under **Accounts**.

The buttons appear once a provider is on and has its credentials.

== External services ==

The plugin talks to a sign-in provider only when someone presses its button, and only to the providers you switch on. The person's browser goes to the provider with this site's client ID and redirect URI; the provider sends them back with a one-time code, which the server exchanges, with the client ID and secret, for the account's ID, name, email address, whether the address is verified, and for some providers a picture address.

- **Google** (Google LLC): accounts.google.com, oauth2.googleapis.com. [Terms](https://policies.google.com/terms), [Privacy](https://policies.google.com/privacy).
- **Google One Tap**, when switched on: Google's script from accounts.google.com/gsi/client loads on the pages where it shows, for visitors who are not logged in; Google's public keys are fetched from www.googleapis.com to check a token. Same terms.
- **Microsoft** (Microsoft Corporation): login.microsoftonline.com. [Terms](https://www.microsoft.com/servicesagreement), [Privacy](https://privacy.microsoft.com/privacystatement).
- **Apple** (Apple Inc.): appleid.apple.com. [Terms](https://www.apple.com/legal/internet-services/terms/site.html), [Privacy](https://www.apple.com/legal/privacy/).
- **GitHub** (GitHub, Inc.): github.com, api.github.com. [Terms](https://docs.github.com/site-policy/github-terms/github-terms-of-service), [Privacy](https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement).
- **Facebook** (Meta Platforms, Inc.): www.facebook.com, graph.facebook.com. [Terms](https://www.facebook.com/terms.php), [Privacy](https://www.facebook.com/privacy/policy/).
- **X** (X Corp.): x.com, api.x.com. [Terms](https://x.com/tos), [Privacy](https://x.com/privacy).
- **LinkedIn** (LinkedIn Corporation): www.linkedin.com, api.linkedin.com. [Terms](https://www.linkedin.com/legal/user-agreement), [Privacy](https://www.linkedin.com/legal/privacy-policy).

When you switch on the provider's picture as the avatar (it is off by default), visitors' browsers load it from that service wherever the user's avatar shows: Google (lh3.googleusercontent.com), GitHub (avatars.githubusercontent.com) or X (pbs.twimg.com). Apart from these pictures and One Tap, nothing is sent to any service for visitors who do not press a button.

== Frequently Asked Questions ==

= Can someone take over an account by using an account with its email address? =
No. A provider account signs in only as the user it is linked to, and a user links it on their own profile screen while logged in. A sign-in with an address that belongs to an existing, unlinked user is refused, since an address can change hands. For Microsoft work and school accounts the address is taken only with the `xms_edov` claim, which you add as an optional claim in the app registration, since an organisation can type any address there.

= What is stored? =
The settings in one option. For each linked user, the provider account's ID in user meta (`nhrrob_social_login_<provider>_sub`), and the picture address. Sign-ins and sign-in links in progress are kept for 10 and 15 minutes in transients, with a cookie that ties them to the browser.

= What is removed when I delete the plugin? =
The settings, sign-ins in progress, the links to provider accounts and the pictures. User accounts stay.

= Where is the source code? =
On GitHub: https://github.com/nhrrob/nhrrob-social-login. The settings screen and the block are built from `admin/src` with `npm install` and `npm run build`; both the source and the build are in the plugin.

== Screenshots ==

1. The login form with all seven providers as an icon row, and "Email me a sign-in link".
2. The buttons above the comment form, and the verified mark after a commenter's name.
3. Settings → Social Login → Providers: each provider's switch, redirect URI and credentials.
4. Accounts, in dark mode: new users, their role, redirects and allowed email domains.
5. Extras: the button layout, then Google One Tap, sign-in links by email, the avatar, the verified mark and the email about new accounts.
6. "Sign-in accounts" on the profile screen: link and unlink.

== Changelog ==

= 0.5.0 - 02/01/2027 =
* Added: A setting under Extras lets users with two-factor sign in with a provider. It is off by default, because the two-factor code of NHR Secure is then skipped

= 0.4.2 - 21/12/2026 =
* Fixed: The Link and Unlink buttons under Sign-in accounts on the profile screen are the same width and line up

= 0.4.1 - 21/12/2026 =
* Added: The Providers screen says how existing users link a sign-in, with a link to your profile
* Changed: The plugin's name is now "NHR Social Login – AI-Ready Google, Apple & Email Login"; your settings and linked accounts stay as they are
* Improved: The message for an existing user who has not linked a sign-in yet says why, and what to do
* Fixed: "Linked" and the Unlink button line up under Sign-in accounts on the profile screen

= 0.4.0 - 21/12/2026 =
* Added: Button layout, under Extras: full-width buttons, a row of icons, or Automatic, which picks by how many providers are on
* Changed: Every sign-in button now has the same calm style, with the provider's logo in its own colours
* Improved: On the comment form, the buttons follow your theme's text colour, so they also suit dark themes

= 0.3.6 =
* GitHub's card shows how to get the client ID and secret in four short steps.
* Google's steps name the buttons you press.

= 0.3.5 =
* Google's card shows how to get the client ID and secret in five short steps, with a link to a full guide in easy words.
* Tested up to WordPress 7.2.

= 0.3.4 =
* First release on WordPress.org.

= 0.3.3 =
* A sign-in with a provider no longer links itself to an existing user with the same email address: users link providers on their profile screen.
* Users with two-factor switched on in NHR Secure or the Two Factor plugin cannot sign in with a provider or One Tap either, only with their password and code. Developers: the `nhrrob_social_login_link_allowed` filter is now `nhrrob_social_login_allowed` and covers every way in.
* New accounts can only get a role that does no more than read, such as Subscriber or WooCommerce's Customer. The option to offer roles that can write posts is gone.
* Sign-ins go through WordPress's `wp_signon()`, so security plugins' login checks, such as lockouts and expired accounts, apply to them too.
* The provider's picture as the avatar is off by default, and the plugin no longer asks Gravatar whether a user has an image.

= 0.3.2 =
* Sign-in links by email are no longer sent to users with two-factor switched on in NHR Secure or the Two Factor plugin, and are refused if one is opened, so an inbox alone cannot get past two-factor. Developers: the `nhrrob_social_login_link_allowed` filter covers other two-factor plugins.

= 0.3.1 =
* The settings screen can take a shared look (colours, corners, font) and a fixed light or dark theme from another NHR plugin, and keeps its own look when none is set. Developers: the `nhr_admin_parent_menu` filter moves the screen under another menu.

= 0.3.0 =
* Microsoft, Apple, GitHub, Facebook, X and LinkedIn, next to Google, each with its own card on the settings screen.
* Sign-in links by email, and Google One Tap.
* Link and unlink sign-in accounts on the profile screen.
* The role of new accounts, redirects after logging in and signing up, and allowed email domains.
* The provider's picture as the avatar, a verified mark on comments, and an email about new accounts.
* The "Social login buttons" block and the `[nhrrob_social_login]` shortcode.
* WooCommerce: the buttons on My account and at checkout.
* The settings screen has three sections: Providers, Accounts and Extras.
* For developers: `nhrrob_social_login_signed_in` gets `source` in its context, and the `nhrrob_social_login_domain_allowed` filter.
* For developers: the `nhrrob_social_login_button_extra` filter adds a checkbox or a note after the sign-in button, and the `nhrrob_social_login_start_data` filter keeps data for the length of a sign-in, passed to `nhrrob_social_login_signed_in` as `data`.

= 0.2.1 =
* Deleting the plugin also removes sign-ins still in progress.
* The readme has installation steps, screenshots and where the source is.

= 0.2.0 =
* Settings → Social Login is a new screen, in light and dark, with the sign-in status and how many users are linked.
* A Settings link on the Plugins screen.
* The login button is moved to the top of the form by a script file instead of an inline script.
* For developers: the `nhrrob_social_login_signed_in` action after each sign-in.

= 0.1.0 =
* First version: Google sign-in on the login form and above the comment form, accounts for new Google users as an option, and the get-status ability.
