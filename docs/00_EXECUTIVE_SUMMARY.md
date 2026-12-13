# 00 Sažetak analize BEST portala

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

## Nalazi i preporuka

U lokalnoj kopiji je inventarisano 3.157 fajlova. Kod FRator/PRator prototipova referencira podatke glavnog portala. Prema vlasniku, prototipovi nisu završeni ni korišćeni i planirani su kao zasebne aplikacije. Kopija potvrđuje tokove članstva, članarina, HR i mentorstva, aktivnosti, glasanja, vesti, znački i dokumentacije. FR i PR imaju različite poslovne evidencije, a navigacija upućuje na FR v2 i PR (`legacy/tpl/sidebar.tpl:22–24`). Kod koristi MySQL-kompatibilan interfejs. Tačan proizvod, verzija, fizička šema, stvarne privilegije servera i aktivne produkcione grane ostaju otvoreni. [Analiza](01_LEGACY_ANALYSIS.md) · [Inventar](A_INVENTAR.md) · [Model baze](04_DATABASE.md)

Predlog je modularni monolit sa Angularom i Spring Boot API-jem iza istog Nginx origin-a. Početni kandidati su Java 25 LTS, jedna PostgreSQL baza sa jednom poslovnom šemom, server-side sesije i lokalni Spring Security identitet sa jakom autentifikacijom za privilegovane naloge. Privatni namenski volume sa šifrovanom kopijom van hosta smanjuje početni operativni teret. Sve opcije osim zadatog Java/Spring i Angular/TypeScript stacka čekaju potvrdu. Ključni pragovi su proba kompatibilnosti, tačna šema, kapacitet tima i testirani oporavak. [Arhitektura](07_ARCHITECTURE.md) · [Infrastruktura](09_INFRASTRUCTURE.md)

| Odluka | Uslov da alternativa ima prednost |
|---|---|
| Zadržavanje MySQL-kompatibilne baze | Potvrđen podržan DBMS, postojeće operativno znanje i merljivo manji rizik migracije. |
| Više šema ili baza | Dokazana potreba za posebnim privilegijama, izolovanim restore-om ili samostalnim vlasništvom. |
| S3, R2 ili MinIO | Potreba za deljenim storage-om, zahtev za oporavkom, rezidentnošću ili ugovorom koji menja ukupni trošak. |
| OIDC ili Keycloak | Održavan IdP ili opravdan SSO i jasno dežurstvo za identitet. |
| Redis, broker, worker ili search servis | Merenja pokažu da jednostavniji DB ili procesni pristup probija dogovorene SLO ili da je potrebna izolacija. |

Glas vezuje člana za opciju (`legacy/func.php:4783–4801`). Poslovnik određuje kada je glasanje tajno. Vlasnik treba da potvrdi postupak za istorijske glasove i model zaštite novih. Direktne putanje do dokumenata i fotografija traže potvrdu efektivnih prava. Kopija sadrži lokacije mogućih pristupnih podataka i fotografije sa identifikujućim nazivima. Za narednu razmenu potrebna je sanitizacija opisana u otvorenim pitanjima. [Dozvole](03_ROLES_AND_PERMISSIONS.md) · [Bezbednost](06_SECURITY.md) · [Skladište](05_FILE_STORAGE.md) · [Sanitizacija](12_OPEN_QUESTIONS.md)

## Odobrenje faze

1. Potvrditi arhitekturu, izbor baze, početni storage i pravac identiteta.
2. Potvrditi šta mora da uđe u prvo izdanje, posebno HR, članarine i glasanje.
3. Odrediti vlasnike podataka, dostaviti sanitizovani schema-only i agregate i dogovoriti pravila za glasove, dokumente i oporavak.

Prihvaćeni prioriteti prve verzije su članstvo i mandati, prostor događaja, Centar za glasanja, registar odluka i početni ekran Moj BEST. Službeno digitalno tajno glasanje ima poseban kriterijum prijema. Obrazloženje prioriteta, dodatne ideje i operativni uslovi su u pratećim dokumentima. Odluke o implementaciji, puštanju i migraciji su odvojene tačke odobrenja. [Zahtevi](02_REQUIREMENTS.md) · [UI i UX](08_UI_UX.md) · [Migracija](10_MIGRATION_AND_TESTING.md) · [Plan faza](11_ROADMAP.md)
