<?php

declare(strict_types=1);

return [
    'id' => 'start',
    'title' => 'Start with JavaScript',
    'subtitle' => 'First program, types, operators and control',
    'description' => 'Write your first program, understand values and types, master operators, and make decisions and write loops.',
    'outcome' => 'You will independently write short programs in JavaScript and run them in Node.js.',
    'level' => 'Beginner',
    'color' => '#ef4444',
    'icon' => 'rocket',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'hello-javascript',
            'title' => 'The first JavaScript program',
            'summary' => 'console.log, startup and first expressions.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Run the code in Node.js',
                'Print values via console.log',
                'Understand that a program executes from top to bottom',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript is a browser and server language. In this course, we run it in <strong>Node.js </strong>, an environment that executes <code>.js </code> files outside the browser. Each program starts with specific instructions and you will see the result in the console.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'First instructions',
                    'code' => 'console.log(\'Witaj w JSQuest!\');
console.log(2 + 2);
console.log(\'Koniec programu\');',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>console.log()</code> prints the value and moves to a new line.',
                        'The semicolon at the end of the statement is optional, but it is worth adding it for readability.',
                        'Strings can use single or double quotation marks.',
                        'The program is executed line by line, from top to bottom.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'List the greeting and the result of the action.',
                'instructions' => '<p>Complete the program so that it prints exactly two lines: the greeting and the result <code>2 + 2 </code> in the format shown below.</p><pre class="inline-output">Witaj w JSQuest!\\n2 + 2 = 4 </pre>',
                'filename' => 'main.js',
                'starterCode' => '// Write out the greeting
// Print the result of 2 + 2 in the format: 2 + 2 = 4',
                'hints' => [
                    'Use two separate calls to <code>console.log()</code>.',
                    'You can create the second string using the template: <code>`2 + 2 = ${2 + 2}`</code>.',
                ],
                'solution' => 'console.log(\'Witaj w JSQuest!\');
console.log(`2 + 2 = ${2 + 2}`);',
                'tests' => [
                    [
                        'name' => 'Two lines of greeting and result',
                        'mode' => 'output',
                        'expect' => 'Witaj w JSQuest!
2 + 2 = 4',
                    ],
                    [
                        'name' => 'Uses console.log',
                        'mode' => 'source',
                        'pattern' => '~\\bconsole\\s*\\.\\s*log\\s*\\(~',
                        'message' => 'Output the result via console.log().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'typy-zmienne',
            'title' => 'Types and variables',
            'summary' => 'let, const and type checking with typeof.',
            'minutes' => 13,
            'xp' => 25,
            'objectives' => [
                'Declare variables with let and const',
                'Distinguish primitive types',
                'Check the type of a value with typeof',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'In JavaScript, you don\'t declare the type of a variable — the type is derived from the value. <code>const </code> creates a permanent reference (cannot be reassigned), and <code>let </code> allows you to change the value. You can check the type with the <code>typeof </code> operator.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Values and types',
                    'code' => 'const imie = \'Ala\';
let wiek = 30;
const aktywny = true;
let wynik;

console.log(typeof imie);
console.log(typeof wiek);
console.log(typeof aktywny);
console.log(typeof wynik);
console.log(typeof null);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Primitive types: <code>string </code>, <code>number </code>, <code>boolean </code>, <code>undefined </code>, <code>null </code>, <code>symbol </code>, <code>bigint </code>.',
                        '<code>typeof null </code> returns the historical result of <code>"object"</code> — this is a known language trap.',
                        'The array and object also have type <code>"object"</code>.',
                        'Use <code>const </code> by default and <code>let </code> only when the value really changes.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Examine the types of the five values.',
                'instructions' => '<p>Declare <code>const imie = "Ala"</code>, <code>let wiek = 30 </code>, <code>const aktywny = true </code>, <code>let wynik </code> with no value, and <code>const pusto = null </code>. Print <code>typeof </code> for each of them in the given order.</p><pre class="inline-output">string\\nnumber\\nboolean\\nundefined\\nobject </pre>',
                'filename' => 'main.js',
                'starterCode' => '// Declare the values and list their types',
                'hints' => [
                    'Five calls to <code>console.log(typeof ...)</code> are enough.',
                    '<code>let wynik; </code> has the value <code>undefined </code>.',
                ],
                'solution' => 'const imie = \'Ala\';
let wiek = 30;
const aktywny = true;
let wynik;
const pusto = null;

console.log(typeof imie);
console.log(typeof wiek);
console.log(typeof aktywny);
console.log(typeof wynik);
console.log(typeof pusto);',
                'tests' => [
                    [
                        'name' => 'Types in order',
                        'mode' => 'output',
                        'expect' => 'string
number
boolean
undefined
object',
                    ],
                    [
                        'name' => 'Uses const and let',
                        'mode' => 'source',
                        'pattern' => '#\\bconst\\s+\\w+[\\s\\S]*?\\blet\\s+\\w+#',
                        'message' => 'Declare values using const and let.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'operatory-wejscie',
            'title' => 'Operators and conversions',
            'summary' => 'Arithmetic, text templates and type casting.',
            'minutes' => 12,
            'xp' => 25,
            'objectives' => [
                'Use arithmetic operators',
                'Build template subtitles',
                'Convert text to number',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript has arithmetic (<code>+ - * / % **</code>), comparison, and logical operators. Note <code>+</code>: if one operand is a string, the result is also a string. To convert text to a number, use <code>Number()</code> and <code>parseInt()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Calculations and templates',
                    'code' => 'const a = 4;
const b = 6;
const tekst = \'10\';

console.log(a + b);
console.log(a * b);
console.log(a + tekst);
console.log(Number(tekst) + a);
console.log(`Średnia: ${(a + b) / 2}`);',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>+</code> with the string glues the text together, not adds numbers.',
                        '<code>Number("10")</code> gives a number, and <code>Number("abc")</code> gives <code>NaN </code>.',
                        'The <code>`...${wyrażenie}...`</code> template inserts the result of the expression into a string.',
                        '<code>**</code> is the exponentiation, and <code>%</code> is the remainder of the division.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the sum, average and power.',
                'instructions' => '<p>For <code>a = 4 </code>, <code>b = 6 </code> and the text <code>"3"</code>, print three lines: the sum of <code>a + b </code>, the average of <code>a </code> and <code>b </code>, and <code>a ** Number(tekst)</code>.</p><pre class="inline-output">Suma: 10\\nŚrednia: 5\\nPotęga: 64 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const a = 4;
const b = 6;
const tekst = \'3\';

// Write the sum, mean and power',
                'hints' => [
                    'Average: <code>(a + b) / 2 </code>.',
                    'Power: <code>a ** Number(tekst)</code>.',
                ],
                'solution' => 'const a = 4;
const b = 6;
const tekst = \'3\';

console.log(`Suma: ${a + b}`);
console.log(`Średnia: ${(a + b) / 2}`);
console.log(`Potęga: ${a ** Number(tekst)}`);',
                'tests' => [
                    [
                        'name' => 'Sum, average and power',
                        'mode' => 'output',
                        'expect' => 'Suma: 10
Średnia: 5
Potęga: 64',
                    ],
                    [
                        'name' => 'Uses a text template',
                        'mode' => 'source',
                        'pattern' => '~`[^`]*\\$\\{~',
                        'message' => 'Build messages with the `${...}` template.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'decyzje-warunki',
            'title' => 'Decisions and conditions',
            'summary' => 'if, else, conditional operator and condition string.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Write if/else if/else conditions',
                'Use the conditional operator ?:',
                'Combine conditions with logical operators',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Conditions allow you to execute different code depending on the data. JavaScript treats as false the following: <code>false </code>, <code>0 </code>, <code>""</code>, <code>null </code>, <code>undefined </code> and <code>NaN </code>. However, it is worth writing the conditions directly, e.g. <code>liczba === 0 </code>, instead of relying on conversion.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Number classification',
                    'code' => 'function opis(liczba) {
    if (liczba === 0) {
        return \'zero\';
    }
    if (liczba < 0) {
        return \'ujemna\';
    }
    return liczba % 2 === 0 ? \'dodatnia parzysta\' : \'dodatnia nieparzysta\';
}

for (const liczba of [0, -3, 8, 7]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Use <code>===</code> instead of <code>==</code> to avoid implicit conversions.',
                        '<code>else if </code> allows you to check another condition when the previous one failed.',
                        'The <code>warunek ? a : b </code> operator returns one of two values.',
                        '<code>&&</code> requires both conditions, <code>||</code> only needs one, and <code>! </code> denies it.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Classify three numbers.',
                'instructions' => '<p>Write a function <code>opis(liczba)</code> that returns <code>zero </code> for 0, <code>ujemna </code> for numbers less than zero, and <code>dodatnia parzysta </code> or <code>dodatnia nieparzysta </code> for positive numbers. Print the result for 7, -2 and 0.</p><pre class="inline-output">7: dodatnia nieparzysta\\n-2: ujemna\\n0: zero </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function opis(liczba) {
    // Return the correct description
}

for (const liczba of [7, -2, 0]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}',
                'hints' => [
                    'Handle zero first, then negative numbers.',
                    'You can check parity with <code>liczba % 2 === 0 </code>.',
                ],
                'solution' => 'function opis(liczba) {
    if (liczba === 0) {
        return \'zero\';
    }
    if (liczba < 0) {
        return \'ujemna\';
    }
    return liczba % 2 === 0 ? \'dodatnia parzysta\' : \'dodatnia nieparzysta\';
}

for (const liczba of [7, -2, 0]) {
    console.log(`${liczba}: ${opis(liczba)}`);
}',
                'tests' => [
                    [
                        'name' => 'Descriptions of three numbers',
                        'mode' => 'output',
                        'expect' => '7: dodatnia nieparzysta
-2: ujemna
0: zero',
                    ],
                    [
                        'name' => 'Uses the conditional operator',
                        'mode' => 'source',
                        'pattern' => '~\\?[^:\\n]+:~',
                        'message' => 'Use the conditional operator ?:.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'petle',
            'title' => 'Loops and iteration',
            'summary' => 'for, while and for...of after the array.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Write for and while loops',
                'Iterate an array through for...of',
                'Break the loop with break and skip a step with continue',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The loop repeats the code. The classic <code>for </code> gives a counter, <code>while </code> works as long as the condition is true, and <code>for...of </code> loops through the elements of the array. Be careful with the termination condition — missing it means an infinite loop that the server will terminate after a few seconds.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Three types of loops',
                    'code' => 'let suma = 0;
for (let i = 1; i <= 5; i++) {
    suma += i;
}
console.log(`Suma 1..5: ${suma}`);

let licznik = 3;
while (licznik > 0) {
    console.log(`Odliczanie: ${licznik}`);
    licznik--;
}

const kolory = [\'czerwony\', \'zielony\', \'niebieski\'];
for (const kolor of kolory) {
    if (kolor === \'zielony\') {
        continue;
    }
    console.log(kolor);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>for (let i = 0; i <n; i++)</code> is a standard counter.',
                        '<code>for...of </code> iterates over the values and <code>for...in </code> iterates over the object\'s keys.',
                        '<code>break </code> ends the loop and <code>continue </code> continues to the next loop.',
                        'Declare the counter variable with <code>let </code>, not <code>const </code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the squares and write down the even numbers.',
                'instructions' => '<p>Write the squares of the numbers 1 to 5 on one line, their sum, and on the third line the even numbers in this range. Use the <code>for...of </code> loop at least once.</p><pre class="inline-output">Kwadraty: 1 4 9 16 25\\nSuma: 55\\nParzyste: 2 4 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const liczby = [1, 2, 3, 4, 5];
const kwadraty = [];
let suma = 0;

// Build squares, sum and even list',
                'hints' => [
                    'For squares, use <code>liczba ** 2 </code>.',
                    'You can print the array with <code>join(\' \')</code>.',
                ],
                'solution' => 'const liczby = [1, 2, 3, 4, 5];
const kwadraty = [];
let suma = 0;

for (const liczba of liczby) {
    const kwadrat = liczba ** 2;
    kwadraty.push(kwadrat);
    suma += kwadrat;
}

console.log(`Kwadraty: ${kwadraty.join(\' \')}`);
console.log(`Suma: ${suma}`);
console.log(`Parzyste: ${liczby.filter((liczba) => liczba % 2 === 0).join(\' \')}`);',
                'tests' => [
                    [
                        'name' => 'Squares, sum and even',
                        'mode' => 'output',
                        'expect' => 'Kwadraty: 1 4 9 16 25
Suma: 55
Parzyste: 2 4',
                    ],
                    [
                        'name' => 'Uses for...of',
                        'mode' => 'source',
                        'pattern' => '~\\bfor\\s*\\(\\s*const\\s+\\w+\\s+of\\s+~',
                        'message' => 'Use a for...of loop.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
