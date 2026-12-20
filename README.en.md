FULL AI GENERATED PLATFORM at the moment!

Use with extreme caution and at own risk

Available in Polish and English (PL / EN switcher in the top bar).

[Polski](README.md) | **English**

# JSQuest

Interactive **JavaScript** academy in the browser: **49 lessons, 11 modules, a real Node.js environment, a code editor and tests that check your solution immediately**. No videos, no account and no external frontend dependencies — everything runs locally.

## Languages (PL / EN)

- The **PL | EN** switcher in the top bar changes the interface and lesson content without reloading the page.
- The selected language is saved in `localStorage` under `jsquest-lang`; you can also force it with the `?lang=en` or `?lang=pl` query parameter.
- Polish and English content sets (49 lessons, 11 modules) are loaded from `content/modules/` and `content/modules/en/` respectively; the backend switches language with the `lang` parameter in API calls (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Progress, achievements and settings (`jsquest:v1`) are shared between both languages.
- The English version covers all lessons, exercises, hints, test messages and the interface.

## What's inside

- **A path from zero to architecture** — syntax and types, functions, collections, the data model, OOP, inheritance, typing, exceptions and files, concurrency and application architecture.
- **Modern JavaScript module** — destructuring, optional chaining, the `??` operator, new assignment operators, classes with private fields and closures.
- **Real execution** — every test checks syntax with `node --check` and runs the code with the detected Node.js environment in a separate directory.
- **Tests instead of eyeballing** — standard output comparison (stdin → stdout) and source tests that check required language constructs.
- **Progress in the browser** — XP, levels, streaks, statistics, achievements and manually saved solutions (`localStorage`).
- **Playground** — any JavaScript code, `stdin` input and ready-made examples: template literals, arrays of objects, classes, `Promise` and modern JavaScript.
- **Dark and light mode**, `Ctrl+K` search, keyboard shortcuts and full mobile support.
- **Zero CDN** — CodeMirror, fonts and the whole interface are served locally.

## Requirements

- **PHP 8.4+** (CLI) with the `mbstring` extension.
- **Node.js 20+** — the runtime is detected in `PATH` as `node` or `nodejs`.
- Windows, macOS or Linux. No Composer or package manager required.

Check the environment:

```powershell
php -v
node --version
php -r "require 'app/bootstrap.php'; var_export(App\JsRuntime::info());"
```

## Running

In the `jsquest` directory:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

The server starts at **http://127.0.0.1:8126**. To pick a different port:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Manually (without the scripts):

```powershell
php -S 127.0.0.1:8126 -t public
```

> Open the app via `http://127.0.0.1:8126/`, not through `file://`. Syntax checking, tests and the playground require the server-side API.

## How it works

```
jsquest/
├── app/                    application logic (no framework)
│   ├── bootstrap.php       paths, autoloader, configuration
│   ├── JsRuntime.php       Node.js detection, node --check and execution
│   ├── Sandbox.php         processes, limits, working directories, locks
│   ├── ExerciseRunner.php  syntax + output/source tests + playground
│   ├── Curriculum.php      loading and ordering content
│   └── Highlighter.php     JavaScript syntax highlighting in lesson content
├── content/
│   ├── curriculum.php      learning path manifest
│   └── modules/            11 modules with 49 lessons
├── public/
│   ├── index.php           SPA shell
│   ├── api.php             JSON endpoints
│   └── assets/             CSS, JS (ES modules), CodeMirror, fonts
├── scripts/
│   ├── runtime-info.php    prints the detected runtime (used by start.ps1)
│   └── validate.php        validates the whole curriculum
└── storage/                runtime cache and run directories
```

- **Backend** is plain PHP: no dependencies, a simple autoloader and API endpoints (`bootstrap`, `run`, `playground`, `solution`, `health`).
- **Frontend** is vanilla ES modules: hash routing, views, the CodeMirror editor in JavaScript mode and a custom component system.
- **Progress** is stored only locally in the browser. The server does not store any user data.

### Node.js environment

The core course is **JavaScript** run on **Node.js 20+**. The version matters because lessons use private class fields, `structuredClone()`, `Object.hasOwn()`, `Array.prototype.at()` and modern promise methods.

The detected runtime and its version are saved in `storage/node.json`. If you change your Node.js installation, delete this file to force re-detection.

Code with native ESM modules (`import` / `export`) is saved as `main.mjs`, and other code as `main.js`.

### API

| Endpoint | Description |
| --- | --- |
| `GET api.php?action=bootstrap` | modules, lessons, statistics and runtime info (no solutions) |
| `POST api.php?action=run` | syntax check and lesson tests for the submitted code |
| `POST api.php?action=playground` | free-form code execution in the sandbox |
| `GET api.php?action=solution&id=...` | reference solution after completing a lesson |
| `GET api.php?action=health` | environment and content diagnostics |

## Sandbox

User code is not executed by PHP — it is saved as `main.js` (or `main.mjs`) and run in a separate Node.js process. Each run gets:

- its own working directory under `storage/runs`, removed after completion,
- a syntax-check timeout of **15 s** and a test timeout of **4 s** (playground: **8 s**) with an emergency `taskkill`,
- a **128 kB** captured-output limit,
- code checks for spawning processes (`child_process`, `worker_threads`, `execSync`, `spawnSync`), network connections (`node:net`, `node:http`, `fetch`, `WebSocket`), dynamic code (`eval`, `new Function`, `vm`) and destructive file operations,
- path sanitization in runtime messages.

This is enough for safe learning on your own computer, but **it is not a full sandbox for publicly hosting untrusted users**. JavaScript code has access to the file system — for production deployment use a container or a virtual machine with additional restrictions.

## Adding content

Lessons are plain PHP files returning arrays. To add a new module, put it in `content/modules/` — the manifest loads all `*.php` files in name order. Each lesson contains objectives, theory content, an exercise, starter code, hints, a solution and tests (`output` or `source`).

An `output` test has `stdin`, `expect`, optional `match` (`exact`, `contains`, `regex`) and `exitCode` fields. A `source` test takes a `pattern` regular expression and a `message`. The default exercise file is `main.js`.

After changes, run the validator:

```powershell
php scripts/validate.php
```

The validator checks module structure, ID uniqueness, required fields, whether reference solutions pass all tests, and whether starter code has valid syntax and does not pass the tests. A correct run ends with the summary `Sprawdzone: 49 · błędy: 0 · ostrzeżenia: 0`.

## Keyboard shortcuts

| Shortcut | Action |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | lesson and module search |
| `Ctrl+Enter` / `Cmd+Enter` | run and test in a lesson or the playground |
| `Ctrl+Shift+L` | toggle theme |
| `Esc` | close a modal or the search |

## License and notes

Educational project. You can freely develop the lesson content and application code for your own needs. Progress kept in `localStorage` disappears after clearing site data — you can export it to a JSON file in Settings and import it on another device.
