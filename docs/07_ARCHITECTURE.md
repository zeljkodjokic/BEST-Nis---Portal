# 07 Arhitektura

> **Prioritet prve verzije.** Redosled: prvo glavni portal i prijava na njega preko Keycloak-a. Poslovni tok upisa i aktivacije pristupa portalu radi nezavisno od Google integracije. Workspace SSO i automatizacija Google resursa pripadaju kasnijoj fazi.

> **Odluka korisnika.** Keycloak u sopstvenom hostingu je izabran za centralnu prijavu, uz zahtev bez novih plaćenih licenci i servisa. Keycloak je pod Apache 2.0 licencom. Kapacitet hosta i trošak infrastrukture ostaju za proveru. Kreiranje Google naloga i lista se planira preko zasebne Directory API integracije i uključuje se tek kada IT potvrdi da postojeći Workspace paket i raspoložive licence ne stvaraju dodatni trošak. [Licenca](https://github.com/keycloak/keycloak/blob/main/LICENSE.txt) · [Google nalozi i naplata](https://developers.google.com/workspace/admin/directory/v1/guides/manage-users)

> Noviji predlog za podesivu publiku, više pitanja, dostavu rezultata i zajednički OIDC identitet je u [centru za glasanja i SSO](14_GLASANJA_I_SSO.md). Izbor pružaoca identiteta čeka operativnu proveru i odluku.

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

**Predlog za odobrenje.** Modularni monolit, Java 25 LTS kao prvi kandidat, Spring Boot i Spring Security, Maven Wrapper, Angular i TypeScript. Nginx na istom origin-u servira Angular i prosleđuje `/api`. Jedna relaciona baza i privatno skladište. REST ugovor u OpenAPI, sa proverom kompatibilnosti u CI. Potvrđene zavisnosti člana, učešća, projekata i CRM-a podržavaju zajednički transakcioni sistem (`legacy/frator/func.php:118,171`, `legacy/prator/func.php:94,147`). Baza, skladište i identitet imaju zasebne odluke za odobrenje. [Model baze](04_DATABASE.md) · [Skladište](05_FILE_STORAGE.md) · [Bezbednost](06_SECURITY.md)

## C4 kontekst i kontejneri

```mermaid
C4Context
  title BEST Portal - kontekst
  Person(member, "Član BEST Niš", "Profil, aktivnosti, dokumenti")
  Person(staff, "Ovlašćeni član", "HR, finansije, FR, PR i upravljanje")
  Person(ops, "Održavalac", "Deployment, incidenti, backup")
  System(portal, "BEST Portal", "Interni poslovni procesi")
  System_Ext(mail, "Odobreni mail servis", "Opcija za pozivnice i obaveštenja")
  Rel(member, portal, "Koristi", "HTTPS")
  Rel(staff, portal, "Upravlja dozvoljenim resursima", "HTTPS")
  Rel(ops, portal, "Održava", "Privatni pristup")
  Rel(portal, mail, "Šalje odobrene poruke", "SMTP ili API")
```

```mermaid
C4Container
  title BEST Portal - kontejneri
  Person(user, "Član")
  System_Boundary(p, "BEST Portal") {
    Container(edge, "Nginx", "HTTPS i reverse proxy")
    Container(spa, "Angular SPA", "TypeScript", "Izvršava se u pregledaču")
    Container(api, "Portal API", "Spring Boot i Spring Security", "Poslovni moduli i pozadinski poslovi")
    ContainerDb(db, "Portal DB", "PostgreSQL kandidat", "Poslovni podaci, sesije, poslovi")
    ContainerDb(files, "Privatno skladište", "Volume", "Verzije fajlova")
  }
  Rel(user, spa, "Koristi kroz pregledač")
  Rel(edge, spa, "Servira statičke fajlove")
  Rel(spa, edge, "Poziva /api na istom origin-u", "HTTPS")
  Rel(edge, api, "Prosleđuje API")
  Rel(api, db, "Čita i upisuje", "JDBC")
  Rel(api, files, "Čita i piše posle autorizacije")
```

## Granice modula i ugovori

| Modul | Vlasništvo i granice | Primeri REST resursa |
|---|---|---|
| Identity | Nalog, kredencijali, faktori, sesije, dodele ovlašćenja i opoziv. Deaktivacija i promena prava u jednoj poslovnoj transakciji uz proveru zastarelih sesija. | `/api/v1/me`, `/api/v1/sessions` |
| Members i HR | Član i status, HR mentorstvo, opisi i izveštaji, odvojene dozvole za imenik i poverljivi HR sadržaj. | `/api/v1/members`, `/api/v1/mentorships` |
| Finance | Knjiženje članarine i storniranje, prikaz sopstvenih obaveza i ograničen zbirni pregled. Jedan upis atomarno utiče na evidenciju i audit. | `/api/v1/members/{id}/dues` |
| Activities | Projekti, događaji, uloge i učešća. Jedinstvenost dodele je ograničenje baze. | `/api/v1/projects`, `/api/v1/events` |
| Voting | Glasački postupak, biračko pravo, opcije, glas i pravila objave. Granica transakcije obuhvata validnost opcije, period i jednokratnost. | `/api/v1/polls`, `/api/v1/polls/{id}/ballots` |
| Documents | Privatni fajlovi, logički folderi, prava, verzije i skeniranje. Poslovni resurs daje autorizacioni kontekst. | `/api/v1/files`, `/api/v1/files/{id}/content` |
| Communications i Recognition | Vesti, obaveštenja, značke i dodele. Pozadinska dostava ima ponovljiv ID i operativni status. | `/api/v1/notifications`, `/api/v1/badges` |
| Audit | Minimalni audit događaji. Pisanje iz operacije, odvojeno ovlašćenje za čitanje, politika zadržavanja. | Ograničen operativni pregled |

Organizacija backend paketa po funkciji, sa lokalnim slojevima `api`, `application`, `domain`, `persistence` kad njihova veličina opravda podelu. Moduli koriste javne aplikativne interfejse vlasnika podataka. Na primer, Activities pita Members za status člana. UI objedinjavanje koristi read model, autorizacione filtere primeniti pre rangiranja i paginacije. Test arhitektonskih granica sprečava direktne zavisnosti između repozitorijuma modula.

Angular koristi lazy routes po oblasti, standalone komponente, Signals za lokalno stanje i izvedene prikaze, RxJS za otkazive zahteve i kombinovanje asinhronih tokova. Zajednički UI drži temu, tabele, forme i pristupačna stanja, bez kopiranja pravila autorizacije u klijentske servise. Generisani OpenAPI tipovi ili tanak tipizirani klijent s potvrđenim ugovorom. Rute, navigacija i forme zavise od sposobnosti iz `/me`, dok API sprovodi politiku za svaki konkretan resurs.

Ugovori predviđaju stabilne identifikatore, filtriranje i sortiranje sa dozvoljenim poljima, paginaciju, Problem Details greške bez internih detalja, doslednu validaciju i korelacioni ID. Za konkurentnu izmenu koristiti verziju ili ETag uz `If-Match`, a kod riskantnih ponavljanja idempotency ključ sa vezom na aktera i operaciju. Email, skeniranje i fizičko brisanje idu kroz upis posla u DB unutar iste transakcije sa poslovnim stanjem. Obrada koristi lease, ograničene pokušaje i ručni replay uz audit. Dostava je potencijalno višestruka pa potrošači moraju biti idempotentni.

## Predlozi arhitektonskih odluka

| Odluka | Jednostavniji izbor i posledica | Uslov za alternativu |
|---|---|---|
| Modularni monolit ili servisi | Jedan rollout, transakcije preko modula i jedan tim dežurstva. Kvar procesa utiče na više modula. | Izdvajanje posla ili modula kada merenje pokaže drugačije skaliranje, samostalni ciklus i vlasnika servisa, ili obrazloženu izolaciju. Cena su mrežne greške, verzionisanje ugovora i distribuisana konzistentnost. |
| Redis | Relaciona sesija omogućava opoziv preko instanci. Cache u procesu tek za stabilne, nepovjerljive šifarnike. | Više replika i dokaz da DB sesije ili deljeni limiter probijaju SLO i posle optimizacije. Uvesti isteke, monitoring i obnovu prema nameni. |
| Broker i worker | Poslovi u DB, jedno pozadinsko izvršavanje sa ograničenom konkurentnošću. | Odvojen worker ako skeniranje i konverzija ugrožavaju API ili traže izolaciju. Broker ako više nezavisnih potrošača uz dokazanu propusnost i ponavljanje preraste DB obradu. |
| Pretraga | Indeksi, normalizacija i PostgreSQL pretraga. Manji operativni teret, doslednija prava. | Poseban engine ako zahtevi za analizu teksta ili latencija i posle podešavanja ne staju u dogovorene ciljeve. Potrebna konzistentnost indeksa i ista objektna pravila. |
| Keycloak ili postojeći IdP | Početni kandidat je Spring Security lokalni identitet i server-side sesija. Tim preuzima oporavak i bezbednosno održavanje identiteta. | OIDC kad postoji održavan IdP ili stvarna višesistemska potreba za SSO i centralnim lifecycle-om. Keycloak uvodi poseban deployment, backup ključeva i obaveze krpljenja. |
| Object storage | Privatan volume izbegava mrežni servis i poseban IAM. | Više instanci, nedostižan RTO, rast prostora ili isplativiji upravljani servis. Migracija i ACL konzistentnost ostaju aplikativna odgovornost. |

## Izbor verzija i budući monorepo

Javna dokumentacija potvrđuje da pregledana Spring Boot linija podržava Java 25 i Maven, a Spring Security dokumentuje WebAuthn modul. Java 25 je prvi kandidat. Pre zaključavanja testirati odabranu podržanu Boot liniju i kompatibilnost Maven plug-inova, JDBC, migracija, test biblioteka, container image-a, WebAuthn i OpenAPI alata. Java 21 je rezervna podržana LTS opcija ako ključna zavisnost blokira Java 25 uz plan prelaska. [Spring Boot zahtevi](https://docs.spring.io/spring-boot/system-requirements.html) · [Spring Security passkeys](https://docs.spring.io/spring-security/reference/servlet/authentication/passkeys.html)

Izabrati podržanu Angular liniju prema datumu početka i kompatibilnosti komponenti, Node build runtime-a, TypeScript i RxJS. Zvanične tabele daju kombinacije za Angular 21 i 22. Patch nivo, PrimeNG kompatibilnost, konkretan Boot BOM i PostgreSQL major ostaju otvoreni do probe i odobrenja. [Angular matrica kompatibilnosti](https://angular.dev/reference/versions) · [Angular raspored](https://angular.dev/reference/releases) · [PostgreSQL podrška](https://www.postgresql.org/support/versioning/)

```text
backend/         Spring Boot, Maven i moduli
frontend/        Angular i TypeScript
infrastructure/  deklarativni deployment i konfiguracija po okruženju
docs/            ADR, ugovori, runbook i vlasništvo
scripts/         proverljive migracione i operativne komande
```

Predlog za fazno uvođenje radnih prostora i zasebnih aplikacija je u [granicama portala i departmana](16_GRANICE_PORTALA_I_DEPARTMANA.md).
