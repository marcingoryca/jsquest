<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Architektura aplikacji',
    'subtitle' => 'Warstwy, wzorce, testy i logowanie',
    'description' => 'Oddziel logikę biznesową od danych, stosuj strategie i fabryki, pisz testy jednostkowe oraz czytelne logi.',
    'outcome' => 'Będziesz strukturyzować kod w warstwy i zabezpieczać go testami.',
    'level' => 'Zaawansowany',
    'color' => '#881337',
    'icon' => 'layout',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'warstwy-repozytorium',
            'title' => 'Warstwy i repozytorium',
            'summary' => 'Oddzielanie logiki od przechowywania danych.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Tworzyć repozytorium jako warstwę dostępu do danych',
                'Ukrywać szczegóły przechowywania',
                'Korzystać z metod dodaj, pobierz i wszystkie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Repozytorium to warstwa pośrednicząca między logiką aplikacji a źródłem danych. Reszta kodu nie wie, czy dane są w tablicy, bazie czy pliku. Repozytorium udostępnia proste operacje: dodaj, pobierz i wszystkie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Repozytorium w pamięci',
                    'code' => <<<'JS'
class Repozytorium {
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
repo.dodaj({ id: 1, nazwa: 'kawa' });
repo.dodaj({ id: 2, nazwa: 'herbata' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Repozytorium ukrywa sposób przechowywania danych.',
                        '<code>Map</code> daje szybki dostęp po identyfikatorze.',
                        'Brak rekordu reprezentuje <code>null</code> lub <code>undefined</code> — ustal jedną konwencję.',
                        'Warstwa wyżej nie powinna znać szczegółów SQL ani struktury plików.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj repozytorium produktów.',
                'instructions' => '<p>Zdefiniuj klasę <code>Repozytorium</code> z prywatną mapą, metodami <code>dodaj()</code>, <code>pobierz()</code> i <code>wszystkie()</code>. Dodaj kawę (id 1) i herbatę (id 2). Wypisz nazwę produktu 1, wynik pobrania id 9 oraz liczbę wszystkich produktów.</p><pre class="inline-output">kawa\\nnull\\n2</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Repozytorium {
    #dane = new Map();

    dodaj(produkt) {
        // Zapisz produkt
    }

    pobierz(id) {
        // Zwróć produkt lub null
    }

    wszystkie() {
        // Zwróć tablicę produktów
    }
}

const repo = new Repozytorium();
repo.dodaj({ id: 1, nazwa: 'kawa' });
repo.dodaj({ id: 2, nazwa: 'herbata' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);
JS,
                'hints' => [
                    'Zapis to <code>this.#dane.set(produkt.id, produkt)</code>.',
                    'Brak wartości zastąp przez <code>?? null</code>.',
                ],
                'solution' => <<<'JS'
class Repozytorium {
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
repo.dodaj({ id: 1, nazwa: 'kawa' });
repo.dodaj({ id: 2, nazwa: 'herbata' });

console.log(repo.pobierz(1).nazwa);
console.log(repo.pobierz(9));
console.log(repo.wszystkie().length);
JS,
                'tests' => [
                    [
                        'name' => 'Repozytorium produktów',
                        'mode' => 'output',
                        'expect' => "kawa\nnull\n2",
                    ],
                    [
                        'name' => 'Ukrywa dane w Map',
                        'mode' => 'source',
                        'pattern' => '~#dane\\s*=\\s*new\\s+Map~',
                        'message' => 'Przechowuj dane w prywatnej Map.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'wzorce-strategia',
            'title' => 'Strategia i fabryka',
            'summary' => 'Wymienne algorytmy zamiast if-ów.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Definiować strategie jako funkcje',
                'Wybierać strategię po kluczu',
                'Obsłużyć nieznaną strategię błędem',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wzorzec strategii polega na wymiennych implementacjach tego samego zadania. Zamiast długiego <code>if/else</code> trzymasz funkcje w obiekcie i wybierasz właściwą po nazwie. Fabryka może dodatkowo tworzyć gotowy obiekt na podstawie konfiguracji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Koszty dostawy',
                    'code' => <<<'JS'
const strategie = {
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

console.log(koszt('kurier', 5));
console.log(koszt('paczkomat'));
console.log(koszt('odbior'));
try {
    koszt('dron');
} catch (blad) {
    console.log(blad.message);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Strategia to funkcja o wspólnym kontrakcie wejścia i wyjścia.',
                        'Obiekt mapuje nazwę metody na implementację.',
                        'Nieznany klucz powinien kończyć się czytelnym błędem.',
                        'Dodanie nowej metody nie wymaga zmiany istniejących warunków.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj strategie kosztu dostawy.',
                'instructions' => '<p>Utwórz obiekt strategii: <code>kurier</code> kosztuje 15 zł dla wagi do 10 kg, <code>paczkomat</code> 12 zł, a <code>odbior</code> 0 zł. Funkcja <code>koszt(metoda, waga = 1)</code> ma wybierać strategię i rzucać błąd <code>Nieznana metoda: dron</code>. Wypisz trzy koszty i komunikat błędu.</p><pre class="inline-output">15\\n12\\n0\\nNieznana metoda: dron</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const strategie = {
    kurier: (waga) => (waga <= 10 ? 15 : 0),
    paczkomat: () => 12,
    odbior: () => 0,
};

function koszt(metoda, waga = 1) {
    // Wybierz strategię lub rzuć błąd
}

console.log(koszt('kurier', 5));
console.log(koszt('paczkomat'));
console.log(koszt('odbior'));
try {
    koszt('dron');
} catch (blad) {
    console.log(blad.message);
}
JS,
                'hints' => [
                    'Pobierz strategię przez <code>strategie[metoda]</code>.',
                    'Gdy strategia nie istnieje, rzuć <code>new Error(...)</code>.',
                ],
                'solution' => <<<'JS'
const strategie = {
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

console.log(koszt('kurier', 5));
console.log(koszt('paczkomat'));
console.log(koszt('odbior'));
try {
    koszt('dron');
} catch (blad) {
    console.log(blad.message);
}
JS,
                'tests' => [
                    [
                        'name' => 'Koszty dostawy',
                        'mode' => 'output',
                        'expect' => "15\n12\n0\nNieznana metoda: dron",
                    ],
                    [
                        'name' => 'Wybiera strategię z obiektu',
                        'mode' => 'source',
                        'pattern' => '#strategie\s*\[metoda\]#',
                        'message' => 'Wybierz strategię przez strategie[metoda].',
                    ],
                ],
            ],
        ],
        [
            'id' => 'testy-jednostkowe',
            'title' => 'Testy jednostkowe',
            'summary' => 'node:assert i własny mini-runner.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Pisać asercje przez node:assert',
                'Organizować testy w funkcje',
                'Raportować wynik OK lub FAIL',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Test jednostkowy sprawdza mały fragment kodu w izolacji. W Node.js możesz użyć <code>node:assert/strict</code> oraz wbudowanego <code>node:test</code>. W tym zadaniu zbudujemy minimalny runner, aby wynik był czytelny i przewidywalny.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Mini runner testów',
                    'code' => <<<'JS'
const assert = require('node:assert/strict');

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

test('suma dodatnich', () => assert.equal(suma(2, 3), 5));
test('suma ujemnych', () => assert.equal(suma(-2, -3), -5));
test('błędny oczekiwany wynik', () => assert.equal(suma(2, 2), 5));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>assert.equal()</code> porównuje wartości.',
                        'Nieudana asercja rzuca wyjątek, który przechwytuje runner.',
                        'Nazwa testu powinna opisywać zachowanie, nie implementację.',
                        'Dobry test jest szybki, niezależny i powtarzalny.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz testy funkcji suma.',
                'instructions' => '<p>Zaimportuj <code>node:assert/strict</code>, napisz funkcję <code>suma(a, b)</code> oraz runner <code>test(nazwa, funkcja)</code>, który wypisuje <code>OK nazwa</code> lub <code>FAIL nazwa</code>. Uruchom trzy testy: suma 2 i 3 równa 5, suma -2 i -3 równa -5 oraz celowo błędne oczekiwanie 5 dla 2 + 2.</p><pre class="inline-output">OK suma dodatnich\\nOK suma ujemnych\\nFAIL błędny oczekiwany wynik</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const assert = require('node:assert/strict');

function suma(a, b) {
    // Zwróć sumę
}

function test(nazwa, funkcja) {
    // Wypisz OK lub FAIL
}

test('suma dodatnich', () => assert.equal(suma(2, 3), 5));
test('suma ujemnych', () => assert.equal(suma(-2, -3), -5));
test('błędny oczekiwany wynik', () => assert.equal(suma(2, 2), 5));
JS,
                'hints' => [
                    'W <code>test</code> użyj <code>try/catch</code>.',
                    'Asercja to <code>assert.equal(otrzymano, oczekiwano)</code>.',
                ],
                'solution' => <<<'JS'
const assert = require('node:assert/strict');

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

test('suma dodatnich', () => assert.equal(suma(2, 3), 5));
test('suma ujemnych', () => assert.equal(suma(-2, -3), -5));
test('błędny oczekiwany wynik', () => assert.equal(suma(2, 2), 5));
JS,
                'tests' => [
                    [
                        'name' => 'Wynik testów',
                        'mode' => 'output',
                        'expect' => "OK suma dodatnich\nOK suma ujemnych\nFAIL błędny oczekiwany wynik",
                    ],
                    [
                        'name' => 'Używa node:assert',
                        'mode' => 'source',
                        'pattern' => '#require\s*\(\s*[\'"]node:assert/strict[\'"]\s*\)#',
                        'message' => 'Zaimportuj node:assert/strict.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'logging',
            'title' => 'Logowanie i konfiguracja',
            'summary' => 'Poziomy logów i fabryka loggera.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Definiować poziomy logowania',
                'Filtrować komunikaty według progu',
                'Budować logger przez fabrykę',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Dobre logi mają poziom (info, warn, error), znacznik czasu lub kontekst oraz stały format. Próg logowania pozwala w produkcji ukryć komunikaty informacyjne, a w developmentie je pokazać. Fabryka loggera zamyka konfigurację w jednym miejscu.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Logger z progiem',
                    'code' => <<<'JS'
const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    return (poziom, tekst) => {
        if (POZIOMY[poziom] >= POZIOMY[prog]) {
            console.log(`[${poziom.toUpperCase()}] ${tekst}`);
        }
    };
}

const log = utworzLogger('warn');
log('info', 'start aplikacji');
log('warn', 'wolne połączenie');
log('error', 'brak pliku konfiguracji');
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Poziom <code>info</code> jest najniższy, <code>error</code> najwyższy.',
                        'Próg <code>warn</code> przepuszcza ostrzeżenia i błędy.',
                        'Logger to funkcja zwrócona z fabryki — domknięcie pamięta próg.',
                        'Format logu powinien być stały, aby ułatwić wyszukiwanie.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj logger z filtrowaniem.',
                'instructions' => '<p>Zdefiniuj poziomy <code>info: 1</code>, <code>warn: 2</code>, <code>error: 3</code>. Napisz fabrykę <code>utworzLogger(prog)</code>, która zwraca funkcję wypisującą <code>[POZIOM] tekst</code> tylko dla poziomów równych lub wyższych od progu. Utwórz logger z progiem <code>warn</code> i zaloguj komunikat info, warn oraz error.</p><pre class="inline-output">[WARN] wolne połączenie\\n[ERROR] brak pliku konfiguracji</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    // Zwróć funkcję logującą
}

const log = utworzLogger('warn');
log('info', 'start aplikacji');
log('warn', 'wolne połączenie');
log('error', 'brak pliku konfiguracji');
JS,
                'hints' => [
                    'Porównaj <code>POZIOMY[poziom]</code> z <code>POZIOMY[prog]</code>.',
                    'Poziom zamień na wielkie litery przez <code>toUpperCase()</code>.',
                ],
                'solution' => <<<'JS'
const POZIOMY = { info: 1, warn: 2, error: 3 };

function utworzLogger(prog) {
    return (poziom, tekst) => {
        if (POZIOMY[poziom] >= POZIOMY[prog]) {
            console.log(`[${poziom.toUpperCase()}] ${tekst}`);
        }
    };
}

const log = utworzLogger('warn');
log('info', 'start aplikacji');
log('warn', 'wolne połączenie');
log('error', 'brak pliku konfiguracji');
JS,
                'tests' => [
                    [
                        'name' => 'Filtrowanie logów',
                        'mode' => 'output',
                        'expect' => "[WARN] wolne połączenie\n[ERROR] brak pliku konfiguracji",
                    ],
                    [
                        'name' => 'Używa progu poziomu',
                        'mode' => 'source',
                        'pattern' => '#POZIOMY\s*\[\s*poziom\s*\]\s*>=\s*POZIOMY\s*\[\s*prog\s*\]#',
                        'message' => 'Porównaj poziom komunikatu z progiem loggera.',
                    ],
                ],
            ],
        ],
    ],
];
