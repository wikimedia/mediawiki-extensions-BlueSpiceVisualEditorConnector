<?php

namespace BlueSpice\VisualEditorConnector\Hook;

use BlueSpice\VisualEditorConnector\ColorMapper;
use MediaWiki\Hook\ParserAfterTidyHook;
use MediaWiki\Output\Hook\OutputPageBeforeHTMLHook;

/**
 * Adds the styles for the text and background colour classes of VisualEditor
 * (ext.bluespice.visualEditorConnector.colors) only where the HTML uses them.
 *
 * - ParserAfterTidy: adds the module to the ParserOutput, so it is also part of
 *   API parse results (e.g. after saving in VisualEditor, previews)
 * - OutputPageBeforeHTML: covers page views of parser cache entries created before
 *   this change
 */
class ColorStyles implements ParserAfterTidyHook, OutputPageBeforeHTMLHook {

	public const MODULE = 'ext.bluespice.visualEditorConnector.colors';

	/**
	 * @inheritDoc
	 */
	public function onParserAfterTidy( $parser, &$text ) {
		if ( static::usesColorClasses( $text ) ) {
			$parser->getOutput()->addModuleStyles( [ static::MODULE ] );
		}
	}

	/**
	 * @inheritDoc
	 */
	public function onOutputPageBeforeHTML( $out, &$text ) {
		if ( static::usesColorClasses( $text ) ) {
			$out->addModuleStyles( [ static::MODULE ] );
		}
	}

	/**
	 * @param string $html
	 * @return bool
	 */
	public static function usesColorClasses( string $html ): bool {
		if ( !str_contains( $html, 'col-' ) ) {
			return false;
		}
		$names = array_map(
			static fn ( string $class ) => preg_quote( $class, '/' ),
			array_keys( ColorMapper::COLORS )
		);
		// Exact class names, so Bootstrap grid classes like "col-md-6" do not match
		$regex = '/\sclass=[\'"](?:[^\'"]*\s)?(?:' . implode( '|', $names ) . ')(?:-bg)?[\s\'"]/';
		return (bool)preg_match( $regex, $html );
	}
}
