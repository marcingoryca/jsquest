<?php

declare(strict_types=1);

return [
    'id' => 'typowanie',
    'title' => 'Typing and contracts',
    'subtitle' => 'JSDoc, generics and protocols',
    'description' => 'JavaScript does not type check at runtime, but you can describe contracts in JSDoc and enforce them in your code. You will learn about generics, iteration protocols and union types.',
    'outcome' => 'You will describe and validate data contracts without a TypeScript compiler.',
    'level' => 'Advanced',
    'color' => '#b91c1c',
    'icon' => 'tag',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'adnotacje-typow',
            'title' => 'Type annotations in JSDoc',
            'summary' => 'Descriptions of parameters, return values and validation.',
            'minutes' => 15,
            'xp' => 40,
            'objectives' => [
                'Write @param and @returns annotations',
                'Document types without TypeScript',
                'Check types at runtime',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JSDoc are comments starting with <code>/**</code>. Editors and tools read parameter and result types from them. In JavaScript itself, types are not enforced, so for important data it is worth adding the <code>typeof </code> check and casting <code>TypeError </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Types in the comment',
                    'code' => '/**
 * @param {string} name
 * @param {number} age
 * @returns {string}
 */
function opis(imie, wiek) {
    if (typeof imie !== \'string\' || typeof wiek !== \'number\') {
        throw new TypeError(\'Nieprawidłowe dane\');
    }
    return `${imie} ma ${wiek} lat`;
}

console.log(opis(\'Ala\', 30));
try {
    opis(1, \'x\');
} catch (blad) {
    console.log(blad.message);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@param {string} imie </code> describes the parameter.',
                        '<code>@returns {string}</code> describes the result.',
                        'Types in JSDoc do not change the behavior of the code — they are documentation and hints for the editor.',
                        '<code>typeof </code> validation protects against invalid data at runtime.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Describe and validate the function.',
                'instructions' => '<p>Write the function <code>opis(imie, wiek)</code> with JSDoc annotations: <code>@param {string} imie </code>, <code>@param {number} wiek </code> and <code>@returns {string}</code>. The function should return <code>Ala ma 30 lat </code>, and for invalid types, throw <code>TypeError </code> with the message <code>Nieprawidłowe dane </code>. Output the correct description and captured message.</p><pre class="inline-output">Ala ma 30 lat\\nNieprawidłowe dane </pre>',
                'filename' => 'main.js',
                'starterCode' => '/**
 * @param {string} name
 * @param {number} age
 * @returns {string}
 */
function opis(imie, wiek) {
    // Check types and return description
}

console.log(opis(\'Ala\', 30));
try {
    opis(1, \'x\');
} catch (blad) {
    console.log(blad.message);
}',
                'hints' => [
                    'Check <code>typeof imie </code> and <code>typeof wiek </code>.',
                    'Create error with <code>new TypeError(\'Nieprawidłowe dane\')</code>.',
                ],
                'solution' => '/**
 * @param {string} name
 * @param {number} age
 * @returns {string}
 */
function opis(imie, wiek) {
    if (typeof imie !== \'string\' || typeof wiek !== \'number\') {
        throw new TypeError(\'Nieprawidłowe dane\');
    }
    return `${imie} ma ${wiek} lat`;
}

console.log(opis(\'Ala\', 30));
try {
    opis(1, \'x\');
} catch (blad) {
    console.log(blad.message);
}',
                'tests' => [
                    [
                        'name' => 'Description and validation',
                        'mode' => 'output',
                        'expect' => 'Ala ma 30 lat
Nieprawidłowe dane',
                    ],
                    [
                        'name' => 'Has an @param annotation',
                        'mode' => 'source',
                        'pattern' => '#@param\\s*\\{number\\}\\s+wiek#',
                        'message' => 'Add @param {number} age annotation.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'generyki',
            'title' => 'Generic types',
            'summary' => 'JSDoc @template and universal functions.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Describe a generic function with @template',
                'Return an element of any type',
                'Maintain type information in JSDoc',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A generic type allows you to describe a function that operates on different types without losing information. In JSDoc we use <code>@template T </code> and refer to <code>T </code> in parameters and result. The code still works the same — you get better tooltips and documentation.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'The first item in the list',
                    'code' => '/**
 * @templateT
 * @param {T[]} list
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    return lista[0];
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy([\'a\', \'b\']));
console.log(pierwszy([]));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@template T </code> declares a type parameter.',
                        '<code>T[]</code> denotes an array of elements of type T.',
                        '<code>T|undefined </code> allows missing element.',
                        'The generic describes the relationship between input and output, it does not change the logic.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a generic function first.',
                'instructions' => '<p>Define a function <code>pierwszy(lista)</code> with the annotations <code>@template T </code>, <code>@param {T[]} lista </code> and <code>@returns {T|undefined}</code> that returns the first element or <code>undefined </code>. Print the result for <code>[3, 5, 7]</code>, <code>["a", "b"]</code> and an empty array.</p><pre class="inline-output">3\\na\\nundefined </pre>',
                'filename' => 'main.js',
                'starterCode' => '/**
 * @templateT
 * @param {T[]} list
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    // Return the first element
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy([\'a\', \'b\']));
console.log(pierwszy([]));',
                'hints' => [
                    'It\'s just <code>return lista[0]</code>.',
                    'For an empty array, the result will be <code>undefined </code>.',
                ],
                'solution' => '/**
 * @templateT
 * @param {T[]} list
 * @returns {T|undefined}
 */
function pierwszy(lista) {
    return lista[0];
}

console.log(pierwszy([3, 5, 7]));
console.log(pierwszy([\'a\', \'b\']));
console.log(pierwszy([]));',
                'tests' => [
                    [
                        'name' => 'First elements',
                        'mode' => 'output',
                        'expect' => '3
a
undefined',
                    ],
                    [
                        'name' => 'Uses @template',
                        'mode' => 'source',
                        'pattern' => '#@template\\s+T#',
                        'message' => 'Declare a generic type via @template T.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'protokoly',
            'title' => 'Structural protocols',
            'summary' => 'Symbol.iterator and its own iterables.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Implement the iteration protocol',
                'Use an object in for...of',
                'Convert an iterable to an array',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A protocol is a set of methods expected by a language. For an object to work in <code>for...of </code>, it must have a <code>[Symbol.iterator]()</code> method that returns an iterator with a <code>next()</code> method. You don\'t need a common class — just a compatible shape.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Own iterable range',
                    'code' => 'const zakres = {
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
console.log(wynik.join(\',\'));
console.log([...zakres].length);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>[Symbol.iterator]</code> is a special method key.',
                        '<code>next()</code> returns <code>{ value, done }</code>.',
                        'Once <code>done: true </code> is set, the iteration ends.',
                        'Spread and <code>for...of </code> use the same protocol.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build an iterable range.',
                'instructions' => '<p>Create an object <code>zakres </code> with the fields <code>od: 1 </code> and <code>do: 3 </code> and the method <code>[Symbol.iterator]()</code>. The iteration is supposed to return successive integers. List them after a decimal point and then the number of elements obtained by the spread.</p><pre class="inline-output">1,2,3\\n3 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const zakres = {
    od: 1,
    do: 3,
    [Symbol.iterator]() {
        // Return iterator from next()
    },
};

const wynik = [];
for (const liczba of zakres) {
    wynik.push(liczba);
}
console.log(wynik.join(\',\'));
console.log([...zakres].length);',
                'hints' => [
                    'In <code>next()</code>, compare the current value with <code>this.do </code>.',
                    'Return <code>{ value: aktualny++, done: false }</code> until you reach the end.',
                ],
                'solution' => 'const zakres = {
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
console.log(wynik.join(\',\'));
console.log([...zakres].length);',
                'tests' => [
                    [
                        'name' => 'Iterable range',
                        'mode' => 'output',
                        'expect' => '1,2,3
3',
                    ],
                    [
                        'name' => 'Implements Symbol.iterator',
                        'mode' => 'source',
                        'pattern' => '#\\[Symbol\\.iterator\\]#',
                        'message' => 'Add a [Symbol.iterator]() method.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'typeddict-literal',
            'title' => 'EU types and data validation',
            'summary' => 'JSDoc typedef, allowed values and control.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Describe the shape of an object with @typedef',
                'Define the union type of allowed values',
                'Validate input',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'In JSDoc you can describe an object with <code>@typedef </code> and narrow the string to a few values by a union type, e.g. <code>{\'nowe\'|\'w_toku\'|\'gotowe\'}</code>. This information disappears at runtime, so the rules must be repeated in the code — most often with <code>Set </code> of allowed values.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Task with limited status',
                    'code' => '/**
 * @typedef {\'new\'|\'in progress\'|\'ready\'} Status
 * @typedef {{ id: number, status: Status }} Task
 */

const DOZWOLONE = new Set([\'nowe\', \'w_toku\', \'gotowe\']);

/**
 * @param {Task} task
 * @returns {string}
 */
function waliduj(zadanie) {
    if (!DOZWOLONE.has(zadanie.status)) {
        throw new Error(`Nieznany status: ${zadanie.status}`);
    }
    return `${zadanie.id}: ${zadanie.status}`;
}

console.log(waliduj({ id: 1, status: \'nowe\' }));
try {
    waliduj({ id: 2, status: \'archiwalne\' });
} catch (blad) {
    console.log(blad.message);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>@typedef </code> names the shape of the data.',
                        'The union type in JSDoc is written with vertical lines.',
                        '<code>Set </code> effectively checks for allowed values.',
                        'Validation should operate at the system boundary: at the data input.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Validate task status.',
                'instructions' => '<p>Describe the types <code>Status </code> and <code>Zadanie </code> in JSDoc. The <code>waliduj(zadanie)</code> function is supposed to check the status of <code>Set </code> allowed values and return <code>id: status </code>. For status <code>archiwalne </code> throw the error <code>Nieznany status: archiwalne </code>. Print the correct result and error message.</p><pre class="inline-output">1: nowe\\nNieznany status: archiwalne </pre>',
                'filename' => 'main.js',
                'starterCode' => '/**
 * @typedef {\'new\'|\'in progress\'|\'ready\'} Status
 * @typedef {{ id: number, status: Status }} Task
 */

const DOZWOLONE = new Set([\'nowe\', \'w_toku\', \'gotowe\']);

function waliduj(zadanie) {
    // Check status and return description
}

console.log(waliduj({ id: 1, status: \'nowe\' }));
try {
    waliduj({ id: 2, status: \'archiwalne\' });
} catch (blad) {
    console.log(blad.message);
}',
                'hints' => [
                    'Check <code>DOZWOLONE.has(zadanie.status)</code>.',
                    'Error build with template: <code>`Nieznany status: ${zadanie.status}`</code>.',
                ],
                'solution' => '/**
 * @typedef {\'new\'|\'in progress\'|\'ready\'} Status
 * @typedef {{ id: number, status: Status }} Task
 */

const DOZWOLONE = new Set([\'nowe\', \'w_toku\', \'gotowe\']);

function waliduj(zadanie) {
    if (!DOZWOLONE.has(zadanie.status)) {
        throw new Error(`Nieznany status: ${zadanie.status}`);
    }
    return `${zadanie.id}: ${zadanie.status}`;
}

console.log(waliduj({ id: 1, status: \'nowe\' }));
try {
    waliduj({ id: 2, status: \'archiwalne\' });
} catch (blad) {
    console.log(blad.message);
}',
                'tests' => [
                    [
                        'name' => 'Status validation',
                        'mode' => 'output',
                        'expect' => '1: nowe
Nieznany status: archiwalne',
                    ],
                    [
                        'name' => 'Defines the typedef Status',
                        'mode' => 'source',
                        'pattern' => '#@typedef\\s*\\{[^}]*\\|[^}]*\\}\\s+Status#',
                        'message' => 'Define Status as a union type.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
