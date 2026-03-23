<?php

use MediaWiki\MediaWikiServices;

class FSDataMapHooks {

	public static function createMap( Parser $parser, ...$argv ) {
		$parserOutput = $parser->getOutput();
		$parserOutput->setExtensionData( 'fsdatamap', true );

		$html = <<<HTML
<div id="map-wrapper" style="width: 800px; height: auto; position: relative;">
  <div id="map-container" style="width: 100%; height: 100%;"></div>
</div>

<div id="menu" style="
    position: fixed;
    top: 50px;
    right: 50px;
    width: 300px;
    max-height: 400px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ccc;
    padding: 10px;
    display: none;
    z-index: 9999;     /* make sure it's on top */
"></div>

HTML;
		return [ $html, 'isHTML' => true ];
	}

	/**
	 * @param Parser $parser
	 */
	public static function onParserFirstCallInit( Parser $parser ) {
		$parser->setFunctionHook( 'fsdatamap', [ self::class, 'createMap' ] );
	}

	/**
	 * @param OutputPage $out
	 * @param ParserOutput $parserOutput
	 * @return void
	 */
	public static function onOutputPageParserOutput( OutputPage $out, ParserOutput $parserOutput ) {
		if ( $parserOutput->getExtensionData( 'fsdatamap' ) !== null ) {
			$out->addModules( [ 'ext.FSDataMap.datamap' ] );
		}
	}

}
