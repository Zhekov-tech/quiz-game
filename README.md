# Quiz Game

Dit is een eenvoudige quiz-applicatie die gebruikers de mogelijkheid biedt om quizvragen te beantwoorden en hun scores bij te houden. De applicatie bevat een beheerdersdashboard voor het beheren van vragen en gebruikers.

## 📌 Installatie

Volg de onderstaande stappen om de quizapplicatie te installeren en in te stellen.

### 1️⃣ **Database importeren**
1. Open **phpMyAdmin**.
2. Ga naar het tabblad **Importeren** en upload het bestand `quiz_game.sql`.
3. Klik op **Uitvoeren** om de database te importeren.

### 2️⃣ **Projectbestanden uploaden**
1. Kopieer alle projectbestanden naar de rootmap van je webserver (bijv. `htdocs` in XAMPP of `www` in WAMP).
2. Controleer of het bestand `db.php` de juiste databasegegevens bevat.

### 🔑 Admin Login

- **Gebruikersnaam:** `admin`  
- **Wachtwoord:** `admin123`  

### 3️⃣ **Databaseconfiguratie**
Open het bestand `db.php` en controleer of de databasegegevens correct zijn ingesteld:
```php
$host = 'localhost';
$dbname = 'quiz_game';
$username = 'root';  // Pas aan indien nodig default for XAMPP
$password = '';  // Pas aan indien nodig
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

