# Atelier Content Manager - Model Domenowy

## Opis

Atelier Content Manager jest systemem CMS przeznaczonym do zarządzania treściami publicznej strony internetowej salonu kosmetycznego.

System składa się z:

* publicznej części serwisu prezentującej ofertę salonu,
* panelu administracyjnego umożliwiającego zarządzanie treścią.

---

# Encje

## User

Użytkownik panelu administracyjnego.

### Pola

* Id
* Name
* Email
* Password
* IsActive
* CreatedAt
* UpdatedAt

---

## Employee

Pracownik salonu.

### Pola

* Id
* FirstName
* LastName
* Email
* Phone
* Address
* Position
* Description
* ImagePath
* IsActive
* CreatedAt
* UpdatedAt

---

## ServiceCategory

Kategoria usług.

### Pola

* Id
* Name
* Description
* DisplayOrder
* IsActive
* CreatedAt
* UpdatedAt

---

## Service

Usługa oferowana przez salon.

### Pola

* Id
* ServiceCategoryId
* Name
* Description
* Price
* DurationMinutes
* IsHomeService
* HomeServiceExtraPrice
* IsActive
* CreatedAt
* UpdatedAt

---

## EmployeeService

Tabela realizująca relację wiele-do-wielu pomiędzy pracownikami i usługami.

### Pola

* Id
* EmployeeId
* ServiceId
* IsActive
* CreatedAt
* UpdatedAt

---

## GalleryItem

Element galerii.

### Pola

* Id
* Title
* Description
* ImagePath
* DisplayOrder
* IsActive
* CreatedAt
* UpdatedAt

---

## News

Aktualność publikowana na stronie.

### Pola

* Id
* Title
* Content
* PublishedAt
* IsPublished
* IsActive
* CreatedAt
* UpdatedAt

---

## ContactDetails

Dane kontaktowe salonu.

### Pola

* Id
* Phone
* Email
* Address
* InstagramUrl
* FacebookUrl
* TikTokUrl
* GoogleMapsUrl
* OpeningHours
* IsActive
* CreatedAt
* UpdatedAt

---

# Relacje

ServiceCategory (1) ---> (*) Service

Employee (*) ---> (*) Service
realizowane przez EmployeeService

---

# Uwagi projektowe

* Operacja DELETE będzie realizowana jako dezaktywacja rekordu przy użyciu pola IsActive.
* Publiczna część serwisu będzie odczytywać dane z bazy danych.
* Panel administracyjny będzie umożliwiał zarządzanie wszystkimi encjami.
* Logowanie i rejestracja dotyczą wyłącznie użytkowników panelu administracyjnego.
