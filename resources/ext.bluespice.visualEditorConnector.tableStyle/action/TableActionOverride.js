var orig = ve.ui.TableAction.prototype.create; // eslint-disable-line no-var

ve.ui.TableAction.prototype.create = function ( options ) {
	const optionsDialog = new bs.vec.ui.dialog.CreateTableOptions(),
		surfaceModel = ve.init.target.surface.getModel(),
		// Unlike a selection, a fragment follows the changes made while the dialog is open,
		// e.g. by other users who edit the page at the same time
		preselection = surfaceModel.getFragment();

	const windowManager = new OO.ui.WindowManager();
	$( document.body ).append( windowManager.$element );
	windowManager.addWindows( [ optionsDialog ] );
	windowManager.openWindow( optionsDialog ).closed.done( ( data ) => {
		if ( !data ) {
			return;
		}
		if ( !data.hasOwnProperty( 'action' ) ) {
			return;
		}
		if ( data.action !== 'save' ) {
			return;
		}
		options.cols = parseInt( data.cols );
		options.rows = parseInt( data.rows );
		options.attributes = ve.extendObject( {}, options.attributes, {
			tablewidth: bs.ui.plugin.TableWidth.DEFAULT_WIDTH
		} );
		surfaceModel.setSelection( preselection.getSelection() );
		return orig.call( this, options );
	} );
};
