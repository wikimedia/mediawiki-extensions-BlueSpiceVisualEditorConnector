( () => {
	const TOOL_NAME = 've4aSwitchEditor';

	function unregisterTool() {
		if ( typeof ve !== 'undefined' && ve.ui && ve.ui.toolFactory.lookup( TOOL_NAME ) ) {
			ve.ui.toolFactory.unregister( TOOL_NAME );
		}
	}

	// Do not load VEForAll (and with it all of VisualEditor) just to remove the tool.
	// Act only if the page already uses VEForAll.
	const state = mw.loader.getState( 'ext.veforall.core' );
	if ( state && state !== 'registered' ) {
		mw.loader.using( 'ext.veforall.core' ).then( unregisterTool );
	}

	// VEForAll may also be loaded later, e.g. when a form or comment editor opens.
	// Remove the tool for further editors and hide it in the one just created.
	mw.hook( 'veForAll.targetCreated' ).add( () => {
		unregisterTool();
		$( '.oo-ui-tool-name-' + TOOL_NAME )
			.closest( '.oo-ui-toolGroup' )
			.addClass( 'oo-ui-element-hidden' );
	} );
} )();
