<?php

declare(strict_types=1);

namespace App;

/**
 * Wykrywa dostępne środowisko Node.js i uruchamia kod uczącego się.
 *
 * Kolejność: node (Windows/Linux/macOS), nodejs (część dystrybucji Linuksa).
 * Aplikacja korzysta ze środowiska znanego systemowi, a nie z zaszytej ścieżki.
 */
final class JsRuntime
{
    private const CACHE_VERSION = 1;

    private const MINIMUM_VERSION = '20.0.0';

    /** @var array<string, mixed>|null */
    private static ?array $runtime = null;

    /**
     * @return array<string, mixed>
     */
    public static function runtime(): array
    {
        if (self::$runtime !== null) {
            return self::$runtime;
        }

        $cached = self::readCache();
        if ($cached !== null) {
            self::$runtime = $cached;
            return $cached;
        }

        $detected = self::detect();
        self::writeCache($detected);
        self::$runtime = $detected;

        return $detected;
    }

    /**
     * @return array{id:string,name:string,version:string,standard:string}
     */
    public static function info(): array
    {
        $runtime = self::runtime();

        return [
            'id' => (string) $runtime['id'],
            'name' => (string) $runtime['name'],
            'version' => (string) $runtime['version'],
            'standard' => 'JavaScript',
        ];
    }

    /**
     * Wybiera nazwę pliku: main.mjs dla kodu z natywnymi modułami ESM,
     * main.js dla klasycznego CommonJS.
     */
    public static function scriptName(string $code): string
    {
        if (preg_match('~^\s*(?:import\s+[^(\s]|export\s+(?:default\b|const\b|let\b|var\b|function\b|class\b|async\b|\{|\*))~m', $code) === 1) {
            return 'main.mjs';
        }

        return 'main.js';
    }

    /**
     * Sprawdza składnię pliku przez node --check (bez wykonywania kodu).
     *
     * @return array{success:bool,output:string,durationMs:int,timedOut:bool,standardLabel:string}
     */
    public static function check(string $runDirectory, string $filename = 'main.js', int $timeoutSeconds = 15): array
    {
        $runtime = self::runtime();
        $command = array_merge(
            [(string) $runtime['path']],
            self::arguments($runtime),
            ['--check', $filename]
        );

        $run = Sandbox::runProcess($command, $runDirectory, '', $timeoutSeconds, 196608, self::environment());
        $output = trim(self::normalize($run['stdout'] . "\n" . $run['stderr']));
        $output = self::scrubPaths($output, $runDirectory);

        if ($run['timedOut']) {
            $output = trim($output . "\nSprawdzanie składni przekroczyło limit czasu (" . $timeoutSeconds . ' s).');
        }

        return [
            'success' => $run['exitCode'] === 0 && !$run['timedOut'],
            'output' => $output,
            'durationMs' => $run['durationMs'],
            'timedOut' => $run['timedOut'],
            'standardLabel' => self::standardLabel(),
        ];
    }

    /**
     * @return array{stdout:string,stderr:string,exitCode:int,timedOut:bool,truncated:bool,durationMs:int}
     */
    public static function run(string $runDirectory, string $stdin = '', int $timeoutSeconds = 5, int $maxBytes = 131072, string $filename = 'main.js'): array
    {
        $runtime = self::runtime();
        $command = array_merge(
            [(string) $runtime['path']],
            self::arguments($runtime),
            ['--no-warnings', $filename]
        );

        return Sandbox::runProcess(
            $command,
            $runDirectory,
            $stdin,
            $timeoutSeconds,
            $maxBytes,
            self::environment()
        );
    }

    public static function standardLabel(): string
    {
        $runtime = self::runtime();
        $parts = explode('.', (string) $runtime['version']);
        $short = implode('.', array_slice($parts, 0, 2));

        return $short !== '' ? 'Node.js ' . $short : 'Node.js';
    }

    /**
     * @return array<string, mixed>
     */
    private static function detect(): array
    {
        $candidates = [
            ['binary' => 'node.exe', 'id' => 'node', 'name' => 'Node.js'],
            ['binary' => 'node', 'id' => 'node', 'name' => 'Node.js'],
            ['binary' => 'nodejs', 'id' => 'nodejs', 'name' => 'Node.js'],
        ];

        foreach ($candidates as $candidate) {
            $path = self::findInPath((string) $candidate['binary']);
            if ($path === null) {
                continue;
            }

            $versionRun = Sandbox::runProcess(
                [$path, '--version'],
                JQ_STORAGE,
                '',
                10,
                32768
            );

            $text = trim(self::normalize($versionRun['stdout'] . "\n" . $versionRun['stderr']));
            if (preg_match('/v([0-9]+\.[0-9]+\.[0-9]+)/i', $text, $matches) !== 1) {
                continue;
            }

            $version = $matches[1];
            if (version_compare($version, self::MINIMUM_VERSION, '<')) {
                continue;
            }

            return [
                'id' => (string) $candidate['id'],
                'name' => (string) $candidate['name'],
                'version' => $version,
                'path' => $path,
                'arguments' => [],
                'detectedAt' => date(DATE_ATOM),
            ];
        }

        throw new \RuntimeException(
            Lang::t('Nie znaleziono środowiska Node.js 20 lub nowszego. Zainstaluj Node.js LTS z nodejs.org i dodaj go do PATH.', 'No Node.js 20 or newer runtime was found. Install Node.js LTS from nodejs.org and add it to PATH.')
        );
    }

    /**
     * @param array<string, mixed> $runtime
     * @return list<string>
     */
    private static function arguments(array $runtime): array
    {
        $arguments = $runtime['arguments'] ?? [];
        return is_array($arguments) ? array_values(array_map('strval', $arguments)) : [];
    }

    /**
     * @return array<string, string>
     */
    private static function environment(): array
    {
        $environment = [
            'SystemRoot' => (string) (getenv('SystemRoot') ?: 'C:\\Windows'),
            'WINDIR' => (string) (getenv('WINDIR') ?: 'C:\\Windows'),
            'TEMP' => (string) (getenv('TEMP') ?: sys_get_temp_dir()),
            'TMP' => (string) (getenv('TMP') ?: sys_get_temp_dir()),
            'PATH' => (string) (getenv('PATH') ?: ''),
            'COMSPEC' => (string) (getenv('COMSPEC') ?: 'C:\\Windows\\System32\\cmd.exe'),
            'PATHEXT' => '.COM;.EXE;.BAT;.CMD',
            'USERPROFILE' => (string) (getenv('USERPROFILE') ?: ''),
            'APPDATA' => (string) (getenv('APPDATA') ?: ''),
            'LOCALAPPDATA' => (string) (getenv('LOCALAPPDATA') ?: ''),
            'PROGRAMDATA' => (string) (getenv('PROGRAMDATA') ?: ''),
            'NODE_NO_WARNINGS' => '1',
            'NO_COLOR' => '1',
            'FORCE_COLOR' => '0',
            'LANG' => 'pl_PL.UTF-8',
        ];

        return array_filter($environment, static fn (string $value): bool => $value !== '');
    }

    private static function findInPath(string $executable): ?string
    {
        $path = (string) getenv('PATH');
        foreach (explode(PATH_SEPARATOR, $path) as $directory) {
            $directory = trim($directory, " \"");
            if ($directory === '') {
                continue;
            }
            $candidate = rtrim($directory, "\\/") . DIRECTORY_SEPARATOR . $executable;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function readCache(): ?array
    {
        $path = JQ_STORAGE . '/node.json';
        if (!is_file($path)) {
            return null;
        }

        $data = json_decode((string) @file_get_contents($path), true);
        if (!is_array($data) || (int) ($data['cacheVersion'] ?? 0) !== self::CACHE_VERSION) {
            return null;
        }

        if (!is_file((string) ($data['path'] ?? ''))) {
            return null;
        }

        if (!isset($data['arguments']) || !is_array($data['arguments'])) {
            return null;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $runtime
     */
    private static function writeCache(array $runtime): void
    {
        $runtime['cacheVersion'] = self::CACHE_VERSION;
        $runtime['cachedAt'] = date(DATE_ATOM);
        @file_put_contents(
            JQ_STORAGE . '/node.json',
            json_encode($runtime, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    private static function normalize(string $text): string
    {
        return str_replace(["\r\n", "\r"], "\n", $text);
    }

    private static function scrubPaths(string $text, string $runDirectory): string
    {
        $variants = array_unique([
            $runDirectory . DIRECTORY_SEPARATOR,
            str_replace('\\', '/', $runDirectory) . '/',
            $runDirectory,
            str_replace('\\', '/', $runDirectory),
        ]);

        $text = str_replace($variants, '', $text);
        return preg_replace('~(?:[A-Za-z]:)?[^\s"\'<>]*[\\\\/]runs[\\\\/][0-9]{8}-[0-9]{6}-[a-f0-9]{12}[\\\\/]~i', '', $text) ?? $text;
    }
}
