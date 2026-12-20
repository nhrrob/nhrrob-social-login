// Renders the WordPress.org icon, banners and framed screenshots into
// .wordpress-org/. Needs Playwright: node docs/wporg/render.mjs
// The screens come from capture.mjs. CHROME may name a browser to use.
import { chromium } from 'playwright';
import { existsSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
import path from 'node:path';

const here = path.dirname( fileURLToPath( import.meta.url ) );
const out = path.join( here, '..', '..', '.wordpress-org' );
const url = ( file ) => pathToFileURL( path.join( here, file ) ).href;
const ADMIN = 'wp-admin › Settings › Social Login';

// In the order of == Screenshots == in readme.txt.
const SCREENS = [
	[ 'Log In with One Click', 'Seven providers, or a sign-in link by email. No password to remember.', 'yoursite.com/wp-login.php' ],
	[ 'Comment Without Filling In a Form', 'Readers sign in and come back to the same post.', 'yoursite.com/breakfast' ],
	[ 'Seven Providers, Each with a Switch', 'The card shows the address to register and links to the provider.', ADMIN ],
	[ 'You Decide Who Gets an Account', 'New users, their role, and where they go next. Light or dark.', ADMIN ],
	[ 'Pick How the Buttons Look', 'Full-width buttons, a row of icons, or let the plugin choose.', ADMIN ],
	[ 'Users Link Their Own Accounts', 'On the profile screen, and they can unlink them any time.', 'wp-admin › Profile' ],
];

const browser = await chromium.launch( { executablePath: process.env.CHROME } );

async function shoot( file, selector, name, deviceScaleFactor, fill ) {
	const page = await browser.newPage( {
		viewport: { width: 1600, height: 800 },
		deviceScaleFactor,
	} );
	await page.goto( url( file ) );
	if ( fill ) {
		await page.evaluate( async ( [ title, line, address, src ] ) => {
			document.querySelector( 'h1' ).textContent = title;
			document.querySelector( 'p' ).textContent = line;
			document.querySelector( '.bar span' ).textContent = address;
			const img = document.querySelector( 'img' );
			img.src = src;
			await img.decode();
		}, fill );
	}
	await page.evaluate( () => document.fonts.ready );
	await page
		.locator( selector )
		.screenshot( { path: path.join( out, name ), omitBackground: true } );
	await page.close();
}

const jobs = [
	shoot( 'icon.html', '.icon', 'icon-128x128.png', 0.5 ),
	shoot( 'icon.html', '.icon', 'icon-256x256.png', 1 ),
	shoot( 'banner.html', '.banner', 'banner-772x250.png', 1 ),
	shoot( 'banner.html', '.banner', 'banner-1544x500.png', 2 ),
];
SCREENS.forEach( ( text, index ) => {
	const screen = `screens/${ index + 1 }.png`;
	if ( existsSync( path.join( here, screen ) ) ) {
		jobs.push( shoot( 'frame.html', '.frame', `screenshot-${ index + 1 }.png`, 2, [ ...text, url( screen ) ] ) );
	} else {
		console.warn( `No ${ screen }: run capture.mjs first. Its screenshot is unchanged.` );
	}
} );
await Promise.all( jobs );
await browser.close();
