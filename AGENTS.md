# BEST Portal — AGENTS.md

## 0. Trajna pravila rada za sve buduće sesije

- Na početku svake sesije prvo pročitaj `HANDOFF.md`. Nastavi od tamo zabeleženog stanja, umesto skeniranja celog projekta od nule. Zatim pročitaj ovaj fajl i samo fajlove potrebne za trenutni zadatak; ciljano proveri da li je stanje i dalje aktuelno.
- Radi strogo **jednu po jednu funkcionalnost**, od kraja do kraja: backend, frontend i odgovarajuća provera. Ne počinji sledeću dok trenutna nije završena. Poštuj izričita ograničenja obima: ako je zadatak samo frontend ili dokumentacija, ne menjaj backend radi ovog pravila.
- Čim završiš jednu funkcionalnost, **odmah ažuriraj `HANDOFF.md`**, pre prelaska na sledeću. Upiši šta je urađeno, izmenjene fajlove, nove ili izmenjene API rute (ili da ih nema), rezultate provere i šta je sledeće na redu.
- Ako rad bude prekinut pre završetka, u `HANDOFF.md` zabeleži tačno mesto prekida, nedovršene izmene, poznate bagove i preostale provere. Ne označavaj nedovršenu funkcionalnost kao završenu.

Ova pravila važe kroz sve faze projekta. Odeljci ispod koji opisuju fazu isključive analize predstavljaju prvobitni plan; kasnije izričito odobrenje korisnika za implementaciju i aktuelna ograničenja obima imaju prednost. Ne traži ponovo već dato odobrenje.

## 1. Cilj projekta
Razviti novu, modernu i bezbednu internu platformu BEST Niš po uzoru na postojeći portal `portal.bestnis.rs`. Stari PHP portal je referenca za poslovne procese, ne arhitektonski uzor. Sačuvati potvrđene funkcionalnosti, unaprediti UX, bezbednost i održavanje kroz smene generacija članova.

## 2. Trenutna faza: isključivo analiza i projektovanje
- Pregledaj očišćeni izvorni kod u `legacy/` rekurzivno, uključujući PHP, Smarty šablone, JavaScript, SQL upite i dodatne module `frator` i `prator`.
- Ne menjaj legacy, ne pokreći njegov kod, ne instaliraj zavisnosti, ne kreiraj novu aplikaciju i ne izvršavaj migracije.
- Ne pristupaj produkcionom serveru, bazi, dokumentima, korisničkim nalozima ili spoljnim servisima. Ne koristi produkcione tajne. Ako uočiš tajne ili lične podatke, ne kopiraj ih u dokumentaciju; prijavi samo vrstu i lokaciju bez vrednosti i zatraži sanitizaciju.
- Piši rezultate samo u `docs/`. Sačekaj izričito odobrenje pre implementacije.
- Svaki nalaz potkrepi relativnom putanjom i brojem linije gde je moguće. Razdvoji potvrđene činjenice, pretpostavke i predloge. Ne izmišljaj nepoznatu šemu baze ili funkcionalnosti. Evidentiraj šta nije pregledano i zašto.

## 3. Obavezni tehnološki izbor
- Backend: Java, Spring Boot, Spring Security.
- Frontend: Angular, TypeScript, standalone komponente, Angular Signals i RxJS prema potrebi.
- Preferirati Java 25 LTS ako su sve ključne zavisnosti kompatibilne; obrazložiti eventualni izbor druge podržane LTS verzije.
- REST API i OpenAPI; Maven kao početni izbor build sistema.
- Koristiti stabilne, podržane i kompatibilne verzije. Proveriti zvaničnu dokumentaciju pre zaključavanja verzija; ako nije dostupna, označiti proveru kao otvorenu.
- Kandidati, ne obaveze: Spring Data JPA/Hibernate, Flyway, PrimeNG, Tailwind CSS, Lucide, Apache ECharts, JUnit, Testcontainers, Playwright, Actuator, Docker Compose, Nginx, Cloudflare, GitHub Actions.
- Ne uvoditi React, Next.js, Node.js backend ili PHP u novu aplikaciju bez izričitog odobrenja. Node.js je prihvatljiv kao Angular build alat.

## 4. Analiza postojećeg sistema
Napravi inventar fajlova, ulaznih tačaka, ruta, modula, biblioteka, integracija, cron poslova (ako su vidljivi), obrazaca, validacija, poslovnih pravila, korisničkih uloga i dozvola. Prati tok od UI do PHP logike i SQL upita. Posebno proveri članove, HR, članarine, glasanje, projekte, događaje, mentorstvo, značke, kompanije, dokumente, obaveštenja i dodatne module. Ovi nazivi su kandidati iz ranijeg pregleda, ne potvrđena specifikacija. Napravi matricu funkcionalnosti: postojeće ponašanje, dokaz, uloge, zavisnosti, rizik, predlog zadržavanja/promene i kriterijumi prihvatanja. Identifikuj duplikate, neiskorišćene fajlove i tehnički dug bez automatskog uklanjanja.

Poznato iz konfiguracije servera: Nginx, PHP-FPM 7.4, web root `/var/www/portal.bestnis.rs`, dokumenti preko aliasa `/srv/portal-files/dokumenti/`. Lokalni `.git` nije pronađen. Ove informacije nisu dokaz sadržaja baze ili svih produkcionih servisa.

## 5. Baza podataka i granice modula
- Rekonstruiši logički model iz SQL upita i eventualnih sanitizovanih DDL fajlova. Popiši tabele, kolone, tipove (ako dokazivi), veze, ključeve, ograničenja, indekse, transakcije, istoriju i vlasništvo nad podacima. Napravi ER dijagram u Mermaid formatu.
- Utvrdi postojeći DBMS samo na osnovu dostupnih dokaza; ako nedostaje šema, traži sanitizovani schema-only export, nikada produkcione redove ili lozinke.
- Uporedi PostgreSQL i zadržavanje postojećeg DBMS-a (npr. MariaDB ako je potvrđena), uključujući migraciju, transakcije, pretragu, održavanje i kompatibilnost.
- Uporedi jednu bazu/jednu šemu, jednu bazu/više šema i više nezavisnih baza. Razmotri odvojene baze za identitet ili audit samo ako postoje opravdani zahtevi izolacije. Objasni integritet, transakcije preko modula, backup, restore, pristupne privilegije, troškove i složenost.
- Predloži minimalnu održivu arhitekturu i kriterijume za buduće razdvajanje. Jedna relaciona baza je polazna hipoteza, ne konačna odluka.
- Definiši strategiju migracije, mapiranje starog i novog modela, proveru integriteta i rollback. Koristi sintetičke testne podatke.

## 6. Dokumenti i skladištenje fajlova
- Identifikuj kategorije fajlova, upload/download tokove, metapodatke, vlasništvo, dozvole, veličine i zavisnosti od lokalnih putanja. Razlikuj javne resurse od privatnih dokumenata i fotografija.
- Uporedi lokalni disk sa namenskim volume-om, S3-kompatibilno skladište (npr. MinIO ili drugi podržani servis), upravljani S3/Cloudflare R2 i DB BLOB samo za opravdane slučajeve. Proveri aktuelnu podršku/licence kandidata pre preporuke.
- Razmotri trošak, dostupnost, rezidentnost podataka, enkripciju, backup, verzionisanje, kvote, prenosivost, konzistentnost metapodataka i oporavak. Ne pretpostavljaj da je object storage obavezan.
- Predloži model metapodataka u bazi, privatni storage, proveru autorizacije pri svakom pristupu, kratkotrajne potpisane URL-ove ako su opravdani, validaciju tipa i veličine, zaštitu od path traversal, karantin i skeniranje upload-a, bezbedno brisanje i retention.
- Definiši migraciju postojećih dokumenata i fotografija uz proveru checksum-a i prava pristupa. Ne kopiraj stvarne dokumente u razvojno okruženje.

## 7. Bezbednost i privatnost
Bezbednost je primarni kriterijum. Koristi OWASP ASVS kao osnovu za proverljive zahteve i predloži odgovarajući nivo. Napravi threat model sa granicama poverenja, rizicima i merama.
- Uporedi Spring Security sa lokalnim identitetom i OIDC/Keycloak pristupom. Razmotri Passkeys/WebAuthn, MFA/TOTP, oporavak naloga, deaktivaciju članova i opoziv sesija.
- Za interni portal na istom origin-u razmotri server-side sesije sa Secure/HttpOnly/SameSite cookies i CSRF zaštitom; obrazloži JWT samo ako postoji potreba. Ne skladišti dugotrajne pristupne tokene u localStorage.
- RBAC i objektna autorizacija na backendu za svaki resurs; deny-by-default, least privilege. Angular guards nisu bezbednosna granica.
- Validacija ulaza, parametrizovani upiti, bezbedno renderovanje, CSP, kontrolisan CORS, rate limiting, zaštita od brute force, bezbedni upload-i i tajne van repozitorijuma. Ne uvodi sopstvenu kriptografiju. Argon2id ili odgovarajuće podržano heširanje ako aplikacija čuva lozinke.
- Audit log sa kontrolom pristupa, integritetom i retention politikom; bez lozinki, tokena ili nepotrebnih ličnih podataka u logovima. Posebno analiziraj privatnost glasanja i finansija.
- Definiši testove autorizacije, izolacije podataka, CSRF, XSS, SQL injection, upload i sesija; SCA/SAST, skeniranje kontejnera, SBOM i redovne nadogradnje.
- Razmotri primenljive obaveze zaštite ličnih podataka u Srbiji i GDPR gde je primenljiv; pravne nepoznanice označi za stručnu proveru.

## 8. Arhitektura i infrastruktura
Polazni kandidat je modularni monolit: Angular SPA i Spring Boot API iza istog Nginx origin-a (`/api`), uz jasne granice poslovnih modula. Uporedi sa izdvojenim servisima samo gde postoji merljiva potreba. Predloži pakete po funkcionalnosti, API ugovore, transakcione granice i zavisnosti. Izradi Mermaid C4 kontekst i container dijagrame, deployment i tok autentifikacije/dokumenata.
Proceni da li su Redis, message broker, background worker, poseban search engine, Keycloak ili object storage stvarno potrebni. Za svaki navedi jednostavniju alternativu i prag za uvođenje. Predvidi dev/test/staging/prod, privatne mreže, neizložene DB portove, TLS, secret management, health checks, monitoring, strukturisane logove, backup i testiran restore. Proceni resurse i troškove uz jasno navedene pretpostavke; ne pretpostavljaj slobodan kapacitet postojećeg VPS-a. Ne menjaj Cloudflare, Nginx ili postojeće servise.

## 9. UI/UX i nove funkcionalnosti
Moderan enterprise/SaaS portal sa BEST vizuelnim identitetom (boje i logo potvrditi), jasnom tipografijom, responzivnim rasporedom, svetlom/tamnom temom, pristupačnošću WCAG 2.2 AA kao ciljem, tastaturnom navigacijom i reduced-motion podrškom. Predloži PrimeNG i Tailwind uz obrazloženje, dosledan design system, dashboard, navigaciju prema ulozi, globalnu pretragu, filtere, tabele, kalendar, obaveštenja, prazna/loading/error stanja. Animacije treba da budu korisne i nenametljive.
Predloži unapređenja po modulima (npr. Kanban, onboarding, CRM, verzionisanje dokumenata, izveštaji, PWA, integracije). Razvrstaj na MVP, kasnije i opcionalno; ne predstavljaj predloge kao postojeće funkcije. AI funkcije samo kao opcioni predlog uz privatnost i autorizaciju.

## 10. Dokumentacija koju treba izraditi
- `docs/00_EXECUTIVE_SUMMARY.md` — sažetak, glavne odluke, rizici.
- `docs/01_LEGACY_ANALYSIS.md` — inventar i dokazani tokovi.
- `docs/02_REQUIREMENTS.md` — matrica funkcija i kriterijumi prihvatanja.
- `docs/03_ROLES_AND_PERMISSIONS.md` — matrica dozvola i izolacije.
- `docs/04_DATABASE.md` — ERD, opcije baza/šema, migracija.
- `docs/05_FILE_STORAGE.md` — dokumenti, opcije skladišta, migracija.
- `docs/06_SECURITY.md` — threat model, ASVS zahtevi, testovi.
- `docs/07_ARCHITECTURE.md` — dijagrami, moduli, API, ADR predlozi.
- `docs/08_UI_UX.md` — design system, ekrani, nove funkcije.
- `docs/09_INFRASTRUCTURE.md` — deployment, resursi, monitoring, backup.
- `docs/10_MIGRATION_AND_TESTING.md` — faze, testovi, rollback, prihvatanje.
- `docs/11_ROADMAP.md` — prioriteti, zavisnosti i faze implementacije.
- `docs/12_OPEN_QUESTIONS.md` — nepoznanice i pitanja za vlasnika sistema.
Za ključne odluke prikaži opcije, prednosti/mane, preporuku, dokaze, pretpostavke i posledice. Prioriteti su bezbednost, održavanje, UX, integritet podataka i operativna jednostavnost. Ne zaključavaj otvorene odluke bez odobrenja.

## 11. Završetak faze
Na srpskom jeziku (latinica) predstavi sažetak nalaza, preporučenu arhitekturu, alternativne opcije, nepoznanice i konkretna pitanja za odobrenje. Tehnički identifikatori mogu biti na engleskom. Predloži strukturu budućeg monorepo-a (`backend/`, `frontend/`, `infrastructure/`, `docs/`, `scripts/`), ali je još ne kreiraj. Ne započinji implementaciju dok korisnik ne odobri arhitekturu i obim MVP-a.
