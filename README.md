# Malý fyzik

Webový katalog jednoduchých fyzikálních experimentů pro děti
mladšího školního věku. Experimenty jsou vhodné pro domácí
prostředí i mimoškolní vzdělávání.

Projekt vznikl jako semestrální práce k předmětu WTV.

## Funkce webu

- Zobrazení tematických kategorií
- Výpis experimentů podle kategorií
- Detail experimentu
- Vyhledávání experimentů
- Stránkování
- Přihlášení do administrace
- Přidávání, úprava a odstraňování experimentů

## Použité technologie

- Laravel 12
- PHP
- MariaDB
- Blade
- HTML a CSS
- Bootstrap 5
- JavaScript
- Git a GitHub

## Instalace a spuštění

1. Stáhnout projekt z GitHubu.
2. Nainstalovat závislosti:

   ```bash
   composer install
   ```

3. Vytvořit soubor `.env` jako kopii souboru `.env.example`.
4. Vygenerovat aplikační klíč:

   ```bash
   php artisan key:generate
   ```

5. Vytvořit databázi `maly_fyzik` a případně upravit
   připojení k databázi v souboru `.env`.
6. Vytvořit databázové tabulky a naplnit je daty:

   ```bash
   php artisan migrate --seed
   ```

7. Spustit aplikaci:

   ```bash
   php artisan serve
   ```

Web je dostupný na adrese http://127.0.0.1:8000.

## Administrace

Administrace je dostupná na adrese
http://127.0.0.1:8000/admin.

Pro vytvoření administrátorského účtu je potřeba spustit:

```bash
php artisan tinker
```

Následně zadat:

```php
App\Models\User::create([
    'username' => 'admin',
    'password' => Illuminate\Support\Facades\Hash::make('VLASTNI_HESLO')
]);
```

Místo `VLASTNI_HESLO` je potřeba zadat vlastní heslo.

Tinker lze ukončit příkazem `exit`.

## Zdroj experimentů

SENĆANSKI, Tomislav. Malý vědec. 2. vydání. Edika, 2018.

Experimenty byly obsahově upraveny pro účely tohoto webu.

## Autor

Jana Rousová