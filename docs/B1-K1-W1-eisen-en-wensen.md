# Eisen en wensen – Vinyl (Stegemann)

## Uitgangspunten

- De klant is platenzaak Vinyl van vader en zoon Stegemann. Zij weten niets van ICT.
- Het doel is meer klanten bereiken en meer verkopen aan consumenten.
- Ik bouw een kleine website met een webshop en een forum.
- Ik gebruik WordPress als CMS. Ik heb ook naar Joomla en Magento gekeken. Magento is te zwaar voor een kleine winkel. Joomla heeft minder kant-en-klare plugins voor een webshop en een forum samen. WordPress heeft WooCommerce en bbPress, en de familie kan het makkelijk zelf beheren. Ik werk alleen.
- Ik heb dit vak drie keer per week. Daarom houd ik de site klein.
- De site is in het Nederlands, want de klanten zijn Nederlands.
- De site draait lokaal in Docker. Echte hosting valt buiten dit project.
- Mail werkt lokaal niet. Klanten kiezen zelf een wachtwoord bij het registreren.
- Voor nu gebruik ik een testbetaling (rembours). Betalen met iDEAL is wens W5.

## Functionele eisen

| Nr | Eis | Bron |
| --- | --- | --- |
| F1 | Bezoeker kan platen bekijken met foto, titel en prijs | Casus: webshop |
| F2 | Klant kan platen in een winkelwagen doen en afrekenen (testbetaling) | Casus: webshop |
| F3 | Klant kan een account maken en inloggen | Nodig voor F2 en F4 |
| F4 | Leden kunnen op een forum onderwerpen plaatsen en reageren | Casus: ontmoetingsplek |
| F5 | De familie kan zelf platen toevoegen en aanpassen zonder code | Casus: weten niets van ICT |
| F6 | Pagina's Home en Contact | Eigen voorstel |

## Technische eisen

| Nr | Eis | Bron |
| --- | --- | --- |
| T1 | Gebouwd in WordPress met WooCommerce en bbPress | Casus |
| T2 | Automatische back-ups | Casus: oplevering |
| T3 | Back-ups en updates staan uitgelegd in een servicedocument | Casus: oplevering |
| T4 | Cookiemelding en privacyverklaring | AVG |
| T5 | Code en documentatie staan in een Git-repo | Bewijslast realiseren |

## Wensen

Dit maak ik alleen als er tijd over is.

| Nr | Wens |
| --- | --- |
| W1 | Zoeken en filteren op genre en artiest |
| W2 | Familie kan forumberichten verwijderen |
| W3 | Reviews bij platen |
| W4 | Nieuwsbrief |
| W5 | Echte betaling met iDEAL |

## Buiten scope

Dit hoort niet bij dit project:

- Echte hosting en een domeinnaam
- Verzendkosten en koppeling met een vervoerder
- Een app voor telefoon
- Een demo of instructiefilmpje voor de familie. Dat hoort bij werkproces presenteren (B1-K2-W2), en dat hoort niet bij mijn werkprocessen.

## Wijzigingen

| Datum | Wijziging |
| --- | --- |
| 23 nov 2026 | Eisen kleiner gemaakt. Ik heb het vak maar drie keer per week. Filteren en forumbeheer zijn wensen geworden. |
| 8 dec 2026 | Taal, hosting, mail en buiten scope toegevoegd. |
| 8 dec 2026 | Keuze CMS onderbouwd. Demo of filmpje uit de casus bij buiten scope gezet. |