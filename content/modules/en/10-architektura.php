<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Application architecture',
    'subtitle' => 'Layers, patterns, tests and logging',
    'description' => 'Separate business logic from data, use strategies and factories, write unit tests and readable logs.',
    'outcome' => 'You will structure code into layers and secure it with tests.',
    'level' => 'Advanced',
    'color' => '#881337',
    'icon' => 'layout',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'warstwy-repozytorium',
            'title' => 'Layers and repository',
            'summary' => 'Separating logic from data storage.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Create a repository as a data access layer',
                'Hide storage details',
                'Use the add, get and all methods',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The repository is the intermediary layer between the application logic and the data source. The rest of the code doesn\'t know whether the data is in an array, database or file. The repository provides simple operations: add, download and all.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'In-memory repository',
                    'code' => 'class Repozytorium {
    #dane = new Map();

    dodaj(produkt) {
        this.#dane.set(produkt.id, produkt);
    }

    pobierz(id) {
        return this.#dane.get(id) ?? null;
    }

    wszystkie() {
        return [...this.#dane.values()];
    }
}

const repo = new Repozytorium();
repo.dodaj({ id: 1, nazwa: \'kawa\' });
repo.dodaj({ id: 2, nazwa: \'herbata\' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The repository hides how data is stored.',
                        '<code>Map </code> gives quick access by ID.',
                        'Missing record represents <code>null </code> or <code>undefined </code> — establish one convention.',
                        'The layer above should not know the details of the SQL or file structure.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a product repository.',
                'instructions' => '<p>Define a class <code>Repozytorium </code> with a private map, methods <code>dodaj()</code>, <code>pobierz()</code> and <code>wszystkie()</code>. Add coffee (id 1) and tea (id 2). List product name 1, download result id 9 and the number of all products.</p><pre class="inline-output">kawa\\nnull\\n2 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Repozytorium {
    #dane = new Map();

    dodaj(produkt) {
        // Save the product
    }

    pobierz(id) {
        // Return product or null
    }

    wszystkie() {
        // Return an array of products
    }
}

const repo = new Repozytorium();
repo.dodaj({ id: 1, nazwa: \'kawa\' });
repo.dodaj({ id: 2, nazwa: \'herbata\' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);',
                'hints' => [
                    'The entry is <code>this.#dane.set(produkt.id, produkt)</code>.',
                    'Replace missing value with <code>?? null </code>.',
                ],
                'solution' => 'class Repozytorium {
    #dane = new Map();

    dodaj(produkt) {
        this.#dane.set(produkt.id, produkt);
    }

    pobierz(id) {
        return this.#dane.get(id) ?? null;
    }

    wszystkie() {
        return [...this.#dane.values()];
    }
}

const repo = new Repozytorium();
repo.dodaj({ id: 1, nazwa: \'kawa\' });
repo.dodaj({ id: 2, nazwa: \'herbata\' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);',
                'tests' => [
                    [
                        'name' => 'Product repository',
                        'mode' => 'output',
                        'expect' => 'kawa
null
2',
                    ],
                    [
                        'name' => 'Hides data in Maps',
                        'mode' => 'source',
                        'pattern' => '~#dane\\s*=\\s*new\\s+Map~',
                        'message' => 'Store data in a private Map.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'wzorce-strategia',
            'title' => 'Strategy and the factory',
            'summary' => 'Interchangeable algorithms instead of if\'s.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Define strategies as functions',
                'Choose a strategy by key',
                'Handle an unknown strategy with an error',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The strategy pattern consists of interchangeable implementations of the same task. Instead of the long <code>if/else </code>, you keep the functions in an object and select the right one by name. The factory can additionally create a ready-made object based on the configuration.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Delivery costs',
                    'code' => 'const strategie = {
    kurier: (waga) => (waga <= 10 ? 15 : 0),
    paczkomat: () => 12,
    odbior: () => 0,
};

function koszt(metoda, waga = 1) {
    const strategia = strategie[metoda];
    if (!strategia) {
        throw new Error(`Nieznana metoda: ${metoda}`);
    }
    return strategia(waga);
}

console.log(koszt(\'kurier\', 5));
console.log(koszt(\'paczkomat\'));
console.log(koszt(\'odbior\'));
try {
    koszt(\'dron\');
} catch (blad) {
    console.log(blad.message);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Strategy is a function with a common entry and exit contract.',
                        'The object maps the method name to the implementation.',
                        'Unknown key should end with a readable error.',
                        'Adding a new method does not require changing existing conditions.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build delivery cost strategies.',
                'instructions' => '<p>Create a strategy object: <code>kurier </code> costs PLN 15 for weights up to 10 kg, <code>paczkomat </code> PLN 12, and <code>odbior </code> PLN 0. The <code>koszt(metoda, waga = 1)</code> function is supposed to select a strategy and throw the <code>Nieznana metoda: dron </code> error. List the three costs and the error message.</p><pre class="inline-output">15\\n12\\n0\\nNieznana metoda: dron </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const strategie = {
    kurier: (waga) => (waga <= 10 ? 15 : 0),
    paczkomat: () => 12,
    odbior: () => 0,
};

function koszt(metoda, waga = 1) {
    // Choose a strategy or throw an error
}

console.log(koszt(\'kurier\', 5));
console.log(koszt(\'paczkomat\'));
console.log(koszt(\'odbior\'));
try {
    koszt(\'dron\');
} catch (blad) {
    console.log(blad.message);
}',
                'hints' => [
                    'Download strategy via <code>strategie[metoda]</code>.',
                    'When the strategy does not exist, cast <code>new Error(...)</code>.',
                ],
                'solution' => 'const strategie = {
    kurier: (waga) => (waga <= 10 ? 15 : 0),
    paczkomat: () => 12,
    odbior: () => 0,
};

function koszt(metoda, waga = 1) {
    const strategia = strategie[metoda];
    if (!strategia) {
        throw new Error(`Nieznana metoda: ${metoda}`);
    }
    return strategia(waga);
}

console.log(koszt(\'kurier\', 5));
console.log(koszt(\'paczkomat\'));
console.log(koszt(\'odbior\'));
try {
    koszt(\'dron\');
} catch (blad) {
    console.log(blad.message);
}',
                'tests' => [
                    [
                        'name' => 'Delivery costs',
                        'mode' => 'output',
                        'expect' => '15
12
0
Nieznana metoda: dron',
                    ],
                    [
                        'name' => 'Selects a strategy from an object',
                        'mode' => 'source',
                        'pattern' => '#strategie\\s*\\[metoda\\]#',
                        'message' => 'Select strategy via strategies[method].',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'testy-jednostkowe',
            'title' => 'Unit tests',
            'summary' => 'node:assert and its own mini-runner.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Write assertions via node:assert',
                'Organize tests into functions',
                'Report OK or FAIL result',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A unit test checks a small piece of code in isolation. In Node.js you can use <code>node:assert/strict </code> and the built-in <code>node:test </code>. In this task, we will build a minimal runner to make the result readable and predictable.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Mini test runner',
                    'code' => 'const assert = require(\'node:assert/strict\');

function suma(a, b) {
    return a + b;
}

function test(nazwa, funkcja) {
    try {
        funkcja();
        console.log(`OK ${nazwa}`);
    } catch (blad) {
        console.log(`FAIL ${nazwa}`);
    }
}

test(\'suma dodatnich\', () => assert.equal(suma(2, 3), 5));
test(\'suma ujemnych\', () => assert.equal(suma(-2, -3), -5));
test(\'błędny oczekiwany wynik\', () => assert.equal(suma(2, 2), 5));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>assert.equal()</code> compares values.',
                        'A failed assertion throws an exception that is caught by the runner.',
                        'The test name should describe the behavior, not the implementation.',
                        'A good test is fast, independent and repeatable.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Write tests for the sum function.',
                'instructions' => '<p>Import <code>node:assert/strict </code>, write a function <code>suma(a, b)</code> and a runner <code>test(nazwa, funkcja)</code> that prints <code>OK nazwa </code> or <code>FAIL nazwa </code>. Run three tests: the sum of 2 and 3 equals 5, the sum of -2 and -3 equals -5, and the intentionally incorrect expectation of 5 for 2 + 2.</p><pre class="inline-output">OK suma dodatnich\\nOK suma ujemnych\\nFAIL błędny oczekiwany wynik </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const assert = require(\'node:assert/strict\');

function suma(a, b) {
    // Return the total
}

function test(nazwa, funkcja) {
    // Print OK or FAIL
}

test(\'suma dodatnich\', () => assert.equal(suma(2, 3), 5));
test(\'suma ujemnych\', () => assert.equal(suma(-2, -3), -5));
test(\'błędny oczekiwany wynik\', () => assert.equal(suma(2, 2), 5));',
                'hints' => [
                    'In <code>test </code> use <code>try/catch </code>.',
                    'The assertion is <code>assert.equal(otrzymano, oczekiwano)</code>.',
                ],
                'solution' => 'const assert = require(\'node:assert/strict\');

function suma(a, b) {
    return a + b;
}

function test(nazwa, funkcja) {
    try {
        funkcja();
        console.log(`OK ${nazwa}`);
    } catch (blad) {
        console.log(`FAIL ${nazwa}`);
    }
}

test(\'suma dodatnich\', () => assert.equal(suma(2, 3), 5));
test(\'suma ujemnych\', () => assert.equal(suma(-2, -3), -5));
test(\'błędny oczekiwany wynik\', () => assert.equal(suma(2, 2), 5));',
                'tests' => [
                    [
                        'name' => 'Test result',
                        'mode' => 'output',
                        'expect' => 'OK suma dodatnich
OK suma ujemnych
FAIL błędny oczekiwany wynik',
                    ],
                    [
                        'name' => 'Uses node:assert',
                        'mode' => 'source',
                        'pattern' => '#require\\s*\\(\\s*[\'"]node:assert/strict[\'"]\\s*\\)#',
                        'message' => 'Import node:assert/strict.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'logging',
            'title' => 'Login and configuration',
            'summary' => 'Log levels and logger factory.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Define logging levels',
                'Filter messages by threshold',
                'Build logger by factory',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Good logs have a level (info, warn, error), a timestamp or context, and a fixed format. The login threshold allows you to hide information messages in production and show them in development. The logger factory closes the configuration in one place.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Logger with threshold',
                    'code' => 'const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    return (poziom, tekst) => {
        if (POZIOMY[poziom] >= POZIOMY[prog]) {
            console.log(`[${poziom.toUpperCase()}] ${tekst}`);
        }
    };
}

const log = utworzLogger(\'warn\');
log(\'info\', \'start aplikacji\');
log(\'warn\', \'wolne połączenie\');
log(\'error\', \'brak pliku konfiguracji\');',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>info </code> is the lowest, <code>error </code> is the highest.',
                        'The <code>warn </code> threshold allows warnings and errors to pass.',
                        'Logger is a function returned from the factory — the closure remembers the threshold.',
                        'The log format should be fixed to make it easier to search.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a logger with filtering.',
                'instructions' => '<p>Define levels <code>info: 1 </code>, <code>warn: 2 </code>, <code>error: 3 </code>. Write a <code>utworzLogger(prog)</code> factory that returns a function that prints <code>[POZIOM] tekst </code> only for levels equal to or above the threshold. Create a logger with the threshold <code>warn </code> and log the info, warning and error messages.</p><pre class="inline-output">[WARN] wolne połączenie\\n[ERROR] brak pliku konfiguracji </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    // Return the logging function
}

const log = utworzLogger(\'warn\');
log(\'info\', \'start aplikacji\');
log(\'warn\', \'wolne połączenie\');
log(\'error\', \'brak pliku konfiguracji\');',
                'hints' => [
                    'Compare <code>POZIOMY[poziom]</code> with <code>POZIOMY[prog]</code>.',
                    'Replace level with <code>toUpperCase()</code>.',
                ],
                'solution' => 'const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    return (poziom, tekst) => {
        if (POZIOMY[poziom] >= POZIOMY[prog]) {
            console.log(`[${poziom.toUpperCase()}] ${tekst}`);
        }
    };
}

const log = utworzLogger(\'warn\');
log(\'info\', \'start aplikacji\');
log(\'warn\', \'wolne połączenie\');
log(\'error\', \'brak pliku konfiguracji\');',
                'tests' => [
                    [
                        'name' => 'Log filtering',
                        'mode' => 'output',
                        'expect' => '[WARN] wolne połączenie
[ERROR] brak pliku konfiguracji',
                    ],
                    [
                        'name' => 'Uses the level threshold',
                        'mode' => 'source',
                        'pattern' => '#POZIOMY\\s*\\[\\s*poziom\\s*\\]\\s*>=\\s*POZIOMY\\s*\\[\\s*prog\\s*\\]#',
                        'message' => 'Compare the message level with the logger threshold.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
