<?php

declare(strict_types=1);

return [
    'id' => 'funkcje',
    'title' => 'Funkcje i struktury',
    'subtitle' => 'Parametry, zasięg, obiekty i stałe',
    'description' => 'Naucz się dzielić program na funkcje, przekazywać argumenty, używać domknięć oraz porządkować dane w obiektach i stałych.',
    'outcome' => 'Będziesz pisać czytelne funkcje i modelować dane w obiektach.',
    'level' => 'Początkujący',
    'color' => '#f97316',
    'icon' => 'braces',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'funkcje-podstawy',
            'title' => 'Funkcje i zwracanie wartości',
            'summary' => 'Deklaracje funkcji, return i wywołania.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Definiować funkcje przez function',
                'Zwracać wartość przez return',
                'Używać wyniku funkcji w innych wyrażeniach',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja to nazwany fragment kodu, który możesz wywołać wielokrotnie. W JavaScripcie definiujesz ją słowem <code>function</code>, a wynik zwracasz przez <code>return</code>. Jeśli funkcja nic nie zwraca, jej wynikiem jest <code>undefined</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Funkcje i wynik',
                    'code' => <<<'JS'
function powitanie(imie) {
    return `Cześć, ${imie}!`;
}

function suma(a, b) {
    return a + b;
}

console.log(powitanie('Ala'));
console.log(suma(2, 3));
console.log(suma(10, 15) * 2);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Parametry w nawiasach to wartości wejściowe funkcji.',
                        '<code>return</code> kończy działanie funkcji i zwraca wynik.',
                        'Funkcję wywołujesz, dopisując nawiasy: <code>suma(2, 3)</code>.',
                        'Nazwa funkcji powinna opisywać czynność: <code>policzSume</code>, <code>formatujCene</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz funkcje powitania i sumy.',
                'instructions' => '<p>Zdefiniuj funkcję <code>powitanie(imie)</code>, która zwraca napis <code>Cześć, {imie}!</code>, oraz <code>suma(a, b)</code>, która zwraca sumę. Wypisz powitanie dla <code>Ala</code> oraz <code>Suma: 5</code> dla liczb 2 i 3.</p><pre class="inline-output">Cześć, Ala!\\nSuma: 5</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function powitanie(imie) {
    // Zwróć powitanie
}

function suma(a, b) {
    // Zwróć sumę
}

console.log(powitanie('Ala'));
console.log(`Suma: ${suma(2, 3)}`);
JS,
                'hints' => [
                    'Wewnątrz funkcji użyj <code>return</code>.',
                    'Napisz szablon <code>`Cześć, ${imie}!`</code>.',
                ],
                'solution' => <<<'JS'
function powitanie(imie) {
    return `Cześć, ${imie}!`;
}

function suma(a, b) {
    return a + b;
}

console.log(powitanie('Ala'));
console.log(`Suma: ${suma(2, 3)}`);
JS,
                'tests' => [
                    [
                        'name' => 'Powitanie i suma',
                        'mode' => 'output',
                        'expect' => "Cześć, Ala!\nSuma: 5",
                    ],
                    [
                        'name' => 'Definiuje funkcję powitanie',
                        'mode' => 'source',
                        'pattern' => '#\bfunction\s+powitanie\s*\(#',
                        'message' => 'Zdefiniuj funkcję powitanie().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'argumenty-zakresy',
            'title' => 'Argumenty i zasięg',
            'summary' => 'Parametry domyślne, rest oraz domknięcia.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Używać parametrów domyślnych',
                'Zbierać dodatkowe argumenty operatorem rest',
                'Rozumieć zasięg zmiennych i domknięcia',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Parametr domyślny ma wartość, gdy nie przekażesz argumentu. Operator <code>...rest</code> zbiera pozostałe argumenty do tablicy. Funkcja wewnętrzna pamięta zmienne z funkcji zewnętrznej — to domknięcie (closure).',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Elastyczne argumenty',
                    'code' => <<<'JS'
function zamowienie(produkt, ilosc = 1, ...dodatki) {
    const ekstra = dodatki.length ? ` + ${dodatki.join(', ')}` : '';
    return `${ilosc} x ${produkt}${ekstra}`;
}

function licznik() {
    let wartosc = 0;
    return () => ++wartosc;
}

const nastepny = licznik();
console.log(zamowienie('kawa'));
console.log(zamowienie('herbata', 2, 'mleko', 'cukier'));
console.log(nastepny(), nastepny(), nastepny());
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>ilosc = 1</code> to parametr domyślny.',
                        '<code>...dodatki</code> musi być ostatnim parametrem.',
                        'Domknięcie zachowuje dostęp do <code>wartosc</code> nawet po zakończeniu <code>licznik()</code>.',
                        'Zmienna zadeklarowana przez <code>let</code> w bloku istnieje tylko w tym bloku.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj zamówienie i licznik.',
                'instructions' => '<p>Napisz <code>zamowienie(produkt, ilosc = 1, ...dodatki)</code>, która zwraca opis w formacie <code>2 x herbata + mleko, cukier</code>. Napisz też <code>licznik()</code> zwracający funkcję, która przy każdym wywołaniu zwiększa wartość o 1.</p><pre class="inline-output">1 x kawa\\n2 x herbata + mleko, cukier\\n1 2 3</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function zamowienie(produkt, ilosc = 1, ...dodatki) {
    // Zbuduj opis zamówienia
}

function licznik() {
    // Zwróć funkcję zwiększającą licznik
}

const nastepny = licznik();
console.log(zamowienie('kawa'));
console.log(zamowienie('herbata', 2, 'mleko', 'cukier'));
console.log(nastepny(), nastepny(), nastepny());
JS,
                'hints' => [
                    'Dodatki połącz przez <code>dodatki.join(\', \')</code>.',
                    'W liczniku zadeklaruj <code>let wartosc = 0</code> i zwróć funkcję strzałkową.',
                ],
                'solution' => <<<'JS'
function zamowienie(produkt, ilosc = 1, ...dodatki) {
    const ekstra = dodatki.length ? ` + ${dodatki.join(', ')}` : '';
    return `${ilosc} x ${produkt}${ekstra}`;
}

function licznik() {
    let wartosc = 0;
    return () => ++wartosc;
}

const nastepny = licznik();
console.log(zamowienie('kawa'));
console.log(zamowienie('herbata', 2, 'mleko', 'cukier'));
console.log(nastepny(), nastepny(), nastepny());
JS,
                'tests' => [
                    [
                        'name' => 'Zamówienia i licznik',
                        'mode' => 'output',
                        'expect' => "1 x kawa\n2 x herbata + mleko, cukier\n1 2 3",
                    ],
                    [
                        'name' => 'Używa operatora rest',
                        'mode' => 'source',
                        'pattern' => '#\.\.\.\w+#',
                        'message' => 'Użyj operatora rest ...dodatki.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'struktury-danych',
            'title' => 'Struktury danych: obiekty',
            'summary' => 'Obiekty, destrukturyzacja i tablice obiektów.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Tworzyć obiekty z polami',
                'Destrukturyzować obiekty w pętli',
                'Liczyć wartości na tablicy obiektów',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Obiekt grupuje nazwane wartości: <code>{ produkt: "kawa", cena: 12 }</code>. Do pola dostajesz się przez kropkę lub nawiasy. Destrukturyzacja <code>const { cena } = produkt</code> wyciąga pola do zmiennych, co upraszcza pętle po tablicy obiektów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Tablice obiektów',
                    'code' => <<<'JS'
const zamowienia = [
    { produkt: 'kawa', cena: 12, ilosc: 2 },
    { produkt: 'herbata', cena: 8, ilosc: 3 },
    { produkt: 'sok', cena: 6, ilosc: 1 },
];

let suma = 0;
for (const { produkt, cena, ilosc } of zamowienia) {
    const wartosc = cena * ilosc;
    suma += wartosc;
    console.log(`${produkt}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Pola obiektu oddzielasz przecinkami, a klucze mogą być bez cudzysłowów.',
                        '<code>for (const { produkt, cena } of lista)</code> wyciąga pola z każdego obiektu.',
                        'Nowe pole dodasz przypisaniem: <code>produkt.rabat = 0.1</code>.',
                        '<code>Object.keys()</code> zwraca nazwy pól, a <code>Object.values()</code> — wartości.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz wartość zamówień.',
                'instructions' => '<p>Dla tablicy zamówień wypisz wartość każdego zamówienia w formacie <code>kawa: 24 zł</code>, a na końcu sumę <code>Razem: 48 zł</code>. Użyj destrukturyzacji w pętli.</p><pre class="inline-output">kawa: 24 zł\\nherbata: 24 zł\\nsok: 6 zł\\nRazem: 54 zł</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const zamowienia = [
    { produkt: 'kawa', cena: 12, ilosc: 2 },
    { produkt: 'herbata', cena: 8, ilosc: 3 },
    { produkt: 'sok', cena: 6, ilosc: 1 },
];

let suma = 0;
// Wypisz pozycje i sumę
JS,
                'hints' => [
                    'Wartość pozycji to <code>cena * ilosc</code>.',
                    'Zwiększaj <code>suma</code> w każdej iteracji.',
                ],
                'solution' => <<<'JS'
const zamowienia = [
    { produkt: 'kawa', cena: 12, ilosc: 2 },
    { produkt: 'herbata', cena: 8, ilosc: 3 },
    { produkt: 'sok', cena: 6, ilosc: 1 },
];

let suma = 0;
for (const { produkt, cena, ilosc } of zamowienia) {
    const wartosc = cena * ilosc;
    suma += wartosc;
    console.log(`${produkt}: ${wartosc} zł`);
}
console.log(`Razem: ${suma} zł`);
JS,
                'tests' => [
                    [
                        'name' => 'Pozycje i suma',
                        'mode' => 'output',
                        'expect' => "kawa: 24 zł\nherbata: 24 zł\nsok: 6 zł\nRazem: 54 zł",
                    ],
                    [
                        'name' => 'Destrukturyzuje obiekty',
                        'mode' => 'source',
                        'pattern' => '#for\s*\(\s*const\s*\{#',
                        'message' => 'Użyj destrukturyzacji w pętli for...of.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'enum-stale',
            'title' => 'Stałe i zamrożone obiekty',
            'summary' => 'Object.freeze, konwencje nazw i switch.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Tworzyć zestaw stałych w zamrożonym obiekcie',
                'Używać switch do wyboru zachowania',
                'Chronić konfigurację przed przypadkową zmianą',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript nie ma natywnego <code>enum</code>, ale wzorzec zamrożonego obiektu działa bardzo dobrze: <code>Object.freeze({ ... })</code> blokuje dodawanie i zmianę pól. Nazwy stałych piszemy wielkimi literami, a wartości mogą być napisami używanymi w danych.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Statusy jako stałe',
                    'code' => <<<'JS'
const STATUS = Object.freeze({
    NOWE: 'nowe',
    W_TOKU: 'w toku',
    ZAMKNIETE: 'zamknięte',
});

function opis(status) {
    switch (status) {
        case STATUS.NOWE:
            return 'Zgłoszenie czeka na przyjęcie';
        case STATUS.W_TOKU:
            return 'Trwają prace';
        case STATUS.ZAMKNIETE:
            return 'Gotowe';
        default:
            return 'Nieznany status';
    }
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Object.freeze()</code> zapobiega modyfikacji obiektu w trybie ścisłym.',
                        '<code>switch</code> porównuje wartości przez <code>===</code>.',
                        'Każdy <code>case</code> kończ <code>break</code> lub <code>return</code>.',
                        'Wartości stałych trzymaj w jednym miejscu, aby uniknąć literówek w całym kodzie.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Opisz statusy zgłoszenia.',
                'instructions' => '<p>Utwórz zamrożony obiekt <code>STATUS</code> z polami <code>NOWE</code>, <code>W_TOKU</code> i <code>ZAMKNIETE</code>. Funkcja <code>opis(status)</code> ma zwracać kolejno: <code>Zgłoszenie czeka na przyjęcie</code>, <code>Trwają prace</code>, <code>Gotowe</code>, a dla nieznanej wartości <code>Nieznany status</code>.</p><pre class="inline-output">Zgłoszenie czeka na przyjęcie\\nTrwają prace\\nGotowe\\nNieznany status</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const STATUS = Object.freeze({
    // Uzupełnij statusy
});

function opis(status) {
    // Zwróć opis przez switch
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));
console.log(opis('archiwalne'));
JS,
                'hints' => [
                    'Wartości mogą być dokładnie takie same jak nazwy pól, tylko małymi literami.',
                    'Dla nieznanego statusu użyj <code>default</code>.',
                ],
                'solution' => <<<'JS'
const STATUS = Object.freeze({
    NOWE: 'nowe',
    W_TOKU: 'w toku',
    ZAMKNIETE: 'zamknięte',
});

function opis(status) {
    switch (status) {
        case STATUS.NOWE:
            return 'Zgłoszenie czeka na przyjęcie';
        case STATUS.W_TOKU:
            return 'Trwają prace';
        case STATUS.ZAMKNIETE:
            return 'Gotowe';
        default:
            return 'Nieznany status';
    }
}

console.log(opis(STATUS.NOWE));
console.log(opis(STATUS.W_TOKU));
console.log(opis(STATUS.ZAMKNIETE));
console.log(opis('archiwalne'));
JS,
                'tests' => [
                    [
                        'name' => 'Cztery opisy statusów',
                        'mode' => 'output',
                        'expect' => "Zgłoszenie czeka na przyjęcie\nTrwają prace\nGotowe\nNieznany status",
                    ],
                    [
                        'name' => 'Używa Object.freeze',
                        'mode' => 'source',
                        'pattern' => '#Object\.freeze\s*\(#',
                        'message' => 'Zamroź obiekt STATUS przez Object.freeze().',
                    ],
                ],
            ],
        ],
    ],
];
