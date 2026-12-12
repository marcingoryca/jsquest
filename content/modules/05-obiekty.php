<?php

declare(strict_types=1);

return [
    'id' => 'obiekty',
    'title' => 'Programowanie obiektowe',
    'subtitle' => 'Klasy, pola prywatne, gettery i metody statyczne',
    'description' => 'Modeluj dane i zachowania w klasach, chroń stan przez pola prywatne i poznaj metody, które JavaScript wywołuje automatycznie.',
    'outcome' => 'Będziesz projektować klasy z dobrze kontrolowanym stanem i czytelnym interfejsem.',
    'level' => 'Średniozaawansowany',
    'color' => '#e11d48',
    'icon' => 'box',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'klasy-konstruktory',
            'title' => 'Klasy i konstruktory',
            'summary' => 'class, constructor i metody instancji.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Definiować klasę i konstruktor',
                'Tworzyć instancje przez new',
                'Dodawać metody korzystające ze stanu obiektu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Klasa jest przepisem na obiekt. Konstruktor ustawia początkowe pola, a metody opisują zachowanie. Instancję tworzysz przez <code>new NazwaKlasy(...)</code>. W metodach <code>this</code> wskazuje na konkretny obiekt.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasa produktu',
                    'code' => <<<'JS'
class Produkt {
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
    new Produkt('kawa', 12, 2),
    new Produkt('herbata', 8, 3),
];

for (const produkt of produkty) {
    console.log(`${produkt.nazwa}: ${produkt.wartosc()} zł`);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Konstruktor uruchamia się przy <code>new</code>.',
                        'Pola instancji przypisujesz przez <code>this.pole = wartosc</code>.',
                        'Metody są współdzielone przez wszystkie instancje.',
                        'Nazwy klas piszemy w PascalCase: <code>Produkt</code>, <code>KontoBankowe</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz wartość produktów.',
                'instructions' => '<p>Zdefiniuj klasę <code>Produkt</code> z konstruktorem przyjmującym nazwę, cenę i ilość oraz metodą <code>wartosc()</code>. Utwórz produkty: kawa 12 zł × 2 i herbata 8 zł × 3. Wypisz wartość każdego, a potem sumę.</p><pre class="inline-output">kawa: 24 zł\\nherbata: 24 zł\\nRazem: 48 zł</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Produkt {
    constructor(nazwa, cena, ilosc) {
        // Ustaw pola
    }

    wartosc() {
        // Zwróć cenę razy ilość
    }
}

const produkty = [
    new Produkt('kawa', 12, 2),
    new Produkt('herbata', 8, 3),
];

// Wypisz wartości i sumę
JS,
                'hints' => [
                    'W konstruktorze przypisz <code>this.nazwa = nazwa</code> itd.',
                    'Sumę policz pętlą lub metodą <code>reduce()</code>.',
                ],
                'solution' => <<<'JS'
class Produkt {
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
    new Produkt('kawa', 12, 2),
    new Produkt('herbata', 8, 3),
];

let suma = 0;
for (const produkt of produkty) {
    const wartosc = produkt.wartosc();
    suma += wartosc;
    console.log(`${produkt.nazwa}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);
JS,
                'tests' => [
                    [
                        'name' => 'Wartości produktów',
                        'mode' => 'output',
                        'expect' => "kawa: 24 zł\nherbata: 24 zł\nRazem: 48 zł",
                    ],
                    [
                        'name' => 'Definiuje klasę Produkt',
                        'mode' => 'source',
                        'pattern' => '#\bclass\s+Produkt\b#',
                        'message' => 'Zdefiniuj klasę Produkt.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Hermetyzacja i pola prywatne',
            'summary' => 'Prywatny stan, gettery i walidacja.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Ukrywać stan przez pola #prywatne',
                'Udostępniać wartość przez getter',
                'Walidować operacje na koncie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Pole z znakiem <code>#</code> jest naprawdę prywatne — dostępne tylko wewnątrz klasy. Publiczny getter pozwala odczytać stan, a metody pilnują reguł. Dzięki temu nikt z zewnątrz nie ustawi salda na dowolną wartość.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Konto z prywatnym saldem',
                    'code' => <<<'JS'
class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        if (kwota <= 0) {
            throw new Error('Kwota musi być dodatnia');
        }
        this.#saldo += kwota;
    }
}

const konto = new Konto('Ala');
konto.wplac(100);
console.log(konto.saldo);
console.log(Object.keys(konto).join(','));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>#saldo</code> nie jest widoczne poza klasą.',
                        'Getter <code>get saldo()</code> wywołujesz jak pole: <code>konto.saldo</code>.',
                        'Walidacja w metodzie chroni reguły biznesowe.',
                        'Pola prywatne nie pojawiają się w <code>Object.keys()</code> ani JSON.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zabezpiecz konto bankowe.',
                'instructions' => '<p>Zbuduj klasę <code>Konto</code> z prywatnym saldem, getterem <code>saldo</code>, metodami <code>wplac()</code> i <code>wyplac()</code>. Wpłać 100, wypłać 30, wypisz saldo. Następnie spróbuj wypłacić 1000 i wypisz komunikat błędu. Na końcu wypisz widoczne pola obiektu.</p><pre class="inline-output">70\\nBrak środków\\nwlasciciel</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        // Zwiększ saldo
    }

    wyplac(kwota) {
        // Sprawdź środki i zmniejsz saldo
    }
}

const konto = new Konto('Ala');
konto.wplac(100);
konto.wyplac(30);
console.log(konto.saldo);

try {
    konto.wyplac(1000);
} catch (blad) {
    console.log(blad.message);
}
console.log(Object.keys(konto).join(','));
JS,
                'hints' => [
                    'W <code>wyplac()</code> rzuć <code>new Error(\'Brak środków\')</code>, gdy kwota przekracza saldo.',
                    'Pole prywatne zmieniasz przez <code>this.#saldo -= kwota</code>.',
                ],
                'solution' => <<<'JS'
class Konto {
    #saldo = 0;

    constructor(wlasciciel) {
        this.wlasciciel = wlasciciel;
    }

    get saldo() {
        return this.#saldo;
    }

    wplac(kwota) {
        if (kwota <= 0) {
            throw new Error('Kwota musi być dodatnia');
        }
        this.#saldo += kwota;
    }

    wyplac(kwota) {
        if (kwota > this.#saldo) {
            throw new Error('Brak środków');
        }
        this.#saldo -= kwota;
    }
}

const konto = new Konto('Ala');
konto.wplac(100);
konto.wyplac(30);
console.log(konto.saldo);

try {
    konto.wyplac(1000);
} catch (blad) {
    console.log(blad.message);
}
console.log(Object.keys(konto).join(','));
JS,
                'tests' => [
                    [
                        'name' => 'Saldo i walidacja',
                        'mode' => 'output',
                        'expect' => "70\nBrak środków\nwlasciciel",
                    ],
                    [
                        'name' => 'Używa pola prywatnego',
                        'mode' => 'source',
                        'pattern' => '~this\\.#\\w+~',
                        'message' => 'Użyj prywatnego pola #saldo.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'metody-magiczne',
            'title' => 'Metody specjalne i konwersje',
            'summary' => 'toString, valueOf i automatyczne wywołania.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Definiować toString dla czytelnego opisu',
                'Definiować valueOf dla działań matematycznych',
                'Rozumieć, kiedy JavaScript wywołuje te metody',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript automatycznie wywołuje niektóre metody podczas konwersji. <code>toString()</code> odpowiada za tekst, a <code>valueOf()</code> za wartość liczbową. Szablon <code>${obiekt}</code> użyje <code>toString()</code>, a dodawanie może użyć <code>valueOf()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Temperatura z konwersjami',
                    'code' => <<<'JS'
class Temperatura {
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
console.log(`${temperatura}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>String(obiekt)</code> i szablony używają <code>toString()</code>.',
                        '<code>valueOf()</code> zwraca wartość prymitywną do obliczeń.',
                        'Bez własnego <code>toString()</code> zobaczysz <code>[object Object]</code>.',
                        'Nie nadużywaj automatycznych konwersji — jawny kod jest czytelniejszy.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Dodaj konwersje do klasy Temperatura.',
                'instructions' => '<p>Zdefiniuj klasę <code>Temperatura</code> z polem <code>celsius</code>, metodą <code>toString()</code> zwracającą np. <code>21°C</code> i metodą <code>valueOf()</code> zwracającą liczbę. Wypisz <code>String(temperatura)</code>, wynik <code>temperatura + 4</code> oraz interpolację w szablonie.</p><pre class="inline-output">21°C\\n25\\n21°C</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Temperatura {
    constructor(celsius) {
        this.celsius = celsius;
    }

    toString() {
        // Zwróć opis z °C
    }

    valueOf() {
        // Zwróć wartość liczbową
    }
}

const temperatura = new Temperatura(21);
console.log(String(temperatura));
console.log(temperatura + 4);
console.log(`${temperatura}`);
JS,
                'hints' => [
                    '<code>toString()</code> może zwrócić <code>`${this.celsius}°C`</code>.',
                    '<code>valueOf()</code> zwraca po prostu <code>this.celsius</code>.',
                ],
                'solution' => <<<'JS'
class Temperatura {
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
console.log(`${temperatura}`);
JS,
                'tests' => [
                    [
                        'name' => 'Konwersje temperatury',
                        'mode' => 'output',
                        'expect' => "21°C\n25\n21°C",
                    ],
                    [
                        'name' => 'Definiuje valueOf',
                        'mode' => 'source',
                        'pattern' => '#\bvalueOf\s*\(\s*\)#',
                        'message' => 'Zdefiniuj metodę valueOf().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'skladowe-klasy',
            'title' => 'Statyczne pola i fabryki',
            'summary' => 'static, licznik instancji i metody tworzące.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Definiować statyczne pole klasy',
                'Tworzyć instancje metodą fabryczną',
                'Używać statycznego gettera',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Pole <code>static</code> należy do klasy, nie do instancji. Świetnie nadaje się na licznik utworzonych obiektów albo wspólną konfigurację. Metoda statyczna może tworzyć instancję na podstawie surowych danych — to wzorzec fabryki.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Licznik użytkowników',
                    'code' => <<<'JS'
class Uzytkownik {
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

const ala = Uzytkownik.utworz('  Ala  ');
const tomek = new Uzytkownik('Tomek');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>static</code> oznacza pole lub metodę klasy.',
                        'Do statycznego pola sięgasz przez nazwę klasy: <code>Uzytkownik.liczba</code>.',
                        'Metoda fabryczna może oczyścić dane przed utworzeniem obiektu.',
                        'Statyczne pole prywatne jest wspólne dla wszystkich instancji.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz utworzonych użytkowników.',
                'instructions' => '<p>Zbuduj klasę <code>Uzytkownik</code> ze statycznym prywatnym licznikiem, konstruktorem zwiększającym licznik, statyczną metodą <code>utworz(imie)</code> przycinającą spacje oraz statycznym getterem <code>liczba</code>. Utwórz <code>Ala</code> przez fabrykę i <code>Tomek</code> przez <code>new</code>. Wypisz oczyszczone imię i liczbę użytkowników.</p><pre class="inline-output">Imię: Ala\\nLiczba: 2</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Uzytkownik {
    static #licznik = 0;

    constructor(imie) {
        this.imie = imie;
        // Zwiększ licznik
    }

    static utworz(imie) {
        // Oczyść imię i utwórz instancję
    }

    static get liczba() {
        // Zwróć licznik
    }
}

const ala = Uzytkownik.utworz('  Ala  ');
const tomek = new Uzytkownik('Tomek');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);
JS,
                'hints' => [
                    'W konstruktorze użyj <code>Uzytkownik.#licznik++</code>.',
                    'W fabryce zwróć <code>new Uzytkownik(imie.trim())</code>.',
                ],
                'solution' => <<<'JS'
class Uzytkownik {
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

const ala = Uzytkownik.utworz('  Ala  ');
const tomek = new Uzytkownik('Tomek');

console.log(`Imię: ${ala.imie}`);
console.log(`Liczba: ${Uzytkownik.liczba}`);
JS,
                'tests' => [
                    [
                        'name' => 'Fabryka i licznik',
                        'mode' => 'output',
                        'expect' => "Imię: Ala\nLiczba: 2",
                    ],
                    [
                        'name' => 'Używa static',
                        'mode' => 'source',
                        'pattern' => '#static\s+get\s+liczba#',
                        'message' => 'Dodaj statyczny getter liczba.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'rownosc-kopiowanie',
            'title' => 'Równość i kopiowanie obiektów',
            'summary' => '===, własna metoda equals i clone.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Rozróżniać równość referencji i wartości',
                'Implementować metodę porównania',
                'Tworzyć kopię zachowującą typ',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Operator <code>===</code> dla obiektów porównuje referencje. Dwa punkty o tych samych współrzędnych to różne obiekty. Jeśli potrzebujesz porównania wartości, napisz metodę <code>equals()</code>. <code>structuredClone()</code> kopiuje dane, ale gubi prototyp klasy — dlatego często lepsza jest własna metoda <code>clone()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Punkt z equals i clone',
                    'code' => <<<'JS'
class Punkt {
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
console.log(c.equals(a));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>===</code> sprawdza, czy to dokładnie ten sam obiekt.',
                        '<code>equals()</code> porównuje wartości pól i typ.',
                        '<code>clone()</code> tworzy nową instancję z tymi samymi danymi.',
                        'Do porównania wielu pól możesz użyć <code>JSON.stringify()</code>, ale kolejność kluczy ma znaczenie.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Porównaj punkty.',
                'instructions' => '<p>Zdefiniuj klasę <code>Punkt</code> z polami x i y, metodą <code>equals(inny)</code> porównującą typ i współrzędne oraz metodą <code>clone()</code>. Utwórz dwa punkty (1, 2), sklonuj pierwszy i wypisz wyniki: referencja, equals, referencja klonu, equals klonu.</p><pre class="inline-output">false\\ntrue\\nfalse\\ntrue</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Punkt {
    constructor(x, y) {
        this.x = x;
        this.y = y;
    }

    equals(inny) {
        // Porównaj typ i współrzędne
    }

    clone() {
        // Zwróć nowy punkt
    }
}

const a = new Punkt(1, 2);
const b = new Punkt(1, 2);
const c = a.clone();

console.log(a === b);
console.log(a.equals(b));
console.log(a === c);
console.log(c.equals(a));
JS,
                'hints' => [
                    'W equals sprawdź <code>inny instanceof Punkt</code>.',
                    'W clone zwróć <code>new Punkt(this.x, this.y)</code>.',
                ],
                'solution' => <<<'JS'
class Punkt {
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
console.log(c.equals(a));
JS,
                'tests' => [
                    [
                        'name' => 'Równość i klon',
                        'mode' => 'output',
                        'expect' => "false\ntrue\nfalse\ntrue",
                    ],
                    [
                        'name' => 'Definiuje equals i clone',
                        'mode' => 'source',
                        'pattern' => '#\bequals\s*\([\s\S]*?\bclone\s*\(#',
                        'message' => 'Dodaj metody equals() i clone().',
                    ],
                ],
            ],
        ],
    ],
];
