# Katalog akcí s registracemi účastníků

Laravel aplikace pro správu akcí a registraci návštěvníků. Veřejný seznam zobrazuje pouze **publikované budoucí** akce.

## Funkce

- **CRUD akcí** – správa na `/admin/events` (resource routy `admin.events.*`).
- **Veřejný seznam** na `/` – jen publikované akce s budoucím datem, řazené podle začátku.
- **Filtr podle měsíce a místa** (`?month=2027-03&location=Brno`).
- **Detail akce** `/akce/{id}` s registračním formulářem a zbývající kapacitou.
- **Uzavření registrace** po naplnění kapacity (kontrola v transakci se zámkem řádku).
- **Responzivní Blade komponenta** `<x-event-card :event="$event" />` (`resources/views/components/event-card.blade.php`).

## Datový model

| Event | Registration |
|---|---|
| title, location, starts_at, capacity, published | event_id, name, email, registered_at |

## Validace

- Název a místo jsou povinné.
- Kapacita je nejméně 1 (a při úpravě ne méně než počet již registrovaných).
- E-mail registrace musí být platný.
- Stejný e-mail se nesmí na jednu akci registrovat dvakrát (validace + unikátní index `event_id, email` v DB; e-mail se normalizuje na malá písmena).
- Neveřejná nebo proběhlá akce vrací 404 – detail i registrace.

## Spuštění

Požadavky: PHP 8.3+, Composer, rozšíření `pdo_sqlite`.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Aplikace poběží na http://localhost:8000. Není potřeba Node/npm – styly jsou v `public/css/app.css`.

## Testy

```bash
php artisan test
```

- `tests/Feature/RegistrationTest.php` – registrace, **neveřejná akce**, **duplicita e-mailu**, **plná kapacita**.
- `tests/Feature/PublicEventsTest.php` – veřejný seznam, detail, zbývající kapacita, filtry.
- `tests/Feature/AdminEventTest.php` – CRUD a validace akcí.

Testy se automaticky spouští přes GitHub Actions (`.github/workflows/tests.yml`) při každém pushi.
