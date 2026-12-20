<?php

declare(strict_types=1);

return [
    'id' => 'kolekcje',
    'title' => 'Collections and text',
    'subtitle' => 'Arrays, Strings, Map, Set and Data Processing',
    'description' => 'Master arrays and strings, learn Map and Set, then process data through map, filter and reduce, and your own iterators.',
    'outcome' => 'You will freely manipulate data collections and text in JavaScript.',
    'level' => 'Intermediate',
    'color' => '#f59e0b',
    'icon' => 'layers',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'listy',
            'title' => 'Arrays and element operations',
            'summary' => 'push, pop, slice, splice and iterate.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Add and remove array elements',
                'Cut out fragments by slice',
                'Iterate an array and calculate statistics',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An array in JavaScript is an ordered list of values. <code>push()</code> adds to the end, <code>pop()</code> removes from the end, <code>slice()</code> creates a copy of the fragment, and <code>splice()</code> changes the original. Indexes start from zero.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic operations',
                    'code' => 'const koszyk = [\'chleb\', \'mleko\'];
koszyk.push(\'masło\');
koszyk.unshift(\'jabłka\');

console.log(koszyk);
console.log(`Pierwszy: ${koszyk[0]}`);
console.log(`Liczba: ${koszyk.length}`);
console.log(`Ostatnie dwa: ${koszyk.slice(-2).join(\', \')}`);

koszyk.splice(1, 1);
console.log(`Po usunięciu: ${koszyk.join(\', \')}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>push()</code> and <code>pop()</code> operate at the end of the array.',
                        '<code>unshift()</code> and <code>shift()</code> work initially.',
                        '<code>slice(start, end)</code> does not change the original; <code>end </code> is exclusive.',
                        '<code>splice(start, ile, ...nowe)</code> modifies the array in place.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Manage your task list.',
                'instructions' => '<p>Start with the array <code>["nauka", "trening"]</code>, add <code>czytanie </code> at the end, and <code>kawa </code> at the beginning. List the entire list, the first and last items, and the number of tasks. Then remove the second element and list the remaining tasks after the comma.</p><pre class="inline-output">[ \'kawa\', \'nauka\', \'trening\', \'czytanie\' ]\\nPierwsze: kawa\\nOstatnie: czytanie\\nLiczba: 4\\nPo usunięciu: kawa, trening, czytanie </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const zadania = [\'nauka\', \'trening\'];

// Add tasks and list information',
                'hints' => [
                    'Use <code>push()</code> and <code>unshift()</code>.',
                    'The last element is <code>zadania[zadania.length - 1]</code>.',
                    'The second element removes <code>zadania.splice(1, 1)</code>.',
                ],
                'solution' => 'const zadania = [\'nauka\', \'trening\'];
zadania.push(\'czytanie\');
zadania.unshift(\'kawa\');

console.log(zadania);
console.log(`Pierwsze: ${zadania[0]}`);
console.log(`Ostatnie: ${zadania[zadania.length - 1]}`);
console.log(`Liczba: ${zadania.length}`);

zadania.splice(1, 1);
console.log(`Po usunięciu: ${zadania.join(\', \')}`);',
                'tests' => [
                    [
                        'name' => 'Task list',
                        'mode' => 'output',
                        'expect' => '[ \'kawa\', \'nauka\', \'trening\', \'czytanie\' ]
Pierwsze: kawa
Ostatnie: czytanie
Liczba: 4
Po usunięciu: kawa, trening, czytanie',
                    ],
                    [
                        'name' => 'Uses push and unshift',
                        'mode' => 'source',
                        'pattern' => '#\\.push\\s*\\([\\s\\S]*?\\.unshift\\s*\\(#',
                        'message' => 'Add elements via push() and unshift().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'string-tekst',
            'title' => 'Text and formatting',
            'summary' => 'Templates, trim, split and padStart.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Format subtitles with templates',
                'Split and combine text',
                'Align values with padStart',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Strings are immutable — each method returns a new string. Most often you will use <code>trim()</code>, <code>toUpperCase()</code>, <code>split()</code>, <code>join()</code> and <code>padStart()</code> to align tables.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Text processing',
                    'code' => 'const surowy = \'  Ala, Tomek , Marta  \';
const osoby = surowy
    .split(\',\')
    .map((osoba) => osoba.trim())
    .filter(Boolean);

for (const osoba of osoby) {
    console.log(`${osoba.padEnd(8)}|${osoba.length}`);
}

console.log(`Inicjały: ${osoby.map((osoba) => osoba[0]).join(\'\')}`);
console.log(`Wielkie litery: ${osoby.join(\', \').toUpperCase()}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>trim()</code> removes whitespace from both sides.',
                        '<code>split(separator)</code> splits the string into an array.',
                        '<code>padStart()</code> and <code>padEnd()</code> align to the specified width.',
                        'The <code>`...${wyrażenie}...`</code> template allows you to combine text and values.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Format the people list.',
                'instructions' => '<p>Clean up <code>" ala, TOMEK , marta "</code>, split it by commas, remove spaces, and capitalize each person. Write the names aligned to 8 characters along with the length and the number of people at the end.</p><pre class="inline-output">Ala     |3\\nTomek   |5\\nMarta   |5\\nOsób: 3 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const surowy = \'  ala, TOMEK , marta  \';

// Clean, split and format',
                'hints' => [
                    'Conversion to uppercase form: <code>osoba[0].toUpperCase() + osoba.slice(1).toLowerCase()</code>.',
                    'Use <code>padEnd(8)</code> to align the name.',
                ],
                'solution' => 'const surowy = \'  ala, TOMEK , marta  \';

const osoby = surowy
    .split(\',\')
    .map((osoba) => osoba.trim())
    .filter(Boolean)
    .map((osoba) => osoba[0].toUpperCase() + osoba.slice(1).toLowerCase());

for (const osoba of osoby) {
    console.log(`${osoba.padEnd(8)}|${osoba.length}`);
}
console.log(`Osób: ${osoby.length}`);',
                'tests' => [
                    [
                        'name' => 'Equalized list of people',
                        'mode' => 'output',
                        'expect' => 'Ala     |3
Tomek   |5
Marta   |5
Osób: 3',
                    ],
                    [
                        'name' => 'Uses padEnd',
                        'mode' => 'source',
                        'pattern' => '#\\.padEnd\\s*\\(#',
                        'message' => 'Align columns with padEnd().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'dict-set',
            'title' => 'Map and Set',
            'summary' => 'Non-string keys and non-duplicate sets.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Use Maps to count values',
                'Remove duplicates by Set',
                'Iterate maps and sets',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The object is suitable for data with fixed fields, but <code>Map </code> is better suited as an arbitrary-key dictionary. <code>Set </code> stores unique values and is great at removing duplicates.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Counting and duplicates',
                    'code' => 'const glosy = [\'ala\', \'tomek\', \'ala\', \'marta\', \'ala\', \'tomek\'];
const liczniki = new Map();

for (const osoba of glosy) {
    liczniki.set(osoba, (liczniki.get(osoba) || 0) + 1);
}

for (const [osoba, ile] of liczniki) {
    console.log(`${osoba}: ${ile}`);
}

const unikalne = [...new Set(glosy)];
console.log(`Unikalne: ${unikalne.join(\', \')}`);
console.log(`Liczba unikalnych: ${unikalne.length}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>map.set(klucz, wartosc)</code> writes and <code>map.get(klucz)</code> reads.',
                        '<code>map.has(klucz)</code> checks for existence without creating an entry.',
                        '<code>new Set(tablica)</code> removes duplicates.',
                        'Spread <code>[...zbior]</code> turns Set back into an array.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the votes and remove duplicates.',
                'instructions' => '<p>For the <code>["ala", "tomek", "ala", "marta", "ala", "tomek"]</code> array, count the occurrences of each name by <code>Map </code>, list them in order of first occurrence, and then list the unique names and their number.</p><pre class="inline-output">ala: 3\\ntomek: 2\\nmarta: 1\\nUnikalne: ala, tomek, marta\\nLiczba unikalnych: 3 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const glosy = [\'ala\', \'tomek\', \'ala\', \'marta\', \'ala\', \'tomek\'];

// Count votes via Map and list unique names',
                'hints' => [
                    'When counting, use <code>(mapa.get(klucz) || 0) + 1 </code>.',
                    'You can get unique values by <code>[...new Set(glosy)]</code>.',
                ],
                'solution' => 'const glosy = [\'ala\', \'tomek\', \'ala\', \'marta\', \'ala\', \'tomek\'];
const liczniki = new Map();

for (const osoba of glosy) {
    liczniki.set(osoba, (liczniki.get(osoba) || 0) + 1);
}

for (const [osoba, ile] of liczniki) {
    console.log(`${osoba}: ${ile}`);
}

const unikalne = [...new Set(glosy)];
console.log(`Unikalne: ${unikalne.join(\', \')}`);
console.log(`Liczba unikalnych: ${unikalne.length}`);',
                'tests' => [
                    [
                        'name' => 'Voices and unique names',
                        'mode' => 'output',
                        'expect' => 'ala: 3
tomek: 2
marta: 1
Unikalne: ala, tomek, marta
Liczba unikalnych: 3',
                    ],
                    [
                        'name' => 'Uses Map and Set',
                        'mode' => 'source',
                        'pattern' => '#new\\s+Map\\s*\\([\\s\\S]*?new\\s+Set\\s*\\(#',
                        'message' => 'Use Map for counting and Set for unique values.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'comprehensions-algorytmy',
            'title' => 'map, filter and reduce',
            'summary' => 'Array processing without manual loops.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Transform data by map',
                'Filter items by filter',
                'Aggregate the result by reduce',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Arrays have built-in function methods. <code>map()</code> replaces each element, <code>filter()</code> leaves it selected, and <code>reduce()</code> collapses everything to a single value. The chain of these methods replaces many manual loops.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Processing chain',
                    'code' => 'const produkty = [
    { nazwa: \'kawa\', cena: 12, dostepny: true },
    { nazwa: \'herbata\', cena: 8, dostepny: false },
    { nazwa: \'sok\', cena: 6, dostepny: true },
    { nazwa: \'ciasto\', cena: 15, dostepny: true },
];

const dostepne = produkty.filter((produkt) => produkt.dostepny);
const nazwy = dostepne.map((produkt) => produkt.nazwa.toUpperCase());
const wartosc = dostepne.reduce((suma, produkt) => suma + produkt.cena, 0);

console.log(`Dostępne: ${nazwy.join(\', \')}`);
console.log(`Wartość: ${wartosc} zł`);
console.log(`Średnia: ${(wartosc / dostepne.length).toFixed(2)} zł`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>map()</code> always returns a new array of the same length.',
                        '<code>filter()</code> preserves elements for which the function returned true.',
                        '<code>reduce(fn, wartoscPoczatkowa)</code> builds one result.',
                        'Methods can be chained: <code>lista.filter(...).map(...)</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Process the product list.',
                'instructions' => '<p>Filter available products, convert their names to uppercase letters and calculate the total value. List the names after the decimal point, the value and the average price with two decimal places.</p><pre class="inline-output">Dostępne: KAWA, SOK, CIASTO\\nWartość: 33 zł\\nŚrednia: 11.00 zł </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const produkty = [
    { nazwa: \'kawa\', cena: 12, dostepny: true },
    { nazwa: \'herbata\', cena: 8, dostepny: false },
    { nazwa: \'sok\', cena: 6, dostepny: true },
    { nazwa: \'ciasto\', cena: 15, dostepny: true },
];

// Use filter, map and reduce',
                'hints' => [
                    'Start with <code>produkty.filter((p) => p.dostepny)</code>.',
                    'Replace the names with <code>.map((p) => p.nazwa.toUpperCase())</code>.',
                    'The sum will be calculated by <code>reduce((suma, p) => suma + p.cena, 0)</code>.',
                ],
                'solution' => 'const produkty = [
    { nazwa: \'kawa\', cena: 12, dostepny: true },
    { nazwa: \'herbata\', cena: 8, dostepny: false },
    { nazwa: \'sok\', cena: 6, dostepny: true },
    { nazwa: \'ciasto\', cena: 15, dostepny: true },
];

const dostepne = produkty.filter((produkt) => produkt.dostepny);
const nazwy = dostepne.map((produkt) => produkt.nazwa.toUpperCase());
const wartosc = dostepne.reduce((suma, produkt) => suma + produkt.cena, 0);

console.log(`Dostępne: ${nazwy.join(\', \')}`);
console.log(`Wartość: ${wartosc} zł`);
console.log(`Średnia: ${(wartosc / dostepne.length).toFixed(2)} zł`);',
                'tests' => [
                    [
                        'name' => 'Processed products',
                        'mode' => 'output',
                        'expect' => 'Dostępne: KAWA, SOK, CIASTO
Wartość: 33 zł
Średnia: 11.00 zł',
                    ],
                    [
                        'name' => 'Uses filter, map and reduce',
                        'mode' => 'source',
                        'pattern' => '#\\.filter\\s*\\([\\s\\S]*?\\.map\\s*\\([\\s\\S]*?\\.reduce\\s*\\(#',
                        'message' => 'Combine filter, map and reduce.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'iteratory-generatory',
            'title' => 'Iterators and generators',
            'summary' => 'function*, yield and your own data sources.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Create a generator by function*',
                'Return subsequent values via yield',
                'Iterate the generator in for...of',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A generator is a function that can return multiple values in sequence. After each <code>yield </code>, it suspends the activity and returns to it on the next request. This is a convenient way to build data streams without creating an entire array in memory.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Even number generator',
                    'code' => 'function* parzyste(limit) {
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
console.log(`Parzyste: ${wynik.join(\', \')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>function*</code> creates a generator.',
                        '<code>yield </code> returns the value and holds the function until the next call.',
                        '<code>next()</code> returns a <code>{ value, done }</code> object.',
                        'The generator is single-use — it doesn\'t start over once it\'s finished.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build an even number generator.',
                'instructions' => '<p>Write a <code>parzyste(limit)</code> generator that returns consecutive even numbers from 0 to <code>limit </code> inclusive. Print them decimal for limit 10, then print the first two results from a separate generator for limit 4 in the format <code>{ value: 0, done: false }</code>.</p><pre class="inline-output">Parzyste: 0, 2, 4, 6, 8, 10\\n{ value: 0, done: false }\\n{ value: 2, done: false } </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function* parzyste(limit) {
    // Yield even numbers
}

const wynik = [];
for (const liczba of parzyste(10)) {
    wynik.push(liczba);
}
console.log(`Parzyste: ${wynik.join(\', \')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());',
                'hints' => [
                    'Check <code>liczba % 2 === 0 </code> in the loop.',
                    'Return any matching number with <code>yield liczba </code>.',
                ],
                'solution' => 'function* parzyste(limit) {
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
console.log(`Parzyste: ${wynik.join(\', \')}`);

const iterator = parzyste(4);
console.log(iterator.next());
console.log(iterator.next());',
                'tests' => [
                    [
                        'name' => 'Even-number generator',
                        'mode' => 'output',
                        'expect' => 'Parzyste: 0, 2, 4, 6, 8, 10
{ value: 0, done: false }
{ value: 2, done: false }',
                    ],
                    [
                        'name' => 'Uses function* and yield',
                        'mode' => 'source',
                        'pattern' => '#function\\s*\\*[\\s\\S]*?\\byield\\b#',
                        'message' => 'Define generator by function* and use yield.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
