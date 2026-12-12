<?php

declare(strict_types=1);

return [
    'id' => 'kolekcje',
    'title' => 'Kolekcje i tekst',
    'subtitle' => 'Tablice, napisy, Map, Set i przetwarzanie danych',
    'description' => 'Opanuj tablice i napisy, poznaj Map i Set, a potem przetwarzaj dane przez map, filter i reduce oraz własne iteratory.',
    'outcome' => 'Będziesz swobodnie operować kolekcjami danych i tekstem w JavaScripcie.',
    'level' => 'Średniozaawansowany',
    'color' => '#f59e0b',
    'icon' => 'layers',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'listy',
            'title' => 'Tablice i operacje na elementach',
            'summary' => 'push, pop, slice, splice i iteracja.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Dodawać i usuwać elementy tablicy',
                'Wycinać fragmenty przez slice',
                'Iterować tablicę i liczyć statystyki',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Tablica w JavaScripcie jest uporządkowaną listą wartości. <code>push()</code> dodaje na koniec, <code>pop()</code> usuwa z końca, <code>slice()</code> tworzy kopię fragmentu, a <code>splice()</code> zmienia oryginał. Indeksy zaczynają się od zera.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe operacje',
                    'code' => <<<'JS'
const koszyk = ['chleb', 'mleko'];
koszyk.push('masło');
koszyk.unshift('jabłka');

console.log(koszyk);
console.log(`Pierwszy: ${koszyk[0]}`);
console.log(`Liczba: ${koszyk.length}`);
console.log(`Ostatnie dwa: ${koszyk.slice(-2).join(', ')}`);

koszyk.splice(1, 1);
console.log(`Po usunięciu: ${koszyk.join(', ')}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>push()</code> i <code>pop()</code> działają na końcu tablicy.',
                        '<code>unshift()</code> i <code>shift()</code> działają na początku.',
                        '<code>slice(start, end)</code> nie zmienia oryginału; <code>end</code> jest wyłączny.',
                        '<code>splice(start, ile, ...nowe)</code> modyfikuje tablicę w miejscu.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zarządzaj listą zadań.',
                'instructions' => '<p>Zacznij od tablicy <code>["nauka", "trening"]</code>, dodaj na koniec <code>czytanie</code>, a na początek <code>kawa</code>. Wypisz całą listę, pierwszy i ostatni element oraz liczbę zadań. Następnie usuń drugi element i wypisz pozostałe zadania po przecinku.</p><pre class="inline-output">[ \'kawa\', \'nauka\', \'trening\', \'czytanie\' ]\\nPierwsze: kawa\\nOstatnie: czytanie\\nLiczba: 4\\nPo usunięciu: kawa, trening, czytanie</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const zadania = ['nauka', 'trening'];

// Dodaj zadania i wypisz informacje
JS,
                'hints' => [
                    'Użyj <code>push()</code> oraz <code>unshift()</code>.',
                    'Ostatni element to <code>zadania[zadania.length - 1]</code>.',
                    'Drugi element usuwa <code>zadania.splice(1, 1)</code>.',
                ],
                'solution' => <<<'JS'
const zadania = ['nauka', 'trening'];
zadania.push('czytanie');
zadania.unshift('kawa');

console.log(zadania);
console.log(`Pierwsze: ${zadania[0]}`);
console.log(`Ostatnie: ${zadania[zadania.length - 1]}`);
console.log(`Liczba: ${zadania.length}`);

zadania.splice(1, 1);
console.log(`Po usunięciu: ${zadania.join(', ')}`);
JS,
                'tests' => [
                    [
                        'name' => 'Lista zadań',
                        'mode' => 'output',
                        'expect' => "[ 'kawa', 'nauka', 'trening', 'czytanie' ]\nPierwsze: kawa\nOstatnie: czytanie\nLiczba: 4\nPo usunięciu: kawa, trening, czytanie",
                    ],
                    [
                        'name' => 'Używa push i unshift',
                        'mode' => 'source',
                        'pattern' => '#\.push\s*\([\s\S]*?\.unshift\s*\(#',
                        'message' => 'Dodaj elementy przez push() i unshift().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'string-tekst',
            'title' => 'Tekst i formatowanie',
            'summary' => 'Szablony, trim, split i padStart.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Formatować napisy szablonami',
                'Dzielić i łączyć tekst',
                'Wyrównywać wartości przez padStart',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Napisy są niemutowalne — każda metoda zwraca nowy napis. Najczęściej użyjesz <code>trim()</code>, <code>toUpperCase()</code>, <code>split()</code>, <code>join()</code> oraz <code>padStart()</code> do wyrównywania tabel.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Przetwarzanie tekstu',
                    'code' => <<<'JS'
const surowy = '  Ala, Tomek , Marta  ';
const osoby = surowy
    .split(',')
    .map((osoba) => osoba.trim())
    .filter(Boolean);

for (const osoba of osoby) {
    console.log(`${osoba.padEnd(8)}|${osoba.length}`);
}

console.log(`Inicjały: ${osoby.map((osoba) => osoba[0]).join('')}`);
console.log(`Wielkie litery: ${osoby.join(', ').toUpperCase()}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>trim()</code> usuwa białe znaki z obu stron.',
                        '<code>split(separator)</code> dzieli napis na tablicę.',
                        '<code>padStart()</code> i <code>padEnd()</code> wyrównują do podanej szerokości.',
                        'Szablon <code>`...${wyrażenie}...`</code> pozwala łączyć tekst i wartości.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Sformatuj listę osób.',
                'instructions' => '<p>Oczyść napis <code>"  ala, TOMEK , marta  "</code>, podziel go po przecinkach, usuń spacje i zamień każdą osobę na formę z wielkiej litery. Wypisz imiona wyrównane do 8 znaków razem z długością, a na końcu liczbę osób.</p><pre class="inline-output">Ala     |3\\nTomek   |5\\nMarta   |5\\nOsób: 3</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const surowy = '  ala, TOMEK , marta  ';

// Oczyść, podziel i sformatuj
JS,
                'hints' => [
                    'Zamiana na formę z wielkiej litery: <code>osoba[0].toUpperCase() + osoba.slice(1).toLowerCase()</code>.',
                    'Użyj <code>padEnd(8)</code>, aby wyrównać imię.',
                ],
                'solution' => <<<'JS'
const surowy = '  ala, TOMEK , marta  ';

const osoby = surowy
    .split(',')
    .map((osoba) => osoba.trim())
    .filter(Boolean)
    .map((osoba) => osoba[0].toUpperCase() + osoba.slice(1).toLowerCase());

for (const osoba of osoby) {
    console.log(`${osoba.padEnd(8)}|${osoba.length}`);
}
console.log(`Osób: ${osoby.length}`);
JS,
                'tests' => [
                    [
                        'name' => 'Wyrównana lista osób',
                        'mode' => 'output',
                        'expect' => "Ala     |3\nTomek   |5\nMarta   |5\nOsób: 3",
                    ],
                    [
                        'name' => 'Używa padEnd',
                        'mode' => 'source',
                        'pattern' => '#\.padEnd\s*\(#',
                        'message' => 'Wyrównaj kolumny przez padEnd().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'dict-set',
            'title' => 'Map i Set',
            'summary' => 'Klucze inne niż napisy i zbiory bez duplikatów.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Używać Map do zliczania wartości',
                'Usuwać duplikaty przez Set',
                'Iterować mapy i zbiory',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Obiekt nadaje się do danych o stałych polach, ale <code>Map</code> lepiej sprawdza się jako słownik o dowolnych kluczach. <code>Set</code> przechowuje unikalne wartości i świetnie usuwa duplikaty.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zliczanie i duplikaty',
                    'code' => <<<'JS'
const glosy = ['ala', 'tomek', 'ala', 'marta', 'ala', 'tomek'];
const liczniki = new Map();

for (const osoba of glosy) {
    liczniki.set(osoba, (liczniki.get(osoba) || 0) + 1);
}

for (const [osoba, ile] of liczniki) {
    console.log(`${osoba}: ${ile}`);
}

const unikalne = [...new Set(glosy)];
console.log(`Unikalne: ${unikalne.join(', ')}`);
console.log(`Liczba unikalnych: ${unikalne.length}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>map.set(klucz, wartosc)</code> zapisuje, a <code>map.get(klucz)</code> odczytuje.',
                        '<code>map.has(klucz)</code> sprawdza istnienie bez tworzenia wpisu.',
                        '<code>new Set(tablica)</code> usuwa duplikaty.',
                        'Spread <code>[...zbior]</code> zamienia Set z powrotem na tablicę.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz głosy i usuń duplikaty.',
                'instructions' => '<p>Dla tablicy <code>["ala", "tomek", "ala", "marta", "ala", "tomek"]</code> policz wystąpienia każdego imienia przez <code>Map</code>, wypisz je w kolejności pierwszego wystąpienia, a potem wypisz unikalne imiona i ich liczbę.</p><pre class="inline-output">ala: 3\\ntomek: 2\\nmarta: 1\\nUnikalne: ala, tomek, marta\\nLiczba unikalnych: 3</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const glosy = ['ala', 'tomek', 'ala', 'marta', 'ala', 'tomek'];

// Policz głosy przez Map i wypisz unikalne imiona
JS,
                'hints' => [
                    'Przy zliczaniu użyj <code>(mapa.get(klucz) || 0) + 1</code>.',
                    'Unikalne wartości uzyskasz przez <code>[...new Set(glosy)]</code>.',
                ],
                'solution' => <<<'JS'
const glosy = ['ala', 'tomek', 'ala', 'marta', 'ala', 'tomek'];
const liczniki = new Map();

for (const osoba of glosy) {
    liczniki.set(osoba, (liczniki.get(osoba) || 0) + 1);
}

for (const [osoba, ile] of liczniki) {
    console.log(`${osoba}: ${ile}`);
}

const unikalne = [...new Set(glosy)];
console.log(`Unikalne: ${unikalne.join(', ')}`);
console.log(`Liczba unikalnych: ${unikalne.length}`);
JS,
                'tests' => [
                    [
                        'name' => 'Głosy i unikalne imiona',
                        'mode' => 'output',
                        'expect' => "ala: 3\ntomek: 2\nmarta: 1\nUnikalne: ala, tomek, marta\nLiczba unikalnych: 3",
                    ],
                    [
                        'name' => 'Używa Map i Set',
                        'mode' => 'source',
                        'pattern' => '#new\s+Map\s*\([\s\S]*?new\s+Set\s*\(#',
                        'message' => 'Użyj Map do liczenia i Set do unikalnych wartości.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'comprehensions-algorytmy',
            'title' => 'map, filter i reduce',
            'summary' => 'Przetwarzanie tablic bez ręcznych pętli.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Transformować dane przez map',
                'Filtrować elementy przez filter',
                'Agregować wynik przez reduce',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Tablice mają wbudowane metody funkcyjne. <code>map()</code> zamienia każdy element, <code>filter()</code> zostawia wybrane, a <code>reduce()</code> zwija całość do jednej wartości. Łańcuch tych metod zastępuje wiele ręcznych pętli.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Łańcuch przetwarzania',
                    'code' => <<<'JS'
const produkty = [
    { nazwa: 'kawa', cena: 12, dostepny: true },
    { nazwa: 'herbata', cena: 8, dostepny: false },
    { nazwa: 'sok', cena: 6, dostepny: true },
    { nazwa: 'ciasto', cena: 15, dostepny: true },
];

const dostepne = produkty.filter((produkt) => produkt.dostepny);
const nazwy = dostepne.map((produkt) => produkt.nazwa.toUpperCase());
const wartosc = dostepne.reduce((suma, produkt) => suma + produkt.cena, 0);

console.log(`Dostępne: ${nazwy.join(', ')}`);
console.log(`Wartość: ${wartosc} zł`);
console.log(`Średnia: ${(wartosc / dostepne.length).toFixed(2)} zł`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>map()</code> zawsze zwraca nową tablicę tej samej długości.',
                        '<code>filter()</code> zachowuje elementy, dla których funkcja zwróciła prawdę.',
                        '<code>reduce(fn, wartoscPoczatkowa)</code> buduje jeden wynik.',
                        'Metody można łączyć w łańcuch: <code>lista.filter(...).map(...)</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Przetwórz listę produktów.',
                'instructions' => '<p>Odfiltruj dostępne produkty, zamień ich nazwy na wielkie litery i policz łączną wartość. Wypisz nazwy po przecinku, wartość oraz średnią cenę z dwoma miejscami po przecinku.</p><pre class="inline-output">Dostępne: KAWA, SOK, CIASTO\\nWartość: 33 zł\\nŚrednia: 11.00 zł</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const produkty = [
    { nazwa: 'kawa', cena: 12, dostepny: true },
    { nazwa: 'herbata', cena: 8, dostepny: false },
    { nazwa: 'sok', cena: 6, dostepny: true },
    { nazwa: 'ciasto', cena: 15, dostepny: true },
];

// Użyj filter, map i reduce
JS,
                'hints' => [
                    'Zacznij od <code>produkty.filter((p) => p.dostepny)</code>.',
                    'Nazwy zamienisz przez <code>.map((p) => p.nazwa.toUpperCase())</code>.',
                    'Sumę policzy <code>reduce((suma, p) => suma + p.cena, 0)</code>.',
                ],
                'solution' => <<<'JS'
const produkty = [
    { nazwa: 'kawa', cena: 12, dostepny: true },
    { nazwa: 'herbata', cena: 8, dostepny: false },
    { nazwa: 'sok', cena: 6, dostepny: true },
    { nazwa: 'ciasto', cena: 15, dostepny: true },
];

const dostepne = produkty.filter((produkt) => produkt.dostepny);
const nazwy = dostepne.map((produkt) => produkt.nazwa.toUpperCase());
const wartosc = dostepne.reduce((suma, produkt) => suma + produkt.cena, 0);

console.log(`Dostępne: ${nazwy.join(', ')}`);
console.log(`Wartość: ${wartosc} zł`);
console.log(`Średnia: ${(wartosc / dostepne.length).toFixed(2)} zł`);
JS,
                'tests' => [
                    [
                        'name' => 'Przetworzone produkty',
                        'mode' => 'output',
                        'expect' => "Dostępne: KAWA, SOK, CIASTO\nWartość: 33 zł\nŚrednia: 11.00 zł",
                    ],
                    [
                        'name' => 'Używa filter, map i reduce',
                        'mode' => 'source',
                        'pattern' => '#\.filter\s*\([\s\S]*?\.map\s*\([\s\S]*?\.reduce\s*\(#',
                        'message' => 'Połącz filter, map i reduce.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'iteratory-generatory',
            'title' => 'Iteratory i generatory',
            'summary' => 'function*, yield i własne źródła danych.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Tworzyć generator przez function*',
                'Zwracać kolejne wartości przez yield',
                'Iterować generator w for...of',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Generator to funkcja, która może zwracać wiele wartości po kolei. Po każdym <code>yield</code> zawiesza działanie i wraca do niego przy następnym żądaniu. To wygodny sposób budowania strumieni danych bez tworzenia całej tablicy w pamięci.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Generator liczb parzystych',
                    'code' => <<<'JS'
function* parzyste(limit) {
    for (let liczba = 0; liczba <= limit; liczba++) {
        if (liczba % 2 === 0) {
            yield liczba;
        }
    }
}

const wynik = [];
for (const liczba of parzyste(10)) {
    wynik.push(liczba);
}
console.log(`Parzyste: ${wynik.join(', ')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>function*</code> tworzy generator.',
                        '<code>yield</code> zwraca wartość i wstrzymuje funkcję do następnego wywołania.',
                        '<code>next()</code> zwraca obiekt <code>{ value, done }</code>.',
                        'Generator jest jednorazowy — po zakończeniu nie zaczyna od nowa.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj generator liczb parzystych.',
                'instructions' => '<p>Napisz generator <code>parzyste(limit)</code>, który zwraca kolejne liczby parzyste od 0 do <code>limit</code> włącznie. Wypisz je po przecinku dla limitu 10, a potem wypisz dwa pierwsze wyniki z osobnego generatora dla limitu 4 w formacie <code>{ value: 0, done: false }</code>.</p><pre class="inline-output">Parzyste: 0, 2, 4, 6, 8, 10\\n{ value: 0, done: false }\\n{ value: 2, done: false }</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function* parzyste(limit) {
    // Yielduj liczby parzyste
}

const wynik = [];
for (const liczba of parzyste(10)) {
    wynik.push(liczba);
}
console.log(`Parzyste: ${wynik.join(', ')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());
JS,
                'hints' => [
                    'W pętli sprawdzaj <code>liczba % 2 === 0</code>.',
                    'Każdą pasującą liczbę zwróć przez <code>yield liczba</code>.',
                ],
                'solution' => <<<'JS'
function* parzyste(limit) {
    for (let liczba = 0; liczba <= limit; liczba++) {
        if (liczba % 2 === 0) {
            yield liczba;
        }
    }
}

const wynik = [];
for (const liczba of parzyste(10)) {
    wynik.push(liczba);
}
console.log(`Parzyste: ${wynik.join(', ')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());
JS,
                'tests' => [
                    [
                        'name' => 'Generator parzystych',
                        'mode' => 'output',
                        'expect' => "Parzyste: 0, 2, 4, 6, 8, 10\n{ value: 0, done: false }\n{ value: 2, done: false }",
                    ],
                    [
                        'name' => 'Używa function* i yield',
                        'mode' => 'source',
                        'pattern' => '#function\s*\*[\s\S]*?\byield\b#',
                        'message' => 'Zdefiniuj generator przez function* i użyj yield.',
                    ],
                ],
            ],
        ],
    ],
];
