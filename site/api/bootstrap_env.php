<?php
// Lightweight .env loader (no Composer). Loads variables from project root .env
// Idempotent: safe to require multiple times
if (!defined('ENV_BOOTSTRAPPED')) {
  define('ENV_BOOTSTRAPPED', true);
  $root = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..');
  $envPath = $root . DIRECTORY_SEPARATOR . '.env';
  if (is_readable($envPath)) {
    $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
      foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || $line[0] === ';') continue;
        $pos = strpos($line, '=');
        if ($pos === false) continue;
        $name = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));
        if ($name === '') continue;
        // Strip surrounding quotes
        $first = substr($value, 0, 1);
        $last = substr($value, -1);
        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
          $value = substr($value, 1, -1);
        }
        // Do not override already-set envs
        if (getenv($name) === false) {
          putenv($name . '=' . $value);
          $_ENV[$name] = $value;
          $_SERVER[$name] = $value;
        }
      }
    }
  }
}
