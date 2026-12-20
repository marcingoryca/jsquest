<?php

declare(strict_types=1);

return [
    'id' => 'obiekty',
    'title' => 'Object-oriented programming',
    'subtitle' => 'Classes, private fields, getters and static methods',
    'description' => 'Model data and behavior in classes, protect state with private fields, and explore the methods JavaScript calls automatically.',
    'outcome' => 'You will design classes with well-controlled state and a readable interface.',
    'level' => 'Intermediate',
    'color' => '#e11d48',
    'icon' => 'box',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'klasy-konstruktory',
            'title' => 'Classes and constructors',
            'summary' => 'class, constructor and instance methods.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Define the class and constructor',
                'Create instances with new',
                'Add methods that use the object\'s state',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A class is a recipe for an object. The constructor sets the initial fields and the methods describe the behavior. You create an instance by <code>new NazwaKlasy(...)</code>. In methods, <code>this </code> points to a specific object.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Product class',
                    'code' => 'class Produkt {
    constructor(nazwa, cena, ilosc) {
        this.nazwa = nazwa;
        this.cena = cena;
        this.ilosc = ilosc;
    }

    wartosc() {
        return this.cena * this.ilosc;
    }
}

const produkty = [
    new Produkt(\'kawa\', 12, 2),
    new Produkt(\'herbata\', 8, 3),
];

for (const produkt of produkty) {
    console.log(`${produkt.nazwa}: ${produkt.wartosc()} zł`);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The constructor runs at <code>new </code>.',
                        'You assign instance fields via <code>this.pole = wartosc </code>.',
                        'Methods are shared by all instances.',
                        'We write class names in PascalCase: <code>Produkt </code>, <code>KontoBankowe </code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the value of the products.',
                'instructions' => '<p>Define a class <code>Produkt </code> with a constructor taking name, price and quantity and a method <code>wartosc()</code>. Create products: coffee PLN 12 × 2 and tea PLN 8 × 3. List the value of each and then the sum.</p><pre class="inline-output">kawa: 24 zł\\nherbata: 24 zł\\nRazem: 48 zł </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Produkt {
    constructor(nazwa, cena, ilosc) {
        // Set fields
    }

    wartosc() {
        // Return price times quantity
    }
}

const produkty = [
    new Produkt(\'kawa\', 12, 2),
    new Produkt(\'herbata\', 8, 3),
];

// Print the values and the sum',
                'hints' => [
                    'In the constructor, assign <code>this.nazwa = nazwa </code> etc.',
                    'Calculate the sum using a loop or the <code>reduce()</code> method.',
                ],
                'solution' => 'class Produkt {
    constructor(nazwa, cena, ilosc) {
        this.nazwa = nazwa;
        this.cena = cena;
        this.ilosc = ilosc;
    }

    wartosc() {
        return this.cena * this.ilosc;
    }
}

const produkty = [
    new Produkt(\'kawa\', 12, 2),
    new Produkt(\'herbata\', 8, 3),
];

let suma = 0;
for (const produkt of produkty) {
    const wartosc = produkt.wartosc();
    suma += wartosc;
    console.log(`${produkt.nazwa}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);',
                'tests' => [
                    [
                        'name' => 'Product values',
                        'mode' => 'output',
                        'expect' => 'kawa: 24 zł
herbata: 24 zł
Razem: 48 zł',
                    ],
                    [
                        'name' => 'Defines the Product class',
                        'mode' => 'source',
                        'pattern' => '#\\bclass\\s+Produkt\\b#',
                        'message' => 'Define the Product class.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Encapsulation and private fields',
            'summary' => 'Private state, getters and validation.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Hide status via #private fields',
                'Provide value via getter',
                'Validate account operations',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A field marked <code>#</code> is truly private — only accessible within the class. The public getter allows you to read the state, and the methods keep the rules. Thanks to this, no one from outside will set the balance to any value.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Account with a private balance',
                    'code' => 'class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        if (kwota <= 0) {
            throw new Error(\'Kwota musi być dodatnia\');
        }
        this.#saldo += kwota;
    }
}

const konto = new Konto(\'Ala\');
konto.wplac(100);
console.log(konto.saldo);
console.log(Object.keys(konto).join(\',\'));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>#saldo </code> is not visible outside the class.',
                        'Getter <code>get saldo()</code> is invoked like the field: <code>konto.saldo </code>.',
                        'Validation in a method protects business rules.',
                        'Private fields do not appear in <code>Object.keys()</code> or JSON.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Secure your bank account.',
                'instructions' => '<p>Build class <code>Konto </code> with private balance, getter <code>saldo </code>, methods <code>wplac()</code> and <code>wyplac()</code>. Deposit 100, withdraw 30, write out the balance. Then try to withdraw 1000 and get an error message. Finally, list the visible fields of the object.</p><pre class="inline-output">70\\nBrak środków\\nwlasciciel </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        // Increase your balance
    }

    wyplac(kwota) {
        // Check your funds and reduce your balance
    }
}

const konto = new Konto(\'Ala\');
konto.wplac(100);
konto.wyplac(30);
console.log(konto.saldo);

try {
    konto.wyplac(1000);
} catch (blad) {
    console.log(blad.message);
}
console.log(Object.keys(konto).join(\',\'));',
                'hints' => [
                    'In <code>wyplac()</code>, throw <code>new Error(\'Brak środków\')</code> when the amount exceeds the balance.',
                    'You can change the private field with <code>this.#saldo -= kwota </code>.',
                ],
                'solution' => 'class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        if (kwota <= 0) {
            throw new Error(\'Kwota musi być dodatnia\');
        }
        this.#saldo += kwota;
    }

    wyplac(kwota) {
        if (kwota > this.#saldo) {
            throw new Error(\'Brak środków\');
        }
        this.#saldo -= kwota;
    }
}

const konto = new Konto(\'Ala\');
konto.wplac(100);
konto.wyplac(30);
console.log(konto.saldo);

try {
    konto.wyplac(1000);
} catch (blad) {
    console.log(blad.message);
}
console.log(Object.keys(konto).join(\',\'));',
                'tests' => [
                    [
                        'name' => 'Balance and validation',
                        'mode' => 'output',
                        'expect' => '70
Brak środków
wlasciciel',
                    ],
                    [
                        'name' => 'Uses a private field',
                        'mode' => 'source',
                        'pattern' => '~this\\.#\\w+~',
                        'message' => 'Use a private #balance field.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'metody-magiczne',
            'title' => 'Special methods and conversions',
            'summary' => 'toString, valueOf and automatic calls.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Define toString for a clear description',
                'Define valueOf for math operations',
                'Understand when JavaScript calls these methods',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript automatically calls some methods during conversion. <code>toString()</code> is for the text, and <code>valueOf()</code> is for the numerical value. The template <code>${obiekt}</code> will use <code>toString()</code> and adding can use <code>valueOf()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Temperature with conversions',
                    'code' => 'class Temperatura {
    constructor(celsius) {
        this.celsius = celsius;
    }

    toString() {
        return `${this.celsius}°C`;
    }

    valueOf() {
        return this.celsius;
    }
}

const temperatura = new Temperatura(21);
console.log(String(temperatura));
console.log(temperatura + 4);
console.log(`${temperatura}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>String(obiekt)</code> and templates use <code>toString()</code>.',
                        '<code>valueOf()</code> returns a primitive value for calculation.',
                        'Without your own <code>toString()</code> you will see <code>[object Object]</code>.',
                        'Don\'t overuse automatic conversions — explicit code is more readable.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Add conversions to the Temperature class.',
                'instructions' => '<p>Define a class <code>Temperatura </code> with a field <code>celsius </code>, a method <code>toString()</code> that returns e.g. <code>21°C </code> and a method <code>valueOf()</code> that returns a number. Print <code>String(temperatura)</code>, the result <code>temperatura + 4 </code> and the interpolation in the template.</p><pre class="inline-output">21°C\\n25\\n21°C </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Temperatura {
    constructor(celsius) {
        this.celsius = celsius;
    }

    toString() {
        // Return description from °C
    }

    valueOf() {
        // Return a numeric value
    }
}

const temperatura = new Temperatura(21);
console.log(String(temperatura));
console.log(temperatura + 4);
console.log(`${temperatura}`);',
                'hints' => [
                    '<code>toString()</code> may return <code>`${this.celsius}°C`</code>.',
                    '<code>valueOf()</code> simply returns <code>this.celsius </code>.',
                ],
                'solution' => 'class Temperatura {
    constructor(celsius) {
        this.celsius = celsius;
    }

    toString() {
        return `${this.celsius}°C`;
    }

    valueOf() {
        return this.celsius;
    }
}

const temperatura = new Temperatura(21);
console.log(String(temperatura));
console.log(temperatura + 4);
console.log(`${temperatura}`);',
                'tests' => [
                    [
                        'name' => 'Temperature conversions',
                        'mode' => 'output',
                        'expect' => '21°C
25
21°C',
                    ],
                    [
                        'name' => 'Defines valueOf',
                        'mode' => 'source',
                        'pattern' => '#\\bvalueOf\\s*\\(\\s*\\)#',
                        'message' => 'Define the valueOf() method.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'skladowe-klasy',
            'title' => 'Static fields and factories',
            'summary' => 'static, instance counter and creation methods.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Define a static class field',
                'Create instances using the factory method',
                'Use a static getter',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>static </code> field belongs to a class, not an instance. Perfect for a counter of created objects or a shared configuration. A static method can create an instance from raw data — this is the factory pattern.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'User counter',
                    'code' => 'class Uzytkownik {
    static #licznik = 0;

    constructor(imie) {
        this.imie = imie;
        Uzytkownik.#licznik++;
    }

    static utworz(imie) {
        return new Uzytkownik(imie.trim());
    }

    static get liczba() {
        return Uzytkownik.#licznik;
    }
}

const ala = Uzytkownik.utworz(\'  Ala  \');
const tomek = new Uzytkownik(\'Tomek\');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>static </code> denotes a field or method of a class.',
                        'You access the static field via the class name: <code>Uzytkownik.liczba </code>.',
                        'The factory method can cleanse the data before creating the object.',
                        'A static private field is shared by all instances.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Count users created.',
                'instructions' => '<p>Build the <code>Uzytkownik </code> class with a static private counter, a counter increment constructor, a static <code>utworz(imie)</code> space trimming method, and a static <code>liczba </code> getter. Create <code>Ala </code> by the factory and <code>Tomek </code> by <code>new </code>. List the cleared name and number of users.</p><pre class="inline-output">Imię: Ala\\nLiczba: 2 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Uzytkownik {
    static #licznik = 0;

    constructor(imie) {
        this.imie = imie;
        // Increase the counter
    }

    static utworz(imie) {
        // Clear name and instantiate
    }

    static get liczba() {
        // Return counter
    }
}

const ala = Uzytkownik.utworz(\'  Ala  \');
const tomek = new Uzytkownik(\'Tomek\');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);',
                'hints' => [
                    'In the constructor, use <code>Uzytkownik.#licznik++</code>.',
                    'In the factory, return <code>new Uzytkownik(imie.trim())</code>.',
                ],
                'solution' => 'class Uzytkownik {
    static #licznik = 0;

    constructor(imie) {
        this.imie = imie;
        Uzytkownik.#licznik++;
    }

    static utworz(imie) {
        return new Uzytkownik(imie.trim());
    }

    static get liczba() {
        return Uzytkownik.#licznik;
    }
}

const ala = Uzytkownik.utworz(\'  Ala  \');
const tomek = new Uzytkownik(\'Tomek\');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);',
                'tests' => [
                    [
                        'name' => 'Factory and counter',
                        'mode' => 'output',
                        'expect' => 'Imię: Ala
Liczba: 2',
                    ],
                    [
                        'name' => 'Uses static',
                        'mode' => 'source',
                        'pattern' => '#static\\s+get\\s+liczba#',
                        'message' => 'Add a static number getter.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'rownosc-kopiowanie',
            'title' => 'Equality and copying objects',
            'summary' => '===, own equals and clone methods.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Distinguish between reference and value equality',
                'Implement the comparison method',
                'Create a type-preserving copy',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>===</code> operator compares references for objects. Two points with the same coordinates are different objects. If you need to compare values, write the <code>equals()</code> method. <code>structuredClone()</code> copies the data but loses the class prototype — so your own <code>clone()</code> method is often better.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Point with equals and clone',
                    'code' => 'class Punkt {
    constructor(x, y) {
        this.x = x;
        this.y = y;
    }

    equals(inny) {
        return inny instanceof Punkt && this.x === inny.x && this.y === inny.y;
    }

    clone() {
        return new Punkt(this.x, this.y);
    }
}

const a = new Punkt(1, 2);
const b = new Punkt(1, 2);
const c = a.clone();

console.log(a === b);
console.log(a.equals(b));
console.log(a === c);
console.log(c.equals(a));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>===</code> checks if it is exactly the same object.',
                        '<code>equals()</code> compares field values and type.',
                        '<code>clone()</code> creates a new instance with the same data.',
                        'You can use <code>JSON.stringify()</code> to compare multiple fields, but the order of the keys matters.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Compare points.',
                'instructions' => '<p>Define a class <code>Punkt </code> with x and y fields, a <code>equals(inny)</code> method comparing type and coordinates, and a <code>clone()</code> method. Create two points (1, 2), clone the first one and print the results: reference, equals, clone reference, clone equals.</p><pre class="inline-output">false\\ntrue\\nfalse\\ntrue </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Punkt {
    constructor(x, y) {
        this.x = x;
        this.y = y;
    }

    equals(inny) {
        // Compare type and coordinates
    }

    clone() {
        // Return a new point
    }
}

const a = new Punkt(1, 2);
const b = new Punkt(1, 2);
const c = a.clone();

console.log(a === b);
console.log(a.equals(b));
console.log(a === c);
console.log(c.equals(a));',
                'hints' => [
                    'In equals, check <code>inny instanceof Punkt </code>.',
                    'In clone, return <code>new Punkt(this.x, this.y)</code>.',
                ],
                'solution' => 'class Punkt {
    constructor(x, y) {
        this.x = x;
        this.y = y;
    }

    equals(inny) {
        return inny instanceof Punkt && this.x === inny.x && this.y === inny.y;
    }

    clone() {
        return new Punkt(this.x, this.y);
    }
}

const a = new Punkt(1, 2);
const b = new Punkt(1, 2);
const c = a.clone();

console.log(a === b);
console.log(a.equals(b));
console.log(a === c);
console.log(c.equals(a));',
                'tests' => [
                    [
                        'name' => 'Equality and clone',
                        'mode' => 'output',
                        'expect' => 'false
true
false
true',
                    ],
                    [
                        'name' => 'Defines equals and clone',
                        'mode' => 'source',
                        'pattern' => '#\\bequals\\s*\\([\\s\\S]*?\\bclone\\s*\\(#',
                        'message' => 'Add equals() and clone() methods.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
