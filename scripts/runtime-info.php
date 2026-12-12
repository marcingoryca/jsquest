<?php

declare(strict_types=1);

/**
 * Wypisuje nazwę i wersję wykrytego środowiska Node.js.
 *
 * Używane przez start.ps1 — dzięki temu skrypt nie musi przekazywać
 * wielolinijkowego kodu PHP przez argumenty PowerShell.
 */

require dirname(__DIR__) . '/app/bootstrap.php';

try {
    $info = App\JsRuntime::info();
    echo $info['name'] . ' ' . $info['version'];
} catch (Throwable $exception) {
    echo 'BRAK';
}
