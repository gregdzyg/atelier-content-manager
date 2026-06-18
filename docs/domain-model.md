# Atelier Content Manager - Model Domenowy

## User

Użytkownik panelu administracyjnego.

### Pola

* Id
* Name
* Email
* Password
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

Relacja wiele-do-wielu pomiędzy pracownikami i usługami.

### Pola

* Id
* EmployeeId
* ServiceId
* Notes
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
* IsActive
* CreatedAt
* UpdatedAt

---

## ContactDetail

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

Relacja realizowana przez tabelę EmployeeService.

---

# Uwagi projektowe

* operacja DELETE realizowana jest jako dezaktywacja rekordu,
* publiczny portal korzysta z danych zapisanych w bazie danych,
* panel administracyjny umożliwia zarządzanie wszystkimi głównymi encjami systemu,
* logowanie i rejestracja dotyczą wyłącznie użytkowników panelu administracyjnego.
