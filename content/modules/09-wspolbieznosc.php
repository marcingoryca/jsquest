<?php

declare(strict_types=1);

return [
    'id' => 'wspolbieznosc',
    'title' => 'Współbieżność',
    'subtitle' => 'Pętla zdarzeń, Promise i async/await',
    'description' => 'Zrozum kolejność wykonywania kodu asynchronicznego, łańcuchy Promise oraz równoległe oczekiwanie na wiele operacji.',
    'outcome' => 'Będziesz pisać przewidywalny kod asynchroniczny i unikać blokowania pętli zdarzeń.',
    'level' => 'Zaawansowany',
    'color' => '#9f1239',
    'icon' => 'activity',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'watki-lock',
            'title' => 'Pętla zdarzeń i kolejność',
            'summary' => 'Stos wywołań, mikrozadania i setTimeout.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Wyjaśnić działanie pętli zdarzeń',
                'Rozróżniać mikrozadania od zadań czasowych',
                'Przewidywać kolejność wypisywania',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript wykonuje kod w jednym wątku, ale korzysta z pętli zdarzeń. Synchroniczny kod wykonuje się od razu. Obietnice trafiają do kolejki mikrozadań, a <code>setTimeout()</code> do kolejki zadań czasowych. Mikrozadania mają pierwszeństwo przed timerami.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kolejność wykonania',
                    'code' => <<<'JS'
console.log('A');

setTimeout(() => {
    console.log('D');
}, 0);

Promise.resolve().then(() => {
    console.log('C');
});

console.log('B');
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Kod synchroniczny wykonuje się w całości przed asynchronicznym.',
                        '<code>then()</code> trafia do kolejki mikrozadań.',
                        '<code>setTimeout(..., 0)</code> czeka co najmniej do następnego cyklu.',
                        'Długi kod synchroniczny blokuje wszystkie zadania i obietnice.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Przewidź kolejność zdarzeń.',
                'instructions' => '<p>Wypisz <code>A</code>, zaplanuj przez <code>setTimeout</code> wypisanie <code>D</code>, zaplanuj przez <code>Promise.resolve().then()</code> wypisanie <code>C</code>, a na końcu kodu synchronicznego wypisz <code>B</code>. Uruchom program i sprawdź kolejność.</p><pre class="inline-output">A\\nB\\nC\\nD</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
console.log('A');

// Zaplanuj D przez setTimeout

// Zaplanuj C przez Promise.resolve().then()

console.log('B');
JS,
                'hints' => [
                    'Mikrozadanie z <code>then()</code> wykona się przed timerem.',
                    'Timer dodaj przez <code>setTimeout(() => console.log(\'D\'), 0)</code>.',
                ],
                'solution' => <<<'JS'
console.log('A');

setTimeout(() => {
    console.log('D');
}, 0);

Promise.resolve().then(() => {
    console.log('C');
});

console.log('B');
JS,
                'tests' => [
                    [
                        'name' => 'Kolejność A B C D',
                        'mode' => 'output',
                        'expect' => "A\nB\nC\nD",
                    ],
                    [
                        'name' => 'Używa setTimeout i Promise',
                        'mode' => 'source',
                        'pattern' => '#setTimeout\s*\([\s\S]*?Promise\.resolve\s*\(\)\.then#',
                        'message' => 'Użyj setTimeout() oraz Promise.resolve().then().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kolejki-producent',
            'title' => 'Łańcuchy Promise',
            'summary' => 'then, zwracanie obietnic i sekwencja kroków.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Budować łańcuch then',
                'Zwracać obietnicę z wnętrza then',
                'Przekazywać wynik między krokami',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Metoda <code>then()</code> zwraca nową obietnicę, więc wywołania można łączyć. Jeśli funkcja w <code>then()</code> zwróci obietnicę, łańcuch poczeka na jej rozwiązanie. Wartość zwrócona z jednego kroku trafia do następnego.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sekwencja krok po kroku',
                    'code' => <<<'JS'
function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        console.log(`${nazwa}: ${x}`);
        return x + 1;
    });
}

krok('pierwszy', 1)
    .then((x) => krok('drugi', x))
    .then((x) => krok('trzeci', x))
    .then((x) => console.log(`Koniec: ${x}`));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>then()</code> zawsze zwraca nową obietnicę.',
                        'Zwrócenie obietnicy z <code>then()</code> spłaszcza łańcuch.',
                        'Wartość zwrócona przez funkcję trafia do kolejnego <code>then()</code>.',
                        'Błąd w dowolnym ogniwie przeskakuje do najbliższego <code>catch()</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj łańcuch trzech kroków.',
                'instructions' => '<p>Napisz funkcję <code>krok(nazwa, wartosc)</code>, która wypisuje <code>nazwa: wartosc</code> i zwraca wartość zwiększoną o 1. Połącz trzy kroki, zaczynając od 1, i na końcu wypisz <code>Koniec: 4</code>.</p><pre class="inline-output">pierwszy: 1\\ndrugi: 2\\ntrzeci: 3\\nKoniec: 4</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        // Wypisz krok i zwróć x + 1
    });
}

krok('pierwszy', 1)
    .then((x) => krok('drugi', x))
    .then((x) => krok('trzeci', x))
    .then((x) => console.log(`Koniec: ${x}`));
JS,
                'hints' => [
                    'Wypisz <code>`${nazwa}: ${x}`</code>.',
                    'Z <code>then()</code> zwróć <code>x + 1</code>, aby przekazać wynik dalej.',
                ],
                'solution' => <<<'JS'
function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        console.log(`${nazwa}: ${x}`);
        return x + 1;
    });
}

krok('pierwszy', 1)
    .then((x) => krok('drugi', x))
    .then((x) => krok('trzeci', x))
    .then((x) => console.log(`Koniec: ${x}`));
JS,
                'tests' => [
                    [
                        'name' => 'Trzy kroki łańcucha',
                        'mode' => 'output',
                        'expect' => "pierwszy: 1\ndrugi: 2\ntrzeci: 3\nKoniec: 4",
                    ],
                    [
                        'name' => 'Łańczy then',
                        'mode' => 'source',
                        'pattern' => '#\.then\s*\([\s\S]*?\.then\s*\([\s\S]*?\.then\s*\(#',
                        'message' => 'Połącz co najmniej trzy wywołania then().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'asyncio-podstawy',
            'title' => 'async i await',
            'summary' => 'Czytelne funkcje asynchroniczne i obsługa błędów.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Definiować funkcję async',
                'Czekać na wynik przez await',
                'Łączyć await z try/catch/finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja <code>async</code> zawsze zwraca obietnicę. W jej wnętrzu <code>await</code> zatrzymuje ją do rozwiązania innej obietnicy, nie blokując całego procesu. To czytelniejsza alternatywa dla długich łańcuchów <code>then()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sekwencja async/await',
                    'code' => <<<'JS'
async function pobierz(nazwa, wartosc) {
    await Promise.resolve();
    return `${nazwa}=${wartosc}`;
}

async function main() {
    try {
        const a = await pobierz('a', 1);
        const b = await pobierz('b', 2);
        console.log(a);
        console.log(b);
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log('gotowe');
    }
}

main();
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>async</code> opakowuje wynik funkcji w obietnicę.',
                        '<code>await</code> działa tylko wewnątrz funkcji async lub modułu ESM.',
                        'Kolejne <code>await</code> wykonują się sekwencyjnie.',
                        'Błędy asynchroniczne przechwytujesz zwykłym <code>try/catch</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz sekwencję async/await.',
                'instructions' => '<p>Zdefiniuj <code>async function pobierz(nazwa, wartosc)</code>, która po <code>await Promise.resolve()</code> zwraca <code>nazwa=wartosc</code>. W funkcji <code>main()</code> pobierz kolejno <code>a=1</code> i <code>b=2</code>, wypisz oba wyniki, a w <code>finally</code> wypisz <code>gotowe</code>.</p><pre class="inline-output">a=1\\nb=2\\ngotowe</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
async function pobierz(nazwa, wartosc) {
    // Poczekaj i zwróć wynik
}

async function main() {
    try {
        // Pobierz a i b, wypisz wyniki
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log('gotowe');
    }
}

main();
JS,
                'hints' => [
                    'W <code>pobierz</code> użyj <code>await Promise.resolve()</code>.',
                    'W <code>main</code> użyj <code>const a = await pobierz(\'a\', 1)</code>.',
                ],
                'solution' => <<<'JS'
async function pobierz(nazwa, wartosc) {
    await Promise.resolve();
    return `${nazwa}=${wartosc}`;
}

async function main() {
    try {
        const a = await pobierz('a', 1);
        const b = await pobierz('b', 2);
        console.log(a);
        console.log(b);
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log('gotowe');
    }
}

main();
JS,
                'tests' => [
                    [
                        'name' => 'Sekwencja async/await',
                        'mode' => 'output',
                        'expect' => "a=1\nb=2\ngotowe",
                    ],
                    [
                        'name' => 'Używa async i await',
                        'mode' => 'source',
                        'pattern' => '#async\s+function[\s\S]*?\bawait\b#',
                        'message' => 'Zdefiniuj funkcję async i użyj await.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'executor',
            'title' => 'Równoległe obietnice',
            'summary' => 'Promise.all, allSettled i race.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Czekać na wiele obietnic przez Promise.all',
                'Obsługiwać częściowe błędy przez allSettled',
                'Wybrać pierwszą zakończoną obietnicę przez race',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Gdy operacje są niezależne, uruchamiaj je równolegle. <code>Promise.all()</code> kończy się, gdy wszystkie się powiodą. <code>Promise.allSettled()</code> czeka na wszystkie, także odrzucone. <code>Promise.race()</code> zwraca wynik pierwszej zakończonej obietnicy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wszystkie i częściowe wyniki',
                    'code' => <<<'JS'
const zadania = [
    Promise.resolve('A'),
    Promise.resolve('B'),
    Promise.reject(new Error('C')),
];

Promise.allSettled(zadania).then((wyniki) => {
    for (const wynik of wyniki) {
        if (wynik.status === 'fulfilled') {
            console.log(`ok: ${wynik.value}`);
        } else {
            console.log(`błąd: ${wynik.reason.message}`);
        }
    }
});

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Promise.all()</code> odrzuca całość przy pierwszym błędzie.',
                        '<code>allSettled()</code> zwraca dla każdej obietnicy <code>{ status, value|reason }</code>.',
                        '<code>Promise.race()</code> przydaje się do limitów czasu.',
                        'Równoległość skraca czas oczekiwania na niezależne operacje.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Obsłuż wiele obietnic.',
                'instructions' => '<p>Dla tablicy obietnic <code>A</code>, <code>B</code> i odrzuconej <code>C</code> użyj <code>Promise.allSettled()</code>, wypisz <code>ok: A</code>, <code>ok: B</code> i <code>błąd: C</code>. Następnie przez <code>Promise.all()</code> zsumuj obietnice 1 i 2 i wypisz wynik.</p><pre class="inline-output">ok: A\\nok: B\\nbłąd: C\\n3</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const zadania = [
    Promise.resolve('A'),
    Promise.resolve('B'),
    Promise.reject(new Error('C')),
];

// Użyj allSettled i wypisz wyniki

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));
JS,
                'hints' => [
                    'Dla każdego wyniku sprawdź <code>wynik.status === \'fulfilled\'</code>.',
                    'Wartość jest w <code>wynik.value</code>, a powód błędu w <code>wynik.reason</code>.',
                ],
                'solution' => <<<'JS'
const zadania = [
    Promise.resolve('A'),
    Promise.resolve('B'),
    Promise.reject(new Error('C')),
];

Promise.allSettled(zadania).then((wyniki) => {
    for (const wynik of wyniki) {
        if (wynik.status === 'fulfilled') {
            console.log(`ok: ${wynik.value}`);
        } else {
            console.log(`błąd: ${wynik.reason.message}`);
        }
    }
});

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));
JS,
                'tests' => [
                    [
                        'name' => 'Wyniki równoległe',
                        'mode' => 'output',
                        'expect' => "ok: A\nok: B\nbłąd: C\n3",
                    ],
                    [
                        'name' => 'Używa allSettled i all',
                        'mode' => 'source',
                        'pattern' => '#Promise\.allSettled\s*\([\s\S]*?Promise\.all\s*\(#',
                        'message' => 'Użyj Promise.allSettled() i Promise.all().',
                    ],
                ],
            ],
        ],
    ],
];
