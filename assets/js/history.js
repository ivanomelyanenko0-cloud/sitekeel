( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		var box = event.target.closest( '.skeel-history' );
		if ( ! box ) {
			return;
		}
		var remove = event.target.closest( '.skeel-history-delete' );
		if ( remove ) {
			send( box, 'delete', remove.dataset.note );
		} else if ( event.target.closest( '.skeel-history-add' ) ) {
			add( box );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		// Enter would submit the product form around the box.
		if ( 'Enter' === event.key && 'skeel-history-text' === event.target.id ) {
			event.preventDefault();
			add( event.target.closest( '.skeel-history' ) );
		}
	} );

	function add( box ) {
		var field = box.querySelector( '#skeel-history-text' );
		if ( '' !== field.value.trim() ) {
			send( box, 'text', field.value );
		} else {
			field.focus();
		}
	}

	function send( box, key, value ) {
		var body = new FormData();
		var message = box.querySelector( '.skeel-history-message' );
		var button = box.querySelector( '.skeel-history-add' );
		body.append( 'action', 'skeel_history_note' );
		body.append( 'post', box.dataset.post );
		body.append( 'nonce', box.dataset.nonce );
		body.append( key, value );
		message.textContent = '';
		button.disabled = true;
		fetch( window.skeelHistory.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body } )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( ! result || ! result.success ) {
					throw new Error();
				}
				// Built and escaped on the server.
				box.querySelector( '.skeel-history-list' ).innerHTML = result.data.html;
				if ( 'text' === key ) {
					box.querySelector( '#skeel-history-text' ).value = '';
				}
				box.querySelector( '#skeel-history-text' ).focus();
			} )
			.catch( function () {
				message.textContent = window.skeelHistory.failed;
			} )
			.then( function () {
				button.disabled = false;
			} );
	}
} )();
