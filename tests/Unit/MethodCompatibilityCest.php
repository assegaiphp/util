<?php

namespace Tests\Unit;

use Assegai\Util\ArrayUtil;
use Assegai\Util\Path;
use Assegai\Util\Text;
use Tests\Support\UnitTester;

class MethodCompatibilityCest
{
  public function testArrayMembership(UnitTester $I): void
  {
    $I->assertTrue(ArrayUtil::contains(needle: 1, haystack: ['1']));
    $I->assertTrue(ArrayUtil::inArray(needle: 1, haystack: ['1']));
    $I->assertFalse(ArrayUtil::contains('missing', []));
    $I->assertFalse(ArrayUtil::inArray('missing', []));
  }

  public function testPathsAndSeparators(UnitTester $I): void
  {
    $path = 'assets' . DIRECTORY_SEPARATOR . 'logo.svg';
    $I->assertSame('logo.svg', Path::getBasename(path: $path));
    $I->assertSame('assets', Path::getDirectoryName(path: $path));
    $I->assertSame('svg', Path::getExtension(path: $path));
    $I->assertSame(DIRECTORY_SEPARATOR, Path::getDirectorySeparator());
    $I->assertSame(PATH_SEPARATOR, Path::getPathSeparator());
    $I->assertSame($path, Path::createPosixFileInfo(path: $path)->getPathname());
    $I->assertSame('assets\\logo.svg', Path::convertToWindowsPath(path: $path));
    $I->assertSame('..', Path::getRelativePath(from: $path, to: 'assets'));
  }

  public function testTextOffsetsAndNamedArguments(UnitTester $I): void
  {
    $text = new Text('Hello hello');
    $I->assertSame(11, $text->getLength());
    $I->assertSame($text->length(), $text->getLength());
    $I->assertSame('o', $text->getCharacterAt(index: -1));
    $I->assertSame($text->charAt(index: 1), $text->getCharacterAt(index: 1));
    $I->assertNull($text->getCharacterAt(index: 90));
    $I->assertSame('el', $text->getSubstring(offset: 1, length: 2));
    $I->assertSame('el', $text->substring(text: 'other', offset: 1, length: 2));
    $I->assertSame('hello', $text->getSubstring(offset: -5));
    $I->assertSame('Hello hello', $text->getSubstring());
    $I->assertSame(0, $text->getIndexOf(text: 'Hello'));
    $I->assertSame(6, $text->getLastIndexOf(text: 'HELLO'));
    $I->assertSame($text->indexOf('e', 2), $text->getIndexOf(text: 'e', offset: 2));
    $I->assertSame($text->lastIndexOf('o', 2), $text->getLastIndexOf(text: 'o', offset: 2));
    $I->assertFalse($text->getIndexOf('absent'));
    $I->assertFalse($text->getLastIndexOf('absent'));
  }

  public function testCaseConversions(UnitTester $I): void
  {
    $text = new Text('blue sky');
    foreach ([
      ['kebabCase', 'convertToKebabCase', 'blue-sky'],
      ['snakeCase', 'convertToSnakeCase', 'blue_sky'],
      ['pascalCase', 'convertToPascalCase', 'BlueSky'],
      ['titleCase', 'convertToTitleCase', 'Blue Sky'],
      ['camelCase', 'convertToCamelCase', 'blueSky'],
      ['sentenceCase', 'convertToSentenceCase', 'Blue sky'],
    ] as [$old, $new, $expected]) {
      $I->assertSame($expected, $text->$new());
      $I->assertSame($expected, $text->$old());
    }
    $I->assertSame('blue sky', (string) $text);
  }

  public function testStaticConversions(UnitTester $I): void
  {
    foreach ([
      ['camelCaseToSnakeCase', 'convertCamelCaseToSnakeCase', 'blueSky', 'blue_sky'],
      ['snakeCaseToCamelCase', 'convertSnakeCaseToCamelCase', 'blue_sky', 'blueSky'],
      ['pascalCaseToSnakeCase', 'convertPascalCaseToSnakeCase', 'BlueSky', 'blue_sky'],
      ['snakeCaseToPascalCase', 'convertSnakeCaseToPascalCase', 'blue_sky', 'BlueSky'],
      ['pascalCaseToCamelCase', 'convertPascalCaseToCamelCase', 'BlueSky', 'blueSky'],
      ['camelCaseToPascalCase', 'convertCamelCaseToPascalCase', 'blueSky', 'BlueSky'],
      ['kebabToSnakeCase', 'convertKebabCaseToSnakeCase', 'blue-sky', 'blue_sky'],
      ['kebabToCamelCase', 'convertKebabCaseToCamelCase', 'blue-sky', 'blueSky'],
      ['kebabToPascal', 'convertKebabCaseToPascalCase', 'blue-sky', 'BlueSky'],
    ] as [$old, $new, $input, $expected]) {
      $I->assertSame($expected, Text::$new(input: $input));
      $I->assertSame($expected, Text::$old(input: $input));
    }
  }

  public function testLegacyPascalCaseOverride(UnitTester $I): void
  {
    $text = new class('blue sky') extends Text {
      public function pascalCase(): string
      {
        return 'CustomText';
      }
    };

    $I->assertSame('CustomText', $text->convertToPascalCase());
    $I->assertSame('customText', $text->convertToCamelCase());
    $I->assertSame('customText', $text->camelCase());
  }
}
