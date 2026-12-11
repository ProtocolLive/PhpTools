<?php
/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/PhpTools
 * @version 2026.12.11.00
 * @php-min-ver 8.2
 */

function AccentInsensitive(
  string $Text
):string{
  $Text = Normalizer::normalize($Text, Normalizer::NFD);
  return preg_replace('/[\x{0300}-\x{036F}]/u', '', $Text);;
}

function ArgV():void{
  if($_SERVER['argc'] ?? 0 === 0):
    return;
  endif;
  $temp = array_slice($_SERVER['argv'], 1);
  $temp = implode('&', $temp);
  parse_str($temp, $temp);
  $_SERVER = array_merge($_SERVER, $temp);
}

function ArrayDefrag(
  array &$Array
):array{
  return $Array = array_values($Array);
}

function base64url_decode(
  string $Data
):string{
  return base64_decode(str_replace(['-', '_'], ['+', '/'], $Data));
}

function BlankNull(
  string|null $Var
):string|null{
  return empty($Var) ? null : $Var;
}

/**
 * Cross-site request forgery token generation
 * @param bool $Check If for check the token sended
 * @param bool $Form Create the form element
 * @return string|false If $Check is true, return bool for token check. If $Form is true, return the form element. False otherwise
 */
function Csrf(
  bool $Check = false,
  bool $Form = false,
  bool $Get = false,
  int $Id = 0
):string|false{
  if($Form):
    $_SESSION['Csrf' . $Id] = sha1(uniqid());
    return '<input type="hidden" name="csrf" value="' . $_SESSION['Csrf' . $Id] . '">';
  endif;
  if($Get):
    return $_SESSION['Csrf' . $Id] = sha1(uniqid());
  endif;
  if($Check):
    if(isset($_SESSION['Csrf' . $Id]) === false):
      error_log('CSRF token not created');
      return false;
    endif;
    $temp = FilterInput(FilterFrom::Post, 'csrf', FilterValidate::Regex, [
      'options' => [ 'regexp' => '/\b[0-9a-fA-F]{40,40}\b/']
    ]);
    if(empty($temp)):
      $temp = FilterInput(FilterFrom::Get, 'csrf', FilterValidate::Regex, [
        'options' => [ 'regexp' => '/\b[0-9a-fA-F]{40,40}\b/']
      ]);
      if(empty($temp)):
        error_log('CSRF token not valid');
        return false;
      endif;
    endif;
    $session = $_SESSION['Csrf' . $Id];
    unset($_SESSION['Csrf' . $Id]);
    unset($_POST['csrf' . $Id]);
    unset($_GET['csrf' . $Id]);
    return $session === $temp;
  endif;
  return false;
}

/**
 * Add or subtract and format dates
 * @param string|int $Date Default value: time(). The optional timestamp parameter is an integer Unix timestamp that defaults to the current local time if a timestamp is not given.
 */
function DateMath(
  string $Math,
  string $Format = '',
  string|int|null $Date = null,
  bool $Timezone = true
):string|int{
  if(empty($Format)):
    return strtotime($Math, $Date);
  endif;
  if(is_string($Date)):
    $Date = strtotime($Date);
  endif;
  if($Timezone):
    return date($Format, strtotime($Math, $Date));
  endif;
  return gmdate($Format, strtotime($Math, $Date));
}

/**
 * Use Dates with date parts as arguments using the enum DateType. See Dates for more information
 * @param DateType ...$Args DateType enum arguments
 */
function DatesEnum(
  string $Separator = '',
  string|int|null $Date = null,
  DateType ...$Args
):string|WeekDay{
  if(empty($Separator)
  and ($Args[0] ?? $Args['Args']) === DateType::Week):
    return Weekday::from(date(DateType::Week->value, $Date));
  endif;
  foreach($Args as &$arg):
    $arg = $arg->value;
  endforeach;
  return Dates(implode($Separator, $Args), $Date);
}

function DetectEol(
  string $Text
):Eol{
  if(str_contains($Text, Eol::Crlf->value)):
    return Eol::Crlf;
  endif;
  return Eol::Lf;
}

function Equals(
  string $Text1,
  string $Text2
):bool{
  $Text1 = AccentInsensitive($Text1);
  $Text2 = AccentInsensitive($Text2);
  return strcasecmp($Text1, $Text2) === 0;
}

function ExplodeLines(
  string $Text
):array{
  if(DetectEol($Text) === Eol::Lf):
    return explode(Eol::Lf->value, $Text);
  endif;
  return explode(Eol::Crlf->value, $Text);
}

/**
 * Convert function to string
 */
function F2s(
  \Closure $Function
):string{
  $Function = new \ReflectionFunction($Function);
  $return = '';
  $temp = $Function->getNamespaceName();
  if($temp !== ''):
    $return = $temp . '\\';
  endif;
  $temp = $Function->getClosureScopeClass();
  if($temp instanceof ReflectionClass):
    $temp = $temp->getName();
    if($temp !== ''):
      $return .= $temp . '::';
    endif;
  endif;
  $return .= $Function->getName();
  return $return;
}

function FloatInt(
  string $Val
):int{
  $Val = str_replace(',', '.', $Val);
  $Val = floatval($Val);
  $Val = number_format($Val, 2, '.', '');
  return str_replace('.', '', $Val);
}

function GlobRecursive(
  string $Dir,
  int $Flags = 0
):array{
  $files = [];
  foreach(glob($Dir . '/*', $Flags) as $file):
    if(is_dir($file)):
      $files = array_merge($files, GlobRecursive($file, $Flags));
    else:
      $files[] = $file;
    endif;
  endforeach;
  return $files;
}

function HashDir(
  string $Algo,
  string $Dir
):array{
  $hash = [];
  foreach(glob($Dir . '/*') as $file):
    if(is_dir($file)):
      $hash += HashDir($Algo, $file);
    else:
      $hash[$file] = hash_file($Algo, $file);
    endif;
  endforeach;
  return $hash;
}

function json_load(
  string $filename,
  bool $assoc = false,
  int $depth = 512
):object|array|null{
  return json_decode(file_get_contents($filename), $assoc, $depth);
}

function json_save(
  string $filename,
  mixed $value,
  int $flags = 0,
  int $options = 0,
  int $depth = 512
):int{
  return file_put_contents($filename, json_encode($value, $options, $depth), $flags);
}

function Money(
  int|float|null $Val = 0,
  string $Localization = 'pt-br',
  string $Currency = 'BRL'
):string{
  return numfmt_format_currency(
    numfmt_create($Localization, NumberFormatter::CURRENCY),
    str_contains($Val, '.') ? $Val : $Val / 100,
    $Currency
  );
}

function Number(
  int $N,
  int $Precision,
  string $Localization = 'pt-br'
):string{
  $temp = new NumberFormatter($Localization, NumberFormatter::DECIMAL);
  $temp->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $Precision);
  return $temp->format($N);
}

function PrintIfSet(
  mixed &$Var,
  string|null $Content = null,
  string|null $Else = null
):void{
  if(isset($Var) and $Var !== null):
    if($Content === null):
      print $Var;
    else:
      print $Content;
    endif;
  else:
    print $Else;
  endif;
}

function Std2Class(
  stdClass $From,
  object $To
):void{
  foreach($From as $Key => $Value):
    $To->{$Key} = $Value;
  endforeach;
}

function StrInt(
  string $Number
):string{
  $Map = ['p', 'q', 'w', 'e', 'r', 't', 'y', 'u', 'i', 'o', '/' => 'm'];
  $Number = strtolower($Number);
  foreach($Map as $Key => $Value):
    $Number = str_replace($Value, $Key, $Number);
  endforeach;
  return $Number;
}

function Uuid(
  string $Data
):string{
  assert(strlen($Data) === 16);
  $Data[6] = chr(ord($Data[6]) & 0x0f | 0x40); // set version to 0100
  $Data[8] = chr(ord($Data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
  return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($Data), 4));
}