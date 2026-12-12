<?php

declare(strict_types=1);

namespace App;

/**
 * Lekki, zależnościowo zerowy podświetlacz składni JavaScript używany
 * w treściach lekcji. Edytor korzysta z CodeMirror, a bloki teoretyczne są
 * renderowane po stronie serwera — dlatego potrzebujemy własnego tokenizera.
 */
final class Highlighter
{
    private const KEYWORDS = [
        'as', 'async', 'await', 'break', 'case', 'catch', 'class', 'const',
        'continue', 'debugger', 'default', 'delete', 'do', 'else', 'export',
        'extends', 'finally', 'for', 'from', 'function', 'get', 'if',
        'import', 'in', 'instanceof', 'let', 'new', 'of', 'return', 'set',
        'static', 'super', 'switch', 'this', 'throw', 'try', 'typeof',
        'var', 'void', 'while', 'with', 'yield',
    ];

    private const LITERALS = [
        'true', 'false', 'null', 'undefined', 'NaN', 'Infinity',
    ];

    private const BUILTINS = [
        'Array', 'ArrayBuffer', 'BigInt', 'Boolean', 'Date', 'Error',
        'EvalError', 'Intl', 'JSON', 'Map', 'Math', 'Number', 'Object',
        'Promise', 'Proxy', 'RangeError', 'ReferenceError', 'Reflect',
        'RegExp', 'Set', 'String', 'Symbol', 'SyntaxError', 'TypeError',
        'URIError', 'WeakMap', 'WeakSet',
        'console', 'globalThis', 'process', 'require', 'module', 'exports',
        'setTimeout', 'setInterval', 'clearTimeout', 'clearInterval',
        'queueMicrotask', 'structuredClone', 'fetch', 'URL', 'URLSearchParams',
        'TextEncoder', 'TextDecoder', 'AbortController', 'AbortSignal',
        'Buffer', 'performance', 'crypto',
        'describe', 'it', 'test', 'expect', 'assert',
        'log', 'warn', 'error', 'table', 'dir', 'time', 'timeEnd',
        'stringify', 'parse',
    ];

    public static function javascript(string $code): string
    {
        $code = str_replace(["\r\n", "\r"], "\n", $code);
        $length = strlen($code);
        $offset = 0;
        $out = '';

        $pattern = '~'
            . '(?://[^\n]*|/\*[\s\S]*?\*/)'
            . '|(?:`(?:\\\\.|[^`\\\\])*`|"(?:\\\\.|[^"\\\\\n])*"|\'(?:\\\\.|[^\'\\\\\n])*\')'
            . '|(?:0[xX][0-9a-fA-F_]+n?|0[bB][01_]+n?|0[oO][0-7_]+n?|\d[\d_]*(?:\.[\d_]*)?(?:[eE][+-]?[\d_]+)?n?)'
            . '|(?:[A-Za-z_$][\w$]*)'
            . '~s';

        while ($offset < $length && preg_match($pattern, $code, $match, PREG_OFFSET_CAPTURE, $offset) === 1) {
            $token = $match[0][0];
            $start = (int) $match[0][1];

            if ($start > $offset) {
                $out .= self::escape(substr($code, $offset, $start - $offset));
            }

            $out .= self::token($token);
            $offset = $start + strlen($token);
        }

        if ($offset < $length) {
            $out .= self::escape(substr($code, $offset));
        }

        return $out;
    }

    private static function token(string $token): string
    {
        $first = $token[0] ?? '';

        if ($first === '/' && (str_starts_with($token, '//') || str_starts_with($token, '/*'))) {
            return '<span class="tok-comment">' . self::escape($token) . '</span>';
        }

        if ($first === '"' || $first === "'" || $first === '`') {
            return '<span class="tok-str">' . self::escape($token) . '</span>';
        }

        if (ctype_digit($first)) {
            return '<span class="tok-num">' . self::escape($token) . '</span>';
        }

        if (in_array($token, self::KEYWORDS, true)) {
            return '<span class="tok-kw">' . self::escape($token) . '</span>';
        }

        if (in_array($token, self::LITERALS, true)) {
            return '<span class="tok-type">' . self::escape($token) . '</span>';
        }

        if (in_array($token, self::BUILTINS, true)) {
            return '<span class="tok-builtin">' . self::escape($token) . '</span>';
        }

        return self::escape($token);
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
