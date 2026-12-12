# PHP authenticatie

Een login in gewone PHP, met MySQL: registreren, inloggen, een pagina die alleen ingelogde gebruikers zien, en uitloggen. Hoort bij [Les 12, Authentication with PHP](https://slides.mctantwerp.be/nl/web-development-basics/12-authenticatie).

In deze repo staat een uitgewerkte versie. Die is er als referentie, voor als je vastzit of als je klaar bent. Je bouwt het zelf in de map `mijn-versie/`.

## Opzet

1. Clone de repo in je Herd-map: `git clone <url> php-authenticatie`
2. Start MySQL in DBngin.
3. Maak in TablePlus een database `php_authenticatie` (charset `utf8mb4`) en importeer `_data/users.sql`.
4. Surf naar [php-authenticatie.test](http://php-authenticatie.test) voor de uitgewerkte versie, en naar [php-authenticatie.test/mijn-versie](http://php-authenticatie.test/mijn-versie/) voor die van jou.

De connectie staat in `includes/db.php`: `root` zonder wachtwoord op `127.0.0.1`, zoals in Les 10. Kopieer `includes/` naar `mijn-versie/` om te starten.

## De bestanden

| Bestand | Wat het doet |
| --- | --- |
| `includes/db.php` | De PDO-connectie |
| `includes/auth.php` | Start de sessie, met de guard `requireLogin()` |
| `register.php` | Een account maken |
| `login.php` | Inloggen |
| `dashboard.php` | My Dashboard, alleen als je ingelogd bent |
| `logout.php` | Uitloggen, alleen via POST |
| `_data/users.sql` | De users-tabel |

`register.php` en `login.php` posten naar zichzelf: bij GET tonen ze het formulier, bij POST verwerken ze het.

## De opdracht

Werk de stappen in volgorde af, en commit na elke stap.

### 01 Registreren

`register.php` met een formulier voor een e-mailadres en een wachtwoord.

- Valideer in PHP: een geldig e-mailadres (`filter_var` met `FILTER_VALIDATE_EMAIL`) en een wachtwoord van minstens 8 tekens. `required` en `type="email"` in je HTML zijn handig, maar geen beveiliging.
- Bestaat het adres al? Toon een fout. De kolom `email` is ook `UNIQUE`, als vangnet.
- Hash het wachtwoord met `password_hash($password, PASSWORD_DEFAULT)` en bewaar de hash met een prepared statement. Het wachtwoord zelf gaat nergens heen.
- Gelukt? Een flash message in `$_SESSION['flash']` (zoals in Les 8) en een redirect naar `login.php`.

### 02 Inloggen

`login.php` met een formulier voor het e-mailadres en het wachtwoord.

- Zoek de user op e-mail. Niet op e-mail én wachtwoord: een hash vergelijk je niet in een `WHERE`.
- Controleer het wachtwoord met `password_verify`.
- Klopt het niet, toon dan altijd dezelfde melding: "Deze gegevens kloppen niet." Zo verklap je niet wie er een account heeft.
- Klopt het wel: `session_regenerate_id(true)`, de user id in `$_SESSION['user_id']`, een redirect naar `dashboard.php` en `exit`.
- Toon de flash message van stap 01, en gooi ze daarna weg.

### 03 Afschermen

`dashboard.php` met als titel My Dashboard.

- Bovenaan de guard: geen `user_id` in de sessie, dan naar `login.php` en `exit`. Zet hem in een functie `requireLogin()` in `includes/auth.php`.
- Haal de user op met de id uit de sessie, en toon zijn e-mailadres met `htmlspecialchars`.
- Wie al ingelogd is en `login.php` of `register.php` opent, gaat meteen naar het dashboard.

### 04 Uitloggen

Een knop in een formulier met `method="post"` naar `logout.php`.

- In `logout.php`: `$_SESSION = []` en `session_destroy()`, alleen bij een POST. Daarna naar `login.php`.
- Geen link: met een GET kan elke andere site je uitloggen, met één afbeelding.

## Klaar als

- [ ] Je een account kan maken, en een tweede account met hetzelfde adres geweigerd wordt
- [ ] In de tabel `users` alleen hashes staan die beginnen met `$2y$`
- [ ] Een fout wachtwoord en een onbekend adres dezelfde melding geven
- [ ] `dashboard.php` je naar de login stuurt als je niet ingelogd bent (test in een privévenster)
- [ ] Uitloggen werkt, en het dashboard daarna weer dicht is
- [ ] Je minstens één commit per stap hebt
