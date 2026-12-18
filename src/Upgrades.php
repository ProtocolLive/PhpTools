<?php
//Protocol Corporation Ltda.
//https://github.com/ProtocolLive/PhpTools
//2026.12.18.00

/**
 * Date and strtotime union
 * @param string|int $Date Default value: time(). The optional timestamp parameter is an integer Unix timestamp that defaults to the current local time if a timestamp is not given.
 */
function Dates(
  string $Format,
  string|int|null $Date = null
):string{
  if(is_string($Date)):
    $Date = strtotime($Date);
  endif;
  return date($Format, $Date);
}

/**
 * Gets a specific external variable by name and optionally filters it
 * @param string $VarName Name of a variable to get.
 * @param FilterSanitize|FilterValidate $Filter The ID of the filter to apply. The Types of filters manual page lists the available filters. If omitted, FILTER_DEFAULT will be used, which is equivalent to FILTER_UNSAFE_RAW. This will result in no filtering taking place by default.
 * @param array|int $Options Associative array of options or bitwise disjunction of flags. If filter accepts options, flags can be provided in "flags" field of array.
 * @return mixed Value of the requested variable on success, false if the filter fails, or null if the VarName variable is not set. If the flag FILTER_NULL_ON_FAILURE is used, it returns false if the variable is not set and null if the filter fails.
 * @link https://www.php.net/filter-input
 */
function FilterInput(
  FilterFrom $Type,
  string $VarName,
  FilterSanitize|FilterValidate $Filter = FilterValidate::DefaultRaw,
  array|int $Options = 0,
  bool $Trim = false,
  bool $BlankNull = false,
  bool $CommaToDot = false
):mixed{
  $filter = $Filter;
  if($filter === FilterValidate::IntPositive
  or $filter === FilterValidate::Id
  or $filter === FilterValidate::Day
  or $filter === FilterValidate::Month):
    $filter = FilterValidate::Int;
  elseif($filter === FilterValidate::FloatPositive):
    $filter = FilterValidate::Float;
  endif;

  if($CommaToDot):
    if($Type === FilterFrom::Get):
      $value = $_GET[$VarName];
    elseif($Type === FilterFrom::Post):
      $value = $_POST[$VarName];
    elseif($Type === FilterFrom::Cookie):
      $value = $_COOKIE[$VarName];
    elseif($Type === FilterFrom::Server):
      $value = $_SERVER[$VarName];
    elseif($Type === FilterFrom::Env):
      $value = $_ENV[$VarName];
    endif;
    $value = str_replace(',', '.', $value);
    $return = filter_var(
      $value,
      $filter->value,
      $Options
    );
  else:
    $return = filter_input(
      $Type->value,
      $VarName,
      $filter->value,
      $Options
    );
  endif;

  if($return === null):
    return null;
  endif;

  if($Filter === FilterValidate::Id
  and $return <= 0):
    return false;
  endif;
  if((
    $Filter === FilterValidate::IntPositive
    or $Filter === FilterValidate::FloatPositive)
  and $return < 0):
    return false;
  endif;
  if($Filter === FilterValidate::Day
  and $return < 1
  and $return > 31):
    return false;
  endif;
  if($Filter === FilterValidate::Month
  and $return < 1
  and $return > 12):
    return false;
  endif;

  if($Trim):
    $return = trim($return);
  endif;
  if($BlankNull):
    $return = BlankNull($return);
  endif;

  return $return;
}

/**
 * Filters a variable with a specified filter
 * @var mixed $Value Value to filter. Note that scalar values are converted to string internally before they are filtered.
 * @var FilterSanitize|FilterValidate $Filter The ID of the filter to apply. The Types of filters manual page lists the available filters. If omitted, FILTER_DEFAULT will be used, which is equivalent to FILTER_UNSAFE_RAW. This will result in no filtering taking place by default.
 * @var array|int $Options Associative array of options or bitwise disjunction of flags. If filter accepts options, flags can be provided in "flags" field of array. For the "callback" filter, callable type should be passed. The callback must accept one argument, the value to be filtered, and return the value after filtering/sanitizing it.
 * @return mixed Returns the filtered data, or false if the filter fails.
 * @link https://www.php.net/filter-var
 */
function FilterVar(
  mixed $Value,
  FilterSanitize|FilterValidate|null $Filter = null,
  array|int $Options = 0
):mixed{
  $filter = $Filter;
  if($filter === FilterValidate::IntPositive
  or $filter === FilterValidate::Id
  or $filter === FilterValidate::Day
  or $filter === FilterValidate::Month):
    $filter = FilterValidate::Int;
  elseif($filter === FilterValidate::FloatPositive):
    $filter = FilterValidate::Float;
  endif;

  $return = filter_var(
    $Value,
    $filter->value ?? FILTER_DEFAULT,
    $Options
  );

  if($Filter === FilterValidate::Id
  and $return <= 0):
    return false;
  endif;
  if((
    $Filter === FilterValidate::IntPositive
    or $Filter === FilterValidate::FloatPositive)
  and $return < 0):
    return false;
  endif;
  if($Filter === FilterValidate::Day
  and $return < 1
  and $return > 31):
    return false;
  endif;
  if($Filter === FilterValidate::Month
  and $return < 1
  and $return > 12):
    return false;
  endif;

  return $return;
}

function JsonDecodeSelf(
  string &$json,
  bool|null $associative = null,
  int $depth = 512,
  int $flags = 0
):void{
  $json = json_decode($json, $associative, $depth, $flags);
}

/**
 * Makes directory
 * @param string $Directory The directory path. Tip: A URL can be used as a filename with this function if the fopen wrappers have been enabled. See fopen() for more details on how to specify the filename. See the Supported Protocols and Wrappers for links to information about what abilities the various wrappers have, notes on their usage, and information on any predefined variables they may provide.
 * @param int $Permissions The permissions are 0755 by default. For more information on permissions, read the details on the chmod() page. Note: Permissions is ignored on Windows. Note that you probably want to specify the permissions as an octal number, which means it should have a leading zero. The permissions is also modified by the current umask, which you can change using umask().
 * @param bool $Recursive If true, then any parent directories to the directory specified will also be created, with the same permissions.
 * @return bool Returns true on success or false on failure. Note: If the directory to be created already exists, that is considered an error and false will still be returned.
 * @link https://www.php.net/mkdir
 */
function MkDir2(
  string $Directory,
  int $Permissions = 0755,
  bool $Recursive = true
):bool{
  if(is_dir($Directory)):
    return false;
  endif;
  return mkdir($Directory, $Permissions, $Recursive);
}

/**
 * No timezone involved. Dont work with maths
 */
function Str2Time(
  string $DateTime
):int|bool{
  return strtotime('1970-01-01' . $DateTime . ' UTC', 0);
}

/**
 * Strip whitespace (or other characters) from the beginning and end of a string
 * @param string|null $String The string that will be trimmed.
 * @param string $Characters Optionally, the stripped characters can also be specified using the charlist parameter. Simply list all characters that you want to be stripped. With .. you can specify a range of characters.
 * @return string The trimmed string.
 * @link https://php.net/manual/en/function.trim.php
 */
function Trim2(
  string|null $String,
  string $Characters = "\n\r\t\v\0"
):string{
  return trim($String ?? '', $Characters);
}