# Verbetervoorstellen – Vinyl

## Bronnen

Ik heb de site zelf getest en ik vraag feedback aan Jan en aan een klasgenoot. Uit die drie dingen haal ik mijn verbetervoorstellen.

| Bron | Datum | Wat |
| --- | --- | --- |
| Mijn eigen test | 3 en 7 dec 2026 | Ik heb de site getest als klant, als bezoeker en als beheerder. |
| Jan (docent) | [datum] | [nog invullen] |
| Klasgenoot | [datum] | [naam] [nog invullen] |

De site draait lokaal in Docker. Zodat Jan en mijn klasgenoot hem ook kunnen testen heb ik hem bereikbaar gemaakt met een Cloudflare-tunnel.

## Wat ik zelf getest heb

| Nr | Wat heb ik getest | Wat kwam eruit |
| --- | --- | --- |
| T1 | Account maken via /my-account | Ik kreeg een 404. De permalinks stonden op Plain. Ik heb het op Post name gezet en toen werkte het. |
| T2 | Shop bekijken als bezoeker | De site stond nog op Coming soon dus een bezoeker zag niks. Ik heb het op Live gezet. |
| T3 | Registreren | Je krijgt een mail met een link voor je wachtwoord, maar lokaal komt die mail niet aan. Ik heb het wachtwoordveld aangezet zodat je zelf een wachtwoord kiest. |
| T4 | Bestelling plaatsen | Werkt. Bestelling #28 van € 34,95 met rembours. |
| T5 | Onderwerp plaatsen op het forum | Werkt als klant. Als bezoeker kan je lezen maar niet schrijven, dat klopt. |
| T6 | Reageren op het forum | Heb ik nog niet getest. |
| T7 | Cookiebanner | Werkt. In Brave zie je hem niet, want Brave blokkeert cookiemeldingen. Met Shields uit zie je hem wel. |
| T8 | Homepage | Er is geen echte homepage. Je ziet alleen de standaard post "Hello world!". |
| T9 | Menu | Het forum stond niet in het menu en er stonden pagina's in die er niet horen, zoals Sample Page. Ik heb zelf een menu gemaakt met Home, Shop, Forum en My account. |
| T10 | Winkelwagen in de header | Het bedrag en het aantal zijn grijs op zwart. Dat lees je slecht. |
| T11 | Taal | De site is half Engels, bijvoorbeeld "Add to cart" en "My account". |
| T12 | Plaatjes van de platen | Bij Miles Davis staat de echte albumhoes. Daar zit auteursrecht op. |
| T13 | Dashboard | Ik krijg een melding over taken die achterlopen (Action Scheduler). Dat komt omdat WP-Cron lokaal alleen draait als iemand de site bezoekt. |

T1, T2, T3 en T9 heb ik meteen opgelost tijdens het testen. Die staan daarom niet bij de voorstellen.

## Feedback van Jan

| Nr | Wat zei Jan | Wat heb ik terug gevraagd | Wat zei hij toen |
| --- | --- | --- | --- |
| D1 | | | |
| D2 | | | |

## Feedback van klasgenoot

| Nr | Wat zei [naam] | Wat heb ik terug gevraagd | Wat zei hij toen |
| --- | --- | --- | --- |
| K1 | | | |
| K2 | | | |

## Verbetervoorstellen

| Nr | Voorstel | Komt van | Prioriteit | Uren | Wanneer |
| --- | --- | --- | --- | --- | --- |
| V1 | Een echte homepage maken met een paar platen en een link naar het forum. | T8 | Must | 1 | Sprint 2 |
| V2 | Winkelwagen in de header wit maken in style.css. | T10 | Should | 1 | Sprint 2 |
| V3 | De taal van de site op Nederlands zetten. | T11 | Should | 1 | Sprint 2 |
| V4 | De hoes van Miles Davis vervangen door een eigen plaatje. | T12 | Must | 1 | Sprint 2 |
| V5 | Reageren op het forum testen. | T6 | Must | 1 | Sprint 2 |
| V6 | Mail instellen met WP Mail SMTP zodat klanten wel mails krijgen. | T3 | Could | 2 | Als de site online staat |
| V7 | Een echte cronjob op de server zetten in plaats van WP-Cron. | T13 | Could | 1 | Als de site online staat |
| V8 | [voorstel uit feedback Jan] | D1 | | | |
| V9 | [voorstel uit feedback klasgenoot] | K1 | | | |

V2, V3 en V4 zijn klein, dus die doe ik samen in één taak.

V6 en V7 doe ik nu niet. Die werken alleen op een echte server en de site draait nu nog lokaal.

## Planning

| Wanneer | Wat | Uren |
| --- | --- | --- |
| Sprint 2 | V1, samen met de kaart Home en Contact | 1 |
| Sprint 2 | V2, V3 en V4 als één taak "Kleine verbeteringen" | 1 |
| Sprint 2 | V5, samen met het testen van mijn klasgenoot | 1 |
| Product backlog | V6 en V7 | 3 |

Deze planning heb ik op [datum] met Jan besproken.
