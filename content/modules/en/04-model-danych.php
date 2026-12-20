<?php

declare(strict_types=1);

return [
    'id' => 'model-danych',
    'title' => 'Data model and memory',
    'subtitle' => 'References, mutability, copying and lifecycle',
    'description' => 'Understand when JavaScript shares data, how copies work, and why primitive types behave differently than objects.',
    'outcome' => 'You will consciously control mutations and copies of data in your programs.',
    'level' => 'Intermediate',
    'color' => '#dc2626',
    'icon' => 'database',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'referencje',
            'title' => 'Names and references',
            'summary' => 'Objects shared between variables.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Distinguish between a primitive value and a reference',
                'Pass an object to a function',
                'Anticipate the effects of data sharing',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The number and string are copied on assignment. An object and an array are <strong>reference </strong> s: two variables can point to the same object. A change by one variable is visible by the other.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Same reference',
                    'code' => 'const konto = { wlasciciel: \'Ala\', saldo: 100 };
const toSam = konto;
const kopia = { ...konto };

toSam.saldo += 50;
kopia.saldo = 0;

console.log(konto.saldo);
console.log(kopia.saldo);
console.log(konto === toSam);
console.log(konto === kopia);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>toSam </code> and <code>konto </code> point to the same object.',
                        'Spread <code>{ ...konto }</code> creates a new top-level object.',
                        'Comparing <code>===</code> objects checks the reference, not the content.',
                        'The function receives a reference to the object, so it can change its fields.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Check reference sharing.',
                'instructions' => '<p>Create an account with a balance of 100. Create a second variable pointing to the same object and a copy by spread. Deposit 50 for the original, reset the copy balance to zero and output the original balance, the copy balance and the results of both comparisons.</p><pre class="inline-output">150\\n0\\ntrue\\nfalse </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const konto = { wlasciciel: \'Ala\', saldo: 100 };

// Create reference and copy, change balances, output results',
                'hints' => [
                    'The second variable is simply <code>const toSam = konto </code>.',
                    'The copy is <code>{ ...konto }</code>.',
                    'Compare objects with the <code>===</code> operator.',
                ],
                'solution' => 'const konto = { wlasciciel: \'Ala\', saldo: 100 };
const toSam = konto;
const kopia = { ...konto };

toSam.saldo += 50;
kopia.saldo = 0;

console.log(konto.saldo);
console.log(kopia.saldo);
console.log(konto === toSam);
console.log(konto === kopia);',
                'tests' => [
                    [
                        'name' => 'Reference and copy',
                        'mode' => 'output',
                        'expect' => '150
0
true
false',
                    ],
                    [
                        'name' => 'Uses spread for copies',
                        'mode' => 'source',
                        'pattern' => '#\\{\\s*\\.\\.\\.\\w+\\s*\\}#',
                        'message' => 'Create a copy of an object by spread.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'mutowalnosc',
            'title' => 'Mutability and arguments',
            'summary' => 'const does not mean immutability.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Understand the difference between const and Object.freeze',
                'Predict array mutations in a function',
                'Protect data from accidental change',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>const </code> blocks variable reassignment but does not change the contents of the object. <code>Object.freeze()</code> blocks modification of fields. The array passed to the function remains the same array — <code>push()</code> changes the original.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'const and mutation',
                    'code' => 'const ustawienia = { motyw: \'ciemny\', jezyk: \'pl\' };
ustawienia.jezyk = \'en\';

const zamrozone = Object.freeze({ poziom: 1 });
const lista = [\'a\'];
lista.push(\'b\');

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(\',\'));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const </code> applies to variable binding, not object binding.',
                        '<code>Object.freeze()</code> is shallow — nested objects can still be changed.',
                        '<code>Object.isFrozen()</code> checks the freeze status.',
                        'If the function does not want to change data, pass a copy of: <code>[...lista]</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Investigate data mutability.',
                'instructions' => '<p>Change the language in the <code>ustawienia </code> object to <code>en </code>, freeze the <code>{ poziom: 1 }</code> object, add <code>b </code> to the <code>["a"]</code> array, then print the language, freeze information, level and array elements decimal.</p><pre class="inline-output">en\\ntrue\\n1\\na,b </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const ustawienia = { motyw: \'ciemny\', jezyk: \'pl\' };
// Change language to en

const zamrozone = Object.freeze({ poziom: 1 });
const lista = [\'a\'];
// Add b to the list

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(\',\'));',
                'hints' => [
                    'The field mutation is <code>ustawienia.jezyk = \'en\'</code>.',
                    'to the array using <code>lista.push(\'b\')</code>.',
                ],
                'solution' => 'const ustawienia = { motyw: \'ciemny\', jezyk: \'pl\' };
ustawienia.jezyk = \'en\';

const zamrozone = Object.freeze({ poziom: 1 });
const lista = [\'a\'];
lista.push(\'b\');

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(\',\'));',
                'tests' => [
                    [
                        'name' => 'Mutability and freeze',
                        'mode' => 'output',
                        'expect' => 'en
true
1
a,b',
                    ],
                    [
                        'name' => 'Checks for freeze',
                        'mode' => 'source',
                        'pattern' => '#Object\\.isFrozen\\s*\\(#',
                        'message' => 'Use Object.isFrozen() to check for freezing.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'kopiowanie',
            'title' => 'Shallow and deep copy',
            'summary' => 'Spread, structuredClone and nesting traps.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Create a shallow copy of an object',
                'Understand the limitations of shallow copy',
                'Perform deep copy via structuredClone',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Spread only copies the first level. The nested object or array is still shared. For a full, standalone copy, use <code>structuredClone()</code>, available in modern Node.js and browsers.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Shallow versus deep',
                    'code' => 'const oryginal = {
    nazwa: \'profil\',
    uprawnienia: { rola: \'admin\' },
    tagi: [\'a\'],
};

const plytka = { ...oryginal };
plytka.tagi.push(\'b\');

const gleboka = structuredClone(oryginal);
gleboka.uprawnienia.rola = \'user\';

console.log(oryginal.tagi.join(\',\'));
console.log(oryginal.uprawnienia.rola);
console.log(gleboka.uprawnienia.rola);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Spread <code>{ ...obiekt }</code> copies top-level fields.',
                        'A nested array in a shallow copy points to the same object.',
                        '<code>structuredClone()</code> copies the entire data tree.',
                        'Functions and some special objects do not respond to structuredClone.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Compare shallow copy and deep copy.',
                'instructions' => '<p>Create a <code>profil </code> object with a nested <code>uprawnienia </code> object and an array <code>tagi </code>. In the shallow copy, add the <code>b </code> tag, and in the deep copy, change the role to <code>user </code>. List the original tags, original role, and deep copy role.</p><pre class="inline-output">a,b\\nadmin\\nuser </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const profil = {
    nazwa: \'konto\',
    uprawnienia: { rola: \'admin\' },
    tagi: [\'a\'],
};

// Create a shallow copy and a deep copy, edit them, and print the results',
                'hints' => [
                    'Shallow copy: <code>const plytka = { ...profil }</code>.',
                    'Deep copy: <code>const gleboka = structuredClone(profil)</code>.',
                ],
                'solution' => 'const profil = {
    nazwa: \'konto\',
    uprawnienia: { rola: \'admin\' },
    tagi: [\'a\'],
};

const plytka = { ...profil };
plytka.tagi.push(\'b\');

const gleboka = structuredClone(profil);
gleboka.uprawnienia.rola = \'user\';

console.log(profil.tagi.join(\',\'));
console.log(profil.uprawnienia.rola);
console.log(gleboka.uprawnienia.rola);',
                'tests' => [
                    [
                        'name' => 'Shallow and deep copy',
                        'mode' => 'output',
                        'expect' => 'a,b
admin
user',
                    ],
                    [
                        'name' => 'Uses structuredClone',
                        'mode' => 'source',
                        'pattern' => '#structuredClone\\s*\\(#',
                        'message' => 'Make a deep copy via structuredClone().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'gc-cykle',
            'title' => 'Lifetime and garbage collector',
            'summary' => 'WeakMap, weak references and memory.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Clarify when an object can be deleted',
                'Use WeakMap for feature-related data',
                'Avoid memory leaks in closures',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Garbage collector removes objects to which there is no longer any reachable reference. <code>WeakMap </code> holds keys weakly: if the key object disappears from the program, the entry may be deleted. This is a good place for private data related to the instance.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'WeakMap with session data',
                    'code' => 'const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        daneSesji.set(this, { id, start: \'teraz\' });
    }

    id() {
        return daneSesji.get(this).id;
    }
}

const sesja = new Sesja(\'abc-123\');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'An object becomes accessible through a variable, a field of another object, or a closure.',
                        'WeakMap cannot be iterated — keys are weak.',
                        'The WeakMap key must be an object, not a string.',
                        'Large data in the closure of a long-lived function may cause a memory leak.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Save private data in WeakMap.',
                'instructions' => '<p>Create <code>WeakMap </code>, a class <code>Sesja </code> that takes an identifier and stores it in the map under the key <code>this </code>. The <code>id()</code> method is supposed to return an ID. List the session ID and the results of <code>has(sesja)</code> and <code>has({})</code>.</p><pre class="inline-output">abc-123\\ntrue\\nfalse </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        // Save data in WeakMap
    }

    id() {
        // Return the ID
    }
}

const sesja = new Sesja(\'abc-123\');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));',
                'hints' => [
                    'Notation: <code>daneSesji.set(this, { id })</code>.',
                    'Read: <code>daneSesji.get(this).id </code>.',
                ],
                'solution' => 'const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        daneSesji.set(this, { id });
    }

    id() {
        return daneSesji.get(this).id;
    }
}

const sesja = new Sesja(\'abc-123\');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));',
                'tests' => [
                    [
                        'name' => 'Data in WeakMap',
                        'mode' => 'output',
                        'expect' => 'abc-123
true
false',
                    ],
                    [
                        'name' => 'Uses WeakMap',
                        'mode' => 'source',
                        'pattern' => '#new\\s+WeakMap\\s*\\(#',
                        'message' => 'Create a WeakMap for private data.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'typy-niemutowalne',
            'title' => 'Immutable types',
            'summary' => 'Primitives, Symbol and Hidden Keys.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Indicate primitive types',
                'Prove the immutability of strings',
                'Use Symbol as a unique key',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The primitives — string, number, boolean, null, undefined, symbol, bigint — are immutable. String methods return a new string. <code>Symbol()</code> creates a unique key that is not visible in <code>Object.keys()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Immutable String and Symbol',
                    'code' => 'const tekst = \'ala\';
const duzy = tekst.toUpperCase();
console.log(tekst);
console.log(duzy);

let liczba = 10;
const kopia = liczba;
liczba += 5;
console.log(kopia);

const symbol = Symbol(\'id\');
const obiekt = { [symbol]: 42, nazwa: \'test\' };
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Strings are immutable — <code>toUpperCase()</code> returns a new string.',
                        'Assigning a number copies a value, not a reference.',
                        'The symbol creates a unique key even with the same name.',
                        'Symbolic keys are omitted by <code>Object.keys()</code> and JSON.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Research immutability and Symbol.',
                'instructions' => '<p>For the string <code>ala </code>, create an uppercase version and print both strings. For the number 10, save a copy, increase the original by 5, and print the copy. Create an object with a hidden key <code>Symbol(\'id\')</code> of 42 and print this value and the number of visible keys.</p><pre class="inline-output">ala\\nALA\\n10\\n42\\n1 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const tekst = \'ala\';
// Create an all-caps version

let liczba = 10;
// Save a copy and increase the number

const symbol = Symbol(\'id\');
// Create an object with a symbolic key

console.log(tekst);
console.log(tekst.toUpperCase());
console.log(kopia);
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);',
                'hints' => [
                    'The copy of the number is <code>const kopia = liczba </code> before increment.',
                    'You will save the symbolic key as <code>{ [symbol]: 42 }</code>.',
                ],
                'solution' => 'const tekst = \'ala\';
const duzy = tekst.toUpperCase();

let liczba = 10;
const kopia = liczba;
liczba += 5;

const symbol = Symbol(\'id\');
const obiekt = { [symbol]: 42, nazwa: \'test\' };

console.log(tekst);
console.log(duzy);
console.log(kopia);
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);',
                'tests' => [
                    [
                        'name' => 'Immutable values',
                        'mode' => 'output',
                        'expect' => 'ala
ALA
10
42
1',
                    ],
                    [
                        'name' => 'Uses Symbol',
                        'mode' => 'source',
                        'pattern' => '#Symbol\\s*\\(#',
                        'message' => 'Create key by Symbol().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
