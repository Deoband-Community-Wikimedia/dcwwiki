// Closes the account and tools menus on Escape or a click elsewhere.
( function () {
	function close( keep ) {
		document.querySelectorAll( 'details.dcw-menu[open]' ).forEach( function ( menu ) {
			if ( menu !== keep ) {
				menu.open = false;
			}
		} );
	}
	document.addEventListener( 'click', function ( event ) {
		close( event.target.closest( 'details.dcw-menu' ) );
	} );
	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			close( null );
		}
	} );
}() );
