<div align="center" style="padding-bottom: 48px">
  <a href="https://assegaiphp.com/" target="blank"><img src="https://assegaiphp.com/images/logos/logo-cropped.png" width="200" alt="AssegaiPHP Logo"></a>
</div>

<p align="center">
  <a href="https://github.com/assegaiphp/util/releases"><img alt="Latest release" src="https://img.shields.io/github/v/release/assegaiphp/util?display_name=tag&sort=semver&style=flat-square"></a>
  <a href="https://github.com/assegaiphp/util/actions/workflows/php.yml"><img alt="Tests" src="https://img.shields.io/github/actions/workflow/status/assegaiphp/util/php.yml?branch=main&label=tests&style=flat-square"></a>
  <img alt="PHP 8.4+" src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white">
  <a href="https://github.com/assegaiphp/util/blob/main/LICENSE"><img alt="License" src="https://img.shields.io/github/license/assegaiphp/util?style=flat-square"></a>
  <img alt="Status active" src="https://img.shields.io/badge/status-active-10b981?style=flat-square">
</p>

# AssegaiPHP Util

<p align="center">Focused array, text, path, and naming helpers used across AssegaiPHP.</p>

`assegaiphp/util` contains lightweight utilities shared by the framework and its tooling. It can also be installed independently in PHP 8.4 applications.

## Requirements

- PHP 8.4 or newer

## Installation

```bash
composer require 'assegaiphp/util:~0.11.0'
```

## Usage

```php
use Assegai\Util\ArrayUtil;

$values = [1, 2, 3, 4, 5];

if (ArrayUtil::contains(3, $values)) {
  // The value is present.
}
```

The package also exposes `Text` and `Path` helpers plus shared naming functions loaded through Composer.

## Updating method calls

The deprecated names remain callable through 0.12.x and are scheduled for
removal in 0.13.0. Update your calls by hand. For `getSubstring()`, pass only
the offset and optional length. For example, `(new Text('Blue sky'))->getSubstring(5)`
returns `'sky'`. The old `substring()` method ignored its first argument.

| Class | Deprecated | Replacement |
| --- | --- | --- |
| `Path` | `basename()` | `getBasename()` |
| `Path` | `dirname()` | `getDirectoryName()` |
| `Path` | `extension()` | `getExtension()` |
| `Path` | `delimiter()` | `getDirectorySeparator()` |
| `Path` | `sep()` | `getPathSeparator()` |
| `Path` | `posix()` | `createPosixFileInfo()` |
| `Path` | `windows()` | `convertToWindowsPath()` |
| `Path` | `relative()` | `getRelativePath()` |
| `Text` | `length()` | `getLength()` |
| `Text` | `charAt()` | `getCharacterAt()` |
| `Text` | `substring()` | `getSubstring()` |
| `Text` | `indexOf()` | `getIndexOf()` |
| `Text` | `lastIndexOf()` | `getLastIndexOf()` |
| `Text` | `camelCaseToSnakeCase()` | `convertCamelCaseToSnakeCase()` |
| `Text` | `snakeCaseToCamelCase()` | `convertSnakeCaseToCamelCase()` |
| `Text` | `pascalCaseToSnakeCase()` | `convertPascalCaseToSnakeCase()` |
| `Text` | `snakeCaseToPascalCase()` | `convertSnakeCaseToPascalCase()` |
| `Text` | `pascalCaseToCamelCase()` | `convertPascalCaseToCamelCase()` |
| `Text` | `camelCaseToPascalCase()` | `convertCamelCaseToPascalCase()` |
| `Text` | `kebabToSnakeCase()` | `convertKebabCaseToSnakeCase()` |
| `Text` | `kebabToCamelCase()` | `convertKebabCaseToCamelCase()` |
| `Text` | `kebabToPascal()` | `convertKebabCaseToPascalCase()` |
| `Text` | `kebabCase()` | `convertToKebabCase()` |
| `Text` | `snakeCase()` | `convertToSnakeCase()` |
| `Text` | `pascalCase()` | `convertToPascalCase()` |
| `Text` | `titleCase()` | `convertToTitleCase()` |
| `Text` | `camelCase()` | `convertToCamelCase()` |
| `Text` | `sentenceCase()` | `convertToSentenceCase()` |
| `ArrayUtil` | `inArray()` | `contains()` |

## Contributing

For contribution and pull request conventions, see [Commit and PR Guidelines](./docs/commit-and-pr-guidelines.md).

## License

AssegaiPHP Util is [MIT licensed](LICENSE).
