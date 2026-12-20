<?php

declare(strict_types=1);

namespace App;

final class ExerciseRunner
{
    private const MAX_CODE_BYTES = 60000;
    private const MAX_TESTS = 12;
    private const DEFAULT_TIMEOUT = 4;
    private const CHECK_TIMEOUT = 15;

    /**
     * @return array<string, mixed>
     */
    public function runExercise(string $exerciseId, string $code): array
    {
        $found = Curriculum::findExercise($exerciseId);
        if ($found === null) {
            throw new \InvalidArgumentException(Lang::t('Nie znaleziono takiego zadania.', 'No such exercise was found.'));
        }

        $exercise = $found['lesson']['exercise'];
        $tests = $exercise['tests'] ?? [];
        if ($tests === []) {
            throw new \RuntimeException(Lang::t('To zadanie nie ma jeszcze skonfigurowanych testów.', 'This exercise has no tests configured yet.'));
        }

        $code = Sandbox::normalizeCode($code);
        if (trim($code) === '') {
            throw new \InvalidArgumentException(Lang::t('Napisz trochę kodu, zanim uruchomisz testy.', 'Write some code before running the tests.'));
        }
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException(Lang::t('Kod jest zbyt długi (limit 60 kB).', 'The code is too long (60 kB limit).'));
        }

        $forbidden = Sandbox::forbiddenConstructs($code);
        if ($forbidden !== []) {
            throw new \InvalidArgumentException(
                Lang::t('Kod zawiera niedozwolone konstrukcje: ', 'The code contains forbidden constructs: ') . implode(', ', $forbidden)
                . Lang::t('. W tej piaskownicy nie uruchamiamy procesów, połączeń sieciowych ani dynamicznego kodu.', '. This sandbox does not run processes, network connections or dynamic code.')
            );
        }

        $runDirectory = Sandbox::makeRunDirectory();
        $filename = JsRuntime::scriptName($code);
        file_put_contents($runDirectory . DIRECTORY_SEPARATOR . $filename, $code);

        $results = [];
        $console = '';
        $started = microtime(true);

        try {
            $checkStarted = microtime(true);
            $compile = JsRuntime::check($runDirectory, $filename, self::CHECK_TIMEOUT);
            $compile['durationMs'] = (int) round((microtime(true) - $checkStarted) * 1000);

            if (!$compile['success']) {
                return [
                    'passed' => false,
                    'compiled' => false,
                    'compile' => $compile,
                    'tests' => [],
                    'console' => '',
                    'warnings' => [],
                    'durationMs' => (int) round((microtime(true) - $started) * 1000),
                    'xp' => 0,
                ];
            }

            foreach (array_slice($tests, 0, self::MAX_TESTS) as $index => $test) {
                $testStarted = microtime(true);
                try {
                    $result = $this->runTest($test, $code, $runDirectory, $filename);
                } catch (\Throwable $exception) {
                    $result = [
                        'passed' => false,
                        'message' => Lang::t('Błąd wykonania testu: ', 'Test execution error: ') . $exception->getMessage(),
                        'actual' => null,
                        'expected' => null,
                        'console' => '',
                        'warnings' => [],
                    ];
                }

                $result['name'] = (string) ($test['name'] ?? ('Test ' . ($index + 1)));
                $result['durationMs'] = (int) round((microtime(true) - $testStarted) * 1000);
                if (isset($test['stdin']) && trim((string) $test['stdin']) !== '') {
                    $stdin = (string) $test['stdin'];
                    $result['stdin'] = strlen($stdin) > 600 ? mb_strcut($stdin, 0, 600, 'UTF-8') . '…' : $stdin;
                }
                $results[] = $result;

                if (($result['console'] ?? '') !== '' && $console === '') {
                    $console = (string) $result['console'];
                }
            }
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }

        $passed = $results !== [] && !in_array(false, array_column($results, 'passed'), true);

        return [
            'passed' => $passed,
            'compiled' => true,
            'compile' => $compile,
            'tests' => $results,
            'console' => trim($console),
            'warnings' => [],
            'durationMs' => (int) round((microtime(true) - $started) * 1000),
            'xp' => $passed ? (int) $found['lesson']['xp'] : 0,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runTest(array $test, string $code, string $runDirectory, string $filename): array
    {
        $mode = (string) ($test['mode'] ?? 'output');
        $timeout = min(8, max(1, (int) ($test['timeout'] ?? self::DEFAULT_TIMEOUT)));

        return match ($mode) {
            'output' => $this->runOutputTest($test, $runDirectory, $timeout, $filename),
            'source' => $this->runSourceTest($test, $code),
            default => [
                'passed' => false,
                'message' => Lang::t('Nieznany typ testu: ', 'Unknown test type: ') . $mode,
                'actual' => null,
                'expected' => null,
                'console' => '',
                'warnings' => [],
            ],
        };
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runOutputTest(array $test, string $runDirectory, int $timeout, string $filename): array
    {
        $run = JsRuntime::run($runDirectory, (string) ($test['stdin'] ?? ''), $timeout, 131072, $filename);
        $stderr = $this->cleanStderr($run['stderr'], $runDirectory);

        if ($run['timedOut']) {
            return $this->failure(
                Lang::t('Przekroczono limit czasu (', 'Time limit exceeded (') . $timeout . Lang::t(' s). Sprawdź, czy nie ma nieskończonej pętli.', ' s). Check for an infinite loop.'),
                null,
                $test['expect'] ?? null,
                $stderr,
                []
            );
        }

        if ($run['truncated']) {
            return $this->failure(Lang::t('Program wygenerował zbyt dużo danych wyjściowych.', 'The program produced too much output.'), null, null, $stderr, []);
        }

        $actual = $this->normalizeOutput($run['stdout']);
        $expected = $this->normalizeOutput((string) ($test['expect'] ?? ''));
        $match = (string) ($test['match'] ?? 'exact');

        $passed = match ($match) {
            'contains' => str_contains($actual, $expected),
            'regex' => @preg_match($expected, $actual) === 1,
            default => $actual === $expected,
        };

        $expectedExit = isset($test['exitCode']) ? (int) $test['exitCode'] : 0;
        if ($expectedExit !== 0) {
            $passed = $passed && $run['exitCode'] === $expectedExit;
        }

        if ($run['exitCode'] !== 0 && $expectedExit === 0) {
            return $this->failure(
                Lang::t('Program zakończył się kodem błędu (', 'The program exited with an error code (') . $run['exitCode'] . ').'
                . ($stderr !== '' ? "\n" . $stderr : ''),
                $actual,
                $expected,
                $stderr,
                []
            );
        }

        return [
            'passed' => $passed,
            'message' => $passed
                ? Lang::t('Dane wyjściowe są poprawne.', 'The output is correct.')
                : Lang::t('Program wypisał inny tekst niż oczekiwany.', 'The program printed different text than expected.'),
            'actual' => $actual,
            'expected' => $expected,
            'console' => $stderr,
            'warnings' => [],
            'match' => $match,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runSourceTest(array $test, string $code): array
    {
        $pattern = (string) ($test['pattern'] ?? '');
        $result = @preg_match($pattern, $code);

        if ($result === false) {
            return $this->failure(Lang::t('Nieprawidłowy wzorzec testu źródłowego.', 'Invalid source test pattern.'), null, $pattern, '', []);
        }

        return [
            'passed' => $result === 1,
            'message' => $result === 1
                ? ((string) ($test['success'] ?? Lang::t('Kod spełnia wymaganie.', 'The code meets the requirement.')))
                : ((string) ($test['message'] ?? Lang::t('Kod nie spełnia wymagania.', 'The code does not meet the requirement.'))),
            'actual' => null,
            'expected' => null,
            'console' => '',
            'warnings' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function runPlayground(string $code, string $stdin = ''): array
    {
        $code = Sandbox::normalizeCode($code);
        if (trim($code) === '') {
            throw new \InvalidArgumentException(Lang::t('Edytor jest pusty.', 'The editor is empty.'));
        }
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException(Lang::t('Kod jest zbyt długi (limit 60 kB).', 'The code is too long (60 kB limit).'));
        }

        $forbidden = Sandbox::forbiddenConstructs($code);
        if ($forbidden !== []) {
            throw new \InvalidArgumentException(
                Lang::t('Kod zawiera niedozwolone konstrukcje: ', 'The code contains forbidden constructs: ') . implode(', ', $forbidden)
                . Lang::t('. W tej piaskownicy nie uruchamiamy procesów, połączeń sieciowych ani dynamicznego kodu.', '. This sandbox does not run processes, network connections or dynamic code.')
            );
        }

        $runDirectory = Sandbox::makeRunDirectory();
        $filename = JsRuntime::scriptName($code);
        file_put_contents($runDirectory . DIRECTORY_SEPARATOR . $filename, $code);

        try {
            $compile = JsRuntime::check($runDirectory, $filename, self::CHECK_TIMEOUT);
            if (!$compile['success']) {
                return [
                    'compiled' => false,
                    'compileOutput' => $compile['output'],
                    'compileDurationMs' => $compile['durationMs'],
                    'standard' => $compile['standardLabel'],
                    'stdout' => '',
                    'stderr' => '',
                    'exitCode' => -1,
                    'timedOut' => false,
                    'truncated' => false,
                    'durationMs' => 0,
                ];
            }

            $run = JsRuntime::run($runDirectory, $stdin, 8, 131072, $filename);

            return [
                'compiled' => true,
                'compileOutput' => $compile['output'],
                'compileDurationMs' => $compile['durationMs'],
                'standard' => $compile['standardLabel'],
                'stdout' => $this->normalizeOutput($run['stdout']),
                'stderr' => $this->cleanStderr($run['stderr'], $runDirectory),
                'exitCode' => $run['exitCode'],
                'timedOut' => $run['timedOut'],
                'truncated' => $run['truncated'],
                'durationMs' => $run['durationMs'],
            ];
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function failure(string $message, mixed $actual = null, mixed $expected = null, string $console = '', array $warnings = []): array
    {
        return [
            'passed' => false,
            'message' => $message,
            'actual' => $actual,
            'expected' => $expected,
            'console' => $console,
            'warnings' => $warnings,
        ];
    }

    private function normalizeOutput(string $output): string
    {
        $output = str_replace(["\r\n", "\r"], "\n", $output);
        return rtrim($output);
    }

    private function cleanStderr(string $stderr, ?string $runDirectory = null): string
    {
        $stderr = $this->scrubPaths($stderr, $runDirectory);
        return trim(str_replace(["\r\n", "\r"], "\n", $stderr));
    }

    private function scrubPaths(string $text, ?string $runDirectory = null): string
    {
        if ($runDirectory !== null && $runDirectory !== '') {
            $windows = str_replace('/', '\\', $runDirectory);
            $unix = str_replace('\\', '/', $runDirectory);
            $text = str_replace(array_unique([
                $windows . '\\',
                $unix . '/',
                $runDirectory . '/',
                $windows,
                $unix,
                $runDirectory,
            ]), '', $text);
        }

        $pattern = '~(?:[A-Za-z]:)?[^\s"\'<>]*[\\\\/]runs[\\\\/][0-9]{8}-[0-9]{6}-[a-f0-9]{12}[\\\\/]~i';
        return preg_replace($pattern, '', $text) ?? $text;
    }
}
