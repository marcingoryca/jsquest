<?php

declare(strict_types=1);

return [
    'id' => 'nowoczesny-javascript',
    'title' => 'Modern JavaScript',
    'subtitle' => 'Destructuring, new operators and closures',
    'description' => 'Learn syntax that simplifies everyday code: destructuring, optional chaining, the nullish operator, new array methods, and higher-order functions.',
    'outcome' => 'You\'ll write concise, secure, and modern JavaScript.',
    'level' => 'Expert',
    'color' => '#4c0519',
    'icon' => 'sparkles',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'match-wzorce',
            'title' => 'Destructuring and secure access',
            'summary' => 'Object patterns, optional chaining and ??',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Destructure nested objects',
                'Safely read missing fields with ?.',
                'Use the ?? operator to default values',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Destructuring extracts fields into variables and can reach deep into the object. <code>?. </code> stops access when <code>null </code> or <code>undefined </code> is in the way. The <code>?? </code> operator only substitutes a default value if the left side is empty — unlike <code>||</code>, which also responds to 0 and an empty string.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Nested object',
                    'code' => 'const uzytkownik = {
    imie: \'Ala\',
    adres: { miasto: \'Kraków\' },
    telefon: null,
};

const { imie, adres: { miasto }, telefon } = uzytkownik;
console.log(imie, miasto, telefon ?? \'brak\');

const email = uzytkownik.email?.toLowerCase() ?? \'brak e-maila\';
console.log(email);

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const { adres: { miasto } }</code> reaches into a nested field.',
                        '<code>obiekt.pole?.metoda()</code> will not throw an error if the field is missing.',
                        '<code>?? </code> only works for <code>null </code> and <code>undefined </code>.',
                        '<code>||</code> treats 0 and an empty string as false.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Read user data.',
                'instructions' => '<p>For an object with name <code>Ala </code>, address in <code>Krakowie </code>, and phone <code>null </code>, use destructuring to output <code>Ala Kraków brak </code>. Then read the missing email via optional chaining and print <code>brak e-maila </code>. Finally, compare <code>0 || 10 </code> and <code>0 ?? 10 </code>.</p><pre class="inline-output">Ala Kraków brak\\nbrak e-maila\\n10\\n0 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const uzytkownik = {
    imie: \'Ala\',
    adres: { miasto: \'Kraków\' },
    telefon: null,
};

// Destructuring and secure access

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);',
                'hints' => [
                    'Destructuring: <code>const { imie, adres: { miasto }, telefon } = uzytkownik </code>.',
                    'Email: <code>uzytkownik.email?.toLowerCase() ?? \'brak e-maila\'</code>.',
                ],
                'solution' => 'const uzytkownik = {
    imie: \'Ala\',
    adres: { miasto: \'Kraków\' },
    telefon: null,
};

const { imie, adres: { miasto }, telefon } = uzytkownik;
console.log(imie, miasto, telefon ?? \'brak\');

const email = uzytkownik.email?.toLowerCase() ?? \'brak e-maila\';
console.log(email);

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);',
                'tests' => [
                    [
                        'name' => 'Destructuring and ??',
                        'mode' => 'output',
                        'expect' => 'Ala Kraków brak
brak e-maila
10
0',
                    ],
                    [
                        'name' => 'Uses optional chaining',
                        'mode' => 'source',
                        'pattern' => '#\\?\\.#',
                        'message' => 'Use the ? operator. for safe access.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'walrus-nowosci',
            'title' => 'Logical assignment operators',
            'summary' => '??=, ||=, &&= and new methods.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Use ??= to set default values',
                'Use ||= and &&= consciously',
                'Use at() and replaceAll()',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'New operators combine assignment with logic. <code>a ??= b </code> assigns <code>b </code> only if <code>a </code> is empty. <code>a ||= b </code> responds to any false value, and assigns <code>a &&= b </code> only when <code>a </code> is true. Additionally, <code>at(-1)</code> conveniently returns the last element.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'New operators',
                    'code' => 'const konfiguracja = { temat: null, tryb: \'\', liczba: 0 };

konfiguracja.temat ??= \'ciemny\';
konfiguracja.tryb ||= \'prod\';
konfiguracja.liczba ||= 5;

console.log(konfiguracja.temat);
console.log(konfiguracja.tryb);
console.log(konfiguracja.liczba);

const litery = [\'a\', \'b\', \'c\'];
console.log(litery.at(-1));
console.log(\'ala ma ala\'.replaceAll(\'ala\', \'Ala\'));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>??=</code> will not overwrite 0 or an empty string.',
                        '<code>||=</code> will overwrite any false value.',
                        '<code>at(-1)</code> returns the last element without counting the length.',
                        '<code>replaceAll()</code> replaces all occurrences of the string.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Use new operators.',
                'instructions' => '<p>For configurations with <code>temat: null </code>, <code>tryb: ""</code> and <code>liczba: 0 </code>, set the theme by <code>??=</code> to <code>ciemny </code>, the mode by <code>||=</code> to <code>prod </code>, and the number by <code>||=</code> is 5. Print these three values, the last element of the array <code>["a", "b", "c"]</code> by <code>at(-1)</code>, and the result of replacing all <code>ala </code> with <code>Ala </code> in will read <code>ala ma ala </code>.</p><pre class="inline-output">ciemny\\nprod\\n5\\nc\\nAla ma Ala </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const konfiguracja = { temat: null, tryb: \'\', liczba: 0 };

// Use ??=, ||= and &&',
                'hints' => [
                    'Subject: <code>konfiguracja.temat ??= \'ciemny\'</code>.',
                    'The mode and number will change with <code>||=</code>.',
                ],
                'solution' => 'const konfiguracja = { temat: null, tryb: \'\', liczba: 0 };

konfiguracja.temat ??= \'ciemny\';
konfiguracja.tryb ||= \'prod\';
konfiguracja.liczba ||= 5;

console.log(konfiguracja.temat);
console.log(konfiguracja.tryb);
console.log(konfiguracja.liczba);

const litery = [\'a\', \'b\', \'c\'];
console.log(litery.at(-1));
console.log(\'ala ma ala\'.replaceAll(\'ala\', \'Ala\'));',
                'tests' => [
                    [
                        'name' => 'New operators and methods',
                        'mode' => 'output',
                        'expect' => 'ciemny
prod
5
c
Ala ma Ala',
                    ],
                    [
                        'name' => 'Uses ??=',
                        'mode' => 'source',
                        'pattern' => '#\\?\\?=#',
                        'message' => 'Use the ??= operator.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'nowoczesne-typy',
            'title' => 'Modern Object API',
            'summary' => 'Object.hasOwn, entries and fromEntries.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Check your own fields securely',
                'Process objects by entries',
                'Build objects via fromEntries',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Modern API allows you to work with objects without manual loops. <code>Object.hasOwn()</code> checks its own field, <code>Object.entries()</code> gives key-value pairs, and <code>Object.fromEntries()</code> builds an object from such pairs. This is a readable alternative to <code>for...in </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Processing an object',
                    'code' => 'const ceny = { kawa: 12, herbata: 8, sok: 6 };

console.log(Object.hasOwn(ceny, \'kawa\'));
console.log(Object.hasOwn(ceny, \'ciasto\'));

const podwyzszone = Object.fromEntries(
    Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])
);

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Object.hasOwn()</code> does not look at the prototype.',
                        '<code>entries()</code> returns an array of <code>[klucz, wartosc]</code> pairs.',
                        '<code>fromEntries()</code> reverses this operation.',
                        'Methods can be combined with <code>map()</code> and <code>reduce()</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Process price list.',
                'instructions' => '<p>For the <code>{ kawa: 12, herbata: 8, sok: 6 }</code> object, check the existence of the <code>kawa </code> and <code>ciasto </code> fields. Increase each price by 2 with <code>entries </code>, <code>map </code> and <code>fromEntries </code>, output the result as JSON and the sum of the new prices.</p><pre class="inline-output">true\\nfalse\\n{"kawa":14,"herbata":10,"sok":8}\\n32 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const ceny = { kawa: 12, herbata: 8, sok: 6 };

// Check the fields and increase the prices by 2

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));',
                'hints' => [
                    'Use <code>Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])</code>.',
                    'Wrap everything in <code>Object.fromEntries()</code>.',
                ],
                'solution' => 'const ceny = { kawa: 12, herbata: 8, sok: 6 };

console.log(Object.hasOwn(ceny, \'kawa\'));
console.log(Object.hasOwn(ceny, \'ciasto\'));

const podwyzszone = Object.fromEntries(
    Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])
);

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));',
                'tests' => [
                    [
                        'name' => 'Price list after the increase',
                        'mode' => 'output',
                        'expect' => 'true
false
{"kawa":14,"herbata":10,"sok":8}
32',
                    ],
                    [
                        'name' => 'Uses Object.hasOwn',
                        'mode' => 'source',
                        'pattern' => '#Object\\.hasOwn\\s*\\(#',
                        'message' => 'Check fields via Object.hasOwn().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'dataclasses-nowoczesne',
            'title' => 'Modern classrooms',
            'summary' => 'Class fields, getters and string APIs.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Declare fields directly in the class',
                'Build the API by returning this',
                'Make the calculated value available via getter',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Modern classes allow you to declare fields at the class level, outside of the constructor. Getter provides a calculated value like a field. Methods returning <code>this </code> enable chain calls, known from many libraries.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Chain order',
                    'code' => 'class Zamowienie {
    status = \'nowe\';
    #pozycje = [];

    constructor(id) {
        this.id = id;
    }

    dodaj(nazwa, cena) {
        this.#pozycje.push({ nazwa, cena });
        return this;
    }

    get suma() {
        return this.#pozycje.reduce((wynik, pozycja) => wynik + pozycja.cena, 0);
    }

    toString() {
        return `#${this.id} ${this.status}: ${this.suma} zł`;
    }
}

const zamowienie = new Zamowienie(7)
    .dodaj(\'kawa\', 12)
    .dodaj(\'ciasto\', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The <code>status = \'nowe\'</code> field has an initial value for each instance.',
                        'Returning <code>this </code> allows calls to be chained.',
                        'Getter <code>get suma()</code> counts the value each time it is read.',
                        'Private table <code>#pozycje </code> protects internal state.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build the order in a chain.',
                'instructions' => '<p>Create a class <code>Zamowienie </code> with a field <code>status = "nowe"</code>, a private array of items, a method <code>dodaj(nazwa, cena)</code> that returns <code>this </code>, a getter <code>suma </code>, and a method <code>toString()</code>. Create an order with id 7, add coffee for 12 and cake for 15, write the total and description <code>#7 nowe: 27 zł</code>.</p><pre class="inline-output">27\\n#7 nowe: 27 zł </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Zamowienie {
    status = \'nowe\';
    #pozycje = [];

    constructor(id) {
        this.id = id;
    }

    dodaj(nazwa, cena) {
        // Add an item and return this
    }

    get suma() {
        // Add up the prices
    }

    toString() {
        // Return #id status: PLN sum
    }
}

const zamowienie = new Zamowienie(7)
    .dodaj(\'kawa\', 12)
    .dodaj(\'ciasto\', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));',
                'hints' => [
                    'In <code>dodaj </code>, use <code>this.#pozycje.push({ nazwa, cena })</code> and return <code>this </code>.',
                    'Getter sums over <code>reduce()</code>.',
                ],
                'solution' => 'class Zamowienie {
    status = \'nowe\';
    #pozycje = [];

    constructor(id) {
        this.id = id;
    }

    dodaj(nazwa, cena) {
        this.#pozycje.push({ nazwa, cena });
        return this;
    }

    get suma() {
        return this.#pozycje.reduce((wynik, pozycja) => wynik + pozycja.cena, 0);
    }

    toString() {
        return `#${this.id} ${this.status}: ${this.suma} zł`;
    }
}

const zamowienie = new Zamowienie(7)
    .dodaj(\'kawa\', 12)
    .dodaj(\'ciasto\', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));',
                'tests' => [
                    [
                        'name' => 'Chain order',
                        'mode' => 'output',
                        'expect' => '27
#7 nowe: 27 zł',
                    ],
                    [
                        'name' => 'Returns this with add',
                        'mode' => 'source',
                        'pattern' => '#return\\s+this#',
                        'message' => 'The add() method should return this.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'contextlib-dekoratory',
            'title' => 'Closure and memoization',
            'summary' => 'Higher order functions and result memory.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Wrap a function within another function',
                'Keep state closed',
                'Implement result storage',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A higher order function accepts or returns a function. This allows you to add behaviors without changing the original — like decorators. Memoization remembers the result for the same arguments and returns it without recounting.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Memoization of functions',
                    'code' => 'function memo(funkcja) {
    const pamiec = new Map();
    return (...argumenty) => {
        const klucz = JSON.stringify(argumenty);
        if (!pamiec.has(klucz)) {
            pamiec.set(klucz, funkcja(...argumenty));
        }
        return pamiec.get(klucz);
    };
}

let wywolania = 0;
const kwadrat = memo((x) => {
    wywolania++;
    return x * x;
});

console.log(kwadrat(4));
console.log(kwadrat(4));
console.log(wywolania);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>memo()</code> returns a new function that closes the result map.',
                        '<code>...argumenty </code> passes any number of parameters.',
                        '<code>JSON.stringify()</code> builds a stable key for simple arguments.',
                        'Memoization makes sense for clean and expensive computation functions.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement memoization.',
                'instructions' => '<p>Write a function <code>memo(funkcja)</code> that stores the results in <code>Map </code> and returns a wrapper function. For a square function with a call counter, call <code>kwadrat(4)</code> twice, then print the result and the number of actual calculations.</p><pre class="inline-output">16\\n16\\n1 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function memo(funkcja) {
    // Return a function that uses Map
}

let wywolania = 0;
const kwadrat = memo((x) => {
    wywolania++;
    return x * x;
});

console.log(kwadrat(4));
console.log(kwadrat(4));
console.log(wywolania);',
                'hints' => [
                    'Build the key with <code>JSON.stringify(argumenty)</code>.',
                    'If the map has no key, count and record the result.',
                ],
                'solution' => 'function memo(funkcja) {
    const pamiec = new Map();
    return (...argumenty) => {
        const klucz = JSON.stringify(argumenty);
        if (!pamiec.has(klucz)) {
            pamiec.set(klucz, funkcja(...argumenty));
        }
        return pamiec.get(klucz);
    };
}

let wywolania = 0;
const kwadrat = memo((x) => {
    wywolania++;
    return x * x;
});

console.log(kwadrat(4));
console.log(kwadrat(4));
console.log(wywolania);',
                'tests' => [
                    [
                        'name' => 'Memoization of the square',
                        'mode' => 'output',
                        'expect' => '16
16
1',
                    ],
                    [
                        'name' => 'Uses Map in closure',
                        'mode' => 'source',
                        'pattern' => '#new\\s+Map\\s*\\(\\)#',
                        'message' => 'Save results in Map.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
