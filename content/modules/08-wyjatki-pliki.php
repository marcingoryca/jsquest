<?php

declare(strict_types=1);

return [
    'id' => 'wyjatki-pliki',
    'title' => 'Wyjątki i pliki',
    'subtitle' => 'Obsługa błędów, własne wyjątki, fs i JSON',
    'description' => 'Naucz się reagować na błędy, tworzyć własne klasy wyjątków oraz bezpiecznie czytać i zapisywać dane w plikach.',
    'outcome' => 'Będziesz pisać programy odporne na błędy i zapisywać dane w formatach CSV oraz JSON.',
    'level' => 'Zaawansowany',
    'color' => '#991b1b',
    'icon' => 'alert-triangle',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'wyjatki-podstawy',
            'title' => 'Wyjątki i kontrola błędów',
            'summary' => 'try, catch, finally i throw.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Przechwytywać błędy przez try/catch',
                'Rzucać własne wyjątki przez throw',
                'Wykonywać sprzątanie w finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Błąd zatrzymuje normalny przepływ programu. Blok <code>try</code> zawiera ryzykowny kod, <code>catch</code> obsługuje wyjątek, a <code>finally</code> wykonuje się zawsze. Wyjątek rzucasz przez <code>throw new Error(...)</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Parsowanie liczby',
                    'code' => <<<'JS'
function naLiczbe(tekst) {
    try {
        const liczba = Number(tekst);
        if (Number.isNaN(liczba)) {
            throw new Error('To nie jest liczba');
        }
        return liczba;
    } catch (blad) {
        return `Błąd: ${blad.message}`;
    } finally {
        console.log('Koniec próby');
    }
}

console.log(naLiczbe('42'));
console.log(naLiczbe('abc'));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>throw</code> przerywa funkcję i przekazuje sterowanie do najbliższego <code>catch</code>.',
                        '<code>catch (blad)</code> otrzymuje obiekt wyjątku.',
                        '<code>finally</code> wykonuje się niezależnie od tego, czy był błąd.',
                        '<code>Number.isNaN()</code> bezpiecznie sprawdza wynik konwersji.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Obsłuż konwersję na liczbę.',
                'instructions' => '<p>Napisz funkcję <code>naLiczbe(tekst)</code>, która konwertuje tekst na liczbę. Dla wartości nieliczbowej rzuca błąd <code>To nie jest liczba</code> i zwraca <code>Błąd: To nie jest liczba</code>. W bloku <code>finally</code> wypisz <code>Koniec próby</code>. Wypisz wynik dla <code>42</code> i <code>abc</code>.</p><pre class="inline-output">Koniec próby\\n42\\nKoniec próby\\nBłąd: To nie jest liczba</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function naLiczbe(tekst) {
    try {
        // Konwertuj i sprawdź NaN
    } catch (blad) {
        // Zwróć komunikat błędu
    } finally {
        // Wypisz Koniec próby
    }
}

console.log(naLiczbe('42'));
console.log(naLiczbe('abc'));
JS,
                'hints' => [
                    'Użyj <code>Number(tekst)</code> i <code>Number.isNaN()</code>.',
                    'Wyjątek rzuć przez <code>throw new Error(\'To nie jest liczba\')</code>.',
                ],
                'solution' => <<<'JS'
function naLiczbe(tekst) {
    try {
        const liczba = Number(tekst);
        if (Number.isNaN(liczba)) {
            throw new Error('To nie jest liczba');
        }
        return liczba;
    } catch (blad) {
        return `Błąd: ${blad.message}`;
    } finally {
        console.log('Koniec próby');
    }
}

console.log(naLiczbe('42'));
console.log(naLiczbe('abc'));
JS,
                'tests' => [
                    [
                        'name' => 'Try, catch i finally',
                        'mode' => 'output',
                        'expect' => "Koniec próby\n42\nKoniec próby\nBłąd: To nie jest liczba",
                    ],
                    [
                        'name' => 'Używa finally',
                        'mode' => 'source',
                        'pattern' => '#\bfinally\s*\{#',
                        'message' => 'Dodaj blok finally.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'wlasne-wyjatki',
            'title' => 'Własne wyjątki',
            'summary' => 'Klasy błędów dziedziczące po Error.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Tworzyć klasę wyjątku przez extends Error',
                'Dodawać pole kontekstu do błędu',
                'Rozpoznawać typ błędu przez instanceof',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Własny wyjątek to klasa dziedzicząca po <code>Error</code>. Dzięki temu możesz odróżnić błąd walidacji od błędu systemowego i dołączyć dodatkowe informacje, np. nazwę niepoprawnego pola.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Błąd walidacji',
                    'code' => <<<'JS'
class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        this.name = 'BladWalidacji';
        this.pole = pole;
    }
}

function sprawdz(dane) {
    if (!dane.email.includes('@')) {
        throw new BladWalidacji('email');
    }
    return 'Dane poprawne';
}

try {
    sprawdz({ email: 'ala' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>super(wiadomosc)</code> ustawia <code>message</code> błędu.',
                        '<code>this.name</code> ułatwia rozpoznanie błędu w logach.',
                        '<code>instanceof</code> sprawdza, czy błąd jest konkretnego typu.',
                        'Dodatkowe pola, jak <code>pole</code>, przenoszą kontekst błędu.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Utwórz wyjątek walidacji.',
                'instructions' => '<p>Zdefiniuj klasę <code>BladWalidacji</code> dziedziczącą po <code>Error</code>, która przyjmuje nazwę pola, ustawia komunikat <code>Pole email jest nieprawidłowe</code>, nazwę <code>BladWalidacji</code> i pole <code>pole</code>. Funkcja <code>sprawdz()</code> ma rzucać ten błąd, gdy e-mail nie zawiera <code>@</code>. Wypisz wynik <code>instanceof</code>, nazwę, pole i komunikat.</p><pre class="inline-output">true\\nBladWalidacji\\nemail\\nPole email jest nieprawidłowe</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        // Ustaw name i pole
    }
}

function sprawdz(dane) {
    // Rzuć błąd, gdy brak @
}

try {
    sprawdz({ email: 'ala' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}
JS,
                'hints' => [
                    'W konstruktorze ustaw <code>this.name = \'BladWalidacji\'</code> i <code>this.pole = pole</code>.',
                    'Warunek: <code>!dane.email.includes(\'@\')</code>.',
                ],
                'solution' => <<<'JS'
class BladWalidacji extends Error {
    constructor(pole) {
        super(`Pole ${pole} jest nieprawidłowe`);
        this.name = 'BladWalidacji';
        this.pole = pole;
    }
}

function sprawdz(dane) {
    if (!dane.email.includes('@')) {
        throw new BladWalidacji('email');
    }
    return 'Dane poprawne';
}

try {
    sprawdz({ email: 'ala' });
} catch (blad) {
    console.log(blad instanceof BladWalidacji);
    console.log(blad.name);
    console.log(blad.pole);
    console.log(blad.message);
}
JS,
                'tests' => [
                    [
                        'name' => 'Własny błąd walidacji',
                        'mode' => 'output',
                        'expect' => "true\nBladWalidacji\nemail\nPole email jest nieprawidłowe",
                    ],
                    [
                        'name' => 'Dziedziczy po Error',
                        'mode' => 'source',
                        'pattern' => '#class\s+BladWalidacji\s+extends\s+Error#',
                        'message' => 'Klasa błędu ma dziedziczyć po Error.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'pliki-kontekst',
            'title' => 'Pliki i sprzątanie zasobów',
            'summary' => 'fs, ścieżki i blok finally.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Czytać i zapisywać pliki przez node:fs',
                'Budować ścieżki względne',
                'Zwalniać zasoby w finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'W Node.js moduł <code>node:fs</code> obsługuje pliki. <code>writeFileSync()</code> zapisuje tekst, a <code>readFileSync()</code> go odczytuje. Zasoby należy zwalniać nawet przy błędzie — do tego służy <code>finally</code>. Kod zadania działa w osobnym katalogu roboczym.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zapis i odczyt pliku',
                    'code' => <<<'JS'
const fs = require('node:fs');
const sciezka = 'notatka.txt';

fs.writeFileSync(sciezka, 'Ala\nTomek\n', 'utf8');

let odczytano = false;
let tekst = '';
try {
    tekst = fs.readFileSync(sciezka, 'utf8');
    odczytano = true;
} finally {
    console.log(`Odczyt: ${odczytano}`);
}

console.log(tekst.trim().split('\n').length);
console.log(tekst.trim().split('\n').join(' | '));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>require(\'node:fs\')</code> importuje moduł systemu plików.',
                        'Ścieżka względna jest liczona od katalogu uruchomienia.',
                        '<code>readFileSync(sciezka, \'utf8\')</code> zwraca tekst.',
                        '<code>finally</code> wykonuje się także wtedy, gdy odczyt rzuci wyjątek.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zapisz i odczytaj notatkę.',
                'instructions' => '<p>Zapisz do pliku <code>notatka.txt</code> dwie linie: <code>Ala</code> i <code>Tomek</code>. Następnie odczytaj plik w bloku <code>try</code>, ustaw flagę powodzenia i wypisz ją w <code>finally</code> jako <code>Odczyt: true</code>. Wypisz liczbę linii i imiona połączone separatorem <code> | </code>.</p><pre class="inline-output">Odczyt: true\\n2\\nAla | Tomek</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const fs = require('node:fs');
const sciezka = 'notatka.txt';

// Zapisz plik
let odczytano = false;
let tekst = '';
try {
    // Odczytaj plik
} finally {
    console.log(`Odczyt: ${odczytano}`);
}
JS,
                'hints' => [
                    'Zapis: <code>fs.writeFileSync(sciezka, \'Ala\\nTomek\\n\', \'utf8\')</code>.',
                    'Odczyt: <code>tekst = fs.readFileSync(sciezka, \'utf8\')</code>.',
                ],
                'solution' => <<<'JS'
const fs = require('node:fs');
const sciezka = 'notatka.txt';

fs.writeFileSync(sciezka, 'Ala\nTomek\n', 'utf8');

let odczytano = false;
let tekst = '';
try {
    tekst = fs.readFileSync(sciezka, 'utf8');
    odczytano = true;
} finally {
    console.log(`Odczyt: ${odczytano}`);
}

console.log(tekst.trim().split('\n').length);
console.log(tekst.trim().split('\n').join(' | '));
JS,
                'tests' => [
                    [
                        'name' => 'Zapis i odczyt pliku',
                        'mode' => 'output',
                        'expect' => "Odczyt: true\n2\nAla | Tomek",
                    ],
                    [
                        'name' => 'Używa node:fs',
                        'mode' => 'source',
                        'pattern' => '#require\s*\(\s*[\'"]node:fs[\'"]\s*\)#',
                        'message' => 'Zaimportuj moduł node:fs.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'csv-json',
            'title' => 'CSV i JSON',
            'summary' => 'Wymiana danych i serializacja.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Parsować prosty tekst CSV',
                'Serializować dane przez JSON.stringify',
                'Odczytywać dane przez JSON.parse',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'CSV to wiersze oddzielone znakiem nowej linii i kolumny oddzielone przecinkiem. JSON to standardowy format wymiany danych w JavaScripcie. <code>JSON.stringify()</code> zamienia obiekt na tekst, a <code>JSON.parse()</code> odtwarza z niego strukturę.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'CSV do JSON',
                    'code' => <<<'JS'
const csv = 'imie,punkty\nAla,82\nTomek,47';
const [naglowek, ...wiersze] = csv.split('\n');
const klucze = naglowek.split(',');

const dane = wiersze.map((wiersz) => {
    const wartosci = wiersz.split(',');
    return Object.fromEntries(
        klucze.map((klucz, indeks) => [klucz, indeks === 0 ? wartosci[indeks] : Number(wartosci[indeks])])
    );
});

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>split()</code> dzieli tekst, a destrukturyzacja wyciąga pierwszą linię.',
                        '<code>Object.fromEntries()</code> buduje obiekt z par klucz-wartość.',
                        '<code>JSON.stringify()</code> pomija funkcje i <code>undefined</code>.',
                        '<code>JSON.parse()</code> rzuca wyjątek przy niepoprawnym tekście.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zamień CSV na JSON.',
                'instructions' => '<p>Dla tekstu <code>imie,punkty\\nAla,82\\nTomek,47</code> zbuduj tablicę obiektów, w której pole <code>punkty</code> jest liczbą. Wypisz wynik przez <code>JSON.stringify()</code>, a potem odczytaj go przez <code>JSON.parse()</code> i wypisz <code>true</code> oraz liczbę rekordów.</p><pre class="inline-output">[{"imie":"Ala","punkty":82},{"imie":"Tomek","punkty":47}]\\ntrue\\n2</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const csv = 'imie,punkty\nAla,82\nTomek,47';

// Podziel CSV i zbuduj tablicę obiektów

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);
JS,
                'hints' => [
                    'Pierwszy wiersz to nazwy kolumn.',
                    'Drugą kolumnę zamień na liczbę przez <code>Number()</code>.',
                    '<code>Object.fromEntries(klucze.map(...))</code> uprości budowę obiektu.',
                ],
                'solution' => <<<'JS'
const csv = 'imie,punkty\nAla,82\nTomek,47';
const [naglowek, ...wiersze] = csv.split('\n');
const klucze = naglowek.split(',');

const dane = wiersze.map((wiersz) => {
    const wartosci = wiersz.split(',');
    return Object.fromEntries(
        klucze.map((klucz, indeks) => [klucz, indeks === 0 ? wartosci[indeks] : Number(wartosci[indeks])])
    );
});

console.log(JSON.stringify(dane));
const odczyt = JSON.parse(JSON.stringify({ ok: true, dane }));
console.log(odczyt.ok);
console.log(odczyt.dane.length);
JS,
                'tests' => [
                    [
                        'name' => 'CSV jako JSON',
                        'mode' => 'output',
                        'expect' => "[{\"imie\":\"Ala\",\"punkty\":82},{\"imie\":\"Tomek\",\"punkty\":47}]\ntrue\n2",
                    ],
                    [
                        'name' => 'Używa JSON.stringify i parse',
                        'mode' => 'source',
                        'pattern' => '#JSON\.stringify\s*\([\s\S]*?JSON\.parse\s*\(#',
                        'message' => 'Użyj JSON.stringify() i JSON.parse().',
                    ],
                ],
            ],
        ],
    ],
];
