# Chef’s Choice – Sprint 3
Safa & Christos | Aventus | PHP, MySQL, HTML, CSS en JavaScript.

## Installatie op Mac met MAMP
1. Start MAMP (Apache en MySQL). Open phpMyAdmin via de MAMP WebStart-pagina.
2. Importeer eerst `database/schema.sql`, daarna `database/seed.sql` via Importeren. Dit maakt de database `chefs_choice` aan.
3. Stel de document root in MAMP in op de map `public` van dit project. Herstart de servers.
4. Open http://localhost:8888/ (of de Apache-poort uit MAMP).
5. De standaard database-instellingen zijn MAMP lokaal: 127.0.0.1:8889, root/root. Bij afwijkende instellingen gebruik DB_HOST, DB_PORT, DB_USER en DB_PASSWORD of pas lokaal src/database.php aan. Gebruik nooit echte wachtwoorden in Git.

## Functionaliteiten
Homepage, catalogus uit MySQL, zoeken, categoriefilter, productdetail, responsive layout, foutmeldingen. 16 producten, 4 categorieën, 5 fictieve klanten. Productillustraties zijn tijdelijke lokale SVG's, geen echte foto's. Accounts en bestellen zijn nog niet geïmplementeerd.

## GitHub
Accepteer https://classroom.github.com/a/E5Df7u-i, clone de toegewezen repository, kopieer de projectbestanden erin en commit/push. Werk met feature-branches en controleer elkaars wijzigingen. Geen externe repository is vanuit deze omgeving aangemaakt.

## Testen
PHP-syntax lokaal gecontroleerd. MySQL/PDO-driver ontbreekt in de bouwomgeving; import en echte databasequery's moeten in MAMP worden getest. Controleer homepage, 16 producten, categorie Messen (4), zoeken op Santokumes (1), product.php?id=1, ongeldige ID (404), mobiel en databasefout. Leg werkelijke resultaten vast.

## Volgende sprint
Winkelwagen, checkout, accounts, reviews, kortingen en beheer. Het SQL-schema bevat nu alleen de drie benodigde basistabellen; overige entiteiten uit het ontwerp volgen later.
# chef-choice-saf
