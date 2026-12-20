/* JSQuest — playground */

import { t } from '../i18n.js';

import { Store } from '../store.js';
import { icon } from '../icons.js';
import { runPlayground } from '../api.js';
import { createEditor } from '../editor.js';
import { outputPlaceholder, renderPlaygroundResult } from '../lesson-output.js';
import { copyText, debounce, escapeHtml, toast } from '../util.js';

const EXAMPLES = [
    {
        id: 'podstawy',
        label: t("Podstawy i szablony tekstowe", "Basics and text templates"),
        code: `const fs = require('node:fs');
const imie = (fs.readFileSync(0, 'utf8').trim() || 'Kursant');
const jezyki = ['JavaScript', 'C++', 'PHP'];

console.log(\`Cześć, \${imie}!\`);
for (const jezyk of jezyki) {
    console.log(\`- \${jezyk}\`);
}
console.log(\`Łącznie: \${jezyki.length} języki\`);
`,
        stdin: 'Kursant\n',
    },
    {
        id: 'kolekcje',
        label: t("Tablice, obiekty i sortowanie", "Arrays, objects and sorting"),
        code: `const osoby = [
    { imie: 'Ala', punkty: 82 },
    { imie: 'Tomek', punkty: 47 },
    { imie: 'Marta', punkty: 91 },
    { imie: 'Kuba', punkty: 65 },
];

const ranking = [...osoby].sort((a, b) => b.punkty - a.punkty);
console.log('Ranking:');
ranking.forEach((osoba, indeks) => {
    console.log(\`\${indeks + 1}. \${osoba.imie}: \${osoba.punkty}\`);
});

const suma = osoby.reduce((akumulator, osoba) => akumulator + osoba.punkty, 0);
console.log(\`Średnia: \${(suma / osoby.length).toFixed(1)}\`);
console.log('Inicjały:', osoby.map((osoba) => osoba.imie[0]).join(''));
`,
    },
    {
        id: 'obiekty',
        label: t("Klasy i polimorfizm", "Classes and polymorphism"),
        code: `class Figura {
    pole() {
        throw new Error('Klasa bazowa nie ma pola');
    }

    nazwa() {
        return 'Figura';
    }
}

class Kolo extends Figura {
    constructor(promien) {
        super();
        this.promien = promien;
    }

    pole() {
        return Math.PI * this.promien ** 2;
    }

    nazwa() {
        return 'Koło';
    }
}

class Prostokat extends Figura {
    constructor(szerokosc, wysokosc) {
        super();
        this.szerokosc = szerokosc;
        this.wysokosc = wysokosc;
    }

    pole() {
        return this.szerokosc * this.wysokosc;
    }

    nazwa() {
        return 'Prostokąt';
    }
}

const figury = [new Kolo(2), new Prostokat(3, 4)];
for (const figura of figury) {
    console.log(\`\${figura.nazwa()}: \${figura.pole().toFixed(2)}\`);
}
`,
    },
    {
        id: 'async',
        label: t("Promises i async/await", "Promises and async/await"),
        code: `const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function pobierz(nazwa, opoznienie) {
    await sleep(opoznienie);
    return \`\${nazwa} gotowe po \${opoznienie} ms\`;
}

async function main() {
    const wyniki = await Promise.all([
        pobierz('zadanie A', 200),
        pobierz('zadanie B', 100),
        pobierz('zadanie C', 300),
    ]);
    for (const wynik of wyniki) {
        console.log(wynik);
    }
}

main();
`,
    },
    {
        id: 'nowoczesny',
        label: t("Nowoczesny JavaScript", "Modern JavaScript"),
        code: `class Zadanie {
    #gotowe = false;

    constructor(tytul, priorytet) {
        this.tytul = tytul;
        this.priorytet = priorytet;
    }

    oznacz() {
        this.#gotowe = true;
        return this;
    }

    opis() {
        if (this.#gotowe) return 'ukończone';
        if (this.priorytet === 1) return 'pilne';
        if (this.priorytet <= 3) return 'ważne';
        return 'zwykłe';
    }
}

const zadania = [
    new Zadanie('napisać testy', 1),
    new Zadanie('przejrzeć kod', 2).oznacz(),
    new Zadanie('poczytać dokumentację', 4),
];

for (const zadanie of zadania) {
    console.log(\`\${zadanie.tytul.padEnd(24)} \${zadanie.priorytet} \${zadanie.opis()}\`);
}

const konfiguracja = { tryb: 'dev', poziom: null };
console.log('Tryb:', konfiguracja.tryb ?? 'brak');
console.log('Poziom:', konfiguracja.poziom ?? 1);
`,
    },
];

export function playgroundView() {
    const saved = Store.state.playground.code;
    const initial = saved || EXAMPLES[0].code;
    const savedStdin = saved
        ? (Store.state.playground.stdin ?? '')
        : (EXAMPLES[0].stdin ?? '');
    const runtime = window.JSQUEST?.runtime || {};
    const runtimeLabel = `${runtime.name || 'Node.js'} ${runtime.version || '20'}`;

    return {
        html: `
        <div class="page page-wide">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('playground')} ${t("Piaskownica", "Sandbox")}</span>
                    <h1>${t("Playground JavaScript", "Playground JavaScript")}</h1>
                    <p>${t("Pisz dowolny kod w JavaScripcie, uruchamiaj go w prawdziwym środowisku Node.js i eksperymentuj w izolowanym katalogu. Bez testów i ocen — tylko Ty, konsola i Twoje pomysły. Kod zapisuje się lokalnie w przeglądarce.", "Write any code in JavaScript, run it in a real Node.js environment, and experiment in an isolated directory. No tests or evaluations — just you, the console and your ideas. The code is saved locally in the browser.")}</p>
                </div>
                <div class="hero-actions">
                    <span class="pill">${icon('shield')} ${t("Limit czasu · 8 s", "Timeout · 8 s")}</span>
                    <span class="pill">${icon('code')} ${escapeHtml(runtimeLabel)}</span>
                </div>
            </div>

            <div class="playground-bar">
                <label class="example-select">
                    <span class="sr-only">${t("Wybierz przykład", "Select an example")}</span>
                    <select data-example>
                        ${EXAMPLES.map((example) => `<option value="${example.id}">${escapeHtml(example.label)}</option>`).join('')}
                    </select>
                </label>
                <button class="btn btn-primary" type="button" data-run>${icon('play')} ${t("Uruchom kod", "Run the code")}</button>
                <button class="btn btn-soft" type="button" data-reset>${icon('rotate')} ${t("Wyczyść", "Clear")}</button>
                <button class="btn btn-ghost" type="button" data-copy>${icon('copy')} ${t("Kopiuj kod", "Copy code")}</button>
                <span class="spacer" style="flex:1"></span>
                <span class="tiny muted">${t("Skrót:", "Shortcut:")} <kbd class="kbd">Ctrl</kbd> + <kbd class="kbd">Enter</kbd></span>
            </div>

            <details class="stdin-panel" ${savedStdin ? '' : 'open'}>
                <summary>${icon('terminal')} ${t("Dane wejściowe (stdin)", "Input (stdin)")} <span class="tiny muted">${t("— opcjonalne", "— optional")}</span></summary>
                <textarea class="input" data-stdin rows="3" spellcheck="false" placeholder="${t("Np. 3&#10;1 2 3", "e.g. 3&#10;1 2 3")}">${escapeHtml(savedStdin)}</textarea>
            </details>

            <div class="playground-grid">
                <div class="playground-editor" id="playground-editor"></div>
                <div class="playground-output">
                    <div class="output-head">
                        ${icon('terminal')} ${t("Konsola", "Console")}
                        <span class="run-state" data-run-state>${t("Gotowy", "Ready")}</span>
                    </div>
                    <div class="output-body" id="playground-output-body">
                        ${outputPlaceholder(t("Piaskownica czeka", "The playground is waiting"), t("Wpisz kod i uruchom go. Wyjście programu i błędy pojawią się tutaj.", "Enter the code and run it. Program output and errors will appear here."))}
                    </div>
                </div>
            </div>

            <div class="playground-hints">
                <span>${icon('info')} ${t("Dostępne: biblioteka standardowa Node.js, tablice, obiekty, Map, Set, Promise, klasy i moduły.", "Available: Node.js standard library, arrays, objects, Map, Set, Promise, classes and modules.")}</span>
                <span>${t("Niedostępne celowo:", "Intentionally unavailable:")} <code>child_process</code>, <code>node:net</code>, <code>eval()</code>, <code>fetch()</code> ${t("i operacje usuwające pliki.", "and file deletion operations.")}</span>
            </div>
        </div>`,
        mount(root) {
            const output = root.querySelector('#playground-output-body');
            const state = root.querySelector('[data-run-state]');
            const stdinInput = root.querySelector('[data-stdin]');
            let running = false;
            let saveDebounced = () => {};

            const editor = createEditor(root.querySelector('#playground-editor'), initial, () => {
                saveDebounced();
            });

            saveDebounced = debounce(() => {
                Store.savePlayground(editor.getValue(), stdinInput ? stdinInput.value : null);
            }, 500);

            stdinInput?.addEventListener('input', () => saveDebounced());

            root.querySelector('[data-reset]')?.addEventListener('click', () => {
                editor.setValue("console.log('Witaj w JSQuest!');\n");
                if (stdinInput) stdinInput.value = '';
                Store.savePlayground(editor.getValue(), '');
                output.innerHTML = outputPlaceholder(t("Nowy szkic", "New sketch"), t("Zacznij pisać — kod i dane wejściowe zapiszą się automatycznie.", "Start typing — the code and input will save automatically."));
                if (state) state.textContent = t("Gotowy", "Ready");
                editor.focus();
            });

            root.querySelector('[data-copy]')?.addEventListener('click', async () => {
                const ok = await copyText(editor.getValue());
                toast(ok ? t("Skopiowano kod", "Code copied") : t("Nie udało się skopiować", "Failed to copy"), '', ok ? 'success' : 'error', 2200);
            });

            root.querySelector('[data-example]')?.addEventListener('change', (event) => {
                const example = EXAMPLES.find((item) => item.id === event.target.value);
                if (!example) return;
                editor.setValue(example.code);
                if (stdinInput) stdinInput.value = example.stdin || '';
                editor.focus();
                Store.savePlayground(example.code, example.stdin || '');
                toast(t("Wczytano przykład", "Example loaded"), example.label, 'info', 2200);
            });

            async function run() {
                if (running) return;
                const code = editor.getValue();
                if (!code.trim()) {
                    toast(t("Edytor jest pusty", "Editor is empty"), t("Wpisz kod, zanim uruchomisz playground.", "Enter the code before running the playground."), 'warning');
                    return;
                }

                running = true;
                output.innerHTML = `<div class="run-loading"><span class="loader"></span><span>${t("Uruchamiam kod…", "Running code…")}</span></div>`;
                if (state) state.textContent = t("Uruchamianie…", "Running…");
                const runButtons = root.querySelectorAll('[data-run]');
                runButtons.forEach((button) => {
                    button.disabled = true;
                    button.dataset.label = button.innerHTML;
                    button.innerHTML = `<span class="spinner"></span> ${t("Uruchamiam…", "Running…")}`;
                });

                const stdin = stdinInput ? stdinInput.value : '';
                Store.savePlayground(code, stdin);

                try {
                    const data = await runPlayground(code, stdin);
                    output.innerHTML = renderPlaygroundResult(data.result);
                    if (state) {
                        state.textContent = data.result.compiled === false
                            ? t("Błąd składni", "Syntax error")
                            : data.result.timedOut
                                ? 'Timeout'
                                : data.result.exitCode === 0 ? 'OK' : t("Błąd", "Error");
                    }
                    const achievements = Store.recordPlaygroundRun();
                    document.dispatchEvent(new CustomEvent('jq:progress'));
                    achievements.forEach((achievement) => {
                        setTimeout(() => toast(t("Nowe osiągnięcie!", "New achievement!"), achievement.title, 'success', 5000), 250);
                    });
                } catch (error) {
                    output.innerHTML = `
                        <div class="result-summary fail">
                            <span class="result-orb">${icon('xCircle')}</span>
                            <div class="result-copy">
                                <div class="result-title">${t("Nie udało się uruchomić kodu", "The code failed to run")}</div>
                                <div class="result-sub">${escapeHtml(error.message)}</div>
                            </div>
                        </div>`;
                    if (state) state.textContent = t("Błąd", "Error");
                    toast(t("Błąd playgrounda", "Playground error"), error.message, 'error');
                } finally {
                    running = false;
                    runButtons.forEach((button) => {
                        button.disabled = false;
                        if (button.dataset.label) button.innerHTML = button.dataset.label;
                    });
                }
            }

            root.querySelector('[data-run]')?.addEventListener('click', run);
            editor.getWrapper().addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    run();
                }
            });
        },
    };
}
