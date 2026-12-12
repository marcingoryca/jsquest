<?php

declare(strict_types=1);

return [
    'id' => 'start',
    'title' => 'Start z JavaScriptem',
    'subtitle' => 'Pierwszy program, typy, operatory i sterowanie',
    'description' => 'Napisz pierwszy program, zrozum wartości i typy, opanuj operatory oraz podejmuj decyzje i pisz pętle.',
    'outcome' => 'Będziesz samodzielnie pisać krótkie programy w JavaScripcie i uruchamiać je w Node.js.',
    'level' => 'Początkujący',
    'color' => '#ef4444',
    'icon' => 'rocket',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'hello-javascript',
            'title' => 'Pierwszy program w JavaScripcie',
            'summary' => 'console.log, uruchamianie i pierwsze wyrażenia.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Uruchomić kod w Node.js',
                'Wypisywać wartości przez console.log',
                'Rozumieć, że program wykonuje się od góry do dołu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript to język przeglądarki i serwera. W tym kursie uruchamiamy go w <strong>Node.js</strong> — środowisku, które wykonuje pliki <code>.js</code> poza przeglądarką. Każdy program zaczyna się od konkretnych instrukcji, a wynik zobaczysz w konsoli.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Pierwsze instrukcje',
                    'code' => <<<'JS'
console.log('Witaj w JSQuest!');
console.log(2 + 2);
console.log('Koniec programu');
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>console.log()</code> wypisuje wartość i przechodzi do nowej linii.',
                        'Średnik na końcu instrukcji jest opcjonalny, ale warto go stawiać dla czytelności.',
                        'Napisy mogą używać pojedynczych lub podwójnych cudzysłowów.',
                        'Program wykonuje się linia po linii, od góry do dołu.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz powitanie i wynik działania.',
                'instructions' => '<p>Uzupełnij program tak, aby wypisał dokładnie dwie linie: powitanie oraz wynik <code>2 + 2</code> w formacie pokazanym niżej.</p><pre class="inline-output">Witaj w JSQuest!\n2 + 2 = 4</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
// Wypisz powitanie
// Wypisz wynik 2 + 2 w formacie: 2 + 2 = 4
JS,
                'hints' => [
                    'Użyj dwóch osobnych wywołań <code>console.log()</code>.',
                    'Drugi napis możesz zbudować szablonem: <code>`2 + 2 = ${2 + 2}`</code>.',
                ],
                'solution' => <<<'JS'
console.log('Witaj w JSQuest!');
console.log(`2 + 2 = ${2 + 2}`);
JS,
                'tests' => [
                    [
                        'name' => 'Dwie linie powitania i wyniku',
                        'mode' => 'output',
                        'expect' => "Witaj w JSQuest!\n2 + 2 = 4",
                    ],
                    [
                        'name' => 'Używa console.log',
                        'mode' => 'source',
                        'pattern' => '~\bconsole\s*\.\s*log\s*\(~',
                        'message' => 'Wypisz wynik przez console.log().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'typy-zmienne',
            'title' => 'Typy i zmienne',
            'summary' => 'let, const i sprawdzanie typów przez typeof.',
            'minutes' => 13,
            'xp' => 25,
            'objectives' => [
                'Deklarować zmienne przez let i const',
                'Rozróżniać typy prymitywne',
                'Sprawdzać typ wartości przez typeof',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'W JavaScripcie nie deklarujesz typu zmiennej — typ wynika z wartości. <code>const</code> tworzy stałą referencję (nie można jej przypisać ponownie), a <code>let</code> pozwala zmieniać wartość. Typ sprawdzisz operatorem <code>typeof</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wartości i typy',
                    'code' => <<<'JS'
const imie = 'Ala';
let wiek = 30;
const aktywny = true;
let wynik;

console.log(typeof imie);
console.log(typeof wiek);
console.log(typeof aktywny);
console.log(typeof wynik);
console.log(typeof null);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Typy prymitywne: <code>string</code>, <code>number</code>, <code>boolean</code>, <code>undefined</code>, <code>null</code>, <code>symbol</code>, <code>bigint</code>.',
                        '<code>typeof null</code> zwraca historyczny wynik <code>"object"</code> — to znana pułapka języka.',
                        'Tablica i obiekt również mają typ <code>"object"</code>.',
                        'Używaj <code>const</code> domyślnie, a <code>let</code> tylko wtedy, gdy wartość naprawdę się zmienia.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbadaj typy pięciu wartości.',
                'instructions' => '<p>Zadeklaruj <code>const imie = "Ala"</code>, <code>let wiek = 30</code>, <code>const aktywny = true</code>, <code>let wynik</code> bez wartości oraz <code>const pusto = null</code>. Wypisz <code>typeof</code> każdej z nich w podanej kolejności.</p><pre class="inline-output">string\nnumber\nboolean\nundefined\nobject</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
// Zadeklaruj wartości i wypisz ich typy
JS,
                'hints' => [
                    'Pięć wywołań <code>console.log(typeof ...)</code> wystarczy.',
                    '<code>let wynik;</code> ma wartość <code>undefined</code>.',
                ],
                'solution' => <<<'JS'
const imie = 'Ala';
let wiek = 30;
const aktywny = true;
let wynik;
const pusto = null;

console.log(typeof imie);
console.log(typeof wiek);
console.log(typeof aktywny);
console.log(typeof wynik);
console.log(typeof pusto);
JS,
                'tests' => [
                    [
                        'name' => 'Typy w kolejności',
                        'mode' => 'output',
                        'expect' => "string\nnumber\nboolean\nundefined\nobject",
                    ],
                    [
                        'name' => 'Używa const i let',
                        'mode' => 'source',
                        'pattern' => '#\bconst\s+\w+[\s\S]*?\blet\s+\w+#',
                        'message' => 'Zadeklaruj wartości przez const oraz let.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'operatory-wejscie',
            'title' => 'Operatory i konwersje',
            'summary' => 'Arytmetyka, szablony tekstowe i rzutowanie typów.',
            'minutes' => 12,
            'xp' => 25,
            'objectives' => [
                'Używać operatorów arytmetycznych',
                'Budować napisy szablonowe',
                'Konwertować tekst na liczbę',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript ma operatory arytmetyczne (<code>+ - * / % **</code>), porównania i logiczne. Uwaga na <code>+</code>: jeśli jeden operand jest napisem, wynik też jest napisem. Do zamiany tekstu na liczbę służą <code>Number()</code> i <code>parseInt()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Obliczenia i szablony',
                    'code' => <<<'JS'
const a = 4;
const b = 6;
const tekst = '10';

console.log(a + b);
console.log(a * b);
console.log(a + tekst);
console.log(Number(tekst) + a);
console.log(`Średnia: ${(a + b) / 2}`);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>+</code> z napisem skleja tekst, a nie dodaje liczb.',
                        '<code>Number("10")</code> daje liczbę, a <code>Number("abc")</code> — <code>NaN</code>.',
                        'Szablon <code>`...${wyrażenie}...`</code> wstawia wynik wyrażenia do napisu.',
                        '<code>**</code> to potęgowanie, a <code>%</code> reszta z dzielenia.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz sumę, średnią i potęgę.',
                'instructions' => '<p>Dla <code>a = 4</code>, <code>b = 6</code> oraz tekstu <code>"3"</code> wypisz trzy linie: sumę <code>a + b</code>, średnią z <code>a</code> i <code>b</code>, oraz <code>a ** Number(tekst)</code>.</p><pre class="inline-output">Suma: 10\nŚrednia: 5\nPotęga: 64</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const a = 4;
const b = 6;
const tekst = '3';

// Wypisz sumę, średnią i potęgę
JS,
                'hints' => [
                    'Średnia: <code>(a + b) / 2</code>.',
                    'Potęga: <code>a ** Number(tekst)</code>.',
                ],
                'solution' => <<<'JS'
const a = 4;
const b = 6;
const tekst = '3';

console.log(`Suma: ${a + b}`);
console.log(`Średnia: ${(a + b) / 2}`);
console.log(`Potęga: ${a ** Number(tekst)}`);
JS,
                'tests' => [
                    [
                        'name' => 'Suma, średnia i potęga',
                        'mode' => 'output',
                        'expect' => "Suma: 10\nŚrednia: 5\nPotęga: 64",
                    ],
                    [
                        'name' => 'Używa szablonu tekstowego',
                        'mode' => 'source',
                        'pattern' => '~`[^`]*\$\{~',
                        'message' => 'Zbuduj komunikaty szablonem `${...}`.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'decyzje-warunki',
            'title' => 'Decyzje i warunki',
            'summary' => 'if, else, operator warunkowy i łańcuch warunków.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Pisać warunki if/else if/else',
                'Używać operatora warunkowego ?:',
                'Łączyć warunki operatorami logicznymi',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Warunki pozwalają wykonać różny kod zależnie od danych. JavaScript traktuje jako fałsz m.in. <code>false</code>, <code>0</code>, <code>""</code>, <code>null</code>, <code>undefined</code> i <code>NaN</code>. Warto jednak pisać warunki wprost, np. <code>liczba === 0</code>, zamiast polegać na konwersji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasyfikacja liczby',
                    'code' => <<<'JS'
function opis(liczba) {
    if (liczba === 0) {
        return 'zero';
    }
    if (liczba < 0) {
        return 'ujemna';
    }
    return liczba % 2 === 0 ? 'dodatnia parzysta' : 'dodatnia nieparzysta';
}

for (const liczba of [0, -3, 8, 7]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Używaj <code>===</code> zamiast <code>==</code>, aby uniknąć niejawnych konwersji.',
                        '<code>else if</code> pozwala sprawdzić kolejny warunek, gdy poprzedni nie zadziałał.',
                        'Operator <code>warunek ? a : b</code> zwraca jedną z dwóch wartości.',
                        '<code>&&</code> wymaga obu warunków, <code>||</code> wystarczy jeden, a <code>!</code> zaprzecza.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaklasyfikuj trzy liczby.',
                'instructions' => '<p>Napisz funkcję <code>opis(liczba)</code>, która zwraca <code>zero</code> dla 0, <code>ujemna</code> dla liczb mniejszych od zera, a dla dodatnich <code>dodatnia parzysta</code> albo <code>dodatnia nieparzysta</code>. Wypisz wynik dla 7, -2 i 0.</p><pre class="inline-output">7: dodatnia nieparzysta\n-2: ujemna\n0: zero</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function opis(liczba) {
    // Zwróć właściwy opis
}

for (const liczba of [7, -2, 0]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}
JS,
                'hints' => [
                    'Najpierw obsłuż zero, potem liczby ujemne.',
                    'Parzystość sprawdzisz przez <code>liczba % 2 === 0</code>.',
                ],
                'solution' => <<<'JS'
function opis(liczba) {
    if (liczba === 0) {
        return 'zero';
    }
    if (liczba < 0) {
        return 'ujemna';
    }
    return liczba % 2 === 0 ? 'dodatnia parzysta' : 'dodatnia nieparzysta';
}

for (const liczba of [7, -2, 0]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}
JS,
                'tests' => [
                    [
                        'name' => 'Opisy trzech liczb',
                        'mode' => 'output',
                        'expect' => "7: dodatnia nieparzysta\n-2: ujemna\n0: zero",
                    ],
                    [
                        'name' => 'Używa operatora warunkowego',
                        'mode' => 'source',
                        'pattern' => '~\?[^:\n]+:~',
                        'message' => 'Użyj operatora warunkowego ?:.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'petle',
            'title' => 'Pętle i iteracja',
            'summary' => 'for, while oraz for...of po tablicy.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Pisać pętle for i while',
                'Iterować tablicę przez for...of',
                'Przerywać pętlę przez break i pomijać krok przez continue',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Pętla powtarza kod. Klasyczne <code>for</code> daje licznik, <code>while</code> działa dopóki warunek jest prawdziwy, a <code>for...of</code> przechodzi po elementach tablicy. Uważaj na warunek zakończenia — jego brak oznacza nieskończoną pętlę, którą serwer przerwie po kilku sekundach.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Trzy rodzaje pętli',
                    'code' => <<<'JS'
let suma = 0;
for (let i = 1; i <= 5; i++) {
    suma += i;
}
console.log(`Suma 1..5: ${suma}`);

let licznik = 3;
while (licznik > 0) {
    console.log(`Odliczanie: ${licznik}`);
    licznik--;
}

const kolory = ['czerwony', 'zielony', 'niebieski'];
for (const kolor of kolory) {
    if (kolor === 'zielony') {
        continue;
    }
    console.log(kolor);
}
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>for (let i = 0; i < n; i++)</code> to standardowy licznik.',
                        '<code>for...of</code> iteruje po wartościach, a <code>for...in</code> po kluczach obiektu.',
                        '<code>break</code> kończy pętlę, a <code>continue</code> przechodzi do następnego obiegu.',
                        'Zmienną licznika deklaruj przez <code>let</code>, nie <code>const</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz kwadraty i wypisz parzyste liczby.',
                'instructions' => '<p>Wypisz kwadraty liczb od 1 do 5 w jednej linii, ich sumę, a w trzeciej linii liczby parzyste z tego zakresu. Użyj pętli <code>for...of</code> przynajmniej raz.</p><pre class="inline-output">Kwadraty: 1 4 9 16 25\nSuma: 55\nParzyste: 2 4</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const liczby = [1, 2, 3, 4, 5];
const kwadraty = [];
let suma = 0;

// Zbuduj kwadraty, sumę i listę parzystych
JS,
                'hints' => [
                    'Do kwadratów użyj <code>liczba ** 2</code>.',
                    'Tablicę wypiszesz przez <code>join(\' \')</code>.',
                ],
                'solution' => <<<'JS'
const liczby = [1, 2, 3, 4, 5];
const kwadraty = [];
let suma = 0;

for (const liczba of liczby) {
    const kwadrat = liczba ** 2;
    kwadraty.push(kwadrat);
    suma += kwadrat;
}

console.log(`Kwadraty: ${kwadraty.join(' ')}`);
console.log(`Suma: ${suma}`);
console.log(`Parzyste: ${liczby.filter((liczba) => liczba % 2 === 0).join(' ')}`);
JS,
                'tests' => [
                    [
                        'name' => 'Kwadraty, suma i parzyste',
                        'mode' => 'output',
                        'expect' => "Kwadraty: 1 4 9 16 25\nSuma: 55\nParzyste: 2 4",
                    ],
                    [
                        'name' => 'Używa for...of',
                        'mode' => 'source',
                        'pattern' => '~\bfor\s*\(\s*const\s+\w+\s+of\s+~',
                        'message' => 'Użyj pętli for...of.',
                    ],
                ],
            ],
        ],
    ],
];
