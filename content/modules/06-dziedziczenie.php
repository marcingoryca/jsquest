<?php

declare(strict_types=1);

return [
    'id' => 'dziedziczenie',
    'title' => 'Dziedziczenie i polimorfizm',
    'subtitle' => 'extends, klasy bazowe, mixiny i wspólny interfejs',
    'description' => 'Buduj hierarchie klas, wydzielaj wspólne zachowania i korzystaj z polimorfizmu zamiast długich instrukcji warunkowych.',
    'outcome' => 'Będziesz projektować elastyczne hierarchie klas i komponować zachowania przez mixiny.',
    'level' => 'Średniozaawansowany',
    'color' => '#be123c',
    'icon' => 'git-branch',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'dziedziczenie-podstawy',
            'title' => 'Dziedziczenie — podstawy',
            'summary' => 'extends, super i nadpisywanie metod.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Tworzyć klasę pochodną przez extends',
                'Wywoływać konstruktor bazowy przez super',
                'Nadpisywać metody i używać super.metoda',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Klasa pochodna dziedziczy pola i metody klasy bazowej. Słowo <code>extends</code> ustawia relację, a <code>super()</code> wywołuje konstruktor bazy. Nadpisana metoda może skorzystać z wersji bazowej przez <code>super.metoda()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Pojazd i samochód',
                    'code' => <<<'JS'
class Pojazd {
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

console.log(new Pojazd('rower').opis());
console.log(new Samochod('auto', 5).opis());
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>super()</code> musi być wywołane przed użyciem <code>this</code> w konstruktorze pochodnym.',
                        'Metoda pochodna o tej samej nazwie nadpisuje metodę bazową.',
                        '<code>super.opis()</code> wywołuje wersję z klasy bazowej.',
                        'Dziedziczenie opisuje relację „jest”: samochód jest pojazdem.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Rozbuduj hierarchię pojazdów.',
                'instructions' => '<p>Utwórz klasę <code>Pojazd</code> z polem nazwy i metodą <code>opis()</code> zwracającą <code>Pojazd: rower</code>. Utwórz <code>Samochod</code> dziedziczący po <code>Pojazd</code>, przyjmujący dodatkowo liczbę drzwi i rozszerzający opis do <code>Pojazd: auto, drzwi: 5</code>.</p><pre class="inline-output">Pojazd: rower\\nPojazd: auto, drzwi: 5</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Pojazd {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    opis() {
        // Zwróć opis pojazdu
    }
}

class Samochod extends Pojazd {
    constructor(nazwa, drzwi) {
        // Wywołaj super i ustaw drzwi
    }

    opis() {
        // Rozszerz opis bazowy
    }
}

console.log(new Pojazd('rower').opis());
console.log(new Samochod('auto', 5).opis());
JS,
                'hints' => [
                    'W konstruktorze pochodnym najpierw <code>super(nazwa)</code>.',
                    'W opisie użyj <code>${super.opis()}, drzwi: ${this.drzwi}</code>.',
                ],
                'solution' => <<<'JS'
class Pojazd {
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

console.log(new Pojazd('rower').opis());
console.log(new Samochod('auto', 5).opis());
JS,
                'tests' => [
                    [
                        'name' => 'Pojazd i samochód',
                        'mode' => 'output',
                        'expect' => "Pojazd: rower\nPojazd: auto, drzwi: 5",
                    ],
                    [
                        'name' => 'Dziedziczy przez extends',
                        'mode' => 'source',
                        'pattern' => '#\bclass\s+Samochod\s+extends\s+Pojazd\b#',
                        'message' => 'Użyj extends Pojazd.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'klasy-abstrakcyjne',
            'title' => 'Klasy abstrakcyjne i szablony',
            'summary' => 'Metoda do nadpisania i wspólny algorytm.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Wymuszać implementację metody przez wyjątek',
                'Definiować wspólny algorytm w klasie bazowej',
                'Rozszerzać klasę o konkretne obliczenia',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript nie ma słowa <code>abstract</code>, ale wzorzec klasy abstrakcyjnej działa: metoda bazowa rzuca wyjątek, a klasy pochodne ją nadpisują. Klasa bazowa może przy tym udostępniać gotowy algorytm korzystający z tej metody.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Figura i kwadrat',
                    'code' => <<<'JS'
class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        throw new Error('Metoda pole() musi być zaimplementowana');
    }

    opis() {
        return `${this.nazwa}: ${this.pole().toFixed(2)}`;
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super('Kwadrat');
        this.bok = bok;
    }

    pole() {
        return this.bok ** 2;
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura('figura').pole();
} catch (blad) {
    console.log(blad.message);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Klasa bazowa może definiować kontrakt przez metodę rzucającą wyjątek.',
                        'Metoda <code>opis()</code> korzysta z <code>pole()</code>, które implementują klasy pochodne.',
                        'Konkretna klasa dostarcza brakujące obliczenie.',
                        'Wyjątek sygnalizuje programiście, że klasa bazowa nie jest gotowa do użycia.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj abstrakcyjną figurę.',
                'instructions' => '<p>Utwórz klasę <code>Figura</code> z metodą <code>pole()</code> rzucającą błąd <code>Metoda pole() musi być zaimplementowana</code> oraz metodą <code>opis()</code> zwracającą nazwę i pole z dwoma miejscami po przecinku. Klasa <code>Kwadrat</code> ma implementować pole. Wypisz opis kwadratu o boku 3, a potem komunikat błędu z klasy bazowej.</p><pre class="inline-output">Kwadrat: 9.00\\nMetoda pole() musi być zaimplementowana</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        // Rzuć błąd
    }

    opis() {
        // Zwróć nazwę i pole
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super('Kwadrat');
        this.bok = bok;
    }

    pole() {
        // Zwróć pole kwadratu
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura('figura').pole();
} catch (blad) {
    console.log(blad.message);
}
JS,
                'hints' => [
                    'W bazowej metodzie użyj <code>throw new Error(...)</code>.',
                    'Pole kwadratu to <code>this.bok ** 2</code>.',
                ],
                'solution' => <<<'JS'
class Figura {
    constructor(nazwa) {
        this.nazwa = nazwa;
    }

    pole() {
        throw new Error('Metoda pole() musi być zaimplementowana');
    }

    opis() {
        return `${this.nazwa}: ${this.pole().toFixed(2)}`;
    }
}

class Kwadrat extends Figura {
    constructor(bok) {
        super('Kwadrat');
        this.bok = bok;
    }

    pole() {
        return this.bok ** 2;
    }
}

console.log(new Kwadrat(3).opis());
try {
    new Figura('figura').pole();
} catch (blad) {
    console.log(blad.message);
}
JS,
                'tests' => [
                    [
                        'name' => 'Abstrakcyjna figura',
                        'mode' => 'output',
                        'expect' => "Kwadrat: 9.00\nMetoda pole() musi być zaimplementowana",
                    ],
                    [
                        'name' => 'Rzuca wyjątek w bazie',
                        'mode' => 'source',
                        'pattern' => '#throw\s+new\s+Error#',
                        'message' => 'Metoda bazowa ma rzucać Error.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'mixiny-mro',
            'title' => 'Mixiny i kompozycja',
            'summary' => 'Współdzielenie zachowań bez wielokrotnego dziedziczenia.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Dodawać zachowanie przez funkcję mixin',
                'Komponować klasy bez kopiowania kodu',
                'Rozumieć łańcuch prototypów zamiast MRO',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript nie ma wielokrotnego dziedziczenia. Zamiast tego stosuje się mixiny: funkcje przyjmujące klasę i zwracające klasę z dodatkowymi metodami. Łańcuch <code>extends</code> tworzy prototypy, a <code>super</code> przechodzi do kolejnego ogniwa.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Mixin logowania',
                    'code' => <<<'JS'
const zLogowaniem = (Baza) => class extends Baza {
    log() {
        return `[LOG] ${this.info()}`;
    }
};

class Usluga {
    info() {
        return 'usługa';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return 'płatności';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Mixin to funkcja, nie klasa użytkownika.',
                        'Możesz łączyć kilka mixinów, owijając klasę kolejno.',
                        'Kolejność owijania ma znaczenie dla nadpisywania metod.',
                        'Kompozycja często jest czytelniejsza niż głęboka hierarchia.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Dodaj logowanie przez mixin.',
                'instructions' => '<p>Napisz mixin <code>zLogowaniem(Baza)</code>, który dodaje metodę <code>log()</code> zwracającą <code>[LOG] </code> i wynik <code>info()</code>. Klasa <code>Usluga</code> ma zwracać <code>usługa</code>, a <code>UslugaPlatnosci</code> ma nadpisać <code>info()</code> na <code>płatności</code>. Wypisz informację, log oraz informację, czy obiekt jest instancją <code>Usluga</code>.</p><pre class="inline-output">płatności\\n[LOG] płatności\\ntrue</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const zLogowaniem = (Baza) => class extends Baza {
    log() {
        // Zwróć [LOG] i info()
    }
};

class Usluga {
    info() {
        return 'usługa';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return 'płatności';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);
JS,
                'hints' => [
                    'W log użyj <code>`[LOG] ${this.info()}`</code>.',
                    'Klasa pochodna nadpisuje tylko <code>info()</code>.',
                ],
                'solution' => <<<'JS'
const zLogowaniem = (Baza) => class extends Baza {
    log() {
        return `[LOG] ${this.info()}`;
    }
};

class Usluga {
    info() {
        return 'usługa';
    }
}

class UslugaPlatnosci extends zLogowaniem(Usluga) {
    info() {
        return 'płatności';
    }
}

const usluga = new UslugaPlatnosci();
console.log(usluga.info());
console.log(usluga.log());
console.log(usluga instanceof Usluga);
JS,
                'tests' => [
                    [
                        'name' => 'Mixin logowania',
                        'mode' => 'output',
                        'expect' => "płatności\n[LOG] płatności\ntrue",
                    ],
                    [
                        'name' => 'Używa mixinu',
                        'mode' => 'source',
                        'pattern' => '#class\s+extends\s+Baza#',
                        'message' => 'Zbuduj mixin jako klasę extends Baza.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'polimorfizm',
            'title' => 'Polimorfizm i duck typing',
            'summary' => 'Wspólny interfejs zamiast instrukcji warunkowych.',
            'minutes' => 16,
            'xp' => 40,
            'objectives' => [
                'Wywoływać tę samą metodę na różnych klasach',
                'Korzystać z duck typingu',
                'Zastępować warunki polimorfizmem',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Polimorfizm oznacza, że różne obiekty odpowiadają na ten sam komunikat po swojemu. JavaScript nie wymaga wspólnej klasy — wystarczy, że obiekt ma metodę o oczekiwanej nazwie. To duck typing: „jeśli chodzi jak kaczka i kwacze jak kaczka...”.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Różne metody płatności',
                    'code' => <<<'JS'
class Karta {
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
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Każda klasa może inaczej realizować tę samą metodę.',
                        'Funkcja może przyjąć dowolny obiekt z metodą <code>oplata()</code>.',
                        'Polimorfizm usuwa potrzebę długiego <code>if/else</code> po typie.',
                        'Duck typing nie sprawdza klasy — liczy się dostępny interfejs.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz opłaty różnymi metodami.',
                'instructions' => '<p>Utwórz klasę <code>Karta</code> z polem kwoty i metodą <code>oplata()</code> zwracającą 0. <code>KartaKredytowa</code> ma pobierać 2% kwoty, a <code>KartaDebetowa</code> stałe 1 zł. Dla kwoty 100 wypisz opłaty z dwoma miejscami po przecinku w kolejności: karta, kredytowa, debetowa.</p><pre class="inline-output">0.00\\n2.00\\n1.00</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Karta {
    constructor(kwota) {
        this.kwota = kwota;
    }

    oplata() {
        return 0;
    }
}

class KartaKredytowa extends Karta {
    oplata() {
        // 2% kwoty
    }
}

class KartaDebetowa extends Karta {
    oplata() {
        // Stałe 1 zł
    }
}

const metody = [new Karta(100), new KartaKredytowa(100), new KartaDebetowa(100)];
for (const metoda of metody) {
    console.log(metoda.oplata().toFixed(2));
}
JS,
                'hints' => [
                    '2% to <code>this.kwota * 0.02</code>.',
                    'Wszystkie klasy mają tę samą metodę <code>oplata()</code>.',
                ],
                'solution' => <<<'JS'
class Karta {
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
}
JS,
                'tests' => [
                    [
                        'name' => 'Opłaty kart',
                        'mode' => 'output',
                        'expect' => "0.00\n2.00\n1.00",
                    ],
                    [
                        'name' => 'Nadpisuje metodę oplata',
                        'mode' => 'source',
                        'pattern' => '#\boplata\s*\(\s*\)\s*\{[\s\S]*?return\s+this\.kwota\s*\*\s*0\.02#',
                        'message' => 'Karta kredytowa ma liczyć 2% kwoty.',
                    ],
                ],
            ],
        ],
    ],
];
