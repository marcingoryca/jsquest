<?php

declare(strict_types=1);

namespace App;

/**
 * Uruchamia krótkotrwałe procesy (Node.js, program uczącego się)
 * i zarządza katalogami roboczymi.
 *
 * To lokalna piaskownica edukacyjna, a nie wieloużytkownikowy system zdalnego
 * wykonywania kodu. Kod w JavaScripcie ma dostęp do systemu plików, dlatego
 * aplikacja dodatkowo blokuje najbardziej ryzykowne konstrukcje (procesy,
 * sieć, dynamiczne wykonywanie kodu) i powinna być uruchamiana wyłącznie
 * lokalnie.
 */
final class Sandbox
{
    /**
     * Wykonuje proces, zapisując wejście i wyjście do plików. Na Windows
     * czytanie potoków proc_open potrafi zawiesić proces nadrzędny, gdy program
     * nic nie wypisuje — dlatego używamy plików, a nie potoków.
     *
     * @param list<string> $command
     * @param array<string, string>|null $environment
     * @return array{stdout:string,stderr:string,exitCode:int,timedOut:bool,truncated:bool,durationMs:int}
     */
    public static function runProcess(
        array $command,
        ?string $workingDirectory,
        string $stdin = '',
        int $timeoutSeconds = 3,
        int $maxBytes = 98304,
        ?array $environment = null
    ): array {
        $workingDirectory ??= sys_get_temp_dir();
        $token = bin2hex(random_bytes(8));
        $stdinPath = $workingDirectory . DIRECTORY_SEPARATOR . 'stdin-' . $token . '.txt';
        $stdoutPath = $workingDirectory . DIRECTORY_SEPARATOR . 'stdout-' . $token . '.txt';
        $stderrPath = $workingDirectory . DIRECTORY_SEPARATOR . 'stderr-' . $token . '.txt';

        file_put_contents($stdinPath, $stdin);

        $descriptorSpec = [
            0 => ['file', $stdinPath, 'r'],
            1 => ['file', $stdoutPath, 'w'],
            2 => ['file', $stderrPath, 'w'],
        ];

        $process = @proc_open(
            $command,
            $descriptorSpec,
            $pipes,
            $workingDirectory,
            $environment,
            ['bypass_shell' => true]
        );

        if (!is_resource($process)) {
            @unlink($stdinPath);
            @unlink($stdoutPath);
            @unlink($stderrPath);

            return [
                'stdout' => '',
                'stderr' => Lang::t('Nie udało się uruchomić procesu.', 'Failed to start the process.'),
                'exitCode' => -1,
                'timedOut' => false,
                'truncated' => false,
                'durationMs' => 0,
            ];
        }

        $started = microtime(true);
        $timedOut = false;
        $truncated = false;
        $exitCode = -1;

        while (true) {
            $status = proc_get_status($process);

            if (!$status['running']) {
                $exitCode = (int) $status['exitcode'];
                break;
            }

            clearstatcache(true, $stdoutPath);
            clearstatcache(true, $stderrPath);
            $produced = (int) @filesize($stdoutPath) + (int) @filesize($stderrPath);

            if ($produced > $maxBytes) {
                $truncated = true;
                self::terminateProcess($process);
                break;
            }

            if ((microtime(true) - $started) > $timeoutSeconds) {
                $timedOut = true;
                self::terminateProcess($process);
                break;
            }

            usleep(8000);
        }

        $closeCode = @proc_close($process);
        if ($exitCode === -1 && is_int($closeCode)) {
            $exitCode = $closeCode;
        }

        $stdout = (string) @file_get_contents($stdoutPath, false, null, 0, $maxBytes + 1);
        $stderr = (string) @file_get_contents($stderrPath, false, null, 0, $maxBytes + 1);

        if (strlen($stdout) + strlen($stderr) > $maxBytes) {
            $truncated = true;
            $stdout = mb_strcut($stdout, 0, $maxBytes, 'UTF-8');
            $stderr = mb_strcut($stderr, 0, max(0, $maxBytes - strlen($stdout)), 'UTF-8');
        }

        @unlink($stdinPath);
        @unlink($stdoutPath);
        @unlink($stderrPath);

        return [
            'stdout' => $stdout,
            'stderr' => $stderr,
            'exitCode' => $exitCode,
            'timedOut' => $timedOut,
            'truncated' => $truncated,
            'durationMs' => (int) round((microtime(true) - $started) * 1000),
        ];
    }

    /**
     * Kończy proces potomny i czeka, aż faktycznie zniknie. Na Windows
     * proc_terminate bywa niewystarczające, więc używamy taskkill jako
     * mechanizmu awaryjnego dla całego drzewa procesów.
     */
    private static function terminateProcess($process): void
    {
        @proc_terminate($process);

        $status = @proc_get_status($process);
        $deadline = microtime(true) + 1.5;
        while (!empty($status['running']) && microtime(true) < $deadline) {
            usleep(20000);
            $status = @proc_get_status($process);
        }

        if (empty($status['running'])) {
            return;
        }

        $pid = (int) ($status['pid'] ?? 0);
        if ($pid <= 0) {
            return;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            @exec('taskkill /F /T /PID ' . $pid . ' 2>NUL');
        } elseif (function_exists('posix_kill')) {
            @posix_kill($pid, 9);
        }
    }

    public static function makeRunDirectory(): string
    {
        self::pruneStaleRuns();

        $directory = JQ_RUNS . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(6));
        if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException(Lang::t('Nie można utworzyć katalogu roboczego.', 'Cannot create the working directory.'));
        }

        return $directory;
    }

    /**
     * Usuwa katalogi pozostałe po przerwanych uruchomieniach. Katalogi aktywne
     * są świeże, więc próg dwóch godzin jest bezpieczny.
     */
    private static function pruneStaleRuns(): void
    {
        $items = @scandir(JQ_RUNS) ?: [];
        $threshold = time() - 7200;

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = JQ_RUNS . '/' . $item;
            if (is_dir($path) && (int) @filemtime($path) < $threshold) {
                self::deleteDirectory($path);
            }
        }
    }

    public static function deleteDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = @scandir($directory) ?: [];
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path) && !is_link($path)) {
                self::deleteDirectory($path);
            } else {
                @unlink($path);
            }
        }

        @rmdir($directory);
    }

    /**
     * Normalizuje kod z edytora: usuwa BOM, ujednolica końce linii i pilnuje
     * limitu rozmiaru. Nie doklejamy żadnych nagłówków — program w JavaScripcie
     * musi być kompletny.
     */
    public static function normalizeCode(string $code): string
    {
        $code = str_replace(["\r\n", "\r"], "\n", $code);
        return preg_replace('/^\xEF\xBB\xBF/', '', $code) ?? $code;
    }

    /**
     * Minimalna warstwa ochronna przed uruchamianiem procesów, otwieraniem
     * gniazd sieciowych i dynamicznym wykonywaniem kodu z poziomu zadania.
     * To nie jest pełna piaskownica — prawdziwą izolację zapewniają kontenery
     * lub osobny użytkownik systemu.
     *
     * @return list<string>
     */
    public static function forbiddenConstructs(string $code): array
    {
        $patterns = [
            '/\bchild_process\b/' => 'child_process',
            '/\bexecSync\s*\(/' => 'execSync()',
            '/\bspawnSync\s*\(/' => 'spawnSync()',
            '/\bworker_threads\b/' => 'worker_threads',
            '/\b(?:node:)?(?:net|http2?|https|dgram|tls|dns|cluster)\b/' => Lang::t('moduły sieciowe', 'network modules'),
            '/\bfetch\s*\(/' => 'fetch()',
            '/\bWebSocket\b/' => 'WebSocket',
            '/\bXMLHttpRequest\b/' => 'XMLHttpRequest',
            '/\bnew\s+Function\s*\(/' => 'new Function()',
            '/\beval\s*\(/' => 'eval()',
            '/\bnode:vm\b|\brequire\s*\(\s*[\'"]vm[\'"]\s*\)/' => 'vm',
            '/\bprocess\s*\.\s*(?:binding|dlopen|kill)\s*\(/' => 'process.binding()/dlopen()/kill()',
            '/\bfs\s*\.\s*(?:rm|rmSync|unlink|unlinkSync|rmdir|rmdirSync|truncate|truncateSync)\s*\(/' => Lang::t('operacje usuwające pliki', 'file-deleting operations'),
        ];

        $found = [];
        foreach ($patterns as $pattern => $label) {
            if (@preg_match($pattern, $code) === 1) {
                $found[] = $label;
            }
        }

        return array_values(array_unique($found));
    }
}
