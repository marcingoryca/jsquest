FULL AI GENERATED PLATFORM at the moment!

Use with extreme caution and at own risk

Dostępna w językach polskim i angielskim (przełącznik PL / EN w górnym pasku).

**Polski** | [English](README.en.md)

# JSQuest

Interaktywna akademia **JavaScriptu** w przeglądarce: **49 lekcji, 11 modułów, prawdziwe środowisko Node.js, edytor kodu i testy, które od razu sprawdzają rozwiązanie**. Bez filmów, bez konta i bez zewnętrznych zależności frontendu — całość działa lokalnie.

## Języki (PL / EN)

- Przełącznik **PL | EN** w górnym pasku zmienia interfejs i treść lekcji bez przeładowania strony.
- Wybrany język zapisuje się w `localStorage` pod kluczem `jsquest-lang`; można też wymusić język parametrem `?lang=en` lub `?lang=pl`.
- Polskie i angielskie zestawy treści (49 lekcji, 11 modułów) są ładowane odpowiednio z `content/modules/` i `content/modules/en/`; backend przełącza język parametrem `lang` w wywołaniach API (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Postęp, osiągnięcia i ustawienia (`jsquest:v1`) są wspólne dla obu języków.
- Wersja angielska obejmuje wszystkie lekcje, zadania, podpowiedzi, komunikaty testów oraz interfejs.

## Co znajdziesz w środku

- **Ścieżka od zera do architektury** — składnia i typy, funkcje, kolekcje, model danych, OOP, dziedziczenie, typowanie, wyjątki i pliki, współbieżność oraz architektura aplikacji.
- **Moduł nowoczesnego JavaScriptu** — destrukturyzacja, optional chaining, operator `??`, nowe operatory przypisania, klasy z polami prywatnymi i domknięcia.
- **Prawdziwe uruchomienie** — każdy test sprawdza składnię przez `node --check` i uruchamia kod wykrytym środowiskiem Node.js w osobnym katalogu.
- **Testy zamiast oceniania na oko** — porównanie standardowego wyjścia (stdin → stdout) oraz testy źródłowe sprawdzające wymagane konstrukcje języka.
- **Postęp w przeglądarce** — XP, poziomy, serie nauki, statystyki, osiągnięcia i ręcznie zapisywane rozwiązania (`localStorage`).
- **Playground** — dowolny kod JavaScriptu, dane wejściowe `stdin` i gotowe przykłady: szablony tekstowe, tablice obiektów, klasy, `Promise` i nowoczesny JavaScript.
- **Tryb ciemny i jasny**, wyszukiwarka `Ctrl+K`, skróty klawiszowe i pełna obsługa urządzeń mobilnych.
- **Zero CDN** — CodeMirror, fonty i cały interfejs są serwowane lokalnie.

## Wymagania

- **PHP 8.4+** (CLI) z rozszerzeniem `mbstring`.
- **Node.js 20+** — środowisko jest wykrywane w PATH jako `node` lub `nodejs`.
- Windows, macOS lub Linux. Nie potrzeba Composera ani żadnego menedżera pakietów.

Sprawdź środowisko:

```powershell
php -v
node --version
php -r "require 'app/bootstrap.php'; var_export(App\JsRuntime::info());"
```

## Uruchomienie

W katalogu `jsquest`:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

Serwer wystartuje pod adresem **http://127.0.0.1:8126**. Inny port wybierzesz tak:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Ręcznie (bez skryptów):

```powershell
php -S 127.0.0.1:8126 -t public
```

> Otwieraj aplikację przez `http://127.0.0.1:8126/`, a nie przez `file://`. Sprawdzanie składni, testy i playground wymagają API działającego po stronie serwera.

## Jak to działa

```
jsquest/
├── app/                    logika aplikacji (bez frameworka)
│   ├── bootstrap.php       ścieżki, autoloader, konfiguracja
│   ├── JsRuntime.php       detekcja Node.js, node --check i uruchamianie
│   ├── Sandbox.php         procesy, limity, katalogi robocze, blokady
│   ├── ExerciseRunner.php  składnia + testy output/source + playground
│   ├── Curriculum.php      ładowanie i porządkowanie treści
│   └── Highlighter.php     podświetlanie składni JavaScriptu w treści lekcji
├── content/
│   ├── curriculum.php      manifest ścieżki nauki
│   └── modules/            11 modułów z 49 lekcjami
├── public/
│   ├── index.php           powłoka SPA
│   ├── api.php             endpointy JSON
│   └── assets/             CSS, JS (ES modules), CodeMirror, fonty
├── scripts/
│   ├── runtime-info.php    wypisuje wykryte środowisko (używane przez start.ps1)
│   └── validate.php        walidacja całego programu nauczania
└── storage/                cache środowiska i katalogi uruchomień
```

- **Backend** to czysty PHP: brak zależności, prosty autoloader i endpointy API (`bootstrap`, `run`, `playground`, `solution`, `health`).
- **Frontend** to waniliowe ES modules: routing po hashu, widoki, edytor CodeMirror w trybie JavaScriptu i własny system komponentów.
- **Postęp** jest zapisywany wyłącznie lokalnie w przeglądarce. Serwer nie przechowuje danych użytkownika.

### Środowisko Node.js

Rdzeń kursu to **JavaScript** uruchamiany w **Node.js 20+**. Wersja jest istotna, ponieważ lekcje korzystają z pól prywatnych klas, `structuredClone()`, `Object.hasOwn()`, `Array.prototype.at()` oraz nowoczesnych metod obietnic.

Wykryte środowisko i jego wersja są zapisywane w `storage/node.json`. Jeśli zmienisz instalację Node.js, usuń ten plik, aby wymusić ponowne wykrycie.

Kod z natywnymi modułami ESM (`import` / `export`) jest zapisywany jako `main.mjs`, a pozostały kod jako `main.js`.

### API

| Endpoint | Opis |
| --- | --- |
| `GET api.php?action=bootstrap` | moduły, lekcje, statystyki i informacje o środowisku (bez rozwiązań) |
| `POST api.php?action=run` | sprawdzenie składni i testy lekcji dla przesłanego kodu |
| `POST api.php?action=playground` | swobodne uruchomienie kodu w piaskownicy |
| `GET api.php?action=solution&id=...` | rozwiązanie wzorcowe po ukończeniu lekcji |
| `GET api.php?action=health` | diagnostyka środowiska i treści |

## Piaskownica

Kod użytkownika nie jest wykonywany przez PHP — jest zapisywany jako `main.js` (lub `main.mjs`) i uruchamiany w osobnym procesie Node.js. Każde uruchomienie otrzymuje:

- własny katalog roboczy w `storage/runs`, usuwany po zakończeniu,
- limit czasu sprawdzania składni **15 s** i działania testów **4 s** (playground: **8 s**) z awaryjnym `taskkill`,
- limit przechwyconego wyjścia **128 kB**,
- kontrolę kodu pod kątem uruchamiania procesów (`child_process`, `worker_threads`, `execSync`, `spawnSync`), połączeń sieciowych (`node:net`, `node:http`, `fetch`, `WebSocket`), dynamicznego kodu (`eval`, `new Function`, `vm`) oraz destrukcyjnych operacji na plikach,
- sanityzację ścieżek w komunikatach środowiska.

To wystarcza do bezpiecznej nauki na własnym komputerze, ale **nie jest pełną piaskownicą do publicznego hostingu nieznanych użytkowników**. Kod JavaScriptu ma dostęp do systemu plików — przy wdrożeniu produkcyjnym użyj kontenera lub maszyny wirtualnej z dodatkowymi ograniczeniami.

## Dodawanie treści

Lekcje są zwykłymi plikami PHP zwracającymi tablice. Nowy moduł wystarczy dodać do `content/modules/` — manifest wczytuje wszystkie pliki `*.php` w kolejności nazw. Każda lekcja zawiera cele, treść teoretyczną, zadanie, kod startowy, podpowiedzi, rozwiązanie i testy (`output` lub `source`).

Test `output` ma pola `stdin`, `expect`, opcjonalnie `match` (`exact`, `contains`, `regex`) oraz `exitCode`. Test `source` przyjmuje wyrażenie regularne `pattern` i komunikat `message`. Domyślny plik zadania to `main.js`.

Po zmianach uruchom walidator:

```powershell
php scripts/validate.php
```

Walidator sprawdza strukturę modułów, unikalność identyfikatorów, kompletność pól, to czy rozwiązania wzorcowe przechodzą wszystkie testy, oraz czy kod startowy ma poprawną składnię i nie przechodzi testów. Poprawny wynik kończy się podsumowaniem `Sprawdzone: 49 · błędy: 0 · ostrzeżenia: 0`.

## Skróty klawiszowe

| Skrót | Działanie |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | wyszukiwarka lekcji i modułów |
| `Ctrl+Enter` / `Cmd+Enter` | uruchomienie i testy w lekcji lub playgroundzie |
| `Ctrl+Shift+L` | przełącz motyw |
| `Esc` | zamknij okno lub wyszukiwarkę |

## Licencja i uwagi

Projekt edukacyjny. Treść lekcji i kod aplikacji możesz swobodnie rozwijać na własne potrzeby. Postęp trzymany w `localStorage` zniknie po wyczyszczeniu danych witryny — w Ustawieniach możesz go wyeksportować do pliku JSON i zaimportować na innym urządzeniu.
