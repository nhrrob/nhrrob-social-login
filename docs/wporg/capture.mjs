// Takes the listing's screens on the sample site into docs/wporg/screens/
// (not in git), at 2x. render.mjs then frames them.
// Usage: SITE=http://localhost:8899 node docs/wporg/capture.mjs
// The admin's name and password are both "admin". CHROME may name a browser to use.
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const here = path.dirname( fileURLToPath( import.meta.url ) );
const out = path.join( here, 'screens' );
const { SITE, CHROME } = process.env;
const P = '.nhrrob-social-login-';
// The part of a 1440px wide screen that fills the frame's window.
const ADMIN = { x: 160, y: 32, width: 1280, height: 668 };

mkdirSync( out, { recursive: true } );
const browser = await chromium.launch( { executablePath: CHROME } );
const open = async ( width, height ) =>
	( await browser.newContext( { viewport: { width, height }, deviceScaleFactor: 2 } ) ).newPage();

const admin = await open( 1440, 752 );
await admin.goto( SITE + '/wp-login.php' );
await admin.fill( '#user_login', 'admin' );
await admin.fill( '#user_pass', 'admin' );
await Promise.all( [ admin.waitForURL( /wp-admin/ ), admin.click( '#wp-submit' ) ] );

// The listing shows the free plugin only: stop when a Pro add-on is active.
await admin.goto( SITE + '/wp-admin/plugins.php' );
const pro = await admin
	.locator( 'tr.active[data-plugin]' )
	.evaluateAll( ( rows ) => rows.map( ( row ) => row.dataset.plugin ).filter( ( file ) => /-pro\//.test( file ) ) );
if ( pro.length ) {
	throw new Error( 'Deactivate first: ' + pro.join( ', ' ) );
}

// 1, 2: a visitor, on the login page and above the comment form.
const visitor = await open( 1100, 578 );
// Below the reading progress line of the default theme.
const PAGE = { x: 0, y: 4, width: 1100, height: 574 };
// Room to scroll on short pages, and no floating search box or the profile sections above ours.
const tidy = ( page ) =>
	page.addStyleTag( { content: 'body{padding-bottom:600px!important}.is-style-sticky-bottom,#application-passwords-section,.user-sessions-wrap{display:none!important}' } );
const top = ( selector, above ) =>
	visitor.locator( selector ).first().evaluate( ( el, gap ) => {
		document.activeElement.blur();
		window.scrollTo( 0, el.getBoundingClientRect().top + window.scrollY - gap );
	}, above );
await visitor.goto( SITE + '/wp-login.php' );
await visitor.waitForTimeout( 400 ); // WordPress focuses the first field.
await tidy( visitor );
await top( '#loginform', 24 );
await visitor.screenshot( { path: path.join( out, '1.png' ), clip: PAGE } );
await visitor.goto( SITE + '/breakfast/' );
await tidy( visitor );
await top( '.wp-block-comment-template, .comment-list', 24 );
await visitor.screenshot( { path: path.join( out, '2.png' ), clip: PAGE } );

async function save( name, clip = ADMIN ) {
	await admin.mouse.move( 1436, 700 );
	await admin.evaluate( () => document.activeElement.blur() );
	await admin.waitForTimeout( 500 ); // Hover and theme transitions.
	await admin.screenshot( { path: path.join( out, name ), clip } );
}
const nav = ( name ) =>
	admin.locator( `${ P }app nav, ${ P }app aside` ).first().getByText( name, { exact: true } ).click();

// 3, 5, 4: the settings, Accounts in dark.
await admin.goto( SITE + '/wp-admin/options-general.php?page=nhrrob-social-login' );
await admin.locator( `${ P }provider` ).first().waitFor();
await admin.evaluate( ( site ) => {
	document.querySelectorAll( 'input' ).forEach( ( el ) => {
		el.value = el.value.replace( site, 'https://yoursite.com' );
	} );
}, SITE );
await save( '3.png' );
await nav( 'Extras' );
await admin.locator( `${ P }layouts` ).waitFor();
await save( '5.png' );
await nav( 'Accounts' );
await admin.getByRole( 'button', { name: /dark/i } ).first().click();
await save( '4.png' );

// 6: the profile screen.
await admin.goto( SITE + '/wp-admin/profile.php' );
await tidy( admin );
await admin.getByRole( 'heading', { name: 'Sign-in accounts' } ).evaluate( ( el ) =>
	window.scrollTo( 0, el.getBoundingClientRect().top + window.scrollY - 34 )
);
await save( '6.png', { ...ADMIN, y: 42 } ); // Below the section above ours.

await browser.close();
