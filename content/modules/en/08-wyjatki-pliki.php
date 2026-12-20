<?php

declare(strict_types=1);

return [
    'id' => 'wyjatki-pliki',
    'title' => 'Exceptions and files',
    'subtitle' => 'Error handling, custom exceptions, fs and JSON',
    'description' => 'Learn to respond to errors, create your own exception classes, and safely read and write data to files.',
    'outcome' => 'You will write error-tolerant programs and save data in CSV and JSON formats.',
    'level' => 'Advanced',
    'color' => '#991b1b',
    'icon' => 'alert-triangle',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'wyjatki-podstawy',
            'title' => 'Exceptions and error control',
            'summary' => 'try, catch, finally and throw.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Catch errors via try/catch',
                'Throw your own exceptions via throw',
                'Perform cleanup in finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An error stops normal program flow. The <code>try </code> block contains risky code, <code>catch </code> handles an exception, and <code>finally </code> always executes. You throw an exception with <code>throw new Error(...)</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Parsing a number',
                    'code' => 'function naLiczbe(tekst) {
    try {
        const liczba = Number(tekst);
        if (Number.isNaN(liczba)) {
            throw new Error(\'To nie jest liczba\');
        }
        return liczba;
    } catch (blad) {
        return `Błąd: ${blad.message}`;
    } finally {
        console.log(\'Koniec próby\');
    }
}

console.log(naLiczbe(\'42\'));
console.log(naLiczbe(\'abc\'));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>throw </code> terminates the function and transfers control to the nearest <code>catch </code>.',
                        '<code>catch (blad)</code> receives an exception object.',
                        '<code>finally </code> executes regardless of whether there was an error.',
                        '<code>Number.isNaN()</code> safely checks the conversion result.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Handle conversion to number.',
                'instructions' => '<p>Write a function <code>naLiczbe(tekst)</code> that converts text to a number. For a non-numeric value, it throws the error <code>To nie jest liczba </code> and returns <code>Błąd: To nie jest liczba </code>. In the <code>finally </code> block, write <code>Koniec próby </code>. Print the result for <code>42 </code> and <code>abc </code>.</p><pre class="inline-output">Koniec próby\\n42\\nKoniec próby\\nBłąd: To nie jest liczba </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function naLiczbe(tekst) {
    try {
        // Convert and check NaN
    } catch (blad) {
        // Return an error message
    } finally {
        // Print End of trial
    }
}

console.log(naLiczbe(\'42\'));
console.log(naLiczbe(\'abc\'));',
                'hints' => [
                    'Use <code>Number(tekst)</code> and <code>Number.isNaN()</code>.',
                    'Throw an exception with <code>throw new Error(\'To nie jest liczba\')</code>.',
                ],
                'solution' => 'function naLiczbe(tekst) {
    try {
        const liczba = Number(tekst);
        if (Number.isNaN(liczba)) {
            throw new Error(\'To nie jest liczba\');
        }
        return liczba;
    } catch (blad) {
        return `Błąd: ${blad.message}`;
    } finally {
        console.log(\'Koniec próby\');
    }
}

console.log(naLiczbe(\'42\'));
console.log(naLiczbe(\'abc\'));',
                'tests' => [
                    [
                        'name' => 'Try, catch and finally',
                        'mode' => 'output',
                        'expect' => 'Koniec próby
42
Koniec próby
Błąd: To nie jest liczba',
                    ],
                    [
                        'name' => 'Uses finally',
                        'mode' => 'source',
                        'pattern' => '#\\bfinally\\s*\\{#',
                        'message' => 'Add a finally block.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'wlasne-wyjatki',
            'title' => 'Custom exceptions',
            'summary' => 'Error classes inheriting from Error.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Create an exception class by extends Error',
                'Add a context field to the error',
                'Recognize error type via instanceof',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A custom exception is a class inheriting from <code>Error </code>. This allows you to distinguish a validation error from a system error and include additional information, such as the name of the incorrect field.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Validation error',
                    'code' => 'class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        this.name = \'BladWalidacji\';
        this.pole = pole;
    }
}

function sprawdz(dane) {
    if (!dane.email.includes(\'@\')) {
        throw new BladWalidacji(\'email\');
    }
    return \'Dane poprawne\';
}

try {
    sprawdz({ email: \'ala\' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>super(wiadomosc)</code> sets <code>message </code> error.',
                        '<code>this.name </code> makes it easier to recognize the error in the logs.',
                        '<code>instanceof </code> checks whether the error is of a specific type.',
                        'Additional fields, such as <code>pole </code>, carry the context of the error.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Create a validation exception.',
                'instructions' => '<p>Define a class <code>BladWalidacji </code> inheriting from <code>Error </code> that takes a field name, sets the message <code>Pole email jest nieprawidłowe </code>, the name <code>BladWalidacji </code>, and the field <code>pole </code>. The <code>sprawdz()</code> function is supposed to throw this error when the email does not contain <code>@</code>. Print the result <code>instanceof </code>, name, field and message.</p><pre class="inline-output">true\\nBladWalidacji\\nemail\\nPole email jest nieprawidłowe </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        // Set name and field
    }
}

function sprawdz(dane) {
    // Throw error when @ is missing
}

try {
    sprawdz({ email: \'ala\' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}',
                'hints' => [
                    'In the constructor, set <code>this.name = \'BladWalidacji\'</code> and <code>this.pole = pole </code>.',
                    'Condition: <code>!dane.email.includes(\'@\')</code>.',
                ],
                'solution' => 'class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        this.name = \'BladWalidacji\';
        this.pole = pole;
    }
}

function sprawdz(dane) {
    if (!dane.email.includes(\'@\')) {
        throw new BladWalidacji(\'email\');
    }
    return \'Dane poprawne\';
}

try {
    sprawdz({ email: \'ala\' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}',
                'tests' => [
                    [
                        'name' => 'Own validation error',
                        'mode' => 'output',
                        'expect' => 'true
BladWalidacji
email
Pole email jest nieprawidłowe',
                    ],
                    [
                        'name' => 'Inherits from Error',
                        'mode' => 'source',
                        'pattern' => '#class\\s+BladWalidacji\\s+extends\\s+Error#',
                        'message' => 'The error class is supposed to inherit from Error.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'pliki-kontekst',
            'title' => 'Files and resource cleaning',
            'summary' => 'fs, paths and finally block.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Read and write files via node:fs',
                'Build relative paths',
                'Release resources in finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'In Node.js, the <code>node:fs </code> module handles files. <code>writeFileSync()</code> writes the text and <code>readFileSync()</code> reads it. Resources should be freed even in the event of an error — this is what <code>finally </code> is for. The task code runs in a separate working directory.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Writing and reading a file',
                    'code' => 'const fs = require(\'node:fs\');
const sciezka = \'notatka.txt\';

fs.writeFileSync(sciezka, \'Ala\\nTomek\\n\', \'utf8\');

let odczytano = false;
let tekst = \'\';
try {
    tekst = fs.readFileSync(sciezka, \'utf8\');
    odczytano = true;
} finally {
    console.log(`Odczyt: ${odczytano}`);
}

console.log(tekst.trim().split(\'\\n\').length);
console.log(tekst.trim().split(\'\\n\').join(\' | \'));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>require(\'node:fs\')</code> imports a filesystem module.',
                        'The relative path is counted from the startup directory.',
                        '<code>readFileSync(sciezka, \'utf8\')</code> returns text.',
                        '<code>finally </code> is also executed when reading throws an exception.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Save and read the note.',
                'instructions' => '<p>Save two lines to the <code>notatka.txt </code> file: <code>Ala </code> and <code>Tomek </code>. Then read the file in the <code>try </code> block, set the success flag and print it in <code>finally </code> as <code>Odczyt: true </code>. List the number of lines and names joined by the separator <code> |</code>.</p><pre class="inline-output">Odczyt: true\\n2\\nAla | Tomek </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const fs = require(\'node:fs\');
const sciezka = \'notatka.txt\';

// Save the file
let odczytano = false;
let tekst = \'\';
try {
    // Read file
} finally {
    console.log(`Odczyt: ${odczytano}`);
}',
                'hints' => [
                    'Transcript: <code>fs.writeFileSync(sciezka, \'Ala\\nTomek\\n\', \'utf8\')</code>.',
                    'Read: <code>tekst = fs.readFileSync(sciezka, \'utf8\')</code>.',
                ],
                'solution' => 'const fs = require(\'node:fs\');
const sciezka = \'notatka.txt\';

fs.writeFileSync(sciezka, \'Ala\\nTomek\\n\', \'utf8\');

let odczytano = false;
let tekst = \'\';
try {
    tekst = fs.readFileSync(sciezka, \'utf8\');
    odczytano = true;
} finally {
    console.log(`Odczyt: ${odczytano}`);
}

console.log(tekst.trim().split(\'\\n\').length);
console.log(tekst.trim().split(\'\\n\').join(\' | \'));',
                'tests' => [
                    [
                        'name' => 'Writing and reading a file',
                        'mode' => 'output',
                        'expect' => 'Odczyt: true
2
Ala | Tomek',
                    ],
                    [
                        'name' => 'Uses node:fs',
                        'mode' => 'source',
                        'pattern' => '#require\\s*\\(\\s*[\'"]node:fs[\'"]\\s*\\)#',
                        'message' => 'Import the node:fs module.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'csv-json',
            'title' => 'CSV and JSON',
            'summary' => 'Data exchange and serialization.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Parse simple CSV text',
                'Serialize data via JSON.stringify',
                'Read data via JSON.parse',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'CSV consists of newline-separated rows and comma-separated columns. JSON is the standard data exchange format in JavaScript. <code>JSON.stringify()</code> converts the object to text, and <code>JSON.parse()</code> recreates the structure from it.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'CSV to JSON',
                    'code' => 'const csv = \'imie,punkty\\nAla,82\\nTomek,47\';
const [naglowek, ...wiersze] = csv.split(\'\\n\');
const klucze = naglowek.split(\',\');

const dane = wiersze.map((wiersz) => {
    const wartosci = wiersz.split(\',\');
    return Object.fromEntries(
        klucze.map((klucz, indeks) => [klucz, indeks === 0 ? wartosci[indeks] : Number(wartosci[indeks])])
    );
});

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>split()</code> splits the text and destructuring extracts the first line.',
                        '<code>Object.fromEntries()</code> builds an object from key-value pairs.',
                        '<code>JSON.stringify()</code> skips functions and <code>undefined </code>.',
                        '<code>JSON.parse()</code> throws an exception on invalid text.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Convert CSV to JSON.',
                'instructions' => '<p>For the text <code>imie,punkty\\nAla,82\\nTomek,47 </code>, build an array of objects in which the field <code>punkty </code> is a number. Print the result with <code>JSON.stringify()</code>, then read it with <code>JSON.parse()</code> and print <code>true </code> and the number of records.</p><pre class="inline-output">[{"imie":"Ala","punkty":82},{"imie":"Tomek","punkty":47}]\\ntrue\\n2 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const csv = \'imie,punkty\\nAla,82\\nTomek,47\';

// Split the CSV and build an array of objects

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);',
                'hints' => [
                    'The first line is the column names.',
                    'Replace the second column with a number with <code>Number()</code>.',
                    '<code>Object.fromEntries(klucze.map(...))</code> will simplify the construction of the object.',
                ],
                'solution' => 'const csv = \'imie,punkty\\nAla,82\\nTomek,47\';
const [naglowek, ...wiersze] = csv.split(\'\\n\');
const klucze = naglowek.split(\',\');

const dane = wiersze.map((wiersz) => {
    const wartosci = wiersz.split(\',\');
    return Object.fromEntries(
        klucze.map((klucz, indeks) => [klucz, indeks === 0 ? wartosci[indeks] : Number(wartosci[indeks])])
    );
});

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);',
                'tests' => [
                    [
                        'name' => 'CSV as JSON',
                        'mode' => 'output',
                        'expect' => '[{"imie":"Ala","punkty":82},{"imie":"Tomek","punkty":47}]
true
2',
                    ],
                    [
                        'name' => 'Uses JSON.stringify and parse',
                        'mode' => 'source',
                        'pattern' => '#JSON\\.stringify\\s*\\([\\s\\S]*?JSON\\.parse\\s*\\(#',
                        'message' => 'Use JSON.stringify() and JSON.parse().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
