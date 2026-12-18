<?php

namespace BlueSpice\VisualEditorConnector\Hook\BeforePageDisplay;

use BlueSpice\Hook\BeforePageDisplay;

class AddTableStyles extends BeforePageDisplay {

	/**
	 * @inheritDoc
	 */
	protected function doProcess() {
		// Common styles for tables like contenttable, cuscosky, ... They also set the
		// padding of all wikitables (ERM28768) and are used on special pages, so they
		// are still loaded on every page.
		$this->out->addModuleStyles( 'ext.bluespice.visualEditorConnector.tables' );
		return true;
	}
}
