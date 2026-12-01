<?php

namespace MediaWiki\Extension\AccessibilityToolbar\Tests;

use MediaWikiUnitTestCase;

/**
 * Every message a reader sees is in the language of the page around it.
 * The menu sets no `lang` on its labels, so a Hebrew gloss inside an
 * Arabic or Russian label is read by a screen reader in the wrong voice
 * (WCAG 3.1.2).
 *
 * @coversNothing
 */
class I18nLanguageTest extends MediaWikiUnitTestCase {

	/**
	 * Keys that hold a page name, not text shown to the reader.
	 */
	private const NON_DISPLAY_KEYS = [
		'a11ytoolbar-statement-page',
	];

	public static function provideLanguages(): array {
		return [
			'ar' => [ 'ar' ],
			'en' => [ 'en' ],
			'ru' => [ 'ru' ],
		];
	}

	/**
	 * @dataProvider provideLanguages
	 */
	public function testNoHebrewInNonHebrewMessages( string $lang ): void {
		$path = dirname( __DIR__, 3 ) . "/i18n/$lang.json";
		$messages = json_decode( file_get_contents( $path ), true );
		$this->assertIsArray( $messages, "$lang.json parses" );
		unset( $messages['@metadata'] );

		foreach ( $messages as $key => $text ) {
			if ( in_array( $key, self::NON_DISPLAY_KEYS, true ) ) {
				continue;
			}
			$this->assertDoesNotMatchRegularExpression(
				'/[\x{0590}-\x{05FF}]/u',
				$text,
				"$lang.json: $key contains Hebrew letters"
			);
		}
	}
}
