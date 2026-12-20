/* JSQuest — renderowanie wyników testów, składni i wyjścia playgrounda */

import { t } from './i18n.js';

import { icon } from './icons.js';
import { escapeHtml, formatDuration } from './util.js';

export function outputPlaceholder(title = t("Gotowy na test?", "Ready for the test?"), text = t("Uruchom kod, aby sprawdzić wynik testów.", "Run the code to check the test results.")) {
    return `
        <div class="output-placeholder">
            <span class="terminal-glyph">${icon('terminal')}</span>
            <strong>${escapeHtml(title)}</strong>
            <p>${escapeHtml(text)}</p>
        </div>`;
}

export function outputLoading(text = t("Sprawdzam składnię i uruchamiam kod…", "Checking syntax and running the code…")) {
    return `
        <div class="run-loading">
            <span class="loader"></span>
            <span>${escapeHtml(text)}</span>
        </div>`;
}

export function formatValue(value) {
    if (value === null) return 'null';
    if (value === undefined) return 'undefined';
    if (typeof value === 'string') return value;
    if (typeof value === 'number' || typeof value === 'boolean') return String(value);
    try {
        const json = JSON.stringify(value, null, 2);
        if (json === undefined) return String(value);
        return json.length > 1200 ? `${json.slice(0, 1200)}\n…` : json;
    } catch {
        return String(value);
    }
}

function testRow(test) {
    const passed = Boolean(test.passed);
    const showValues = !passed && (test.actual !== null || test.expected !== null);
    const stdin = test.stdin || '';
    return `
        <div class="test ${passed ? 'is-pass' : 'is-fail'}">
            <span class="test-icon">${icon(passed ? 'check' : 'x')}</span>
            <div class="test-info">
                <div class="test-name">${escapeHtml(test.name || 'Test')}</div>
                <div class="test-msg">${escapeHtml(test.message || '')}</div>
                ${stdin ? `
                <div class="test-stdin">
                    <b>${t("Wejście (stdin)", "Input (stdin)")}</b>
                    <pre>${escapeHtml(stdin)}</pre>
                </div>` : ''}
                ${showValues ? `
                <div class="test-values">
                    <div class="test-value"><b>${t("Otrzymano", "Received")}</b><pre>${escapeHtml(formatValue(test.actual))}</pre></div>
                    <div class="test-value"><b>${t("Oczekiwano", "Expected")}</b><pre>${escapeHtml(formatValue(test.expected))}</pre></div>
                </div>` : ''}
            </div>
        </div>`;
}

function compileFailure(result) {
    const output = result.compile?.output || t("Node.js nie zwrócił szczegółów.", "Node.js did not return details.");
    return `
        <div class="result-summary fail">
            <span class="result-orb">${icon('bug')}</span>
            <div class="result-copy">
                <div class="result-title">${t("Błąd składni w JavaScripcie", "Syntax error in JavaScript")}</div>
                <div class="result-sub">${t("Najpierw usuń błędy wskazane przez Node.js — testy ruszą dopiero po poprawnym uruchomieniu kodu.", "First, fix the errors indicated by Node.js — the tests will only run after the code runs correctly.")}</div>
            </div>
        </div>
        <div class="compile-box">
            <div class="compile-head">${icon('terminal')} ${t("Środowisko Node.js", "Node.js environment")}</div>
            <pre class="console">${escapeHtml(output)}</pre>
        </div>
        <div class="next-foot" style="margin-top:16px">
            <button class="btn btn-soft" type="button" data-rerun>${icon('refresh')} ${t("Spróbuj ponownie", "Please try again")}</button>
            <button class="btn btn-ghost" type="button" data-reveal-hints>${icon('lightbulb')} ${t("Pokaż podpowiedź", "Show hint")}</button>
            <button class="btn btn-ghost" type="button" data-open-solution>${icon('eye')} ${t("Zobacz rozwiązanie", "See solution")}</button>
        </div>`;
}

export function renderResult(result, context = {}) {
    if (result.compiled === false) {
        return compileFailure(result);
    }

    const tests = Array.isArray(result.tests) ? result.tests : [];
    const passedCount = tests.filter((test) => test.passed).length;
    const passed = Boolean(result.passed);
    const firstTime = Boolean(context.firstTime);
    const xp = Number(result.xp) || 0;
    const standard = result.compile?.standardLabel || 'JavaScript';

    return `
        <div class="result-summary ${passed ? 'pass' : 'fail'}">
            <span class="result-orb">${icon(passed ? 'checkCircle' : 'xCircle')}</span>
            <div class="result-copy">
                <div class="result-title">${passed ? (firstTime ? t("Zaliczone! Lekcja ukończona", "Passed! Lesson completed") : t("Wszystkie testy przechodzą", "All tests pass")) : t("Jeszcze nie tym razem", "Not this time")}</div>
                <div class="result-sub">${passedCount}/${tests.length} ${t("testów ·", "tests ·")} ${standard} · ${formatDuration(result.durationMs || 0)}</div>
            </div>
            ${passed && firstTime && xp > 0 ? `<span class="result-xp">+${xp} XP</span>` : ''}
        </div>
        <div class="tests">
            ${tests.map(testRow).join('')}
        </div>
        ${result.console ? `
            <div class="console-box">
                <div class="console-title">${icon('terminal')} ${t("Wyjście diagnostyczne programu", "Program diagnostic output")}</div>
                <pre class="console">${escapeHtml(result.console)}</pre>
            </div>` : ''}
        ${(result.warnings || []).length ? `
            <div class="warnings">
                ${result.warnings.map((warning) => `<div class="warning-item">${icon('alert')} <span>${escapeHtml(warning)}</span></div>`).join('')}
            </div>` : ''}
        ${passed ? `
            <div class="next-foot" style="margin-top:16px">
                ${context.next ? `<a class="btn btn-success" href="#/lesson/${escapeHtml(context.next.id)}">${icon('arrowRight')} ${t("Następna lekcja", "Next lesson")}</a>` : `<a class="btn btn-success" href="#/modules">${icon('checkCircle')} ${t("Wróć do modułów", "Back to modules")}</a>`}
                <button class="btn btn-soft" type="button" data-rerun>${icon('refresh')} ${t("Uruchom ponownie", "Restart")}</button>
            </div>` : `
            <div class="next-foot" style="margin-top:16px">
                <button class="btn btn-soft" type="button" data-reveal-hints>${icon('lightbulb')} ${t("Pokaż podpowiedź", "Show hint")}</button>
                <button class="btn btn-ghost" type="button" data-open-solution>${icon('eye')} ${t("Zobacz rozwiązanie", "See solution")}</button>
            </div>`}
    `;
}

export function renderPlaygroundResult(result) {
    const stdout = result.stdout || '';
    const stderr = result.stderr || '';
    const timeout = Boolean(result.timedOut);
    const truncated = Boolean(result.truncated);
    const exit = Number(result.exitCode);
    const standard = result.standard || 'JavaScript';
    const compileTime = Number(result.compileDurationMs) || 0;

    if (result.compiled === false) {
        return `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('bug')}</span>
                <div class="result-copy">
                    <div class="result-title">${t("Błąd składni", "Syntax error")}</div>
                    <div class="result-sub">${escapeHtml(standard)} ${t("odrzucił kod ·", "rejected code ·")} ${formatDuration(compileTime)}</div>
                </div>
            </div>
            <div class="compile-box">
                <div class="compile-head">${icon('terminal')} ${t("Środowisko Node.js", "Node.js environment")}</div>
                <pre class="console">${escapeHtml(result.compileOutput || t("Brak szczegółów.", "No details."))}</pre>
            </div>`;
    }

    if (timeout) {
        return `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('clock')}</span>
                <div class="result-copy"><div class="result-title">${t("Przekroczono limit czasu", "Timeout exceeded")}</div><div class="result-sub">${t("Program działał dłużej niż 8 sekund.", "The program ran for more than 8 seconds.")}</div></div>
            </div>
            <pre class="console-block is-error">${escapeHtml(stderr || t("Sprawdź, czy nie ma nieskończonej pętli.", "Check for an infinite loop."))}</pre>`;
    }

    return `
        ${exit !== 0 || stderr ? `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('alert')}</span>
                <div class="result-copy"><div class="result-title">${t("Program zakończył się błędem", "The program ended with an error")}</div><div class="result-sub">${t("Kod wyjścia:", "Exit code:")} ${exit} · ${formatDuration(result.durationMs || 0)} · ${escapeHtml(standard)}</div></div>
            </div>` : `
            <div class="result-summary pass" style="margin-bottom:12px">
                <span class="result-orb">${icon('checkCircle')}</span>
                <div class="result-copy"><div class="result-title">${t("Wykonano w JavaScripcie", "Executed in JavaScript")}</div><div class="result-sub">${t("Kod wyjścia:", "Exit code:")} ${exit} ${t("· sprawdzanie", "· checking")} ${formatDuration(compileTime)} · program ${formatDuration(result.durationMs || 0)}</div></div>
            </div>`}
        ${stdout ? `<pre class="console-block">${escapeHtml(stdout)}</pre>` : `<p class="muted tiny">${t("Program nie wypisał nic na standardowe wyjście.", "The program printed nothing to standard output.")}</p>`}
        ${stderr ? `<pre class="console-block is-error" style="margin-top:12px">${escapeHtml(stderr)}</pre>` : ''}
        ${truncated ? `<div class="warning-item" style="margin-top:10px">${icon('alert')} <span>${t("Wyjście zostało obcięte do 128 kB.", "Output truncated to 128 kB.")}</span></div>` : ''}
    `;
}
