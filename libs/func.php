<?php

//vrati aktualni datum v mysql formatu.
function now() {
  return date("Y-m-d H:i:s");
}

function sanitize($s, $type) {
  $pattern = array(
  	'alphanum' => '/\w+/i',
  	'file-id' => '/[\w\._-]+/i',
  );
  if (!isset($pattern[$type])) throw new Exception("Unknown type '$type'");
  $s= preg_match($pattern[$type], $s, $matches);
  return $matches[0] ?? null;
}

/** Return true if $path is a relative path which cannot escape its base directory. */
function is_safe_path($path) {
  $path = str_replace("\\", "/", (string)$path);
  if ($path === '' or $path[0] == '/' or strpos($path, ':') !== false or strpos($path, "\0") !== false) {
    return false;
  }
  return !in_array('..', explode('/', $path), true);
}

?>
