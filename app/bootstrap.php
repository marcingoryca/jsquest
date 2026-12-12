<?php

declare(strict_types=1);

/**
 * JSQuest bootstrap.
 *
 * A deliberately tiny, dependency-free application layer. The public site is a
 * single-page app and the API is served by public/api.php.
 */

define('JQ_ROOT', dirname(__DIR__));
define('JQ_APP', JQ_ROOT . '/app');
define('JQ_CONTENT', JQ_ROOT . '/content');
define('JQ_STORAGE', JQ_ROOT . '/storage');
define('JQ_RUNS', JQ_STORAGE . '/runs');
define('JQ_LOGS', JQ_STORAGE . '/logs');

foreach ([JQ_STORAGE, JQ_RUNS, JQ_LOGS] as $directory) {
    if (!is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

date_default_timezone_set('Europe/Warsaw');
mb_internal_encoding('UTF-8');

$isCli = PHP_SAPI === 'cli';
ini_set('display_errors', $isCli ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', JQ_LOGS . '/php-error.log');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = JQ_APP . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require $path;
    }
});
