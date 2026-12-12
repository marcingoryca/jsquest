<?php

declare(strict_types=1);

return [
    'id' => 'typowanie',
    'title' => 'Typowanie i kontrakty',
    'subtitle' => 'JSDoc, typy generyczne i protokoły',
    'description' => 'JavaScript nie sprawdza typów w czasie działania, ale możesz opisywać kontrakty w JSDoc i egzekwować je w kodzie. Poznasz generyki, protokoły iteracji i typy unijne.',
    'outcome' => 'Będziesz opisywać i walidować kontrakty danych bez kompilatora TypeScript.',
    'level' => 'Zaawansowany',
    'color' => '#b91c1c',
    'icon' => 'tag',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'adnotacje-typow',
            'title' => 'Adnotacje typów w JSDoc',
            'summary' => 'Opisy parametrów, zwracanych wartości i walidacja.',
            'minutes' => 15,
            'xp' => 40,
            'objectives' => [
                'Pisać adnotacje @param i @returns',
                'Dokumentować typy bez TypeScriptu',
                'Sprawdzać typy w czasie działania',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JSDoc to komentarze zaczynające się od <code>/**</code>. Edytory i narzędzia czytają z nich typy parametrów oraz wyniku. W samym JavaScripcie typy nie są wymuszane, więc przy ważnych danych warto dodać sprawdzenie <code>typeof</code> i rzucić <code>TypeError</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Typy w komentarzu',
                    'code' => <<<'JS'
/**
 * @param {string} imie
 * @param {number} wiek
 * @returns {string}
 */
function opis(imie, wiek) {
    if (typeof imie !== 'string' || typeof wiek !== 'number') {
        throw new TypeError('Nieprawidłowe dane');
    }
    return `${imie} ma ${wiek} lat`;
}

console.log(opis('Ala', 30));
try {
    opis(1, 'x');
} catch (blad) {
    console.log(blad.message);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@param {string} imie</code> opisuje parametr.',
                        '<code>@returns {string}</code> opisuje wynik.',
                        'Typy w JSDoc nie zmieniają działania kodu — to dokumentacja i podpowiedź dla edytora.',
                        'Walidacja <code>typeof</code> chroni przed błędnymi danymi w czasie działania.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Opisz i zwaliduj funkcję.',
                'instructions' => '<p>Napisz funkcję <code>opis(imie, wiek)</code> z adnotacjami JSDoc: <code>@param {string} imie</code>, <code>@param {number} wiek</code> i <code>@returns {string}</code>. Funkcja ma zwracać <code>Ala ma 30 lat</code>, a dla błędnych typów rzucać <code>TypeError</code> z komunikatem <code>Nieprawidłowe dane</code>. Wypisz poprawny opis i przechwycony komunikat.</p><pre class="inline-output">Ala ma 30 lat\\nNieprawidłowe dane</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
/**
 * @param {string} imie
 * @param {number} wiek
 * @returns {string}
 */
function opis(imie, wiek) {
    // Sprawdź typy i zwróć opis
}

console.log(opis('Ala', 30));
try {
    opis(1, 'x');
} catch (blad) {
    console.log(blad.message);
}
JS,
                'hints' => [
                    'Sprawdź <code>typeof imie</code> i <code>typeof wiek</code>.',
                    'Błąd utwórz przez <code>new TypeError(\'Nieprawidłowe dane\')</code>.',
                ],
                'solution' => <<<'JS'
/**
 * @param {string} imie
 * @param {number} wiek
 * @returns {string}
 */
function opis(imie, wiek) {
    if (typeof imie !== 'string' || typeof wiek !== 'number') {
        throw new TypeError('Nieprawidłowe dane');
    }
    return `${imie} ma ${wiek} lat`;
}

console.log(opis('Ala', 30));
try {
    opis(1, 'x');
} catch (blad) {
    console.log(blad.message);
}
JS,
                'tests' => [
                    [
                        'name' => 'Opis i walidacja',
                        'mode' => 'output',
                        'expect' => "Ala ma 30 lat\nNieprawidłowe dane",
                    ],
                    [
                        'name' => 'Ma adnotację @param',
                        'mode' => 'source',
                        'pattern' => '#@param\s*\{number\}\s+wiek#',
                        'message' => 'Dodaj adnotację @param {number} wiek.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'generyki',
            'title' => 'Typy generyczne',
            'summary' => 'JSDoc @template i funkcje uniwersalne.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Opisywać funkcję generyczną przez @template',
                'Zwracać element dowolnego typu',
                'Zachować informację o typie w JSDoc',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Typ generyczny pozwala opisać funkcję działającą na różnych typach bez utraty informacji. W JSDoc używamy <code>@template T</code> i odwołujemy się do <code>T</code> w parametrach i wyniku. Kod nadal działa tak samo — zyskujesz lepsze podpowiedzi i dokumentację.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Pierwszy element listy',
                    'code' => <<<'JS'
/**
 * @template T
 * @param {T[]} lista
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    return lista[0];
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy(['a', 'b']));
console.log(pierwszy([]));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@template T</code> deklaruje parametr typu.',
                        '<code>T[]</code> oznacza tablicę elementów typu T.',
                        '<code>T|undefined</code> dopuszcza brak elementu.',
                        'Generyk opisuje relację między wejściem i wyjściem, nie zmienia logiki.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz generyczną funkcję pierwszy.',
                'instructions' => '<p>Zdefiniuj funkcję <code>pierwszy(lista)</code> z adnotacjami <code>@template T</code>, <code>@param {T[]} lista</code> i <code>@returns {T|undefined}</code>, która zwraca pierwszy element lub <code>undefined</code>. Wypisz wynik dla <code>[3, 5, 7]</code>, <code>["a", "b"]</code> i pustej tablicy.</p><pre class="inline-output">3\\na\\nundefined</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
/**
 * @template T
 * @param {T[]} lista
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    // Zwróć pierwszy element
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy(['a', 'b']));
console.log(pierwszy([]));
JS,
                'hints' => [
                    'To po prostu <code>return lista[0]</code>.',
                    'Dla pustej tablicy wynikiem będzie <code>undefined</code>.',
                ],
                'solution' => <<<'JS'
/**
 * @template T
 * @param {T[]} lista
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    return lista[0];
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy(['a', 'b']));
console.log(pierwszy([]));
JS,
                'tests' => [
                    [
                        'name' => 'Pierwsze elementy',
                        'mode' => 'output',
                        'expect' => "3\na\nundefined",
                    ],
                    [
                        'name' => 'Używa @template',
                        'mode' => 'source',
                        'pattern' => '#@template\s+T#',
                        'message' => 'Zadeklaruj typ generyczny przez @template T.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'protokoly',
            'title' => 'Protokoły strukturalne',
            'summary' => 'Symbol.iterator i własne obiekty iterowalne.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Implementować protokół iteracji',
                'Używać obiektu w for...of',
                'Zamieniać iterowalne na tablicę',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Protokół to zestaw metod, których oczekuje język. Aby obiekt działał w <code>for...of</code>, musi mieć metodę <code>[Symbol.iterator]()</code> zwracającą iterator z metodą <code>next()</code>. Nie potrzebujesz wspólnej klasy — wystarczy zgodny kształt.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Własny zakres iterowalny',
                    'code' => <<<'JS'
const zakres = {
    od: 1,
    do: 3,
    [Symbol.iterator]() {
        let aktualny = this.od;
        const koniec = this.do;
        return {
            next() {
                return aktualny <= koniec
                    ? { value: aktualny++, done: false }
                    : { value: undefined, done: true };
            },
        };
    },
};

const wynik = [];
for (const liczba of zakres) {
    wynik.push(liczba);
}
console.log(wynik.join(','));
console.log([...zakres].length);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>[Symbol.iterator]</code> to specjalny klucz metody.',
                        '<code>next()</code> zwraca <code>{ value, done }</code>.',
                        'Po ustawieniu <code>done: true</code> iteracja się kończy.',
                        'Spread i <code>for...of</code> korzystają z tego samego protokołu.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj iterowalny zakres.',
                'instructions' => '<p>Utwórz obiekt <code>zakres</code> z polami <code>od: 1</code> i <code>do: 3</code> oraz metodą <code>[Symbol.iterator]()</code>. Iteracja ma zwracać kolejne liczby całkowite. Wypisz je po przecinku, a potem liczbę elementów uzyskaną przez spread.</p><pre class="inline-output">1,2,3\\n3</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const zakres = {
    od: 1,
    do: 3,
    [Symbol.iterator]() {
        // Zwróć iterator z next()
    },
};

const wynik = [];
for (const liczba of zakres) {
    wynik.push(liczba);
}
console.log(wynik.join(','));
console.log([...zakres].length);
JS,
                'hints' => [
                    'W <code>next()</code> porównaj aktualną wartość z <code>this.do</code>.',
                    'Zwracaj <code>{ value: aktualny++, done: false }</code>, dopóki nie przekroczysz końca.',
                ],
                'solution' => <<<'JS'
const zakres = {
    od: 1,
    do: 3,
    [Symbol.iterator]() {
        let aktualny = this.od;
        const koniec = this.do;
        return {
            next() {
                return aktualny <= koniec
                    ? { value: aktualny++, done: false }
                    : { value: undefined, done: true };
            },
        };
    },
};

const wynik = [];
for (const liczba of zakres) {
    wynik.push(liczba);
}
console.log(wynik.join(','));
console.log([...zakres].length);
JS,
                'tests' => [
                    [
                        'name' => 'Iterowalny zakres',
                        'mode' => 'output',
                        'expect' => "1,2,3\n3",
                    ],
                    [
                        'name' => 'Implementuje Symbol.iterator',
                        'mode' => 'source',
                        'pattern' => '#\[Symbol\.iterator\]#',
                        'message' => 'Dodaj metodę [Symbol.iterator]().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'typeddict-literal',
            'title' => 'Typy unijne i walidacja danych',
            'summary' => 'JSDoc typedef, dozwolone wartości i kontrola.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Opisywać kształt obiektu przez @typedef',
                'Definiować typ unijny dozwolonych wartości',
                'Walidować dane wejściowe',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'W JSDoc możesz opisać obiekt przez <code>@typedef</code> i zawęzić napis do kilku wartości przez typ unijny, np. <code>{\'nowe\'|\'w_toku\'|\'gotowe\'}</code>. W czasie działania te informacje znikają, więc reguły trzeba powtórzyć w kodzie — najczęściej przez <code>Set</code> dozwolonych wartości.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zadanie z ograniczonym statusem',
                    'code' => <<<'JS'
/**
 * @typedef {'nowe'|'w_toku'|'gotowe'} Status
 * @typedef {{ id: number, status: Status }} Zadanie
 */

const DOZWOLONE = new Set(['nowe', 'w_toku', 'gotowe']);

/**
 * @param {Zadanie} zadanie
 * @returns {string}
 */
function waliduj(zadanie) {
    if (!DOZWOLONE.has(zadanie.status)) {
        throw new Error(`Nieznany status: ${zadanie.status}`);
    }
    return `${zadanie.id}: ${zadanie.status}`;
}

console.log(waliduj({ id: 1, status: 'nowe' }));
try {
    waliduj({ id: 2, status: 'archiwalne' });
} catch (blad) {
    console.log(blad.message);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@typedef</code> nazywa kształt danych.',
                        'Typ unijny w JSDoc zapisujemy z pionowymi kreskami.',
                        '<code>Set</code> skutecznie sprawdza przynależność do dozwolonych wartości.',
                        'Walidacja powinna działać na granicy systemu: przy wejściu danych.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zwaliduj status zadania.',
                'instructions' => '<p>Opisz w JSDoc typy <code>Status</code> i <code>Zadanie</code>. Funkcja <code>waliduj(zadanie)</code> ma sprawdzać status przez <code>Set</code> dozwolonych wartości i zwracać <code>id: status</code>. Dla statusu <code>archiwalne</code> rzuć błąd <code>Nieznany status: archiwalne</code>. Wypisz poprawny wynik i komunikat błędu.</p><pre class="inline-output">1: nowe\\nNieznany status: archiwalne</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
/**
 * @typedef {'nowe'|'w_toku'|'gotowe'} Status
 * @typedef {{ id: number, status: Status }} Zadanie
 */

const DOZWOLONE = new Set(['nowe', 'w_toku', 'gotowe']);

function waliduj(zadanie) {
    // Sprawdź status i zwróć opis
}

console.log(waliduj({ id: 1, status: 'nowe' }));
try {
    waliduj({ id: 2, status: 'archiwalne' });
} catch (blad) {
    console.log(blad.message);
}
JS,
                'hints' => [
                    'Sprawdź <code>DOZWOLONE.has(zadanie.status)</code>.',
                    'Błąd zbuduj szablonem: <code>`Nieznany status: ${zadanie.status}`</code>.',
                ],
                'solution' => <<<'JS'
/**
 * @typedef {'nowe'|'w_toku'|'gotowe'} Status
 * @typedef {{ id: number, status: Status }} Zadanie
 */

const DOZWOLONE = new Set(['nowe', 'w_toku', 'gotowe']);

function waliduj(zadanie) {
    if (!DOZWOLONE.has(zadanie.status)) {
        throw new Error(`Nieznany status: ${zadanie.status}`);
    }
    return `${zadanie.id}: ${zadanie.status}`;
}

console.log(waliduj({ id: 1, status: 'nowe' }));
try {
    waliduj({ id: 2, status: 'archiwalne' });
} catch (blad) {
    console.log(blad.message);
}
JS,
                'tests' => [
                    [
                        'name' => 'Walidacja statusu',
                        'mode' => 'output',
                        'expect' => "1: nowe\nNieznany status: archiwalne",
                    ],
                    [
                        'name' => 'Definiuje typedef Status',
                        'mode' => 'source',
                        'pattern' => '#@typedef\s*\{[^}]*\|[^}]*\}\s+Status#',
                        'message' => 'Zdefiniuj Status jako typ unijny.',
                    ],
                ],
            ],
        ],
    ],
];
