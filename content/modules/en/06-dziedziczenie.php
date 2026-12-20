<?php

declare(strict_types=1);

return [
    'id' => 'dziedziczenie',
    'title' => 'Inheritance and polymorphism',
    'subtitle' => 'extends, base classes, mixins and common interface',
    'description' => 'Build class hierarchies, isolate common behaviors, and use polymorphism instead of long conditional statements.',
    'outcome' => 'You will design flexible class hierarchies and compose behaviors through mixins.',
    'level' => 'Intermediate',
    'color' => '#be123c',
    'icon' => 'git-branch',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'dziedziczenie-podstawy',
            'title' => 'Inheritance — the basics',
            'summary' => 'extends, super and method overrides.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Create a derived class with extends',
                'Call the base constructor via super',
                'Override methods and use super.method',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A derived class inherits the fields and methods of the base class. The word <code>extends </code> sets the relationship, and <code>super()</code> calls the database constructor. An overridden method can use the base version via <code>super.metoda()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Vehicle and car',
                    'code' => 'class Pojazd {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    opis() {
        return `Pojazd: ${this.nazwa}`;
    }
}

class Samochod extends Pojazd {
    constructor(nazwa, drzwi) {
        super(nazwa);
        this.drzwi = drzwi;
    }

    opis() {
        return `${super.opis()}, drzwi: ${this.drzwi}`;
    }
}

console.log(new Pojazd(\'rower\').opis());
console.log(new Samochod(\'auto\', 5).opis());',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>super()</code> must be called before using <code>this </code> in a derived constructor.',
                        'A derived method of the same name overwrites the base method.',
                        '<code>super.opis()</code> calls the version from the base class.',
                        'Inheritance describes an "is" relationship: a car is a vehicle.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Expand your vehicle hierarchy.',
                'instructions' => '<p>Create a <code>Pojazd </code> class with a name field and a <code>opis()</code> method that returns <code>Pojazd: rower </code>. Create <code>Samochod </code> inheriting from <code>Pojazd </code>, additionally taking the number of doors and extending the description to <code>Pojazd: auto, drzwi: 5 </code>.</p><pre class="inline-output">Pojazd: rower\\nPojazd: auto, drzwi: 5 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Pojazd {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    opis() {
        // Return the vehicle description
    }
}

class Samochod extends Pojazd {
    constructor(nazwa, drzwi) {
        // Call super and set the door
    }

    opis() {
        // Extend the base description
    }
}

console.log(new Pojazd(\'rower\').opis());
console.log(new Samochod(\'auto\', 5).opis());',
                'hints' => [
                    'In the derived constructor, first <code>super(nazwa)</code>.',
                    'Use <code>${super.opis()}, drzwi: ${this.drzwi}</code> in the description.',
                ],
                'solution' => 'class Pojazd {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    opis() {
        return `Pojazd: ${this.nazwa}`;
    }
}

class Samochod extends Pojazd {
    constructor(nazwa, drzwi) {
        super(nazwa);
        this.drzwi = drzwi;
    }

    opis() {
        return `${super.opis()}, drzwi: ${this.drzwi}`;
    }
}

console.log(new Pojazd(\'rower\').opis());
console.log(new Samochod(\'auto\', 5).opis());',
                'tests' => [
                    [
                        'name' => 'Vehicle and car',
                        'mode' => 'output',
                        'expect' => 'Pojazd: rower
Pojazd: auto, drzwi: 5',
                    ],
                    [
                        'name' => 'Inherits via extends',
                        'mode' => 'source',
                        'pattern' => '#\\bclass\\s+Samochod\\s+extends\\s+Pojazd\\b#',
                        'message' => 'Use extends Vehicle.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'klasy-abstrakcyjne',
            'title' => 'Abstract classes and templates',
            'summary' => 'Method to override and common algorithm.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Force method implementation by exception',
                'Define a common algorithm in the base class',
                'Extend the class with specific calculations',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript doesn\'t have the word <code>abstract </code>, but the abstract class pattern works: the base method throws an exception and the derived classes overwrite it. The base class can provide a ready-made algorithm using this method.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Figure and square',
                    'code' => 'class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        throw new Error(\'Metoda pole() musi być zaimplementowana\');
    }

    opis() {
        return `${this.nazwa}: ${this.pole().toFixed(2)}`;
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super(\'Kwadrat\');
        this.bok = bok;
    }

    pole() {
        return this.bok ** 2;
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura(\'figura\').pole();
} catch (blad) {
    console.log(blad.message);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'A base class can define a contract through a method that throws an exception.',
                        'The <code>opis()</code> method uses <code>pole()</code>, which implements derived classes.',
                        'The specific class provides the missing computation.',
                        'An exception signals to the programmer that the base class is not ready for use.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build an abstract figure.',
                'instructions' => '<p>Create a class <code>Figura </code> with the <code>pole()</code> method throwing the <code>Metoda pole() musi być zaimplementowana </code> error and the <code>opis()</code> method returning the name and a field with two decimal places. The <code>Kwadrat </code> class is supposed to implement the field. Write a description of a square with side 3 and then the error message from the base class.</p><pre class="inline-output">Kwadrat: 9.00\\nMetoda pole() musi być zaimplementowana </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        // Throw error
    }

    opis() {
        // Return name and field
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super(\'Kwadrat\');
        this.bok = bok;
    }

    pole() {
        // Return the area of the square
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura(\'figura\').pole();
} catch (blad) {
    console.log(blad.message);
}',
                'hints' => [
                    'In the base method, use <code>throw new Error(...)</code>.',
                    'The area of the square is <code>this.bok ** 2 </code>.',
                ],
                'solution' => 'class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        throw new Error(\'Metoda pole() musi być zaimplementowana\');
    }

    opis() {
        return `${this.nazwa}: ${this.pole().toFixed(2)}`;
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super(\'Kwadrat\');
        this.bok = bok;
    }

    pole() {
        return this.bok ** 2;
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura(\'figura\').pole();
} catch (blad) {
    console.log(blad.message);
}',
                'tests' => [
                    [
                        'name' => 'Abstract figure',
                        'mode' => 'output',
                        'expect' => 'Kwadrat: 9.00
Metoda pole() musi być zaimplementowana',
                    ],
                    [
                        'name' => 'Throws an exception in the database',
                        'mode' => 'source',
                        'pattern' => '#throw\\s+new\\s+Error#',
                        'message' => 'The base method is supposed to throw Error.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'mixiny-mro',
            'title' => 'Mixins and composition',
            'summary' => 'Sharing behavior without multiple inheritance.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Add behavior via mixin function',
                'Compose classes without copying code',
                'Understand prototype chaining instead of MRO',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript does not have multiple inheritance. Instead, mixins are used: functions that take a class and return a class with additional methods. The chain <code>extends </code> creates prototypes, and <code>super </code> goes to the next link.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Login mixin',
                    'code' => 'const zLogowaniem = (Baza) => class extends Baza {
    log() {
        return `[LOG] ${this.info()}`;
    }
};

class Usluga {
    info() {
        return \'usługa\';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return \'płatności\';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Mixin is a function, not a user class.',
                        'You can combine several mixins by wrapping the class in turn.',
                        'Wrapping order matters for method overriding.',
                        'Composition is often clearer than deep hierarchy.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Add login via mixin.',
                'instructions' => '<p>Write a <code>zLogowaniem(Baza)</code> mixin that adds a <code>log()</code> method that returns <code>[LOG]</code> and a result of <code>info()</code>. The <code>Usluga </code> class is supposed to return <code>usługa </code>, and <code>UslugaPlatnosci </code> is supposed to overwrite <code>info()</code> with <code>płatności </code>. Print the information, log and whether the object is an instance of <code>Usluga </code>.</p><pre class="inline-output">płatności\\n[LOG] płatności\\ntrue </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const zLogowaniem = (Baza) => class extends Baza {
    log() {
        // Return [LOG] and info()
    }
};

class Usluga {
    info() {
        return \'usługa\';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return \'płatności\';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);',
                'hints' => [
                    'In the log, use <code>`[LOG] ${this.info()}`</code>.',
                    'The derived class only overwrites <code>info()</code>.',
                ],
                'solution' => 'const zLogowaniem = (Baza) => class extends Baza {
    log() {
        return `[LOG] ${this.info()}`;
    }
};

class Usluga {
    info() {
        return \'usługa\';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return \'płatności\';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);',
                'tests' => [
                    [
                        'name' => 'Login mixin',
                        'mode' => 'output',
                        'expect' => 'płatności
[LOG] płatności
true',
                    ],
                    [
                        'name' => 'Uses mixin',
                        'mode' => 'source',
                        'pattern' => '#class\\s+extends\\s+Baza#',
                        'message' => 'Build mixin as class extends Baza.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'polimorfizm',
            'title' => 'Polymorphism and duck typing',
            'summary' => 'Common interface instead of conditional statements.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Call the same method on different classes',
                'Use duck typing',
                'Replace conditions with polymorphism',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Polymorphism means that different objects respond to the same message in their own way. JavaScript doesn\'t require a common class — just that the object has a method with the expected name. This is duck typing: "if it walks like a duck and quacks like a duck..."',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Various payment methods',
                    'code' => 'class Karta {
    constructor(kwota) {
        this.kwota = kwota;
    }

    oplata() {
        return 0;
    }
}

class KartaKredytowa extends Karta {
    oplata() {
        return this.kwota * 0.02;
    }
}

class KartaDebetowa extends Karta {
    oplata() {
        return 1;
    }
}

const metody = [new Karta(100), new KartaKredytowa(100), new KartaDebetowa(100)];
for (const metoda of metody) {
    console.log(metoda.oplata().toFixed(2));
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Each class can implement the same method differently.',
                        'The function can accept any object with the <code>oplata()</code> method.',
                        'Polymorphism removes the need for a long <code>if/else </code> after the type.',
                        'Duck typing does not check the class — what matters is the available interface.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate fees using different methods.',
                'instructions' => '<p>Create a class <code>Karta </code> with an amount field and the <code>oplata()</code> method returning 0. <code>KartaKredytowa </code> is to collect 2% of the amount, and <code>KartaDebetowa </code> is to collect a fixed PLN 1. For the amount of 100, list the fees with two decimal places in the order: card, credit, debit.</p><pre class="inline-output">0.00\\n2.00\\n1.00 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'class Karta {
    constructor(kwota) {
        this.kwota = kwota;
    }

    oplata() {
        return 0;
    }
}

class KartaKredytowa extends Karta {
    oplata() {
        // 2% of the amount
    }
}

class KartaDebetowa extends Karta {
    oplata() {
        // Fixed PLN 1
    }
}

const metody = [new Karta(100), new KartaKredytowa(100), new KartaDebetowa(100)];
for (const metoda of metody) {
    console.log(metoda.oplata().toFixed(2));
}',
                'hints' => [
                    '2% is <code>this.kwota * 0.02 </code>.',
                    'All classes have the same <code>oplata()</code> method.',
                ],
                'solution' => 'class Karta {
    constructor(kwota) {
        this.kwota = kwota;
    }

    oplata() {
        return 0;
    }
}

class KartaKredytowa extends Karta {
    oplata() {
        return this.kwota * 0.02;
    }
}

class KartaDebetowa extends Karta {
    oplata() {
        return 1;
    }
}

const metody = [new Karta(100), new KartaKredytowa(100), new KartaDebetowa(100)];
for (const metoda of metody) {
    console.log(metoda.oplata().toFixed(2));
}',
                'tests' => [
                    [
                        'name' => 'Card fees',
                        'mode' => 'output',
                        'expect' => '0.00
2.00
1.00',
                    ],
                    [
                        'name' => 'Overrides the pay method',
                        'mode' => 'source',
                        'pattern' => '#\\boplata\\s*\\(\\s*\\)\\s*\\{[\\s\\S]*?return\\s+this\\.kwota\\s*\\*\\s*0\\.02#',
                        'message' => 'Credit card is supposed to be 2% of the amount.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
