# BEST Niš portal — predaja novoj sesiji

Poslednja provera: **13. decembar 2026, Europe/Belgrade**. Radni direktorijum: `C:\Dev\BEST\portal.bestnis.rs`. Dokument opisuje stvarne fajlove, ranije rezultate provera i otvorene zadatke; nije tvrdnja da je portal spreman za produkciju.

**Aktuelna predaja: odeljak 14.** MVP centra neformalnih anketa završen. Angular build prolazi; Maven full suite 32/32 uspešan na H2; V1–V8 uključujući V8 uspešno primenjene. OpenAPI YAML parsiran. Browser smoke i PostgreSQL lokalna provera ostaju otvoreni; tajno glasanje i formalne odluke nisu deo ovog MVP-a.

**Dopuna 13.12.2026 — početak centra za glasanja:** korisnik je zatražio da se krene sa sledećom funkcionalnošću. Pregledani su `AGENTS.md`, ovaj handoff, `docs/13_CLANSTVO_I_SKUPSTINA.md`, `14_GLASANJA_I_SSO.md`, `17_PRIJEM_CLANOVA_I_NALOZI.md`, `24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md`, `25_IDENTITET_NALOZI_I_IZVEDENA_PRAVA.md` i postojeći security/API obrasci. Nema izmena aplikacije ni novih ruta. Vlasnik je potvrdio pravilo za sve postupke: jedna osoba = jedan glas, bez obzira na broj mandata ili preklapanje grupa. Prosta većina se računa kao floor(N / 2) + 1 nad brojem jedinstvenih podobnih birača (npr. 6 članova IO -> 4 glasa; 7 pozicija ne menja broj birača). Poverljivi sistem tajnih listića ostaje zasebna bezbednosna granica; UI-only skrivanje nije tajno glasanje. Sledeće: implementirati centar anketa i formalnih postupaka sa ovim brojanjem; formalnu tajnu kutiju ne aktivirati dok se ne implementira i prihvati odobreni model. HR/IO prijemna glasanja traže zasebno povezivanje toka i odobrene pragove.

### Centar za glasanja — implementacija izmenjena, provera čeka oslobađanje Maven lock-a

- Izmenjeni fajlovi: `backend/src/main/java/rs/bestnis/portal/polls/PollController.java`, `PollService.java`; `backend/src/test/java/rs/bestnis/portal/polls/PollFlowTest.java`; `frontend/src/app/portal-api.ts`, `polls.component.html`; `docs/openapi/polls.yaml`. V8 migracija nije menjana.
- Rute: GET/POST `/api/v1/polls`, GET `/api/v1/polls/{id}`, POST `/{id}/open`, `/{id}/vote`, `/{id}/close`, `/{id}/cancel`. Nove rute nisu dodate.
- Pravilo: jedna osoba = jedan glas bez obzira na mandate/grupe. Većinski prag računa se kao `floor(N/2)+1` od broja jedinstvenih podobnih birača (6 -> 4; 7 -> 4), sada se vraća u `majorityThreshold` i prikazuje u UI-ju dok je otvoreno i po zatvaranju. To je prag ankete, ne formalno usvajanje odluke.
- Otvaranje zamrzava deduplikovan birački skup. ALL_MEMBERS, PERSON, BOARD i DEPARTMENT obuhvataju samo povezane naloge kategorija YOUNG/REGULAR; ALUMNI/HONORARY nisu aktivni birači kroz ta pravila. Test fixture dodaje dva aktivna IO mandata i publiku sa preklopom grupa, očekujući jednog birača.
- Kreiranje/otvaranje/zatvaranje/otkazivanje ograničeno je na HR/IO/NO/SECRETARY; pregled/glasanje imaju class-level MEMBER i upravljačke uloge.
- OpenAPI opisuje uloge, `majorityThreshold` i min izbora 1. Treba parsirati YAML nakon oslobađanja build testa.
- Validacija pitanja zahteva neprazne/jedinstvene opcije nakon trimovanja, min izbora >= 1 i opseg unutar broja opcija.
- Provera: Angular `npm run build` uspešan (365.99 kB raw). Backend `mvnw` i direktni lokalni Maven, uključujući offline pokretanje sa lokalnim repo-om, ostali su bez izlaza duže od 30 s. U `backend/.m2repo/.locks` postoji `artifact~org.springframework.boot~spring-boot-starter-parent~pom~4.2.0.lock`; Maven home je prisutan i dependency parent POM postoji u `backend/.local/m2`, ali lock blokira i te pokušaje. Procesi su prekinuti bez menjanja ili brisanja cache/lock fajla. Backend compile/test, V8 migracija i YAML parsing nisu potvrđeni.
- Sledeće: sačekati oslobađanje Maven artifact lock-a; zatim `mvn -o -Dmaven.repo.local=.local/m2/repository -Dtest=PollFlowTest test`, parsirati OpenAPI i pokrenuti ceo backend suite na H2. Ne prelaziti na drugi modul dok provere ne prođu.
- Ograničenja: anketa nije tajno glasanje, nema formalnog ishoda/usvajanja, i ne sme se koristiti za formalne odluke. Prag je prema ranijem dogovoru zasnovan na ukupnom zamrznutom podobnom biračkom skupu. HR/IO prijemni tokovi i tajna kutija ostaju van iteracije.
## 1. Ovlašćenje i granice rada

- Trajni način rada je dodat u `AGENTS.md`, odeljak 0: prvo čitanje ovog handoff-a, jedna funkcionalnost od kraja do kraja i neposredno ažuriranje handoff-a po završetku. Izmenjeni fajlovi ove dopune: `AGENTS.md`, `HANDOFF.md`; nema novih API ruta niti izmena aplikacije. Provera je pregled sadržaja. Sledeći zadatak ostaje završna provera frontend redizajna iz odeljka 8.
- Pročitati ceo `AGENTS.md`. Njegova odredba „isključivo analiza“ je ranija faza: korisnik je kasnije izričito odobrio implementaciju i izabrao Java 27 i Maven. Ne tražiti ponovo već dato odobrenje.
- Poslednji zahtev odobrio je povezivanje identiteta člana sa nalogom i izvedenim pravima. Taj zadatak je aktivan; izričito je prihvaćen Keycloak/OIDC login uz redirect dugme. Ne postavljati ili menjati produkcioni Keycloak realm bez IT podešavanja.
- Korisnik je prvo tražio PrimeNG Aura i Tailwind, zatim izričito tražio zamenu PrimeNG-a kada je utvrđen obavezan licencni ključ. Važeći izbor: **Tailwind CSS + postojeće Angular komponente + `@lucide/angular`**, bez PrimeNG-a i PrimeIcons-a.
- Ne menjati niti pokretati `legacy/`; ne koristiti produkciju, stvarne naloge, dokumente ili tajne. Sintetički lokalni podaci su dozvoljeni.
- Ne postavljati Keycloak niti Google integraciju sada. Ne slati poruke/mejlove. Ne započinjati zasebne departmanske aplikacije.
- **Git provera:** `git status --short` iz korena vraća `fatal: not a git repository (or any of the parent directories): .git`. Ne postoji pouzdan Git diff/status ove radne kopije. Git repozitorijum nije inicijalizovan tokom ovog rada.

## 2. Šta je završeno — backend

Osnova putanja ispod je `backend/src/main/java/rs/bestnis/portal/`.

| Fajlovi | Stvarno implementirano |
| --- | --- |
| `PortalApplication.java`, `backend/pom.xml`, `backend/mvnw.cmd`, `backend/.mvn/wrapper/maven-wrapper.properties` | Spring Boot 4.2.0, Java 27, Spring Security, Spring JDBC, validacija, Flyway; Maven Wrapper 3.3.4 / Maven 3.10.3. Koristi se `JdbcClient`, ne JPA. |
| `admissions/Admission.java`, `AdmissionController.java`, `AdmissionService.java` | Evidencija kandidata, HR odluke za obzervera i predlog mladog člana, potvrda IO, upis sekretara. Prijem, knjiga članova i istorija nastaju atomarno. Odluke se beleže uz reference; ovo nije sistem stvarnog glasanja. |
| `admissions/ApiErrors.java` | Zajedničko rukovanje validacijom i greškama, uključujući ProblemDetail za poslovne konflikte. |
| `members/Member.java`, `MemberController.java`, `MemberService.java` | Knjiga članova, četiri kategorije, paginacija, pretraga sa Unicode ključevima, kontakt ispravke, promene kategorije i istorija. Optimistička verzija zapisa. |
| `organization/OrganizationController.java`, `OrganizationService.java`, `OrganizationPolicy.java` | IO/NO mandati, departmanske dodele, prestanak i poništavanje pogrešnog upisa, istorija sa snimkom perioda. Provera nadležnog potpredsednika, preklapanja, kategorije i međusobno isključivih mandata. Zajednička DB brava sa promenama kategorije. |
| `security/DevelopmentSecurityConfiguration.java` | Lokalni razvojni korisnici `hr`, `io`, `sekretar`, `no`, BCrypt samo u memoriji; sesije, CSRF, autorizacija na kontrolerima. |
| `security/SecurityConfiguration.java` | Izvan `dev` profila poslovne rute su deny-all; otvoren samo status. Produkciona prijava još nije implementirana. |
| `security/SessionController.java`, `status/StatusController.java` | Stanje sesije, CSRF token i status aplikacije. Login/logout obrađuju Spring Security filteri. |

### API rute koje treba sačuvati

Sve poslovne putanje imaju prefiks `/api/v1`:

| Metod | Putanja |
| --- | --- |
| GET | `/status`, `/session`, `/session/csrf` |
| POST | `/session/login` (form-urlencoded), `/session/logout` |
| GET, POST | `/admissions` |
| GET | `/admissions/{id}/history` |
| POST | `/admissions/{id}/hr-decision`, `/io-decision`, `/registration` |
| GET | `/members?search=&category=&page=`, `/members/{id}`, `/members/{id}/history` |
| PUT | `/members/{id}` |
| POST | `/members/{id}/category` |
| GET | `/organization/positions`, `/organization/heads?department=HR&on=YYYY-MM-DD` |
| GET | `/members/{id}/organization` |
| POST | `/members/{id}/mandates`, `/members/{id}/departments` |
| POST | `/organization/mandates/{id}/end`, `/organization/mandates/{id}/void` |
| POST | `/organization/departments/{id}/end`, `/organization/departments/{id}/void` |

Skraćeni admission sufiksi u tabeli pripadaju putanji `/admissions/{id}`. Tačni JSON ugovori su u `docs/openapi/admissions.yaml`, `members.yaml`, `organization.yaml` i record tipovima kontrolera. Ta tri YAML fajla su ranije parsirana; nije izvedena potpuna validacija celog OpenAPI grafa spoljnim validatorom.

Knjigu članova i organizaciju čitaju HR/IO/NO/SECRETARY, izmene člana i organizacije obavlja SECRETARY. Koraci prijema imaju zasebne uloge. Stvarni članski identifikator još nije povezan sa prijavljenim nalogom: mandat sam po sebi ne dodeljuje ovlašćenje nalogu.

## 3. Baza i migracije

Jedna relaciona baza za sada; nema Redis-a, message broker-a ni izdvojenih poslovnih servisa. Lokalni razvoj: PostgreSQL **18.7**, adresa `127.0.0.1:55432`, korisnik `portal_local`, baze `portal_dev` i strogo odvojena `portal_test`. To nije produkciona instalacija.

| Fajl | Sadržaj |
| --- | --- |
| `backend/src/main/resources/db/migration/V1__admission_records.sql` | `admission`, `admission_event`, `member_registration` |
| `.../V2__member_book.sql` | `portal_member`, `member_event`, prenos ranije lokalno upisanih članova |
| `backend/src/main/java/db/migration/V3__member_search_keys.java` | Java Flyway migracija Unicode ključeva pretrage; ne oslanjati se na locale PostgreSQL `lower()` za srpske dijakritike. |
| `.../V4__organization.sql` | `organization_guard`, `organization_position`, `organization_mandate`, `department_membership`, `organization_event` |

V1–V4 su ranije primenjene na lokalnim bazama. **Ne menjati već primenjene migracije; nove izmene kroz novu verziju.** Globalni red `organization_guard` zaključava se za organizacione izmene i kategoriju; svi budući pisci tih podataka moraju poštovati isti protokol. Preklapanja proverava aplikacija pod bravom, ne DB exclusion constraint.

`scripts/local-postgres.ps1 Start|Stop`: proverava checksum Zonky test binarnog paketa, pokreće lokalni klaster bez Windows servisa. `scripts/LocalDatabaseSetup.java`: kreira isključivo lokalne `portal_dev` i `portal_test`. `.gitignore` isključuje `backend/.local/`, `backend/target/`, `frontend/node_modules/`, `frontend/dist/`, `frontend/.angular/`, `.env`.

## 4. Šta je završeno — frontend i redizajn

| Fajl | Uloga / trenutno stanje |
| --- | --- |
| `frontend/src/main.ts` | Standalone `PortalComponent`, shell, bočna/mobilna navigacija, početne kartice, prijava/odjava, prazni moduli. Navigacija je signal `section`, **nema Angular Router ruta**. Lucide SVG ikone uvoze se pojedinačno kroz `LucideDynamicIcon`; nema PrimeNG providera. |
| `frontend/src/styles.css` | Tailwind v4 import, BEST `@theme` tokeni, shell, dashboard, CTA, prijava, responsive pravila, focus i reduced-motion. Formatiran kroz PostCSS. |
| `frontend/.postcssrc.json` | `@tailwindcss/postcss` integracija. Nema Tailwind v3 konfiguracije. |
| `frontend/package.json`, `package-lock.json` | Angular 22, TypeScript 6, Tailwind 4.3.5, PostCSS, `@lucide/angular` 1.91.0 (ISC). PrimeNG/PrimeUI/PrimeIcons uklonjeni iz direktnih i zaključanih zavisnosti. |
| `frontend/src/app/membership.component.ts` | Prebacivanje Knjiga članova / Prijem kandidata; pregled prema ulozi; nove svetloplave aktivne kartice. |
| `frontend/src/app/members.component.ts`, `.html` | Filteri, lista, profil, sekretarske forme, kategorije, istorija, ugnježden organizacioni pregled. |
| `frontend/src/app/admissions.component.ts`, `.html` | Postojeći prijem i odluke, novi vizuelni stil. |
| `frontend/src/app/admissions.component.css` | Zajednički stil formi, kartica, profila, filtera, bedževa, poruka i istorije; koriste ga i members i organization komponente. |
| `frontend/src/app/member-organization.component.ts`, `.html`, `.css` | Mandati, departmani, reference, datum nadležnog potpredsednika, prestanak i poništavanje; postojeće poslovno ponašanje. |
| `frontend/src/app/portal-api.ts` | **Neizmenjen u redizajnu.** HTTP preko `fetch`, signal sesije, CSRF pre POST/PUT, obrada grešaka i DTO interfejsi. |
| `frontend/src/best-theme.ts` | **Obrisan** nakon korisnikovog zahteva za uklanjanje PrimeNG-a. Ne vraćati Aura preset. |

Paleta: plava `#1973BE`, hover/tamni naslovi `#144173`, svetloplava `#C8EBFA`, CTA narandžasta `#FAA519` sa tamnim tekstom, svetlonarandžasta `#FFF0BE`, zelena `#69CD28`, svetlozelena `#E6F0C3`, pozadina `#F8FAFC`, kartice bele sa 12px uglovima, običan tekst `#5A5A5A`. Naslovi Tahoma, tekst Verdana, sistemski fallback bez eksternog font servisa. Skup boja je izričito zadao korisnik, uz priložene slike vizuelnog identiteta.

`BEST.` u shell-u je trenutno tipografski natpis, **nije verifikovani zvanični vektorski logo**. Zvaničan logo tek treba bezbedno dodati kao lokalni asset. Događaji, Glasanja, Odluke i Dokumenti su još prazni prikazi; početne kartice jasno označavaju module u pripremi. Nema izmišljenih statistika ili aktivnosti.

## 5. Povezivanje, env i ugovori koje ne kvariti

- Angular dev server: `127.0.0.1:4200`; `frontend/proxy.conf.json` šalje `/api/**` na `http://127.0.0.1:8080`. Backend sluša na `127.0.0.1:8080`. Plan za produkciju je isti origin iza Nginx-a; deployment još nije urađen.
- Browser koristi session cookies i CSRF; nema JWT/localStorage autentifikacije. POST login je form-urlencoded. Uspešna prijava/odjava vraća 204. GET `/session` vraća `username` i `authorities` (`ROLE_*`).
- Podrazumevani backend cookie: HttpOnly, Secure, SameSite=Lax, timeout 20m. `dev` lokalno isključuje Secure zbog HTTP-a. Ne prenositi taj izuzetak u produkciju.
- `JAVA_HOME`: lokalno je korišćen `C:/Program Files/Java/jdk-27.0.1.1`.
- `SPRING_PROFILES_ACTIVE=dev`; `PORTAL_DEV_PASSWORD` mora imati najmanje 16 znakova i najviše 72 UTF-8 bajta. Lokalni nalozi dele tu eksplicitno unetu razvojnu lozinku. Ne upisivati lozinke u dokumentaciju.
- `PORTAL_DB_URL`, `PORTAL_DB_USER`, `PORTAL_DB_PASSWORD`: za `dev` podrazumevani URL je `jdbc:postgresql://127.0.0.1:55432/portal_dev`, korisnik `portal_local`; lozinka je obavezna env vrednost.
- `PORTAL_LOCAL_DB_PASSWORD`: lokalna skripta i priprema baza. Postojeći klaster zadržava ranije podešenu lozinku; nova env vrednost je ne menja automatski. Ne brisati klaster radi resetovanja.
- `dev,dev-h2`: opciona H2 file baza `backend/.local/portal`; koristi `PORTAL_DEV_PASSWORD` kao DB lozinku i zadržava raniju lozinku postojećeg fajla.
- `PORTAL_TEST_DB_PASSWORD`, `portal.test.db.url`, `portal.test.db.user`: izolovani PostgreSQL testovi. Test helper prihvata samo tačan PG URL `jdbc:postgresql://127.0.0.1:55432/portal_test`; testovi brišu aplikativne redove u toj test bazi. Nikada usmeravati na razvojnu ili produkcionu bazu.
- `portal-api.ts`: sačuvati `PortalSession`, `Admission`, `AdmissionEvent`, `MemberSummary`, `Member`, `MemberEvent`, `OrganizationPosition`, `OrganizationMandate`, `DepartmentMembership`, `DepartmentHead`, `OrganizationEvent`, `OrganizationProfile` i semantiku `version`.
- `Stage`: `APPLICANT | OBSERVER | IO_PENDING | READY_FOR_REGISTER | MEMBER | REJECTED`. `MemberCategory`: `YOUNG | REGULAR | ALUMNI | HONORARY`. Obzerver nije peta kategorija člana.
- ID-jevi su UUID stringovi; periodi ISO lokalni datumi, audit/registracija vremenske oznake. Organizacione dodele su poluotvorene: početak uključen, kraj je prvi dan bez dodele. Nema preciznosti za više sukcesivnih promena istog dana.

## 6. Potvrđena poslovna pravila i ograničenja implementacije

- IO ima sedam početnih pozicija: predsednik, sekretar, blagajnik i VP CR/PR/HR/IT. Jedna osoba može držati više različitih IO pozicija. NO ima tri mesta, jedna osoba najviše jedno istovremeno; IO i NO ne smeju da se preklapaju.
- Mandati se sada dodeljuju aktuelnom redovnom članu, najviše godinu dana, uz referencu odluke; istorijska podobnost pri migraciji zahteva poseban postupak.
- Departman prima mladog ili redovnog člana uz odgovarajući VP mandat koji važi na početku. Promena VP ne briše postojeće departmansko članstvo. HR članstvo samo po sebi **nije HR pravo glasa**.
- U ovoj fazi sekretar evidentira već donete odluke. Stvarni VP nalozi još ne upravljaju samostalno departmanima, a IO/HR nalozi ne predstavljaju izvedeni sastav organa.
- HR birači zajedno sa VP HR odlučuju o sticanju HR prava glasa. To, HR glasanje o prijemu i naredna IO potvrda tek treba povezati sa stvarnim glasanjem.
- Univerzalno glasanje treba da podrži kategorije, IO/NO, departmane, CT i pojedinačne osobe, kombinovanje birača, više pitanja, jedan/više odgovora, javno/tajno, rokove i rezultate. Izraz „50% + 1“ mora dobiti preciznu osnovicu i pravilo za neparan broj birača; ne pretpostaviti univerzalnu većinu za sve postupke.
- Skupštinska biračka prava imaju redovni članovi. Predsedavajući može biti redovni ili počasni. Poseban model sednice/radnog predsedništva još ne postoji.
- Mentorstvo, alumni/počasni prelazi i ograničenje novih padawana potvrđeni su u razgovoru, ali modul mentorstva nije implementiran. Proveriti `docs/13_*`–`18_*` pre kodiranja.
- GO događaja bira Skupština, GO bira CT; GO i CT mogu biti mladi ili redovni. Još nije implementirano.
- FRator/PRator su nezavršene i nekorišćene legacy podaplikacije; buduće zasebne aplikacije. Departmanske CRM/Kanban aplikacije dolaze kasnije.

## 7. Provere i tačno mesto prekida

**Backend, ranije završeno:** `verify` na lokalnom PostgreSQL 18.7 i ukupno 19 uspešnih integracionih testova na PostgreSQL-u i H2. Postojeći `backend/target/surefire-reports/*.txt` trenutno potvrđuju 4 admission + 6 member + 9 organization testova, bez grešaka/padova/preskakanja. Ove testove nismo ponovo pokretali zbog vizuelnog redizajna. Backend ostaje neizmenjen.

**Frontend posle uklanjanja PrimeNG-a:** `npm run build` je uspešan 13.12.2026. Izlaz: main oko 238.96 kB, styles oko 17.18 kB, ukupno oko 256.13 kB, procenjeni prenos 59.16 kB. `npm install` za novu zavisnost prijavio je 0 poznatih ranjivosti. Nije rađena nova potpuna bezbednosna revizija.

**Servis je ostao isti:** SHA-256 `frontend/src/app/portal-api.ts` pre i posle redizajna je `2AE76CCCC0D689D14C6F8F264AFDCC6D28A030CF19592387684AC30DE8416CCA`.

**Browser provere pre zamene PrimeNG-a:** Edge/Playwright uspešno proverio prijavu, knjigu, profil, organizacionu istoriju, otvaranje kontakt forme, admission pregled, odjavu, fontove i odsustvo horizontalnog preliva na 390/768/1024 px; nije bilo page errors. To ne zamenjuje završnu proveru posle uklanjanja biblioteke.

**Tačka prekida / završni smoke:** Edge je posle prelaska na Lucide otvorio početnu stranicu i prijavu, sačuvao nove `best-redesign-desktop.png`, `best-redesign-login.png` i `best-redesign-mobile-login.png`, prijavio 0 licencnih obaveštenja, bez horizontalnog preliva na 390 px i bez page errors. Provera `svg[lucideIcon]` vratila je 0: Angular bound input ne mora ostati kao DOM atribut, pa taj selektor nije pouzdan dokaz odsustva ikona. **Otvorena provera:** CSS koristi isti atributski selektor za deo dimenzija SVG ikona; proveriti stvarni renderovani SVG i po potrebi koristiti eksplicitne klase. Ne tvrditi da su dimenzije svih ikona potvrđene. Poslednji snimci članstva/admissions još mogu predstavljati privremenu PrimeNG verziju sa licencnim obaveštenjem. Ne tvrditi da su svi snimci ažurirani.

Privremeni tool session ID u ovom chatu: Angular dev server `40547`; vizuelni smoke `51116` je završen. IDs se možda neće preneti u novi chat. Ne pretpostavljati da procesi ili backend/baza i dalje rade; proveriti lokalne portove. Postojeća skripta za UI proveru koristila je Edge i Playwright iz Codex runtime-a; projekat ne zavisi od te apsolutne putanje.

## 8. Sledeći konkretni koraci

1. Pročitati ovaj fajl i `AGENTS.md`, pregledati `frontend/src/main.ts`, `styles.css` i `package.json`. Potvrditi odsustvo PrimeNG/PrimeUI/PrimeIcons u `src`, package i lock fajlovima. Ne vraćati ih bez novog korisničkog zahteva.
2. Završiti browser proveru **nove Lucide verzije**: početna/prijava, SVG ikone, bez license notice-a, keyboard focus, horizontalni overflow 390/768/1024, smanjene animacije. Build je prošao; ponavljati ga samo ako se kod promeni.
3. Uz lokalni backend i sintetičke naloge ponoviti knjigu članova, admission prikaz, profile i forme (posebno datum/select/disabled dugmad nakon uklanjanja PrimeNG direktiva). Ne menjati poslovne podatke nepotrebno. Odvojeno proveriti NO read-only.
4. Osvežiti `docs/screenshots/best-redesign-*` za završni interfejs. `best-redesign-members.png`, `-members-mobile.png`, `-admissions.png` mogu biti zastareli. Po potrebi dodati kratku dokumentaciju dizajna i ažurirati `docs/21_IMPLEMENTATION_STATUS.md`; trenutno dokumentacija 00–23 prvenstveno prati poslovne module.
5. Zameniti tipografski BEST natpis zvaničnim lokalnim logoom kada je dostupan/proveren. Sada ne izmišljati logo. Razmotriti jasniju mobilnu navigaciju i dodatnu proveru kontrasta; nije rađena puna WCAG revizija.
6. Predati korisniku frontend na pregled. **Ne nastavljati poslovne module u okviru zahteva za dizajn/handoff.** Posle njegovog usmeravanja: poseban HR voting entitlement, stvarni identitet/prava, pa univerzalno glasanje sa preciznim tajnim modelom. Autentifikacija, MFA/passkeys, Argon2id, opoziv sesija i upload bezbednost nisu gotovi.

## 9. Komande i dokumentacija za nastavak

```powershell
# Iz frontend/ (postojeći lock obavezno sačuvati)
npm ci
npm run build
npm start

# Iz backend/; H2 integracioni testovi
$env:JAVA_HOME = 'C:/Program Files/Java/jdk-27.0.1.1'
.\mvnw.cmd verify

# Iz backend/; samo uz pripremljenu lokalnu portal_test bazu i lozinku u env
.\mvnw.cmd test '-Dportal.test.db.url=jdbc:postgresql://127.0.0.1:55432/portal_test' '-Dportal.test.db.user=portal_local'
```

Za kompletno lokalno podizanje i bezbedno unošenje env lozinki pratiti `docs/22_LOCAL_DEVELOPMENT.md`, ne prepisivati lozinke iz razgovora. Detalji implementacije: `docs/21_IMPLEMENTATION_STATUS.md`, `docs/23_MANDATI_I_DEPARTMANI_IMPLEMENTACIJA.md`. Arhitektura i analiza: `docs/00_*`–`12_*`, poslovna pojašnjenja: `13_*`–`20_*`, API ugovori: `docs/openapi/`. `docs/A_INVENTAR.md` i prateći inventari su ulaz u legacy analizu; njihovo postojanje nije dokaz da je nova aplikacija implementirala sve opisano.

## 10. Nastavak 13.12.2026 — provera redizajna u toku

- Korisnik je odobrio završnu proveru frontenda. Novo trajno uputstvo: posle svake izmene odmah ažurirati HANDOFF.md, pa nastaviti dalje.
- Izmenjeni `frontend/src/main.ts` i `frontend/src/styles.css`: četiri preostale PrimeIcons dekoracije zamenjene Lucide SVG ikonama; dimenzije koriste eksplicitnu klasu `portal-icon` umesto nepouzdanog DOM atributa. Backend i `portal-api.ts` nisu menjani; nema novih API ruta.
- `npm run build` uspešan: ukupno 252.53 kB, procenjeni prenos 58.64 kB. Browser validacija još nije završena; ne označavati redizajn kao potpuno proveren.
- Pri početku provere lokalni portovi nisu slušali. Pokrenut Angular dev server i postojeći backend JAR sa novom isključivo memorijskom H2 bazom za smoke proveru; postojeće baze se ne koriste. Razvojna lozinka je nasumična u memoriji procesa, bez zapisivanja vrednosti.
- Sledeće: browser provera početne/prijave, ikona i responsive prikaza, zatim članstva i NO pregleda ako je dostupna lokalna sesija. Prvi pokušaj importovanja Playwright-a kroz Node REPL nije uspeo; browser provera ostaje otvorena.
- Dodatna izmena `frontend/src/styles.css`: selektor strelica sada je `svg.portal-icon.nav-arrow`, uključujući mobilno skrivanje, da opšti stil SVG ikona ne nadjača dimenzije i responsive pravilo. Potrebna ponovljena provera/build nakon ove izmene.
- Browser je dostupan preko in-app browsera nakon isteka Edge pokušaja. Potvrđeni su renderovani SVG elementi (19px, dekorativni 56px), početna, prijava sekretara, prazna knjiga/prijem, disabled paginacija, odjava i odsustvo preliva na 390px. Konzola bez grešaka u tom prolazu. Prikazi sa profilima još nisu provereni jer je izolovana baza prazna.
- Backend je uspešno pokrenut tek izvan sandbox-a sa memorijskom bazom. Raniji pokušaj nije uspeo zbog zabrane loopback konekcije. Angular dodatni pokušaj prijavio je zauzet port; postojeći lokalni server je dostupan u browseru. Nijedna postojeća baza nije menjana.

- Osvežen `docs/screenshots/best-redesign-members.png`: završna Lucide verzija, sintetički član, NO pregled bez komandi za izmene.

- Osvežen `docs/screenshots/best-redesign-members-mobile.png` na 390px; nema horizontalnog preliva dokumenta, mobilne strelice su skrivene.

- Osvežen `docs/screenshots/best-redesign-mobile-login.png` za završni Lucide interfejs.

- Osvežen `docs/screenshots/best-redesign-login.png` na 1440px.

- Osvežen `docs/screenshots/best-redesign-desktop.png` na 1440px, uključujući Lucide dekoracije.

- Osvežen `docs/screenshots/best-redesign-admissions.png`: završni sintetički prijem sa HR/IO/upis istorijom, bez PrimeNG obaveštenja.

### Završetak ove funkcionalnosti — 13.12.2026.

- Završena ciljana provera frontend redizajna sa gore navedenim ograničenjima. Ovaj zapis ažurira ranije otvoreno stanje iz odeljaka 7–8; ne započinjati HR modul automatski u ovom frontend zadatku.
- Poslednja dokumentaciona izmena: `docs/21_IMPLEMENTATION_STATUS.md`, dodat završni QA rezultat i linkovi svih šest osveženih snimaka. Aplikativne izmene ostaju samo `frontend/src/main.ts` i `frontend/src/styles.css`. Nema novih/izmenjenih API ruta; backend nije menjan. SHA-256 `portal-api.ts` i dalje 2AE76CCCC0D689D14C6F8F264AFDCC6D28A030CF19592387684AC30DE8416CCA.
- Finalni `npm run build`: uspeh, 252.57 kB / procenjeni prenos 58.64 kB. Ciljana rg pretraga src/package/lock nema PrimeNG/PrimeUI/PrimeIcons ni starih pi oznaka.
- U in-app browseru prošli prijava/odjava HR, IO, sekretara i NO; ceo sintetički prijem do mladog člana i istorije; knjiga/profil, otvaranje kontakt/kategorijske forme, native select/date departmana. NO nema mutacione kontrole ni prijem. Disabled kontrole i tastaturni fokus provereni. Konzola bez error/warn poruka u završnoj proveri. Nema licencnog obaveštenja.
- Responsive: dokument bez horizontalnog preliva na stvarno očitanim širinama 390/768/1024px. Mobilne strelice skrivene; desktop strelice 13px. Snimci osveženi za svih šest `best-redesign-*` prikaza navedenih iznad.
- Ograničenja: reduced-motion CSS pregledan, bez browser emulacije; puna WCAG revizija nije rađena. Nisu ponavljani svi zapisi kontakata/kategorija/mandata niti backend testovi. Zvaničan logo ostaje opciona dopuna kada asset bude dostupan.
- Dalje: predati frontend korisniku na pregled; prva naredna poslovna funkcionalnost je posebna evidencija HR prava glasa, uz ciljano čitanje poslovnih dokumenata pre implementacije. Stvarni identitet/prava i univerzalno glasanje dolaze zatim.
- Po završetku ugašen backend proces ove smoke provere (session 71146); memorijska H2 baza i sintetički podaci su privremeni i ne prenose se u sledeću sesiju. Angular server na 4200 bio je prethodno postojeći proces, nije ga ugasio ovaj zadatak. Pri sledećem radu ponovo proveriti dostupnost servisa.

## 11. HR pravo glasa — početak sledeće funkcionalnosti 13.12.2026.

- Korisnik je odobrio nastavak na posebnu evidenciju HR prava glasa. Ciljano pročitani `docs/17_PRIJEM_CLANOVA_I_NALOZI.md`, `docs/18_DEPARTMANI_PROJEKTI_I_PRISTUP.md`, postojeći organization servis/kontroler/policy/V4 migracija, razvojna bezbednost, organization testovi i Angular organizacioni prikaz/API. Aplikativni kod još nije menjan; nema novih API ruta.
- Otvoren obavezan poslovni odgovor: `docs/18` izričito ostavlja nepotvrđenim uslove sticanja, trajanje i opoziv. Poslato async pitanje: da li sekretar evidentira već donetu odluku sa referencom; pravo je vezano za konkretnu HR dodelu i važi najduže dok ona traje; stiču ga mladi ili redovni članovi, uz dodatni uslov redovnog članstva za prijemna glasanja; stvarno glasanje dolazi kasnije. Korisnikov odgovor još nije stigao. Ne tretirati predložene detalje kao odobrene i ne implementirati zavisnu politiku do odgovora.
- Tehnički nalazi za nastavak: sve izmene organizacije/kategorije dele `organization_guard` bravu; periodi su poluotvoreni, postoji optimistički `version` i istorija. Nova evidencija mora ostati konzistentna pri prestanku/poništavanju HR dodele i pri konkurentnim promenama. Ne menjati V1–V4; novi model kroz V5. Test helper mora čistiti zavisne nove tabele pre `department_membership`.
- Ranije frontend ograničenje nad `portal-api.ts` odnosilo se na redizajn; novi odobreni poslovni zadatak uključuje backend/frontend/API po potrebi. Stvarni nalozi, formalno glasanje, Keycloak i produkcija ostaju van trenutnog zadatka.
- Sledeće nakon odgovora: dokumentovati potvrđeni model, implementirati jednu funkcionalnost od kraja do kraja, provere i ažuriranje handoff-a posle svake izmene. Nisu pokretani novi testovi jer nema aplikativnih izmena.

### Potvrda i implementacija u toku

- Korisnik je zatim izričito tražio nastavak implementacije predloženog modela. Prethodno pitanje više nije blokada: sekretar evidentira odluku sa referencom za mladog ili redovnog člana uz konkretnu HR dodelu; pravo važi najduže dok ta dodela traje. Za buduća prijemna glasanja dodatno važi redovno članstvo. Ovo je evidencija odluka, bez glasanja i prava naloga.
- Plan: posebne tabele sa V5 migracijom, servis sa zajedničkom organizacionom bravom i optimističkom verzijom, read-only status/istorija i sekretarske grant/end/void radnje; frontend unutar profila člana. Efektivno važenje računa se zajedno sa HR dodelom da prestanak/poništavanje dodele odmah ukloni važenje bez brisanja istorije prava.
- Funkcionalnost još nije završena; implementacija i provere slede.
- Backend početna implementacija: dodati `V5__hr_voting_entitlements.sql`, `organization/HrVotingService.java` i `HrVotingController.java`. Nova evidencija/istorija, vezivanje za HR dodelu, zajednička brava, zabrana preklapanja, verzija i efektivni status prema prestanku/poništavanju HR dodele. Nove rute: GET/POST `/api/v1/members/{id}/hr-voting`, POST `/api/v1/organization/hr-voting/{id}/end` i `/void`. Čitanje HR/IO/NO/SECRETARY, pisanje SECRETARY uz CSRF. Postojeća security putanja obuhvata te rute; nema nove uloge. Još nije kompajlirano/testirano, frontend i ugovor preostaju.
- Dodati `HrVotingFlowTest.java` (9 integracionih scenarija) i dopunjen `DatabaseIntegrationTest.clearRecords()` za nove zavisne tabele. Pokrivaju odvojeno pravo/kategoriju, HR vezu, granice perioda, duplikate, istoriju/verzije, prestanak/poništavanje HR-a, read/write uloge/CSRF/validaciju i konkurentne upise. Testovi još nisu pokrenuti; provera frontend-a i API dokumentacija preostaju.
- Frontend scaffold: Angular CLI generisao `frontend/src/app/member-hr-voting.ts`, `.html`, `.css`; komponenta još nije povezana ni implementirana. API rute ostaju prethodno navedene. Maven verify pokrenut van sandbox-a jer .m2 lock nije dostupan unutar njega; rezultat se čeka.
- Prvi Maven prolaz: V1–V5 uspešno primenjene u memorijskoj H2 bazi; 27/28 testova prošlo. Jedan novi test je pogrešno pokušao alumni prelaz uz ponovo otvorenu HR dodelu. Ispravljen samo test (`HrVotingFlowTest.java`) da prvo poništi ponovnu dodelu; postojeća poslovna zabrana ostaje. Provere se ponavljaju posle ispravke.
- Proširen `frontend/src/app/portal-api.ts` novim HR DTO/methods i implementirana logika `member-hr-voting.ts` (Signal Forms, statusi, grant/end/void i zaštita od zastarelih odgovora). Šablon/povezivanje i build još preostaju. Prethodni objedinjeni patch odbijen je pre pisanja; ovaj patch je primenjen.
- Implementirani `member-hr-voting.html/.css`, povezani u `member-organization.component.ts/.html`. Prikaz statusa/podobnosti, period/reference, grant/end/void i istorija nalaze se u profilu člana. Promena organizacionog profila osvežava HR prikaz; datum/forma ne dodeljuju pravo automatski. API rute iste kao u prethodnom zapisu; build/browser QA slede.
- Instaliran @angular/forms 22.3.3 za Signal Forms (usklađen sa postojećim Angularom); izmenjeni frontend/package.json/package-lock.json. Prethodni pokušaj u sandbox-u nije imao DNS pristup npm registru. Maven verify sada prolazi: 28 testova, bez padova/grešaka; frontend build/browser preostaju.
- Maven verify uspešan posle ispravke: 28 testova (9 novih HR), bez grešaka/padova/preskakanja, V5 primenjena na H2. Angular build takođe uspešan: 341.84 kB ukupno / 78.74 kB procenjeni prenos (Signal Forms dodaje Angular forms runtime). API ugovor/dokumentacija i browser QA još preostaju.
- Plan dodatne provere: nova potpuno odvojena PostgreSQL QA instanca u backend/.local sa postojećim test binarnim alatima, samo ako je port 55432 slobodan; postojeći postgres-data-18 i baze ne menjati. Za browser koristiti zasebnu memorijsku H2 bazu i sintetičke podatke.
- Dodati `docs/openapi/hr-voting.yaml`, `docs/24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md` i dopunjen `docs/18` potvrđenim ograničenim obimom. Opisani API, statusi, efektivno važenje, brava, verzije/istorija i otvorena pitanja stvarnog glasanja. Dokumentacija za sada jasno označava PostgreSQL/browser QA kao nedovršene.
- Kreiran zaseban sintetički PostgreSQL QA klaster: C:\Dev\BEST\portal.bestnis.rs\backend\.local\hr-voting-qa-pg-cab7e07f9ae448a3b8461d8d9165ecc8. Nije postojeći razvojni klaster. Testovi/pokretanje slede; tajna se ne beleži.
- Zasebni PostgreSQL QA klaster zaustavljen po proveri; postojeći razvojni klaster nije korišćen.
- Pripremljena dva sintetička člana i HR dodela preko lokalnog API-ja u novoj memorijskoj H2 bazi hr_voting_qa (browser smoke). Postojeće baze nisu korišćene. QA pravo još nije dodeljeno; proveriti UI.
- Prvi QA PostgreSQL pokušaj nije stigao do testova: test paket nema createdb.exe. Klaster je zaustavljen. Novi zaseban klaster C:\Dev\BEST\portal.bestnis.rs\backend\.local\hr-voting-qa-pg-629d7be0b05b4f648c4039d52fcc0f05 koristi postojeći JDBC setup umesto createdb; razvojni klaster se ne koristi.
- PostgreSQL QA verify exit code: 1. Izveštaje pregledati pre završne tvrdnje.
- Nova izdvojena PostgreSQL QA instanca zaustavljena posle testova. Postojeća baza nije korišćena.
- PostgreSQL 18.7: svih 28 testova prošlo, V5 primenjena. Završni verify repackage je pao jer je paralelni browser-QA backend držao JAR otvoren na Windows-u. Izdvojeni PG klaster je zaustavljen; backend QA zaustavljen radi čistog ponovnog pakovanja sa -DskipTests. Ne tvrditi još da je taj PG verify ceo prošao; testovi jesu.
- Stari Angular server 4200 nije osvežio novoinstalirani forms paket i prikazivao je overlay. Za QA pokrenut svež server 4201 bez promene proxy ugovora; 4200 nije menjan/gašen. Browser prijava zastala dok je JAR bio prepisan, pa se QA nastavlja posle ponovnog pakovanja/backend starta.
- QA backend znovu zapakovan uspešno (package -DskipTests), pokrenuta nova memorijska H2 baza i ponovo pripremljeni sintetički HR članovi/dodela. Browser provera se nastavlja na 4201; ne pokretati package preko aktivnog JAR-a.
- UI QA na 4201: sekretarski grant/end/void, nova odluka, istorija i statusi prošli. Mladi član sa pravom nije prijemno podoban; prelazak u REGULAR osvežava podobnost. Poništavanje HR dodele kroz postojeći UI odmah prikazuje nevažeće pravo. NO nema mutacione kontrole. Mobilni 390px bez horizontalnog preliva; browser konzola bez error/warn poruka.
- Završna mala izmena `member-hr-voting.html`: ispravljena gramatika statusa i duplirana tačka iza datuma, dodat eksplicitni aria-labelledby za HR select (opcije više nisu deo tekstualne oznake). Nema API promena. Potrebni završni build, provera nove oznake i snimci/dopuna dokumentacije.
- U izolovanoj memorijskoj QA bazi dodata nova HR dodela posle poništavanja stare. GET potvrđuje da se staro pravo nije prenelo (hasVotingRight=false). Nova dodela služi proveri ispravljenog select label-a i završnim snimcima.
- OpenAPI hr-voting.yaml uspešno parsiran SnakeYAML-om 2.7 i proverene sve lokalne $ref veze pomoću privremenog Java checker-a; ovo nije potpuna validacija spoljnim OpenAPI validatorom. Finalni Angular build uspešan: 343.26 kB / 78.98 kB prenos.

- Sačuvan docs/screenshots/hr-voting-desktop.png (vidljivi viewport; full-page capture je istekao). Potvrđena ispravljena HR select oznaka, nova odluka uz novu dodelu i odsustvo automatskog prenosa starog prava.

- Desktop HR snimak zamenjen kadrom same HR sekcije nakon skrolovanja (ne početni viewport knjige).

- Sačuvan docs/screenshots/hr-voting-mobile.png; završni 390px prikaz bez horizontalnog preliva dokumenta, tastaturni fokus dostupan.

## 12. Završena HR evidencija — predaja novom chatu

### Završeni obim i poslovna pravila

- Korisnik je odobrio i završena je **posebna evidencija HR prava glasa**, od backend-a do frontenda i provera. Pravo stiče mladi ili redovni član uz konkretnu neponištenu HR dodelu i odluku/referencu koju evidentira SECRETARY. HR departman i VP HR mandat sami ne dodeljuju to pravo. Za buduća prijemna glasanja dodatno je potrebna kategorija REGULAR.
- Grant period je unutar izabrane HR dodele; poluotvoreni periodi, bez preklapanja. Prestanak prava skraćuje period; poništavanje ispravlja pogrešan upis, čuvajući istoriju i verzije. Skraćenje/poništavanje HR dodele odmah utiče na efektivni status prava, bez prepisivanja izvorne odluke. Nova HR dodela zahteva novu odluku, stara prava se ne prenose.
- Prikaz statusa/podobnosti i istorije nalazi se u profilu člana. HR/IO/NO imaju pregled; SECRETARY i evidenciju/promene. Nema veze sa ovlašćenjima stvarnog naloga, automatskog ishoda ili predaje glasa.

### Izmenjeni i novi fajlovi

- Backend novi: `backend/src/main/resources/db/migration/V5__hr_voting_entitlements.sql`, `backend/src/main/java/rs/bestnis/portal/organization/HrVotingService.java`, `HrVotingController.java`. V1–V4 nisu menjane. Nema novih backend zavisnosti ni promena security konfiguracije; nove rute pokrivaju postojeći authenticated matcheri i method role guards. Svi pisci prava/dodela/kategorije koriste istu `organization_guard` bravu.
- Testovi: novi `backend/src/test/java/rs/bestnis/portal/organization/HrVotingFlowTest.java` (9 scenarija), izmenjen `backend/src/test/java/rs/bestnis/portal/DatabaseIntegrationTest.java` (čisti nove zavisne tabele prvo).
- Frontend novi: `frontend/src/app/member-hr-voting.ts`, `.html`, `.css` (Angular CLI scaffold + implementacija sa Signal Forms). Izmenjeni `member-organization.component.ts/.html` za ugnježden prikaz i `portal-api.ts` za nove DTO/metode. Ranija zabrana promene tog servisa odnosila se samo na redizajn; sada je opravdano izmenjen u odobrenom poslovnom zadatku.
- Dodata `@angular/forms` **22.3.3**, ista verzija kao postojeći Angular: `frontend/package.json`, `package-lock.json`. Nema PrimeNG-a.
- Dokumentacija: novi `docs/24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md`, `docs/openapi/hr-voting.yaml`; izmenjeni `docs/18_DEPARTMANI_PROJEKTI_I_PRISTUP.md`, `docs/21_IMPLEMENTATION_STATUS.md`, ovaj handoff. Novi sintetički snimci: `docs/screenshots/hr-voting-desktop.png`, `hr-voting-mobile.png` (viewport kadrovi HR sekcije; full-page capture nije uspeo).

### API ugovor

Sve putanje imaju `/api/v1` prefiks:

| Metod | Putanja | Uloge |
|---|---|---|
| GET | `/members/{id}/hr-voting` | HR / IO / NO / SECRETARY |
| POST | `/members/{id}/hr-voting` | SECRETARY + CSRF |
| POST | `/organization/hr-voting/{id}/end` | SECRETARY + CSRF |
| POST | `/organization/hr-voting/{id}/void` | SECRETARY + CSRF |

GET i uspešne promene vraćaju `HrVotingProfile`: `asOf`, `hasVotingRight`, `eligibleForAdmission`, `entitlements`, `history`. Grant prima `departmentMembershipId`, `startsOn`, opcioni `endsOn`, obavezni `reference` do 300 znakova. End/void zahtevaju `version` i referencu; end i datum. Statusi: ACTIVE/SCHEDULED/ENDED/VOIDED/MEMBERSHIP_VOIDED/OUTSIDE_MEMBERSHIP/INELIGIBLE_CATEGORY. `effectiveEndsOn` uzima raniji kraj prava i HR dodele. Ovo nije endpoint za birački spisak sa istorijskim presekom.

### Završne provere

- H2: Maven `verify` uspešan, **28/28 testova** (4 admission + 6 member + 9 organization + 9 HR), bez grešaka/padova/preskakanja.
- PostgreSQL **18.7**: istih **28/28 testova uspešno** u novom izdvojenom QA klasteru i `portal_test` bazi. Postojeći `backend/.local/postgres-data-18` i njegove baze nisu korišćeni/menjani. V1–V5 primenjene na QA bazama. Dve izdvojene QA putanje iz prethodnih zapisa su zaustavljene; ne pokretati ih kao razvojnu bazu i ne očekivati sačuvanu lozinku.
- Završni PostgreSQL `verify` repackage bio je blokiran otvorenim JAR-om browser-QA procesa na Windows-u. Nakon gašenja tog procesa **`mvnw.cmd package -DskipTests` uspešan**. PostgreSQL testovi su već bili prošli, nisu ponavljani. Ne pokretati package nad aktivnim JAR procesom.
- Finalni Angular `npm run build` uspešan: **343.26 kB**, procenjeni prenos **78.98 kB**. Instalacija forms prijavila 0 poznatih ranjivosti; nije puna bezbednosna revizija.
- Browser na 4201 uz svežu memorijsku H2 bazu: početno odsustvo prava, grant/end/void, nova odluka, istorija, mladi naspram redovnog člana, osvežavanje posle promene kategorije, gubitak važenja pri poništavanju HR dodele, ponovni HR ulazak bez prenosa prava, nova odluka uz novu dodelu, NO bez komandi izmene. Eksplicitna HR select oznaka i tastaturni fokus provereni. Na **390px nema horizontalnog preliva**; konzola završnog prolaza bez error/warn poruka. Nije puna WCAG revizija.
- `docs/openapi/hr-voting.yaml` parsiran SnakeYAML-om 2.7; svih **21 lokalnih $ref** razrešeno. Nije puna validacija spoljnim OpenAPI validatorom.

### Šta nije deo završene funkcionalnosti i šta raditi sledeće

- Nema stvarnog glasanja o sticanju/opozivu HR prava niti glasanja o prijemu; ne tvrditi da je sav HR modul/glasački sistem implementiran. Sekretar beleži već donete odluke. Tačna većina, prvo formiranje biračkog skupa, otvaranje postupka, tajnost i istorijski zaključani birački spiskovi ostaju narednom modulu glasanja.
- Sledeća funkcionalnost po dosadašnjem redosledu je **univerzalni centar za glasanja**, nakon završetka i provere naloga/identiteta. Lokalna implementacija naloga je sada završena; staging OIDC provera je operativni korak za IT.
- U ovom chatu se sledeća funkcionalnost ne započinje. Nema poznatog otvorenog baga u završenoj HR evidenciji; ograničenja su navedena gore i u docs/24. Logo, puna WCAG revizija i produkciona autentifikacija nisu završeni ovim radom.
- Završno čišćenje: zaustavljeni QA backend (session 23816) i novi Angular QA server na 4201 (session 75405). Memorijska H2 baza/sintetički QA podaci više nisu aktivni. Prethodni server 4200 nije gašen. Pri novom chatu proveriti portove umesto pretpostavke da servisi rade; koristiti docs/22 i sopstvene lokalne env vrednosti. Nikakve lozinke ne prepisivati iz QA komandi.

## 13. Povezivanje naloga člana — implementacija završena, staging čeka IT

### Korisnički pravac i izvedene izmene

- Korisnik je odobrio ovu funkcionalnost i precizirao da prijava ide preko Keycloak-a. Prijavni ekran u OIDC profilu sada predviđa dugme „Prijavi se preko BEST naloga“ koje pokreće `/oauth2/authorization/keycloak`, a zatim povratak u Angular portal. Lokalna lozinka ostaje samo za `dev` profil.
- V6 dodaje jedinstvenu mapu `(issuer, subject) ↔ member_id` i audit povezivanja/ukidanja. V7 dodaje jednokratnu aktivacionu pozivnicu sa SHA-256 sažetkom, 72-časovnim rokom i jednokratnim preuzimanjem preko autentifikovanog OIDC identiteta. Sekretar može kreirati pozivnicu i raskinuti vezu. E-mail se ne koristi kao dokaz identiteta.
- Izvedene role se računaju pri svakom zahtevu iz kategorije, važećeg HR članstva/prava, IO/NO mandata i funkcije sekretara/VP IT. Kod povezanog naloga zamenjuju razvojne role. OIDC Authorization Code klijent je konfigurisan kroz env promenljive, bez upisanih realm podataka ili tajni.
- Dokumentacija: `docs/25_IDENTITET_NALOZI_I_IZVEDENA_PRAVA.md`; API opis: `docs/openapi/member-account-link.yaml`.

### Izmenjeni fajlovi i rute

- Backend: V6/V7 migracije; `accounts/AccountLinkService.java`, `AccountLinkController.java`, `MemberAccountClaimController.java`, `LinkedAccountAuthorityFilter.java`; `security/OidcSecurityConfiguration.java`, `SessionController.java`, `DevelopmentSecurityConfiguration.java`, `SecurityConfiguration.java`; `application.properties`, `application-oidc.properties`, `pom.xml` (OAuth2 client starter).
- Frontend: `main.ts` (OIDC redirect dugme i claim ekran), `portal-api.ts` (login mode, claim i session API), `members.component.ts/.html` (pozivnice i ukidanje veze).
- Testovi: `AccountLinkFlowTest.java`, promenjen `DatabaseIntegrationTest.java` da briše invite/link zavisne redove.
- Nove rute: `GET /session/login-mode`; `POST /session/member-link/claim`; `GET /members/{id}/account-link`; `POST /members/{id}/account-link/invitation`; `DELETE /members/{id}/account-link`.

### Provere i preostalo

- Angular `npm run build` je uspešan posle poslednje izmene početnog login-mode stanja; bundle 349.34 kB, procenjeni prenos 80.40 kB.
- Maven `test` prolazi na H2: **30/30**, Flyway V1–V7 uspešno primenjene. U dva nova scenarija provereni su claim i replay pozivnice, jedinstvenost identiteta, izvedena HR prava, nedozvoljeni pristup i raskid veze uz audit.
- Novi OpenAPI YAML parsiran je SnakeYAML-om 2.7; 4 putanje. Nije puna OpenAPI validacija. Izolovani PostgreSQL testovi nisu pokrenuti.
- Keycloak nije pokrenut niti kontaktiran. OIDC profil čeka stvarne `PORTAL_OIDC_ISSUER`, `PORTAL_OIDC_CLIENT_ID`, `PORTAL_OIDC_CLIENT_SECRET` i eventualni `PORTAL_OIDC_REDIRECT_URI`; od IT-a još tražiti/utvrditi realm, redirect, čuvanje tajne, operatera IdP-a, isključenje korisnika i federisanu odjavu.
- Ograničenje: lokalni issuer za development je `dev`; OIDC claim endpoint namerno prihvata samo `OidcUser`. Pozivnica se prikazuje jednom u UI i mora biti dostavljena članu bezbednim putem. Nema automatskog slanja mejla.
- Lokalna implementacija i H2 testovi su završeni. OIDC staging proveru čeka dostupnost IT realm/client podešavanja. Sledeći razvojni modul je univerzalni centar za glasanja.

## 14. Centar anketa — MVP neformalnih anketa završen 13.12.2026.

Ovaj odeljak nadjačava ranije zabeleženo stanje „prva iteracija nedovršena“. Završeni su kod, Angular build, backend testovi na H2, Flyway V8 i OpenAPI parsiranje. MVP je namenjen **neformalnim anketama**. Formalne odluke, HR/IO prijem i tajno glasanje ostaju odvojene funkcionalnosti.

- Izmenjeni fajlovi: `backend/src/main/resources/db/migration/V8__polls.sql`; `backend/src/main/java/rs/bestnis/portal/polls/PollController.java`, `PollService.java`; `backend/src/test/java/rs/bestnis/portal/polls/PollFlowTest.java`; `frontend/src/app/portal-api.ts`, `polls.component.ts`, `.html`, `.css`, `frontend/src/main.ts`; `docs/openapi/polls.yaml`, `docs/26_CENTAR_ANKETA_IMPLEMENTACIJA.md`, dopuna `docs/14_GLASANJA_I_SSO.md`, ovaj handoff. Security development matcher je već obuhvatao polls rute.
- API rute: `GET/POST /api/v1/polls`, `GET /api/v1/polls/{id}`, `POST /api/v1/polls/{id}/open`, `/vote`, `/close`, `/cancel`. Članovi i odgovarajuće upravljačke uloge mogu da pristupe; kreiranje i upravljanje ograničeni su na HR/IO/NO/SECRETARY, a glasanje na birače iz preseka. Servis proverava vlasništvo i dopuštene izuzetke.
- Tok: nacrt sa više pitanja/opcija, rok, biračke grupe, zamrznut skup, jedan listić po članu, rezultate objavljuje zatvaranje. Kombinovane grupe/mandati se deduplikuju po UUID-u člana. `ALL_MEMBERS`, `PERSON`, `BOARD` i `DEPARTMENT` uključuju samo povezane YOUNG/REGULAR članove; CATEGORY može ciljano obuhvatiti YOUNG/REGULAR/ALUMNI/HONORARY. Identitet se mapira `issuer + subject`.
- Potvrđeno pravilo za sva glasanja: jedna osoba = jedan glas; većinski prag `floor(N / 2) + 1` nad jedinstvenim podobnim biračima (6 -> 4; 7 pozicija ne menja broj ljudi). `majorityThreshold` se vraća i prikazuje dok je anketa otvorena i nakon zatvaranja. Ne modeluje formalni ishod ni kvorum.
- Testovi: Angular `npm run build` uspešan (365.99 kB raw; 83.74 kB estimated transfer). Ciljani `PollFlowTest` 2/2 uspešan. Ceo backend Maven test suite 32/32, 0 failure/error/skip; H2 Flyway uspešno primenio V1–V8 uključujući V8. OpenAPI YAML parsiran SnakeYAML-om (6 putanja); nije pokrenut pun OpenAPI validator. Maven zahteva JDK eksplicitno iz `C:\Program Files\Java\jdk-27.0.1.1`, jer Oracle `javapath` shim zastaje. Ciljani/full test pokrenuti offline uz postojeći globalni Maven repo i eskalirani pristup; globalni stale lock uklonjen tek nakon provere da nema Maven/Java procesa i da se fajl može ekskluzivno otvoriti.
- Ograničenja/preostalo: nije tajno glasanje, ne sme služiti za formalne odluke; nema glasanja po pitanjima sa ishodom, formalnog kvoruma, sednica/prisustva, više krugova ni zapisnika. Browser smoke i PostgreSQL 18.7 test još nisu urađeni. Nije kontaktiran staging/Keycloak.
- Sledeće: rad na formalnim odlukama/Skupštinskom radnom prostoru, prema `docs/13_CLANSTVO_I_SKUPSTINA.md` i `docs/14_GLASANJA_I_SSO.md`. Ograničiti prvi obim na evidenciju sednice, dnevni red, prisustvo i registar odluka; ne aktivirati tajnu kutiju, automate većina/kvoruma ili pravila pojedinih akata bez potvrđenog modela i nezavisno prihvaćenog bezbednosnog rešenja. Pre implementacije pregledati samo navedene dokumente i postojeće API obrasce.
## 15. Skupština — sednice i dnevni red, prva iteracija završena 13.12.2026.

Implementiran je osnovni tok evidencije sednice: nacrt → unos dnevnog reda → objava poziva sa referencom → opciono otkazivanje sa referencom. Ovo je organizaciona evidencija; ne obračunava kvorum, prisustvo, većinu niti formalno glasanje.

- Izmenjeni/dodati: `backend/src/main/resources/db/migration/V9__assembly_meetings.sql`; `backend/src/main/java/rs/bestnis/portal/assembly/AssemblyController.java`, `AssemblyService.java`; `backend/src/main/java/rs/bestnis/portal/security/DevelopmentSecurityConfiguration.java`; `backend/src/test/java/rs/bestnis/portal/DatabaseIntegrationTest.java`, `assembly/AssemblyFlowTest.java`; `frontend/src/app/assembly.component.ts`, `.html`, `.css`, `portal-api.ts`, `frontend/src/main.ts`; `docs/openapi/assembly.yaml`, `docs/27_SKUPSTINA_SEDNICE_I_DNEVNI_RED.md`, ovaj handoff.
- API: GET/POST `/api/v1/assembly/meetings`, GET `/{id}`, POST `/{id}/agenda`, `/{id}/announce`, `/{id}/cancel`. Kreiranje/izmene su samo IO/SECRETARY i autoru nacrta; objavljene/otkazane sednice vidljive su ulogama sa pristupom portalu, nacrti samo autoru.
- Dnevni red se može dodavati dok je nacrt; objava zahteva najmanje jednu tačku, budući datum i referencu poziva. Posle objave sadržaj se zaključava. Otkazivanje zahteva referencu.
- Provere: `AssemblyFlowTest` 3/3 i ceo Maven suite 35/35, bez grešaka/preskakanja, na H2; Flyway V1–V9 uspešno primenjene. Angular `npm run build` uspešan (380.67 kB raw; 85.92 kB procenjeni prenos). `assembly.yaml` i `polls.yaml` parsirani lokalnim SnakeYAML proverivačem; nije korišćen OpenAPI validator.
- Otvoreno: browser smoke, test migracije na lokalnom PostgreSQL-u, uređivanje/brisanje tačaka u nacrtu i markiranje održane sednice sa referencom zapisnika. Prisustvo i registar odluka su sledeće odvojene funkcionalnosti; pravila kvoruma i formalnog glasanja ne zaključavati bez potvrde. Tajna glasačka kutija nije implementirana.
- Sledeće: pripremiti kontrolisan GitHub commit sa kodom. U ovoj radnoj kopiji `.git` ne postoji; pre push-a tražiti GitHub remote/repozitorijum i potvrditi da li korisnik želi da izostavi sve dokumente ili samo Agent/Handoff/opisne beleške. `.env`, `legacy/`, build izlaze i lokalne zavisnosti moraju ostati izvan push-a.
## 16. Ispravke sednice dok je nacrt — završeno 13.12.2026.

- Dovršeno: IO/SECRETARY mogu izmeniti svoje podatke sednice uz optimistic concurrency preko ersion; tačke dnevnog reda mogu se menjati/brisati samo autoru dok je status DRAFT. Zaključavanje sednice sprečava konkurentne izmene; svaka izmena/agendna promena podiže verziju. Posle objave sve izmene ostaju zabranjene.
- Fajlovi: ackend/src/main/java/rs/bestnis/portal/assembly/AssemblyController.java, AssemblyService.java, ackend/src/test/java/rs/bestnis/portal/assembly/AssemblyFlowTest.java, rontend/src/app/portal-api.ts, ssembly.component.ts/.html, docs/openapi/assembly.yaml, docs/27_SKUPSTINA_SEDNICE_I_DNEVNI_RED.md.
- API: PUT /api/v1/assembly/meetings/{id}, PUT/DELETE /api/v1/assembly/meetings/{id}/agenda/{itemId}.
- Provere: Maven ceo suite 36/36 na H2 (Flyway V1–V9); Angular build uspešan (383.13 kB raw, 86.18 kB procenjeni transfer); ssembly.yaml SnakeYAML parsiranje uspešno, 6 putanja; git diff --check čist. Nije pokrenuta PostgreSQL/browser provera.
- Sledeće: označavanje sednice održanom uz obaveznu referencu zapisnika; potom browser smoke i test migracija na PostgreSQL-u. Formalni quorum/glasanje ostaju van obima.

- Završna UI dopuna: brisanje tačke zahteva eksplicitnu browser potvrdu; Angular build ponovo uspešan (383.19 kB raw, 86.16 kB estimated transfer).
