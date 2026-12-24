# Notes

What was done and what is left open, one section per day, newest first.

## 2027-01-02

- 0.5.0 prepared: the two-factor setting (#62).
- A setting under Extras, off by default, lets users with two-factor sign in with a provider or One Tap (#62); sign-in links by email stay refused. Checked on a throwaway site with faked Google answers. With NHR Secure the code is skipped, and its lockout and expired accounts still refuse. The Two Factor plugin asks for its own code after the provider, since it does so on `wp_login`; the page the sign-in started from is lost there, as its form goes to its own default.

## 2026-12-24

- A "New in" card after an update (#57), see DECISIONS. The changelog is in English only, so its lines are too. Only 0.4.0's Button layout and 0.3.5's Google steps are linked so far, to have something to test with: the release that ships the card needs its own lines in `WhatsNew::TARGETS`, or no one sees it.

## 2026-12-21

- A `dev` branch, as in NHR Secure: pull requests go into `dev`, a release pull request takes `dev` into `main`, and `merged-to-dev.yml` labels the issues a merged pull request refers to. The `merged-to-main` label is renamed `merged-to-dev`.
- 0.4.2: under Sign-in accounts, the status and the Link or Unlink button keep one width, so every row lines up (they shifted with "Linked" against "Not linked"). Checked on the dev site at desktop and phone width.
- 0.4.1: the new display name (#48); a note on the Providers screen about linking, a clearer login message, and an even row under Sign-in accounts (#51). The sign-in flow is unchanged.
- Issues now close at the release, with the `merged-to-main` label (#42). #10 is done: the plugin is on WordPress.org since 0.3.4.

## 2026-12-20

- 0.4.0: one Button layout setting (Extras) for every place the buttons show: Automatic (stacked up to 4 providers, Icon row from 5), Stacked, Icon row. Mockups in `docs/design/button-layout/`. Checked on the dev site with 1, 4, 6 and 7 providers: login page, comment form (light, dark, phone width), shortcode, block, and saving the setting. WooCommerce's forms use the same markup but were not opened.
- All six listing screenshots retaken on a throwaway site with only the free plugin, 2560×1440 in the frame Issue Reporter uses, with the same scripts (`docs/wporg/`). The banner already shows the new style, so it stays.
- With seven providers the sixth icon dropped to a second row on the login form; the icons now shrink a little to fit.
- Seen, not changed: Linked users on the Providers screen counts a user once per linked provider (`Accounts::linked_count()`).
- 0.3.6: GitHub's card has four folded steps. Both sets were read against the real screens: GitHub's form says "Redirect URI", although its docs still say "Authorization callback URL". Google's app list and publishing status were checked too.
- Google's card has five folded steps and links to our guide for the client ID and secret, `nazmulrobin.com/products/social-login/docs/google/` (source: `nhrrob/nazmulrobin_products`). The page has to be live before the release that links to it. A guided setup (steps, JSON file) was tried first and dropped (DECISIONS, 2026-12-20).

## 2026-12-16

- New issues without `help wanted` get `needs-triage` on their own (`.github/workflows/triage.yml`); contributors start from `help wanted` issues (DECISIONS, 2026-12-16).

## 2026-12-12

- New listing banner (#39): option D of the five drawn in `docs/design/banner-options/` (light background, real provider buttons with their logos, the rest as round icons, a sign-in link by email). Its source is now `docs/wporg/banner.html`; both sizes re-rendered. The old one had text-only buttons in three clashing styles.
- WordPress.org approved the plugin (#10). 0.3.4 changes no code; its tag is the first release for the WordPress.org listing.

## 2026-12-06

- WordPress.org's first review of 0.3.2 (#10) asked about nonces, phoning home (the Gravatar check, provider pictures) and creating or logging in users (two-factor, linking by email, roles). Fixed in 0.3.3, with Robin's choices: no linking by email (profile only), every sign-in refused for users with two-factor, new accounts only with read-only roles, the avatar off by default without the Gravatar check. Decision rows added, the old ones struck.
- Not changed, explained in the reply instead: starting a sign-in has no WordPress nonce, since logged-out visitors on cached pages would get stale ones; the OAuth `state` (random, in an HttpOnly cookie, used once) and PKCE do that job, and linking from the profile does check a nonce.
- Logging in now goes through `wp_signon()`: `Login::verified_user()` hands it the verified user first on `authenticate`, so WordPress's password checks pass it through and security plugins' checks still run. On staging with NHR Secure 2.4.0, an account it had expired was refused (before, a social sign-in let it in), and a normal sign-in reached its `wp_login` handler. NHR Secure's bot check only looks at the login form's own POST, and its two-factor challenge only starts on a submitted password, so neither gets in the way.

## 2026-12-04

- NHR Post Insights was approved on WordPress.org, so this plugin is next (#10). `/wporg-ready` on `main` (0.3.1): Plugin Check without errors or warnings on the zip's files, PHPCS, 47 unit tests, JS lint, an unchanged build and the staging pre-release check all passed.
- Fixed on `wporg-prep`: the PRD no longer names competitors or the paid add-on, `CLAUDE.md` has the rule that the repo is public and business notes stay out, the notes are this one file (#30), the readme has a blank line after each section heading (#31) and the GitHub and Slack links at the top (#34), CI installs WP-CLI itself (#32), a Playground blueprint (#29).
- The dark-theme rules on `html`, `body` and `#wpfooter` stay: they load only on Settings → Social Login (#33, decision row). The reviewer is told.
- Checked with NHR Suite 0.1.0 on the dev site, in headless Chromium: with Suite's defaults the screen keeps its own look and its place under Settings; with the shared look, the single menu and a forced dark theme it moves under NHR Suite, takes the brand colour, goes dark with its toggle hidden and paints the page behind it. No console errors. Suite's settings were put back.
- `/wp-review full`: no blocker. Fixed in 0.3.2: sign-in links skipped two-factor, since a login through this plugin never runs `authenticate` (where NHR Secure asks for the code). First every user who can `manage_options` was refused; Robin chose instead to refuse only users with two-factor switched on (NHR Secure's `TwoFactor::is_on()`, the Two Factor plugin's `Two_Factor_Core::is_user_using_two_factor()`, and the `nhrrob_social_login_link_allowed` filter for others), since without two-factor the inbox already opens the account through a password reset. Checked again when the link is used. The form's `source` is kept to `Login::SOURCES`.
- Left as they are: Facebook's address is taken as verified when Graph returns one (Meta documents it as the primary address, to be confirmed); the verified mark loads each commenter's meta separately.

## 2026-11-25

- 0.3.1: adopted the NHR UI contract (shared `--nhr-*` tokens with the old values as fallback, `nhr-app` class, `window.nhrUi.theme`, `nhr_admin_parent_menu`). The screen looks the same when nothing sets them.

## 2026-11-24

### Where things stood

0.1.0, private, not on WordPress.org. Settings → Social Login was a classic
Settings API screen. Open issues: #1 (Settings link), #2 (React screen), #4
(decision log).

### What was done

- 0.2.0: Settings → Social Login is a React app (`admin/src`, built into
  `admin/build`) with the shell, colours and dark mode of NHR Issue Reporter.
  It reads and saves through `GET`/`POST nhrrob-social-login/v1/settings`
  (`manage_options`); the secret never comes back, only whether one is set.
- A Settings link on the Plugins screen (#1), this decision log (#4).
- Hooks for an add-on: `nhrrob_social_login_signed_in`, `nhrrob_social_login_enqueue`
  and the `nhrrobSocialLogin.app` JS filter.
- Checked on the dev site in Playwright: the screen in light and dark at
  1280px and 390px (no horizontal scroll, no console errors), saving, the
  button at the top of the login form, and a whole sign-in from a comment
  form against a stand-in for Google's token endpoint: back on the post,
  logged in as a new Subscriber, the hook fired with `created: true`.

### WordPress.org prep (`wporg-prep`)

- Plugin Check clean on the files the zip holds (`wp plugin check` with low
  severity and experimental checks), and a `plugin-check.yml` workflow.
- Hand releases and the two 10up deploy workflows, from Post Insights;
  `release.yml` removed.
- `readme.txt`: five tags, Installation, a source FAQ and Screenshots.
- `.wordpress-org/`: icon and banners from `docs/wporg/`, four screenshots
  from the dev site (login form, comment form, the screen in light and dark).
- `uninstall.php` also removes sign-ins in progress (transients).
- `.gitattributes` and `.distignore` leave out docs, tests and dev files, and
  keep `package.json` and `admin/src`.

### Release on a tag

- The tag push now also makes the GitHub release (a second job in
  `deploy-on-pushing-a-new-tag.yml`), so a release is only `git tag` and
  `git push` of the tag. Robin's request, the same in every plugin.

### Submission

- The repo is public. The readme passes WordPress.org's readme validator
  (notes only: no Upgrade Notice, no donate link).
- The zip is made with `wp dist-archive . <folder>` after
  `composer install --no-dev`, and kept in Robin's "WordPress.org
  submissions" folder as `nhrrob-social-login.0.2.1.zip`.
- Not submitted: WordPress.org accepts one plugin awaiting review per
  account, and NHR Post Insights has been waiting since 2026-11-23. Submit
  this zip when that review is done; then the SVN secrets and a `trunk`
  branch.

### 0.3.0: the free roadmap (#11 to #22)

Robin asked to complete every open issue. One branch, `release-0.3.0`, one pull request.

- Providers: `includes/Providers/` with a base class and seven providers; `Jwt` for the shared token code; `Callback` for the new redirect URIs. Google's URI and meta key are unchanged.
- Profile linking, avatars, roles, redirects, block and shortcode, One Tap, allowed domains, WooCommerce, the owner's email, sign-in links by email, the verified mark: one class each, listed in `FEATURES`.
- The app: Providers (one card each), Accounts and Extras. REST takes `{ providers, settings }`.
- Found while checking: counting linked users with one `EXISTS` clause per provider joined usermeta seven times and hung; it is one `IN` on the key now. Block themes print the comment author with the Comment Author Name block, so the verified mark hooks that block too.
- Checked on the dev site (login page moved to `/access` by NHR Secure) with Playwright against stand-ins for the providers (a temporary mu-plugin for their servers, routes for their pages), 44 checks: Google from a comment form, Apple's cross-site form_post, GitHub on the callback path, profile link and unlink, sign-in links (once only), One Tap (forged signature and another browser's nonce refused), shortcode and block, the verified mark and avatar, the REST route never returning a secret and refusing editor and administrator roles, the three screens in light and dark at 1280px and 390px, no console errors.
- WooCommerce was installed on the dev site for the check (buttons in My account's login and register forms, back to the same page, Customer role for new accounts), then removed with its pages. Checkout was not opened, since it needs a cart.
- Not checked against the real providers: no client credentials on the dev site.

### Two filters for add-ons

- 0.3.0 adds `nhrrob_social_login_button_extra` (markup after the button,
  kept to labels, checkboxes and spans) and `nhrrob_social_login_start_data`
  (data kept through a sign-in, passed to `nhrrob_social_login_signed_in` as
  `data`), so a checkbox under the button can reach the sign-in it starts.

### Listing assets for 0.3.0 (#26)

- The banners said "with a Google account" and the screenshots showed the
  Google-only 0.2 screens. The banner now says "with seven providers" and
  shows all seven buttons and the sign-in link; `docs/wporg/banner.html` is
  its source, rendered with `render.mjs`.
- Six screenshots instead of four, from the dev site with sample credentials
  (all seven providers on, three linked users), with the other NHR plugins and
  10up Experience switched off while they were taken: the login form, the
  comment form with the verified mark, Providers, Accounts in dark mode,
  Extras, and "Sign-in accounts" on the profile. The sample settings, links
  and post were removed afterwards.
- The readme's screenshot captions follow; its description already covered
  0.3.0. No version change: only the listing changes.
