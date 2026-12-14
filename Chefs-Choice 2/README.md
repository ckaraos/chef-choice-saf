# Chef's Choice – Safa & Christos
Schoolproject Aventus, periode 4. PHP 8+, MySQL, HTML, CSS en JavaScript.

## Installatie op Mac (MAMP)
1. Pak de ZIP uit en open Chefs-Choice in VS Code.
2. Start MAMP. Stel de Document Root in op Chefs-Choice/public.
3. Open phpMyAdmin via WebStart. Importeer database/schema.sql en daarna database/seed.sql. Gebruik een lokale testdatabase; seed zet de demo-wachtwoorden opnieuw.
4. Open http://localhost:8888/ (of de ingestelde webpoort).
5. Standaard MySQL: 127.0.0.1:8889, root/root, chefs_choice. Andere instellingen via DB_HOST, DB_PORT, DB_USER, DB_PASSWORD in de serveromgeving of lokaal src/database.php aanpassen. Deel geen echte wachtwoorden via Git.

## Demoaccounts (uitsluitend lokaal)
- Klant: emma@example.test
- Admin: admin@example.test
- Wachtwoord voor beide: ChefDemo2026!
- FIRSTCHEF: 10% bij eerste bestelling; CHEF5: 5% (extra democode).

## Functionaliteiten
Catalogus, filters, productdetails, winkelwagen, kortingscodes, testcheckout met voorraadcontrole, registratie, login, bestelgeschiedenis, retouraanvraag, reviews, recepten, cadeaubonontwerp en adminbeheer. Chef's Corner op de homepage bevat voorbeeldtips. Productafbeeldingen zijn illustraties. Geen echte betalingen, verzending, e-mail of inwisselbare cadeaubonnen. Reviews vereisen een account. Producten met bestelregels kunnen niet worden verwijderd wegens referentiële integriteit.

## GitHub
Accepteer https://classroom.github.com/a/E5Df7u-i, clone de toegewezen repository en kopieer de projectbestanden daarin. Maak eigen commits en branches en controleer wijzigingen samen. Er is geen externe repository aangemaakt of gepusht door deze levering.

## Testen
Zie TESTRAPPORT.md. PHP-syntax is gecontroleerd; MySQL en browser moeten lokaal nog worden getest. Gebruik geen echte persoonsgegevens. Dit is een lokale schooldemo, geen productieklare webshop.
