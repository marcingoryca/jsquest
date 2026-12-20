<?php

declare(strict_types=1);

return [
    'id' => 'wspolbieznosc',
    'title' => 'Concurrency',
    'subtitle' => 'Event Loop, Promise and async/await',
    'description' => 'Understand asynchronous code execution order, Promise chains, and waiting for multiple operations in parallel.',
    'outcome' => 'You will write predictable asynchronous code and avoid blocking event loops.',
    'level' => 'Advanced',
    'color' => '#9f1239',
    'icon' => 'activity',
    'standard' => 'javascript',
    'lessons' => [
        [
            'id' => 'watki-lock',
            'title' => 'Event loop and ordering',
            'summary' => 'Call stack, microtasks and setTimeout.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Explain how the event loop works',
                'Distinguish between micro-tasks and time-based tasks',
                'Predict the order of listing',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JavaScript executes code in a single thread, but uses an event loop. Synchronous code executes immediately. Promises go to the microtask queue, and <code>setTimeout()</code> goes to the timed task queue. Microtasks take priority over timers.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Execution order',
                    'code' => 'console.log(\'A\');

setTimeout(() => {
    console.log(\'D\');
}, 0);

Promise.resolve().then(() => {
    console.log(\'C\');
});

console.log(\'B\');',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Synchronous code executes entirely before asynchronous code.',
                        '<code>then()</code> goes to the microtask queue.',
                        '<code>setTimeout(..., 0)</code> waits until at least the next cycle.',
                        'Long synchronous code blocks all tasks and promises.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Predict the sequence of events.',
                'instructions' => '<p>Print <code>A </code>, schedule <code>setTimeout </code> to print <code>D </code>, schedule <code>Promise.resolve().then()</code> to print <code>C </code>, and print <code>C </code> at the end of the synchronous code <code>B </code>. Run the program and check the order.</p><pre class="inline-output">A\\nB\\nC\\nD </pre>',
                'filename' => 'main.js',
                'starterCode' => 'console.log(\'A\');

// Schedule D via setTimeout

// Schedule C via Promise.resolve().then()

console.log(\'B\');',
                'hints' => [
                    'The microtask with <code>then()</code> will execute before the timer.',
                    'Add timer via <code>setTimeout(() => console.log(\'D\'), 0)</code>.',
                ],
                'solution' => 'console.log(\'A\');

setTimeout(() => {
    console.log(\'D\');
}, 0);

Promise.resolve().then(() => {
    console.log(\'C\');
});

console.log(\'B\');',
                'tests' => [
                    [
                        'name' => 'Order A B C D',
                        'mode' => 'output',
                        'expect' => 'A
B
C
D',
                    ],
                    [
                        'name' => 'Uses setTimeout and Promise',
                        'mode' => 'source',
                        'pattern' => '#setTimeout\\s*\\([\\s\\S]*?Promise\\.resolve\\s*\\(\\)\\.then#',
                        'message' => 'Use setTimeout() and Promise.resolve().then().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'kolejki-producent',
            'title' => 'Promise Chains',
            'summary' => 'then, returning promises and a sequence of steps.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Build a then chain',
                'Return a promise from within then',
                'Pass result between steps',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>then()</code> method returns a new promise, so calls can be chained. If the function in <code>then()</code> returns a promise, the chain will wait until it resolves. The value returned from one step goes to the next one.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Step-by-step sequence',
                    'code' => 'function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        console.log(`${nazwa}: ${x}`);
        return x + 1;
    });
}

krok(\'pierwszy\', 1)
    .then((x) => krok(\'drugi\', x))
    .then((x) => krok(\'trzeci\', x))
    .then((x) => console.log(`Koniec: ${x}`));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>then()</code> always returns a new promise.',
                        'Returning a promise with <code>then()</code> flattens the string.',
                        'The value returned by the function goes to the next <code>then()</code>.',
                        'An error in any link jumps to the nearest <code>catch()</code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a chain of three steps.',
                'instructions' => '<p>Write a function <code>krok(nazwa, wartosc)</code> that prints <code>nazwa: wartosc </code> and returns the value incremented by 1. Combine the three steps, starting from 1, and finally print <code>Koniec: 4 </code>.</p><pre class="inline-output">pierwszy: 1\\ndrugi: 2\\ntrzeci: 3\\nKoniec: 4 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        // Print the step and return x + 1
    });
}

krok(\'pierwszy\', 1)
    .then((x) => krok(\'drugi\', x))
    .then((x) => krok(\'trzeci\', x))
    .then((x) => console.log(`Koniec: ${x}`));',
                'hints' => [
                    'Output <code>`${nazwa}: ${x}`</code>.',
                    'From <code>then()</code>, return <code>x + 1 </code> to pass the result.',
                ],
                'solution' => 'function krok(nazwa, wartosc) {
    return Promise.resolve(wartosc).then((x) => {
        console.log(`${nazwa}: ${x}`);
        return x + 1;
    });
}

krok(\'pierwszy\', 1)
    .then((x) => krok(\'drugi\', x))
    .then((x) => krok(\'trzeci\', x))
    .then((x) => console.log(`Koniec: ${x}`));',
                'tests' => [
                    [
                        'name' => 'Three steps of the chain',
                        'mode' => 'output',
                        'expect' => 'pierwszy: 1
drugi: 2
trzeci: 3
Koniec: 4',
                    ],
                    [
                        'name' => 'Chains then',
                        'mode' => 'source',
                        'pattern' => '#\\.then\\s*\\([\\s\\S]*?\\.then\\s*\\([\\s\\S]*?\\.then\\s*\\(#',
                        'message' => 'Combine at least three then() calls.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'asyncio-podstawy',
            'title' => 'async and await',
            'summary' => 'Clear asynchronous functions and error handling.',
            'minutes' => 18,
            'xp' => 45,
            'objectives' => [
                'Define an async function',
                'Wait for the result via await',
                'Combine await with try/catch/finally',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>async </code> function always returns a promise. Inside it, <code>await </code> stops it until another promise is resolved, without blocking the entire process. This is a more readable alternative to long <code>then()</code> strings.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Async/await sequence',
                    'code' => 'async function pobierz(nazwa, wartosc) {
    await Promise.resolve();
    return `${nazwa}=${wartosc}`;
}

async function main() {
    try {
        const a = await pobierz(\'a\', 1);
        const b = await pobierz(\'b\', 2);
        console.log(a);
        console.log(b);
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log(\'gotowe\');
    }
}

main();',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>async </code> wraps the function result in a promise.',
                        '<code>await </code> only works inside an async function or ESM module.',
                        'Successive <code>await </code> are executed sequentially.',
                        'You catch asynchronous errors with a simple <code>try/catch </code>.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Write an async/await sequence.',
                'instructions' => '<p>Define <code>async function pobierz(nazwa, wartosc)</code> which after <code>await Promise.resolve()</code> returns <code>nazwa=wartosc </code>. In the <code>main()</code> function, get <code>a=1 </code> and <code>b=2 </code>, print both results, and in <code>finally </code>, print <code>gotowe </code>.</p><pre class="inline-output">a=1\\nb=2\\ngotowe </pre>',
                'filename' => 'main.js',
                'starterCode' => 'async function pobierz(nazwa, wartosc) {
    // Wait and return the result
}

async function main() {
    try {
        // Get a and b, print the results
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log(\'gotowe\');
    }
}

main();',
                'hints' => [
                    'In <code>pobierz </code> use <code>await Promise.resolve()</code>.',
                    'In <code>main </code> use <code>const a = await pobierz(\'a\', 1)</code>.',
                ],
                'solution' => 'async function pobierz(nazwa, wartosc) {
    await Promise.resolve();
    return `${nazwa}=${wartosc}`;
}

async function main() {
    try {
        const a = await pobierz(\'a\', 1);
        const b = await pobierz(\'b\', 2);
        console.log(a);
        console.log(b);
    } catch (blad) {
        console.log(`Błąd: ${blad.message}`);
    } finally {
        console.log(\'gotowe\');
    }
}

main();',
                'tests' => [
                    [
                        'name' => 'Async/await sequence',
                        'mode' => 'output',
                        'expect' => 'a=1
b=2
gotowe',
                    ],
                    [
                        'name' => 'Uses async and await',
                        'mode' => 'source',
                        'pattern' => '#async\\s+function[\\s\\S]*?\\bawait\\b#',
                        'message' => 'Define an async function and use await.',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
        [
            'id' => 'executor',
            'title' => 'Parallel promises',
            'summary' => 'Promise.all, allSettled and race.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Wait for many promises by Promise.all',
                'Handle partial errors via allSettled',
                'Select the first completed promise by flare',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'When operations are independent, run them in parallel. <code>Promise.all()</code> ends when all succeed. <code>Promise.allSettled()</code> waits for all, including rejected ones. <code>Promise.race()</code> returns the result of the first completed promise.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'All and partial results',
                    'code' => 'const zadania = [
    Promise.resolve(\'A\'),
    Promise.resolve(\'B\'),
    Promise.reject(new Error(\'C\')),
];

Promise.allSettled(zadania).then((wyniki) => {
    for (const wynik of wyniki) {
        if (wynik.status === \'fulfilled\') {
            console.log(`ok: ${wynik.value}`);
        } else {
            console.log(`błąd: ${wynik.reason.message}`);
        }
    }
});

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Promise.all()</code> rejects the whole on the first error.',
                        '<code>allSettled()</code> returns <code>{ status, value|reason }</code> for each promise.',
                        '<code>Promise.race()</code> is useful for timeouts.',
                        'Parallelism reduces waiting time for independent operations.',
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => 'Handle multiple promises.',
                'instructions' => '<p>For the promise array <code>A </code>, <code>B </code> and the rejected <code>C </code> use <code>Promise.allSettled()</code>, print <code>ok: A </code>, <code>ok: B </code> and <code>błąd: C </code>. Then use <code>Promise.all()</code> to sum promises 1 and 2 and print the result.</p><pre class="inline-output">ok: A\\nok: B\\nbłąd: C\\n3 </pre>',
                'filename' => 'main.js',
                'starterCode' => 'const zadania = [
    Promise.resolve(\'A\'),
    Promise.resolve(\'B\'),
    Promise.reject(new Error(\'C\')),
];

// Use allSettled and print the results

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));',
                'hints' => [
                    'For each result, check <code>wynik.status === \'fulfilled\'</code>.',
                    'The value is in <code>wynik.value </code> and the error reason is in <code>wynik.reason </code>.',
                ],
                'solution' => 'const zadania = [
    Promise.resolve(\'A\'),
    Promise.resolve(\'B\'),
    Promise.reject(new Error(\'C\')),
];

Promise.allSettled(zadania).then((wyniki) => {
    for (const wynik of wyniki) {
        if (wynik.status === \'fulfilled\') {
            console.log(`ok: ${wynik.value}`);
        } else {
            console.log(`błąd: ${wynik.reason.message}`);
        }
    }
});

Promise.all([Promise.resolve(1), Promise.resolve(2)])
    .then(([a, b]) => console.log(a + b));',
                'tests' => [
                    [
                        'name' => 'Parallel results',
                        'mode' => 'output',
                        'expect' => 'ok: A
ok: B
błąd: C
3',
                    ],
                    [
                        'name' => 'Uses allSettled and all',
                        'mode' => 'source',
                        'pattern' => '#Promise\\.allSettled\\s*\\([\\s\\S]*?Promise\\.all\\s*\\(#',
                        'message' => 'Use Promise.allSettled() and Promise.all().',
                    ],
                ],
            ],
            'standard' => 'javascript',
        ],
    ],
];
