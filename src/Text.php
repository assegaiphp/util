<?php

namespace Assegai\Util;

use Atatusoft\Plural\Plural;
use Stringable;

/**
 * Represents a text.
 */
class Text implements Stringable
{
  /**
   * Text constructor.
   *
   * @param string $value The text value.
   */
  public function __construct(protected string $value)
  {
    Plural::loadLanguage('en');
  }

  /**
   * Returns the length of the text.
   *
   * @return int The length of the text.
   */
  public function getLength(): int
  {
    return strlen($this->value);
  }

  /** @deprecated Use getLength() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function length(): int
  {
    return $this->getLength();
  }

  /**
   * Returns the character at the specified index.
   *
   * @param int $index The index of the character.
   * @return string|null The character at the specified index.
   */
  public function getCharacterAt(int $index): ?string
  {
    return $this->value[$index] ?? null;
  }

  /** @deprecated Use getCharacterAt() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function charAt(int $index): ?string
  {
    return $this->getCharacterAt($index);
  }

  /**
   * Returns the substring of the text.
   *
   * @param int $offset The offset. Default is 0.
   * @param int|null $length The length. Default is null.
   * @return string
   */
  public function getSubstring(int $offset = 0, ?int $length = null): string
  {
    return substr($this->value, $offset, $length);
  }

  /** @deprecated Use getSubstring() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function substring(Text|string $text, int $offset = 0, ?int $length = null): string
  {
    return $this->getSubstring($offset, $length);
  }

  /**
   * Compares this text to another text.
   *
   * @param Text|string $text The text to compare to.
   * @param bool $ignoreCase Whether to ignore the case.
   * @return int
   */
  public function compareTo(Text|string $text, bool $ignoreCase = false): int
  {
    if ($ignoreCase)
    {
      return strtolower($this->value) <=> strtolower(strval($text));
    }

    return $this->value <=> strval($text);
  }

  /**
   * Checks if the text is equal to another text.
   *
   * @param Text|string $text The text to compare to.
   * @return bool True if the text is equal to the other text, false otherwise.
   */
  public function equals(Text|string $text): bool
  {
    return $this->compareTo($text) === 0;
  }

  /**
   * Concatenates the text with another text.
   *
   * @param Text|string $text The text to concatenate.
   * @return Text The concatenated text.
   */
  public function concat(Text|string $text): Text
  {
    $this->value .= $text;

    return $this;
  }

  /**
   * Checks if the text is empty.
   *
   * @param Text|string $text The text to check.
   * @return bool True if the text is empty, false otherwise.
   */
  public function contains(Text|string $text): bool
  {
    return str_contains($this->value, $text);
  }

  /**
   * Finds the index of the given text.
   *
   * @param Text|string $text The text to find.
   * @param int $offset The offset. Default is 0.
   * @return false|int The index of the text, or false if not found.
   */
  public function getIndexOf(Text|string $text, int $offset = 0): false|int
  {
    return strpos($this->value, $text, $offset);
  }

  /** @deprecated Use getIndexOf() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function indexOf(Text|string $text, int $offset = 0): false|int
  {
    return $this->getIndexOf($text, $offset);
  }

  /**
   * Finds the last index of the given text.
   *
   * @param Text|string $text The text to find.
   * @param int $offset The offset. Default is 0.
   * @return false|int The last index of the text. False if not found.
   */
  public function getLastIndexOf(Text|string $text, int $offset = 0): false|int
  {
    return strripos($this->value, $text, $offset);
  }

  /** @deprecated Use getLastIndexOf() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function lastIndexOf(Text|string $text, int $offset = 0): false|int
  {
    return $this->getLastIndexOf($text, $offset);
  }

  /**
   * Determines whether the text is empty.
   *
   * @return bool True if the text is empty, false otherwise.
   */
  public function isEmpty(): bool
  {
    return empty($this->value);
  }

  /**
   * Determines whether the text is blank. A text is considered blank if it is empty or contains only
   * whitespace characters.
   *
   * @return bool True if the text is blank, false otherwise.
   */
  public function isBlank(): bool
  {
    return ($this->isEmpty() || preg_match('/^\s+$/', $this->value) > 0);
  }

  /**
   * Converts a camel case string to snake case.
   *
   * @param string $input The camel case string.
   * @return string The snake case string.
   */
  public static function convertCamelCaseToSnakeCase(string $input): string
  {
    $length = strlen($input);
    $word = '';
    $tokens = [];

    for ($x = 0; $x < $length; $x++)
    {
      $ch = substr($input, $x, 1);

      if (ctype_upper($ch))
      {
        $tokens[] = $word;
        $word = '';
      }

      $word .= $ch;
    }

    $tokens[] = $word;
    $output = implode('_', $tokens);

    return strtolower($output);
  }

  /** @deprecated Use convertCamelCaseToSnakeCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function camelCaseToSnakeCase(string $input): string
  {
    return self::convertCamelCaseToSnakeCase($input);
  }

  /**
   * Converts a snake case string to camel case.
   *
   * @param string $input The snake case string.
   * @return string The camel case string.
   */
  public static function convertSnakeCaseToCamelCase(string $input): string
  {
    $replacement = str_replace('_', ' ', $input);
    $buffer = ucwords($replacement);
    $output = str_replace(' ', '', $buffer);

    return lcfirst($output);
  }

  /** @deprecated Use convertSnakeCaseToCamelCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function snakeCaseToCamelCase(string $input): string
  {
    return self::convertSnakeCaseToCamelCase($input);
  }

  /**
   * Converts a camel case string to snake case.
   *
   * @param string $input The camel case string.
   * @return string The snake case string.
   */
  public static function convertPascalCaseToSnakeCase(string $input): string
  {
    $output = self::convertPascalCaseToCamelCase(input: $input);

    return self::convertCamelCaseToSnakeCase(input: $output);
  }

  /** @deprecated Use convertPascalCaseToSnakeCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function pascalCaseToSnakeCase(string $input): string
  {
    return self::convertPascalCaseToSnakeCase($input);
  }

  /**
   * Converts a snake case string to pascal case.
   *
   * @param string $input The snake case string.
   * @return string The pascal case string.
   */
  public static function convertSnakeCaseToPascalCase(string $input): string
  {
    $tokens = explode('_', $input);

    $output = array_map(function ($token) {
      return strtoupper(substr($token, 0, 1)) . strtolower(substr($token, 1));
    }, $tokens);

    return implode($output);
  }

  /** @deprecated Use convertSnakeCaseToPascalCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function snakeCaseToPascalCase(string $input): string
  {
    return self::convertSnakeCaseToPascalCase($input);
  }

  /**
   * Converts a camel case string to pascal case.
   *
   * @param string $input The camel case string.
   * @return string The pascal case string.
   */
  public static function convertPascalCaseToCamelCase(string $input): string
  {
    return lcfirst($input);
  }

  /** @deprecated Use convertPascalCaseToCamelCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function pascalCaseToCamelCase(string $input): string
  {
    return self::convertPascalCaseToCamelCase($input);
  }

  /**
   * Converts a pascal case string to snake case.
   *
   * @param string $input The pascal case string.
   * @return string The snake case string.
   */
  public static function convertCamelCaseToPascalCase(string $input): string
  {
    return ucfirst($input);
  }

  /** @deprecated Use convertCamelCaseToPascalCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function camelCaseToPascalCase(string $input): string
  {
    return self::convertCamelCaseToPascalCase($input);
  }

  /**
   * Converts a camel case string to kebab case.
   *
   * @param string $input The camel case string.
   * @return string The kebab case string.
   */
  public static function convertKebabCaseToSnakeCase(string $input): string
  {
    return str_replace('-', '_', $input);
  }

  /** @deprecated Use convertKebabCaseToSnakeCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function kebabToSnakeCase(string $input): string
  {
    return self::convertKebabCaseToSnakeCase($input);
  }

  /**
   * Converts a kebab case string to camel case.
   *
   * @param string $input The kebab case string.
   * @return string The camel case string.
   */
  public static function convertKebabCaseToCamelCase(string $input): string
  {
    $tokens = explode('-', $input);
    $output = '';

    foreach ($tokens as $index => $token)
    {
      $word = strtolower($token);
      if ($index !== 0)
      {
        $word = ucfirst($word);
      }

      $output .= $word;
    }

    return $output;
  }

  /** @deprecated Use convertKebabCaseToCamelCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function kebabToCamelCase(string $input): string
  {
    return self::convertKebabCaseToCamelCase($input);
  }

  /**
   * Converts a kebab case string to pascal case.
   *
   * @param string $input The kebab case string.
   * @return string The pascal case string.
   */
  public static function convertKebabCaseToPascalCase(string $input): string
  {
    return ucfirst(self::convertKebabCaseToCamelCase($input));
  }

  /** @deprecated Use convertKebabCaseToPascalCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public static function kebabToPascal(string $input): string
  {
    return self::convertKebabCaseToPascalCase($input);
  }

  /**
   * Returns the kebab case of this text.
   *
   * @return string The kebab case of the text.
   */
  public function convertToKebabCase(): string
  {
    $tokens = preg_split('/[\W_]/', $this->value);
    if (false === $tokens)
    {
      return '';
    }

    $output = [];

    foreach ($tokens as $token)
    {
      $output[] = strtolower($token);
    }

    return implode('-', $output);
  }

  /** @deprecated Use convertToKebabCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function kebabCase(): string
  {
    return $this->convertToKebabCase();
  }

  /**
   * Returns the snake case of the word.
   *
   * @return string The snake case of the word.
   */
  public function convertToSnakeCase(): string
  {
    $tokens = preg_split('/\W/', $this->value);
    if (false === $tokens)
    {
      return '';
    }

    $output = [];

    foreach ($tokens as $token)
    {
      $output[] = strtolower($token);
    }

    return implode('_', $output);
  }

  /** @deprecated Use convertToSnakeCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function snakeCase(): string
  {
    return $this->convertToSnakeCase();
  }

  /**
   * Returns the pascal case of the word.
   *
   * @return string The pascal case of the word.
   */
  public function convertToPascalCase(): string
  {
    return $this->pascalCase();
  }

  /** @deprecated Use convertToPascalCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function pascalCase(): string
  {
    $tokens = preg_split('/[\W_]/', $this->value);
    if (false === $tokens)
    {
      return '';
    }

    $output = [];
    foreach ($tokens as $token)
    {
      $output[] = ucfirst($token);
    }

    return implode('', $output);
  }

  /**
   * Returns the title case of the word.
   *
   * @return string
   */
  public function convertToTitleCase(): string
  {
    $tokens = preg_split('/[\W_]/', $this->value);
    if (false === $tokens)
    {
      return '';
    }

    $output = [];
    foreach ($tokens as $token)
    {
      $output[] = ucfirst($token);
    }

    return implode(' ', $output);
  }

  /** @deprecated Use convertToTitleCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function titleCase(): string
  {
    return $this->convertToTitleCase();
  }

  /**
   * Returns the camel case of the word.
   *
   * @return string The camel case of the word.
   */
  public function convertToCamelCase(): string
  {
    return lcfirst($this->convertToPascalCase());
  }

  /** @deprecated Use convertToCamelCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function camelCase(): string
  {
    return $this->convertToCamelCase();
  }

  /**
   * Returns the sentence case of the word.
   *
   * @return string The sentence case of the word.
   */
  public function convertToSentenceCase(): string
  {
    $tokens = preg_split('/[!.?]/', $this->value);
    if (false === $tokens)
    {
      return '';
    }

    $output = [];
    foreach ($tokens as $token)
    {
      $output[] = strtolower($token);
    }

    $output = implode(' ', $output);
    return ucfirst($output);
  }

  /** @deprecated Use convertToSentenceCase() instead. Scheduled for removal in Assegai Util 0.13.0. */
  public function sentenceCase(): string
  {
    return $this->convertToSentenceCase();
  }

  /**
   * Returns the plural form of the word.
   *
   * @return string The plural form of the word.
   */
  public function getPluralForm(): string
  {
    return Plural::pluralize($this->value);
  }

  /**
   * Returns the singular form of the word.
   *
   * @return string The singular form of the word.
   */
  public function getSingularForm(?string $prefixArticle = null): string
  {
    $output = Plural::singularize($this->value);
    $vowels = ['a', 'e', 'i', 'o', 'u'];

    if ($prefixArticle && in_array(strtolower($output[0]), $vowels)) {
      $output = match($prefixArticle) {
          'a' => "an ",
          'A' => "An ",
          'the' => "the ",
          'The' => "The ",
          default => "$prefixArticle "
        } . "$output";
    }

    return trim($output);
  }

  /**
   * Determines whether a string of text ends with
   *
   * @return bool True if the text ends with punctuation, false otherwise.
   */
  public function endsWithPunctuation(): bool
  {
    return (bool)preg_match('/[!?.]$/', $this->value);
  }

  /**
   * Adds terminal punctuation to given text.
   *
   * @param string $terminator The terminating punctuation. Default is '.'.
   * @return string The text with terminal punctuation.
   */
  public function terminate(string $terminator = '.'): string
  {
    if (!in_array($terminator, ['.', '!', '?']))
    {
      $terminator = '.';
    }

    return $this->endsWithPunctuation() ? $this->value : "$this->value$terminator";
  }

  /**
   * @inheritDoc
   */
  public function __toString(): string
  {
    return $this->value;
  }
}
