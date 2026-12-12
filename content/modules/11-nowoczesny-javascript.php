<?php

declare(strict_types=1);

return [
    'id' => 'nowoczesny-javascript',
    'title' => 'Nowoczesny JavaScript',
    'subtitle' => 'Destrukturyzacja, nowe operatory i domknięcia',
    'description' => 'Poznaj składnię, która upraszcza codzienny kod: destrukturyzację, optional chaining, operator nullish, nowe metody tablic oraz funkcje wyższego rzędu.',
    'outcome' => 'Będziesz pisać zwięzły, bezpieczny i nowoczesny JavaScript.',
    'level' => 'Ekspert',
    'color' => '#4c0519',
    'icon' => 'sparkles',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'match-wzorce',
            'title' => 'Destrukturyzacja i bezpieczny dostęp',
            'summary' => 'Wzorce obiektów, optional chaining i ??',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Destrukturyzować zagnieżdżone obiekty',
                'Bezpiecznie czytać brakujące pola przez ?.',
                'Używać operatora ?? do wartości domyślnych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Destrukturyzacja wyciąga pola do zmiennych i może sięgać w głąb obiektu. <code>?.</code> zatrzymuje dostęp, gdy po drodze jest <code>null</code> lub <code>undefined</code>. Operator <code>??</code> podstawia wartość domyślną tylko wtedy, gdy lewa strona jest pusta — inaczej niż <code>||</code>, które reaguje też na 0 i pusty napis.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zagnieżdżony obiekt',
                    'code' => <<<'JS'
const uzytkownik = {
    imie: 'Ala',
    adres: { miasto: 'Kraków' },
    telefon: null,
};

const { imie, adres: { miasto }, telefon } = uzytkownik;
console.log(imie, miasto, telefon ?? 'brak');

const email = uzytkownik.email?.toLowerCase() ?? 'brak e-maila';
console.log(email);

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const { adres: { miasto } }</code> sięga do zagnieżdżonego pola.',
                        '<code>obiekt.pole?.metoda()</code> nie rzuci błędu przy braku pola.',
                        '<code>??</code> działa tylko dla <code>null</code> i <code>undefined</code>.',
                        '<code>||</code> traktuje 0 i pusty napis jako fałsz.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Odczytaj dane użytkownika.',
                'instructions' => '<p>Dla obiektu z imieniem <code>Ala</code>, adresem w <code>Krakowie</code> i telefonem <code>null</code> użyj destrukturyzacji, aby wypisać <code>Ala Kraków brak</code>. Następnie odczytaj brakujący e-mail przez optional chaining i wypisz <code>brak e-maila</code>. Na końcu porównaj <code>0 || 10</code> oraz <code>0 ?? 10</code>.</p><pre class="inline-output">Ala Kraków brak\\nbrak e-maila\\n10\\n0</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const uzytkownik = {
    imie: 'Ala',
    adres: { miasto: 'Kraków' },
    telefon: null,
};

// Destrukturyzacja i bezpieczny dostęp

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);
JS,
                'hints' => [
                    'Destrukturyzacja: <code>const { imie, adres: { miasto }, telefon } = uzytkownik</code>.',
                    'Email: <code>uzytkownik.email?.toLowerCase() ?? \'brak e-maila\'</code>.',
                ],
                'solution' => <<<'JS'
const uzytkownik = {
    imie: 'Ala',
    adres: { miasto: 'Kraków' },
    telefon: null,
};

const { imie, adres: { miasto }, telefon } = uzytkownik;
console.log(imie, miasto, telefon ?? 'brak');

const email = uzytkownik.email?.toLowerCase() ?? 'brak e-maila';
console.log(email);

const liczba = 0;
console.log(liczba || 10);
console.log(liczba ?? 10);
JS,
                'tests' => [
                    [
                        'name' => 'Destrukturyzacja i ??',
                        'mode' => 'output',
                        'expect' => "Ala Kraków brak\nbrak e-maila\n10\n0",
                    ],
                    [
                        'name' => 'Używa optional chaining',
                        'mode' => 'source',
                        'pattern' => '#\?\.#',
                        'message' => 'Użyj operatora ?. do bezpiecznego dostępu.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'walrus-nowosci',
            'title' => 'Operatory przypisania logicznego',
            'summary' => '??=, ||=, &&= i nowe metody.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Używać ??= do ustawiania domyślnych wartości',
                'Stosować ||= i &&= świadomie',
                'Korzystać z at() i replaceAll()',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Nowe operatory łączą przypisanie z logiką. <code>a ??= b</code> przypisuje <code>b</code> tylko gdy <code>a</code> jest puste. <code>a ||= b</code> reaguje na każdą wartość fałszywą, a <code>a &&= b</code> przypisuje tylko gdy <code>a</code> jest prawdziwe. Do tego <code>at(-1)</code> wygodnie zwraca ostatni element.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Nowe operatory',
                    'code' => <<<'JS'
const konfiguracja = { temat: null, tryb: '', liczba: 0 };

konfiguracja.temat ??= 'ciemny';
konfiguracja.tryb ||= 'prod';
konfiguracja.liczba ||= 5;

console.log(konfiguracja.temat);
console.log(konfiguracja.tryb);
console.log(konfiguracja.liczba);

const litery = ['a', 'b', 'c'];
console.log(litery.at(-1));
console.log('ala ma ala'.replaceAll('ala', 'Ala'));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>??=</code> nie nadpisze 0 ani pustego napisu.',
                        '<code>||=</code> nadpisze każdą wartość fałszywą.',
                        '<code>at(-1)</code> zwraca ostatni element bez liczenia długości.',
                        '<code>replaceAll()</code> zamienia wszystkie wystąpienia napisu.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Użyj nowych operatorów.',
                'instructions' => '<p>Dla konfiguracji z <code>temat: null</code>, <code>tryb: ""</code> i <code>liczba: 0</code> ustaw temat przez <code>??=</code> na <code>ciemny</code>, tryb przez <code>||=</code> na <code>prod</code>, a liczbę przez <code>||=</code> na 5. Wypisz te trzy wartości, ostatni element tablicy <code>["a", "b", "c"]</code> przez <code>at(-1)</code> oraz wynik zamiany wszystkich <code>ala</code> na <code>Ala</code> w napisie <code>ala ma ala</code>.</p><pre class="inline-output">ciemny\\nprod\\n5\\nc\\nAla ma Ala</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const konfiguracja = { temat: null, tryb: '', liczba: 0 };

// Użyj ??=, ||= i &&
JS,
                'hints' => [
                    'Temat: <code>konfiguracja.temat ??= \'ciemny\'</code>.',
                    'Tryb i liczba zmienią się przez <code>||=</code>.',
                ],
                'solution' => <<<'JS'
const konfiguracja = { temat: null, tryb: '', liczba: 0 };

konfiguracja.temat ??= 'ciemny';
konfiguracja.tryb ||= 'prod';
konfiguracja.liczba ||= 5;

console.log(konfiguracja.temat);
console.log(konfiguracja.tryb);
console.log(konfiguracja.liczba);

const litery = ['a', 'b', 'c'];
console.log(litery.at(-1));
console.log('ala ma ala'.replaceAll('ala', 'Ala'));
JS,
                'tests' => [
                    [
                        'name' => 'Nowe operatory i metody',
                        'mode' => 'output',
                        'expect' => "ciemny\nprod\n5\nc\nAla ma Ala",
                    ],
                    [
                        'name' => 'Używa ??=',
                        'mode' => 'source',
                        'pattern' => '#\?\?=#',
                        'message' => 'Użyj operatora ??=.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'nowoczesne-typy',
            'title' => 'Nowoczesne API obiektów',
            'summary' => 'Object.hasOwn, entries i fromEntries.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Bezpiecznie sprawdzać własne pola',
                'Przetwarzać obiekty przez entries',
                'Budować obiekty przez fromEntries',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Nowoczesne API pozwala pracować z obiektami bez ręcznych pętli. <code>Object.hasOwn()</code> sprawdza własne pole, <code>Object.entries()</code> daje pary klucz-wartość, a <code>Object.fromEntries()</code> buduje obiekt z takich par. To czytelna alternatywa dla <code>for...in</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Przetwarzanie obiektu',
                    'code' => <<<'JS'
const ceny = { kawa: 12, herbata: 8, sok: 6 };

console.log(Object.hasOwn(ceny, 'kawa'));
console.log(Object.hasOwn(ceny, 'ciasto'));

const podwyzszone = Object.fromEntries(
    Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])
);

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Object.hasOwn()</code> nie zagląda do prototypu.',
                        '<code>entries()</code> zwraca tablicę par <code>[klucz, wartosc]</code>.',
                        '<code>fromEntries()</code> odwraca tę operację.',
                        'Metody można łączyć z <code>map()</code> i <code>reduce()</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Przetwórz cennik.',
                'instructions' => '<p>Dla obiektu <code>{ kawa: 12, herbata: 8, sok: 6 }</code> sprawdź istnienie pól <code>kawa</code> i <code>ciasto</code>. Podnieś każdą cenę o 2 przez <code>entries</code>, <code>map</code> i <code>fromEntries</code>, wypisz wynik jako JSON oraz sumę nowych cen.</p><pre class="inline-output">true\\nfalse\\n{"kawa":14,"herbata":10,"sok":8}\\n32</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const ceny = { kawa: 12, herbata: 8, sok: 6 };

// Sprawdź pola i podnieś ceny o 2

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));
JS,
                'hints' => [
                    'Użyj <code>Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])</code>.',
                    'Całość opakuj w <code>Object.fromEntries()</code>.',
                ],
                'solution' => <<<'JS'
const ceny = { kawa: 12, herbata: 8, sok: 6 };

console.log(Object.hasOwn(ceny, 'kawa'));
console.log(Object.hasOwn(ceny, 'ciasto'));

const podwyzszone = Object.fromEntries(
    Object.entries(ceny).map(([nazwa, cena]) => [nazwa, cena + 2])
);

console.log(JSON.stringify(podwyzszone));
console.log(Object.values(podwyzszone).reduce((suma, cena) => suma + cena, 0));
JS,
                'tests' => [
                    [
                        'name' => 'Cennik po podwyżce',
                        'mode' => 'output',
                        'expect' => "true\nfalse\n{\"kawa\":14,\"herbata\":10,\"sok\":8}\n32",
                    ],
                    [
                        'name' => 'Używa Object.hasOwn',
                        'mode' => 'source',
                        'pattern' => '#Object\.hasOwn\s*\(#',
                        'message' => 'Sprawdź pola przez Object.hasOwn().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'dataclasses-nowoczesne',
            'title' => 'Nowoczesne klasy',
            'summary' => 'Pola klasy, gettery i łańcuchowe API.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Deklarować pola bezpośrednio w klasie',
                'Budować API przez zwracanie this',
                'Udostępniać wyliczaną wartość przez getter',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Nowoczesne klasy pozwalają deklarować pola na poziomie klasy, poza konstruktorem. Getter udostępnia wyliczaną wartość jak pole. Metody zwracające <code>this</code> umożliwiają łańcuchowe wywołania, znane z wielu bibliotek.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zamówienie z łańcuchem',
                    'code' => <<<'JS'
class Zamowienie {
    status = 'nowe';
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
    .dodaj('kawa', 12)
    .dodaj('ciasto', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Pole <code>status = \'nowe\'</code> ma wartość początkową dla każdej instancji.',
                        'Zwrócenie <code>this</code> pozwala łączyć wywołania.',
                        'Getter <code>get suma()</code> liczy wartość przy każdym odczycie.',
                        'Prywatna tablica <code>#pozycje</code> chroni stan wewnętrzny.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj zamówienie łańcuchowo.',
                'instructions' => '<p>Utwórz klasę <code>Zamowienie</code> z polem <code>status = "nowe"</code>, prywatną tablicą pozycji, metodą <code>dodaj(nazwa, cena)</code> zwracającą <code>this</code>, getterem <code>suma</code> i metodą <code>toString()</code>. Utwórz zamówienie o id 7, dodaj kawę za 12 i ciasto za 15, wypisz sumę i opis <code>#7 nowe: 27 zł</code>.</p><pre class="inline-output">27\\n#7 nowe: 27 zł</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
class Zamowienie {
    status = 'nowe';
    #pozycje = [];

    constructor(id) {
        this.id = id;
    }

    dodaj(nazwa, cena) {
        // Dodaj pozycję i zwróć this
    }

    get suma() {
        // Zsumuj ceny
    }

    toString() {
        // Zwróć #id status: suma zł
    }
}

const zamowienie = new Zamowienie(7)
    .dodaj('kawa', 12)
    .dodaj('ciasto', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));
JS,
                'hints' => [
                    'W <code>dodaj</code> użyj <code>this.#pozycje.push({ nazwa, cena })</code> i zwróć <code>this</code>.',
                    'Getter sumuje przez <code>reduce()</code>.',
                ],
                'solution' => <<<'JS'
class Zamowienie {
    status = 'nowe';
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
    .dodaj('kawa', 12)
    .dodaj('ciasto', 15);

console.log(zamowienie.suma);
console.log(String(zamowienie));
JS,
                'tests' => [
                    [
                        'name' => 'Łańcuchowe zamówienie',
                        'mode' => 'output',
                        'expect' => "27\n#7 nowe: 27 zł",
                    ],
                    [
                        'name' => 'Zwraca this z dodaj',
                        'mode' => 'source',
                        'pattern' => '#return\s+this#',
                        'message' => 'Metoda dodaj() ma zwracać this.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'contextlib-dekoratory',
            'title' => 'Domknięcia i memoizacja',
            'summary' => 'Funkcje wyższego rzędu i pamięć wyniku.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Opakowywać funkcję w inną funkcję',
                'Zachowywać stan w domknięciu',
                'Implementować pamięć wyników',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja wyższego rzędu przyjmuje lub zwraca funkcję. Dzięki temu możesz dodawać zachowania bez zmiany oryginału — jak dekoratory. Memoizacja zapamiętuje wynik dla tych samych argumentów i zwraca go bez ponownego liczenia.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Memoizacja funkcji',
                    'code' => <<<'JS'
function memo(funkcja) {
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
console.log(wywolania);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>memo()</code> zwraca nową funkcję zamykającą mapę wyników.',
                        '<code>...argumenty</code> przekazuje dowolną liczbę parametrów.',
                        '<code>JSON.stringify()</code> buduje stabilny klucz dla prostych argumentów.',
                        'Memoizacja ma sens dla funkcji czystych i kosztownych obliczeń.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj memoizację.',
                'instructions' => '<p>Napisz funkcję <code>memo(funkcja)</code>, która zapamiętuje wyniki w <code>Map</code> i zwraca funkcję opakowującą. Dla funkcji liczącej kwadrat z licznikiem wywołań wywołaj <code>kwadrat(4)</code> dwa razy, a potem wypisz wynik i liczbę rzeczywistych obliczeń.</p><pre class="inline-output">16\\n16\\n1</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function memo(funkcja) {
    // Zwróć funkcję korzystającą z Map
}

let wywolania = 0;
const kwadrat = memo((x) => {
    wywolania++;
    return x * x;
});

console.log(kwadrat(4));
console.log(kwadrat(4));
console.log(wywolania);
JS,
                'hints' => [
                    'Klucz zbuduj przez <code>JSON.stringify(argumenty)</code>.',
                    'Jeśli mapa nie ma klucza, policz i zapisz wynik.',
                ],
                'solution' => <<<'JS'
function memo(funkcja) {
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
console.log(wywolania);
JS,
                'tests' => [
                    [
                        'name' => 'Memoizacja kwadratu',
                        'mode' => 'output',
                        'expect' => "16\n16\n1",
                    ],
                    [
                        'name' => 'Używa Map w domknięciu',
                        'mode' => 'source',
                        'pattern' => '#new\s+Map\s*\(\)#',
                        'message' => 'Zapamiętuj wyniki w Map.',
                    ],
                ],
            ],
        ],
    ],
];
