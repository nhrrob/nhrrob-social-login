/**
 * The "New in" card: what changed since the last update, each line with a
 * button that opens its place in the app. Closing it is kept for the user.
 */
import { useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

import api from '../api';
import { useToast } from './ToastProvider';
import { Button, Icon, Panel } from './ui';

const P = 'nhrrob-social-login-';

export default function WhatsNew( { version, card, onShow, onClose } ) {
	const toast = useToast();
	const [ closing, setClosing ] = useState( false );

	const close = () => {
		setClosing( true );
		api( '/whats-new/seen', 'POST' )
			.then( onClose )
			.catch( ( e ) => {
				setClosing( false );
				toast( e.message || String( e ), 'error' );
			} );
	};

	return (
		<Panel
			flush
			title={
				<>
					{ sprintf(
						/* translators: %s: version number. */
						__( 'New in %s', 'nhrrob-social-login' ),
						version
					) }{ ' ' }
					{ card.since && (
						<span className={ P + 'news__since' }>
							{ sprintf(
								/* translators: %s: version number. */
								__( 'Since %s', 'nhrrob-social-login' ),
								card.since
							) }
						</span>
					) }
				</>
			}
			actions={
				<button
					type="button"
					className={ P + 'iconbtn ' + P + 'news__close' }
					aria-label={ __( 'Close', 'nhrrob-social-login' ) }
					disabled={ closing }
					onClick={ close }
				>
					<Icon name="x" size={ 16 } />
				</button>
			}
		>
			<ul className={ P + 'news' }>
				{ card.lines.map( ( line, i ) => (
					<li key={ line.target }>
						<span id={ P + 'news-' + i }>{ line.text }</span>
						<Button
							small
							aria-describedby={ P + 'news-' + i }
							onClick={ () => onShow( line ) }
						>
							{ __( 'Show me', 'nhrrob-social-login' ) }
							<Icon name="arrow" size={ 14 } />
						</Button>
					</li>
				) ) }
			</ul>
		</Panel>
	);
}
