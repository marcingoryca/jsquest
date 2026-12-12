<?php

declare(strict_types=1);

return [
    'id' => 'model-danych',
    'title' => 'Model danych i pamięć',
    'subtitle' => 'Referencje, mutowalność, kopiowanie i cykl życia',
    'description' => 'Zrozum, kiedy JavaScript współdzieli dane, jak działają kopie oraz dlaczego typy prymitywne zachowują się inaczej niż obiekty.',
    'outcome' => 'Będziesz świadomie kontrolować mutacje i kopie danych w swoich programach.',
    'level' => 'Średniozaawansowany',
    'color' => '#dc2626',
    'icon' => 'database',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'referencje',
            'title' => 'Nazwy i referencje',
            'summary' => 'Obiekty współdzielone między zmiennymi.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Rozróżniać wartość prymitywną od referencji',
                'Przekazywać obiekt do funkcji',
                'Przewidywać skutki współdzielenia danych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Liczba i napis są kopiowane przy przypisaniu. Obiekt i tablica są <strong>referencjami</strong>: dwie zmienne mogą wskazywać na ten sam obiekt. Zmiana przez jedną zmienną jest widoczna przez drugą.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Ta sama referencja',
                    'code' => <<<'JS'
const konto = { wlasciciel: 'Ala', saldo: 100 };
const toSam = konto;
const kopia = { ...konto };

toSam.saldo += 50;
kopia.saldo = 0;

console.log(konto.saldo);
console.log(kopia.saldo);
console.log(konto === toSam);
console.log(konto === kopia);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>toSam</code> i <code>konto</code> wskazują ten sam obiekt.',
                        'Spread <code>{ ...konto }</code> tworzy nowy obiekt najwyższego poziomu.',
                        'Porównanie <code>===</code> obiektów sprawdza referencję, nie zawartość.',
                        'Funkcja otrzymuje referencję do obiektu, więc może zmienić jego pola.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Sprawdź współdzielenie referencji.',
                'instructions' => '<p>Utwórz konto z saldem 100. Utwórz drugą zmienną wskazującą na ten sam obiekt oraz kopię przez spread. Wpłać 50 na oryginał, wyzeruj saldo kopii i wypisz saldo oryginału, saldo kopii oraz wyniki obu porównań.</p><pre class="inline-output">150\\n0\\ntrue\\nfalse</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const konto = { wlasciciel: 'Ala', saldo: 100 };

// Utwórz referencję i kopię, zmień salda, wypisz wyniki
JS,
                'hints' => [
                    'Druga zmienna to po prostu <code>const toSam = konto</code>.',
                    'Kopia to <code>{ ...konto }</code>.',
                    'Porównaj obiekty operatorem <code>===</code>.',
                ],
                'solution' => <<<'JS'
const konto = { wlasciciel: 'Ala', saldo: 100 };
const toSam = konto;
const kopia = { ...konto };

toSam.saldo += 50;
kopia.saldo = 0;

console.log(konto.saldo);
console.log(kopia.saldo);
console.log(konto === toSam);
console.log(konto === kopia);
JS,
                'tests' => [
                    [
                        'name' => 'Referencja i kopia',
                        'mode' => 'output',
                        'expect' => "150\n0\ntrue\nfalse",
                    ],
                    [
                        'name' => 'Używa spread do kopii',
                        'mode' => 'source',
                        'pattern' => '#\{\s*\.\.\.\w+\s*\}#',
                        'message' => 'Utwórz kopię obiektu przez spread.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'mutowalnosc',
            'title' => 'Mutowalność i argumenty',
            'summary' => 'const nie oznacza niemutowalności.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Rozumieć różnicę między const a Object.freeze',
                'Przewidywać mutacje tablicy w funkcji',
                'Chronić dane przed przypadkową zmianą',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>const</code> blokuje ponowne przypisanie zmiennej, ale nie zmienia zawartości obiektu. <code>Object.freeze()</code> blokuje modyfikację pól. Tablica przekazana do funkcji pozostaje tą samą tablicą — <code>push()</code> zmienia oryginał.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'const a mutacja',
                    'code' => <<<'JS'
const ustawienia = { motyw: 'ciemny', jezyk: 'pl' };
ustawienia.jezyk = 'en';

const zamrozone = Object.freeze({ poziom: 1 });
const lista = ['a'];
lista.push('b');

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(','));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const</code> dotyczy wiązania zmiennej, nie obiektu.',
                        '<code>Object.freeze()</code> jest płytki — zagnieżdżone obiekty nadal można zmieniać.',
                        '<code>Object.isFrozen()</code> sprawdza stan zamrożenia.',
                        'Jeśli funkcja nie ma zmieniać danych, przekaż kopię: <code>[...lista]</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbadaj mutowalność danych.',
                'instructions' => '<p>Zmień język w obiekcie <code>ustawienia</code> na <code>en</code>, zamroź obiekt <code>{ poziom: 1 }</code>, dodaj <code>b</code> do tablicy <code>["a"]</code>, a następnie wypisz język, informację o zamrożeniu, poziom i elementy tablicy po przecinku.</p><pre class="inline-output">en\\ntrue\\n1\\na,b</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const ustawienia = { motyw: 'ciemny', jezyk: 'pl' };
// Zmień język na en

const zamrozone = Object.freeze({ poziom: 1 });
const lista = ['a'];
// Dodaj b do listy

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(','));
JS,
                'hints' => [
                    'Mutacja pola to <code>ustawienia.jezyk = \'en\'</code>.',
                    'Do tablicy dodasz przez <code>lista.push(\'b\')</code>.',
                ],
                'solution' => <<<'JS'
const ustawienia = { motyw: 'ciemny', jezyk: 'pl' };
ustawienia.jezyk = 'en';

const zamrozone = Object.freeze({ poziom: 1 });
const lista = ['a'];
lista.push('b');

console.log(ustawienia.jezyk);
console.log(Object.isFrozen(zamrozone));
console.log(zamrozone.poziom);
console.log(lista.join(','));
JS,
                'tests' => [
                    [
                        'name' => 'Mutowalność i freeze',
                        'mode' => 'output',
                        'expect' => "en\ntrue\n1\na,b",
                    ],
                    [
                        'name' => 'Sprawdza zamrożenie',
                        'mode' => 'source',
                        'pattern' => '#Object\.isFrozen\s*\(#',
                        'message' => 'Użyj Object.isFrozen() do sprawdzenia zamrożenia.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kopiowanie',
            'title' => 'Płytka i głęboka kopia',
            'summary' => 'Spread, structuredClone i pułapki zagnieżdżeń.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Tworzyć płytką kopię obiektu',
                'Rozumieć ograniczenia płytkiej kopii',
                'Wykonywać głęboką kopię przez structuredClone',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Spread kopiuje tylko pierwszy poziom. Zagnieżdżony obiekt lub tablica nadal jest współdzielona. Do pełnej, niezależnej kopii użyj <code>structuredClone()</code>, dostępnego w nowoczesnym Node.js i przeglądarkach.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Płytko kontra głęboko',
                    'code' => <<<'JS'
const oryginal = {
    nazwa: 'profil',
    uprawnienia: { rola: 'admin' },
    tagi: ['a'],
};

const plytka = { ...oryginal };
plytka.tagi.push('b');

const gleboka = structuredClone(oryginal);
gleboka.uprawnienia.rola = 'user';

console.log(oryginal.tagi.join(','));
console.log(oryginal.uprawnienia.rola);
console.log(gleboka.uprawnienia.rola);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Spread <code>{ ...obiekt }</code> kopiuje pola najwyższego poziomu.',
                        'Zagnieżdżona tablica w płytkiej kopii wskazuje na ten sam obiekt.',
                        '<code>structuredClone()</code> kopiuje całe drzewo danych.',
                        'Funkcje i niektóre obiekty specjalne nie poddają się structuredClone.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Porównaj płytką i głęboką kopię.',
                'instructions' => '<p>Utwórz obiekt <code>profil</code> z zagnieżdżonym obiektem <code>uprawnienia</code> i tablicą <code>tagi</code>. W płytkiej kopii dodaj tag <code>b</code>, a w głębokiej kopii zmień rolę na <code>user</code>. Wypisz tagi oryginału, rolę oryginału i rolę głębokiej kopii.</p><pre class="inline-output">a,b\\nadmin\\nuser</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const profil = {
    nazwa: 'konto',
    uprawnienia: { rola: 'admin' },
    tagi: ['a'],
};

// Utwórz płytką i głęboką kopię, zmień je i wypisz wyniki
JS,
                'hints' => [
                    'Płytka kopia: <code>const plytka = { ...profil }</code>.',
                    'Głęboka kopia: <code>const gleboka = structuredClone(profil)</code>.',
                ],
                'solution' => <<<'JS'
const profil = {
    nazwa: 'konto',
    uprawnienia: { rola: 'admin' },
    tagi: ['a'],
};

const plytka = { ...profil };
plytka.tagi.push('b');

const gleboka = structuredClone(profil);
gleboka.uprawnienia.rola = 'user';

console.log(profil.tagi.join(','));
console.log(profil.uprawnienia.rola);
console.log(gleboka.uprawnienia.rola);
JS,
                'tests' => [
                    [
                        'name' => 'Płytka i głęboka kopia',
                        'mode' => 'output',
                        'expect' => "a,b\nadmin\nuser",
                    ],
                    [
                        'name' => 'Używa structuredClone',
                        'mode' => 'source',
                        'pattern' => '#structuredClone\s*\(#',
                        'message' => 'Wykonaj głęboką kopię przez structuredClone().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'gc-cykle',
            'title' => 'Czas życia i garbage collector',
            'summary' => 'WeakMap, słabe referencje i pamięć.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Wyjaśnić, kiedy obiekt może zostać usunięty',
                'Używać WeakMap do danych powiązanych z obiektem',
                'Unikać wycieków pamięci w domknięciach',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Garbage collector usuwa obiekty, do których nie ma już żadnej osiągalnej referencji. <code>WeakMap</code> trzyma klucze słabo: jeśli obiekt-klucz zniknie z programu, wpis może zostać usunięty. To dobre miejsce na prywatne dane powiązane z instancją.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'WeakMap z danymi sesji',
                    'code' => <<<'JS'
const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        daneSesji.set(this, { id, start: 'teraz' });
    }

    id() {
        return daneSesji.get(this).id;
    }
}

const sesja = new Sesja('abc-123');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Obiekt staje się osiągalny przez zmienną, pole innego obiektu lub domknięcie.',
                        'WeakMap nie da się iterować — klucze są słabe.',
                        'Kluczem WeakMap musi być obiekt, nie napis.',
                        'Duże dane w domknięciu długo żyjącej funkcji mogą powodować wyciek pamięci.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zapisz prywatne dane w WeakMap.',
                'instructions' => '<p>Utwórz <code>WeakMap</code>, klasę <code>Sesja</code> przyjmującą identyfikator i zapisującą go w mapie pod kluczem <code>this</code>. Metoda <code>id()</code> ma zwracać identyfikator. Wypisz identyfikator sesji oraz wyniki <code>has(sesja)</code> i <code>has({})</code>.</p><pre class="inline-output">abc-123\\ntrue\\nfalse</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        // Zapisz dane w WeakMap
    }

    id() {
        // Zwróć identyfikator
    }
}

const sesja = new Sesja('abc-123');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));
JS,
                'hints' => [
                    'Zapis: <code>daneSesji.set(this, { id })</code>.',
                    'Odczyt: <code>daneSesji.get(this).id</code>.',
                ],
                'solution' => <<<'JS'
const daneSesji = new WeakMap();

class Sesja {
    constructor(id) {
        daneSesji.set(this, { id });
    }

    id() {
        return daneSesji.get(this).id;
    }
}

const sesja = new Sesja('abc-123');
console.log(sesja.id());
console.log(daneSesji.has(sesja));
console.log(daneSesji.has({}));
JS,
                'tests' => [
                    [
                        'name' => 'Dane w WeakMap',
                        'mode' => 'output',
                        'expect' => "abc-123\ntrue\nfalse",
                    ],
                    [
                        'name' => 'Używa WeakMap',
                        'mode' => 'source',
                        'pattern' => '#new\s+WeakMap\s*\(#',
                        'message' => 'Utwórz WeakMap dla prywatnych danych.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'typy-niemutowalne',
            'title' => 'Typy niemutowalne',
            'summary' => 'Prymitywy, Symbol i klucze ukryte.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Wskazać typy prymitywne',
                'Udowodnić niemutowalność napisów',
                'Używać Symbol jako unikalnego klucza',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Prymitywy — napis, liczba, boolean, null, undefined, symbol, bigint — są niemutowalne. Metody napisu zwracają nowy napis. <code>Symbol()</code> tworzy unikalny klucz, którego nie widać w <code>Object.keys()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Niemutowalny napis i Symbol',
                    'code' => <<<'JS'
const tekst = 'ala';
const duzy = tekst.toUpperCase();
console.log(tekst);
console.log(duzy);

let liczba = 10;
const kopia = liczba;
liczba += 5;
console.log(kopia);

const symbol = Symbol('id');
const obiekt = { [symbol]: 42, nazwa: 'test' };
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);
JS,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Napisy są niemutowalne — <code>toUpperCase()</code> zwraca nowy napis.',
                        'Przypisanie liczby kopiuje wartość, nie referencję.',
                        'Symbol tworzy unikalny klucz nawet przy tej samej nazwie.',
                        'Klucze symboliczne są pomijane przez <code>Object.keys()</code> i JSON.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbadaj niemutowalność i Symbol.',
                'instructions' => '<p>Dla napisu <code>ala</code> utwórz wersję wielkimi literami i wypisz oba napisy. Dla liczby 10 zapisz kopię, zwiększ oryginał o 5 i wypisz kopię. Utwórz obiekt z ukrytym kluczem <code>Symbol(\'id\')</code> o wartości 42 i wypisz tę wartość oraz liczbę widocznych kluczy.</p><pre class="inline-output">ala\\nALA\\n10\\n42\\n1</pre>',
                'filename' => 'main.js',
                'starterCode' => <<<'JS'
const tekst = 'ala';
// Utwórz wersję wielkimi literami

let liczba = 10;
// Zapisz kopię i zwiększ liczbę

const symbol = Symbol('id');
// Utwórz obiekt z kluczem symbolicznym

console.log(tekst);
console.log(tekst.toUpperCase());
console.log(kopia);
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);
JS,
                'hints' => [
                    'Kopia liczby to <code>const kopia = liczba</code> przed zwiększeniem.',
                    'Klucz symboliczny zapiszesz jako <code>{ [symbol]: 42 }</code>.',
                ],
                'solution' => <<<'JS'
const tekst = 'ala';
const duzy = tekst.toUpperCase();

let liczba = 10;
const kopia = liczba;
liczba += 5;

const symbol = Symbol('id');
const obiekt = { [symbol]: 42, nazwa: 'test' };

console.log(tekst);
console.log(duzy);
console.log(kopia);
console.log(obiekt[symbol]);
console.log(Object.keys(obiekt).length);
JS,
                'tests' => [
                    [
                        'name' => 'Niemutowalne wartości',
                        'mode' => 'output',
                        'expect' => "ala\nALA\n10\n42\n1",
                    ],
                    [
                        'name' => 'Używa Symbol',
                        'mode' => 'source',
                        'pattern' => '#Symbol\s*\(#',
                        'message' => 'Utwórz klucz przez Symbol().',
                    ],
                ],
            ],
        ],
    ],
];
