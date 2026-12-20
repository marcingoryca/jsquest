<?php

declare(strict_types=1);

return [
    'id' => 'funkcje',
    'title' => 'Functions and structures',
    'subtitle' => 'Parameters, scope, objects and constants',
    'description' => 'Learn to divide a program into functions, pass arguments, use closures, and organize data into objects and constants.',
    'outcome' => 'You will write readable functions and model data in objects.',
    'level' => 'Beginner',
    'color' => '#f97316',
    'icon' => 'braces',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'funkcje-podstawy',
            'title' => 'Functions and returning values',
            'summary' => 'Function declarations, returns and calls.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Define functions by function',
                'Return a value via return',
                'Use the function result in other expressions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A function is a named piece of code that you can call multiple times. In JavaScript, you define it with <code>function </code> and return the result with <code>return </code>. If the function returns nothing, its result is <code>undefined </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Functions and result',
                    'code' => 'function powitanie(imie) {
    return `Cześć, ${imie}!`;
}

function suma(a, b) {
    return a + b;
}

console.log(powitanie(\'Ala\'));
console.log(suma(2, 3));
console.log(suma(10, 15) * 2);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Parameters in parentheses are the function\'s input values.',
                        '<code>return </code> terminates the function and returns the result.',
                        'You call the function by adding the brackets: <code>suma(2, 3)</code>.',
                        'The function name should describe the action: <code>policzSume </code>, <code>formatujCene </code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Write greeting and sum functions.',
                'instructions' => '<p>Define the function <code>powitanie(imie)</code>, which returns the string <code>Cześć, {imie}! </code>, and <code>suma(a, b)</code>, which returns the sum. Write the greeting for <code>Ala </code> and <code>Suma: 5 </code> for numbers 2 and 3.</p><pre class="inline-output">Cześć, Ala!\\nSuma: 5 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function powitanie(imie) {
    // Return the greeting
}

function suma(a, b) {
    // Return the total
}

console.log(powitanie(\'Ala\'));
console.log(`Suma: ${suma(2, 3)}`);',
                'hints' => [
                    'Inside a function, use <code>return </code>.',
                    'Write the template <code>`Cześć, ${imie}!`</code>.',
                ],
                'solution' => 'function powitanie(imie) {
    return `Cześć, ${imie}!`;
}

function suma(a, b) {
    return a + b;
}

console.log(powitanie(\'Ala\'));
console.log(`Suma: ${suma(2, 3)}`);',
                'tests' => [
                    [
                        'name' => 'Greeting and summary',
                        'mode' => 'output',
                        'expect' => 'Cześć, Ala!
Suma: 5',
                    ],
                    [
                        'name' => 'Defines the greeting function',
                        'mode' => 'source',
                        'pattern' => '#\\bfunction\\s+powitanie\\s*\\(#',
                        'message' => 'Define the greeting() function.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'argumenty-zakresy',
            'title' => 'Arguments and scope',
            'summary' => 'Default, rest and closure parameters.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Use default parameters',
                'Collect additional arguments with the rest operator',
                'Understand variable scope and closure',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The default parameter is when you do not pass an argument. The <code>...rest </code> operator collects the remaining arguments into an array. The inner function remembers the variables from the outer function — this is closure.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Flexible arguments',
                    'code' => 'function zamowienie(produkt, ilosc = 1, ...dodatki) {
    const ekstra = dodatki.length ? ` + ${dodatki.join(\', \')}` : \'\';
    return `${ilosc} x ${produkt}${ekstra}`;
}

function licznik() {
    let wartosc = 0;
    return () => ++wartosc;
}

const nastepny = licznik();
console.log(zamowienie(\'kawa\'));
console.log(zamowienie(\'herbata\', 2, \'mleko\', \'cukier\'));
console.log(nastepny(), nastepny(), nastepny());',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>ilosc = 1 </code> is the default parameter.',
                        '<code>...dodatki </code> must be the last parameter.',
                        'The closure preserves access to <code>wartosc </code> even after <code>licznik()</code> terminates.',
                        'A variable declared by <code>let </code> in a block exists only in that block.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build order and counter.',
                'instructions' => '<p>Write <code>zamowienie(produkt, ilosc = 1, ...dodatki)</code>, which returns a description in the format <code>2 x herbata + mleko, cukier </code>. Also write <code>licznik()</code> that returns a function that increments the value by 1 each time it is called.</p><pre class="inline-output">1 x kawa\\n2 x herbata + mleko, cukier\\n1 2 3 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function zamowienie(produkt, ilosc = 1, ...dodatki) {
    // Build an order description
}

function licznik() {
    // Return the counter increment function
}

const nastepny = licznik();
console.log(zamowienie(\'kawa\'));
console.log(zamowienie(\'herbata\', 2, \'mleko\', \'cukier\'));
console.log(nastepny(), nastepny(), nastepny());',
                'hints' => [
                    'Connect add-ons via <code>dodatki.join(\', \')</code>.',
                    'In the counter, declare <code>let wartosc = 0 </code> and return the arrow function.',
                ],
                'solution' => 'function zamowienie(produkt, ilosc = 1, ...dodatki) {
    const ekstra = dodatki.length ? ` + ${dodatki.join(\', \')}` : \'\';
    return `${ilosc} x ${produkt}${ekstra}`;
}

function licznik() {
    let wartosc = 0;
    return () => ++wartosc;
}

const nastepny = licznik();
console.log(zamowienie(\'kawa\'));
console.log(zamowienie(\'herbata\', 2, \'mleko\', \'cukier\'));
console.log(nastepny(), nastepny(), nastepny());',
                'tests' => [
                    [
                        'name' => 'Orders and counter',
                        'mode' => 'output',
                        'expect' => '1 x kawa
2 x herbata + mleko, cukier
1 2 3',
                    ],
                    [
                        'name' => 'Uses the rest operator',
                        'mode' => 'source',
                        'pattern' => '#\\.\\.\\.\\w+#',
                        'message' => 'Use the rest operator ... additions.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'struktury-danych',
            'title' => 'Data structures: objects',
            'summary' => 'Objects, destructuring and object arrays.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Create objects with fields',
                'Destructure objects in a loop',
                'Count values in an array of objects',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The object groups named values: <code>{ produkt: "kawa", cena: 12 }</code>. You access the field through a dot or brackets. Destructuring <code>const { cena } = produkt </code> extracts fields into variables, which simplifies looping through an array of objects.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Object arrays',
                    'code' => 'const zamowienia = [
    { produkt: \'kawa\', cena: 12, ilosc: 2 },
    { produkt: \'herbata\', cena: 8, ilosc: 3 },
    { produkt: \'sok\', cena: 6, ilosc: 1 },
];

let suma = 0;
for (const { produkt, cena, ilosc } of zamowienia) {
    const wartosc = cena * ilosc;
    suma += wartosc;
    console.log(`${produkt}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'You separate object fields with commas, and keys can be without quotes.',
                        '<code>for (const { produkt, cena } of lista)</code> extracts fields from each object.',
                        'You can add a new field by assigning: <code>produkt.rabat = 0.1 </code>.',
                        '<code>Object.keys()</code> returns field names and <code>Object.values()</code> returns values.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the value of orders.',
                'instructions' => '<p>For the orders array, write the value of each order in the format <code>kawa: 24 zł</code>, and finally the sum <code>Razem: 48 zł</code>. Use loop destructuring.</p><pre class="inline-output">kawa: 24 zł\\nherbata: 24 zł\\nsok: 6 zł\\nRazem: 54 zł </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const zamowienia = [
    { produkt: \'kawa\', cena: 12, ilosc: 2 },
    { produkt: \'herbata\', cena: 8, ilosc: 3 },
    { produkt: \'sok\', cena: 6, ilosc: 1 },
];

let suma = 0;
// List items and total',
                'hints' => [
                    'The item value is <code>cena * ilosc </code>.',
                    'Increment <code>suma </code> in each iteration.',
                ],
                'solution' => 'const zamowienia = [
    { produkt: \'kawa\', cena: 12, ilosc: 2 },
    { produkt: \'herbata\', cena: 8, ilosc: 3 },
    { produkt: \'sok\', cena: 6, ilosc: 1 },
];

let suma = 0;
for (const { produkt, cena, ilosc } of zamowienia) {
    const wartosc = cena * ilosc;
    suma += wartosc;
    console.log(`${produkt}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);',
                'tests' => [
                    [
                        'name' => 'Positions and total',
                        'mode' => 'output',
                        'expect' => 'kawa: 24 zł
herbata: 24 zł
sok: 6 zł
Razem: 54 zł',
                    ],
                    [
                        'name' => 'Destructures objects',
                        'mode' => 'source',
                        'pattern' => '#for\\s*\\(\\s*const\\s*\\{#',
                        'message' => 'Use destructuring in the for...of loop.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'enum-stale',
            'title' => 'Solid and frozen objects',
            'summary' => 'Object.freeze, naming conventions and switch.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Create a set of constants in a frozen object',
                'Use switch to select behavior',
                'Protect the configuration from accidental change',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript has no native <code>enum </code>, but the frozen object pattern works very well: <code>Object.freeze({ ... })</code> blocks adding and changing fields. The names of constants are written in capital letters, and the values can be strings used in the data.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Statuses as permanent',
                    'code' => 'const STATUS = Object.freeze({
    NOWE: \'nowe\',
    W_TOKU: \'w toku\',
    ZAMKNIETE: \'zamknięte\',
});

function opis(status) {
    switch (status) {
        case STATUS.NOWE:
            return \'Zgłoszenie czeka na przyjęcie\';
        case STATUS.W_TOKU:
            return \'Trwają prace\';
        case STATUS.ZAMKNIETE:
            return \'Gotowe\';
        default:
            return \'Nieznany status\';
    }
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Object.freeze()</code> prevents object modification in strict mode.',
                        '<code>switch </code> compares values via <code>===</code>.',
                        'Each <code>case </code> ends with <code>break </code> or <code>return </code>.',
                        'Keep constant values in one place to avoid typos throughout your code.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Describe the report statuses.',
                'instructions' => '<p>Create a frozen object <code>STATUS </code> with the fields <code>NOWE </code>, <code>W_TOKU </code> and <code>ZAMKNIETE </code>. The <code>opis(status)</code> function is to return: <code>Zgłoszenie czeka na przyjęcie </code>, <code>Trwają prace </code>, <code>Gotowe </code>, and for an unknown value <code>Nieznany status </code>.</p><pre class="inline-output">Zgłoszenie czeka na przyjęcie\\nTrwają prace\\nGotowe\\nNieznany status </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const STATUS = Object.freeze({
    // Complete the statuses
});

function opis(status) {
    // Return description via switch
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));
console.log(opis(\'archiwalne\'));',
                'hints' => [
                    'Values can be exactly the same as field names, just in lower case.',
                    'For unknown status use <code>default </code>.',
                ],
                'solution' => 'const STATUS = Object.freeze({
    NOWE: \'nowe\',
    W_TOKU: \'w toku\',
    ZAMKNIETE: \'zamknięte\',
});

function opis(status) {
    switch (status) {
        case STATUS.NOWE:
            return \'Zgłoszenie czeka na przyjęcie\';
        case STATUS.W_TOKU:
            return \'Trwają prace\';
        case STATUS.ZAMKNIETE:
            return \'Gotowe\';
        default:
            return \'Nieznany status\';
    }
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));
console.log(opis(\'archiwalne\'));',
                'tests' => [
                    [
                        'name' => 'Four status descriptions',
                        'mode' => 'output',
                        'expect' => 'Zgłoszenie czeka na przyjęcie
Trwają prace
Gotowe
Nieznany status',
                    ],
                    [
                        'name' => 'Uses Object.freeze',
                        'mode' => 'source',
                        'pattern' => '#Object\\.freeze\\s*\\(#',
                        'message' => 'Freeze the STATUS object via Object.freeze().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
