<?php

namespace BlueSpice\VisualEditorConnector\Tests\Hook;

use BlueSpice\VisualEditorConnector\Hook\ColorStyles;
use MediaWiki\Output\OutputPage;
use MediaWiki\Parser\Parser;
use MediaWiki\Parser\ParserOutput;

/**
 * @covers \BlueSpice\VisualEditorConnector\Hook\ColorStyles
 */
class ColorStylesTest extends \MediaWikiUnitTestCase {

	/**
	 * @return array
	 */
	public static function provideHtml(): array {
		return [
			'text colour' => [ '<p>A <span class="col-red">red</span> word</p>', true ],
			'background colour' => [ '<table><tr><td class="col-blue-light-bg">1</td></tr></table>', true ],
			'among other classes' => [ "<span class='x col-grey-dark y'>a</span>", true ],
			'no colour' => [ '<p>Some text</p>', false ],
			'bootstrap grid' => [ '<div class="col-md-6 col-12">a</div>', false ],
			'unknown colour' => [ '<span class="col-pink">a</span>', false ],
			'prefix of a colour' => [ '<span class="col-blue-darkest">a</span>', false ],
			'text only' => [ '<p>Use the class col-red for red text.</p>', false ],
		];
	}

	/**
	 * @dataProvider provideHtml
	 * @param string $html
	 * @param bool $expected
	 */
	public function testUsesColorClasses( string $html, bool $expected ) {
		$this->assertSame( $expected, ColorStyles::usesColorClasses( $html ) );
	}

	public function testOnOutputPageBeforeHTML() {
		$out = $this->createMock( OutputPage::class );
		$out->expects( $this->once() )
			->method( 'addModuleStyles' )
			->with( [ ColorStyles::MODULE ] );
		$text = '<span class="col-red">a</span>';
		( new ColorStyles() )->onOutputPageBeforeHTML( $out, $text );

		$out = $this->createMock( OutputPage::class );
		$out->expects( $this->never() )->method( 'addModuleStyles' );
		$text = '<p>a</p>';
		( new ColorStyles() )->onOutputPageBeforeHTML( $out, $text );
	}

	public function testOnParserAfterTidy() {
		$parserOutput = $this->createMock( ParserOutput::class );
		$parserOutput->expects( $this->once() )
			->method( 'addModuleStyles' )
			->with( [ ColorStyles::MODULE ] );
		$parser = $this->createMock( Parser::class );
		$parser->method( 'getOutput' )->willReturn( $parserOutput );
		$text = '<td class="col-green-bg">a</td>';
		( new ColorStyles() )->onParserAfterTidy( $parser, $text );
	}
}
