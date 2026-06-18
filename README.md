# Atelier Content Manager

## Opis projektu

Atelier Content Manager jest aplikacją internetową stworzoną w frameworku Laravel.

Celem projektu jest umożliwienie właścicielowi salonu kosmetycznego samodzielnego zarządzania treściami prezentowanymi na publicznej stronie internetowej.

System składa się z:

* publicznego portalu prezentującego ofertę salonu,
* panelu administracyjnego dostępnego po zalogowaniu.

Administrator może zarządzać:

* pracownikami,
* kategoriami usług,
* usługami,
* przypisaniami usług do pracowników,
* galerią,
* aktualnościami,
* danymi kontaktowymi.

---

## Technologie

* PHP 8.x
* Laravel 12
* Blade
* Bootstrap 5
* MySQL
* Eloquent ORM

---

## Funkcjonalności

### Panel administracyjny

* rejestracja użytkowników
* logowanie użytkowników
* wylogowanie użytkowników
* dashboard administracyjny
* CRUD pracowników
* CRUD kategorii usług
* CRUD usług
* CRUD przypisań usług
* CRUD galerii
* CRUD aktualności
* CRUD danych kontaktowych
* walidacja formularzy
* dezaktywacja rekordów zamiast fizycznego usuwania

### Portal publiczny

* strona główna
* oferta usług
* galeria realizacji
* aktualności
* kontakt
* dynamiczne dane pobierane z bazy danych

---

## Uruchomienie projektu

1. Sklonuj repozytorium:

```bash
git clone <https://github.com/gregdzyg/atelier-content-manager>
```

2. Przejdź do katalogu projektu:

```bash
cd atelier-content-manager
```

3. Zainstaluj zależności:

```bash
composer install
npm install
```

4. Utwórz plik środowiskowy:

```bash
cp .env.example .env
```

5. Wygeneruj klucz aplikacji:

```bash
php artisan key:generate
```

6. Skonfiguruj połączenie z bazą danych w pliku `.env`

7. Wykonaj migracje:

```bash
php artisan migrate
```

8. Uruchom aplikację:

```bash
php artisan serve
```

Aplikacja będzie dostępna pod adresem:

```text
http://localhost:8000
```

