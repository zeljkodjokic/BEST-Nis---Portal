# 24 Evidencija HR prava glasa

## Potvrđen obim

Korisnik je 13.12.2026. odobrio posebnu evidenciju već donetih odluka: sekretar unosi HR pravo glasa za mladog ili redovnog člana, uz konkretnu HR dodelu i referencu odluke. Pravo važi najduže do prestanka te dodele. Za buduća glasanja o prijemu potreban je i status redovnog člana. Ovo dopunjuje ranije otvorena pitanja u [poslovnim pravilima](18_DEPARTMANI_PROJEKTI_I_PRISTUP.md).

Odluku o sticanju i dalje donose postojeći HR glasači zajedno sa potpredsednikom za HR. Evidencija ne računa većinu, ne prikuplja glasove i ne otvara automatski glasanje. Način otvaranja stvarnog glasanja, prag, prvi skup glasača i formalni postupak opoziva ostaju za budući modul. Sekretar ovde samo beleži već donetu odluku ili ispravku, kao kod mandata/departmana. HR članstvo i VP HR mandat sami ne stvaraju ovu evidenciju niti ovlašćenja prijavljenom nalogu.

## Ponašanje

- Jedna HR dodela može imati više nepreklapajućih perioda prava. Ponovljen zahtev za isti period vraća 409. Susledni periodi su dozvoljeni; kraj je prvi dan bez prava.
- Početak/kraj prava pri evidenciji moraju biti unutar perioda HR dodele. Za dodelu sa poznatim krajem traži se i kraj prava. Otvorena HR dodela dozvoljava otvoreno pravo. Budući period dobija status `SCHEDULED`; završeni period se može evidentirati radi istorije ako je član trenutno podoban, uz odgovarajući postojeći HR period.
- Prestanak prava skraćuje period. Pogrešan upis se poništava sa referencom; zapis i prethodni periodi ostaju u istoriji. Optimistički `version` odbija izgubljene izmene i ponovljena poništavanja.
- Skraćenje HR dodele odmah ograničava efektivni kraj prava. Poništavanje HR dodele odmah ukida važenje svih vezanih prava, uključujući buduća. Izvorna odluka se ne prepisuje; organizaciona istorija beleži promenu HR dodele, istorija prava čuva originalni period.
- Ponovno pristupanje HR-u dobija novu dodelu i zahteva novu odluku. Staro pravo se ne prenosi. Promena VP ne prekida postojeću HR dodelu ni pravo.
- `hasVotingRight` se računa za današnji datum u `Europe/Belgrade`, prema pravu, HR dodeli i kategoriji YOUNG/REGULAR. `eligibleForAdmission` dodatno zahteva REGULAR. To je prikaz evidencije, bez postojećeg API-ja za predaju glasa. Budući birački spisak mora imati sopstveni zaključan presek; ovaj GET nije zamena za istorijski birački spisak.

## Implementacija i autorizacija

V5 dodaje `hr_voting_entitlement` i `hr_voting_event`. V1–V4 nisu menjane. FK vezuje pravo za HR dodelu, a servis proverava njen tip i vlasnika. Zajednička transakciona brava `organization_guard` serijalizuje grant/end/void sa promenama dodela i kategorija. Audit i promena čuvaju se atomarno. Periodna ograničenja/preklapanja između tabela proverava aplikacija; svi budući pisci moraju poštovati istu bravu i validaciju.

| Metod | Putanja sa prefiksom `/api/v1` | Pristup |
|---|---|---|
| GET | `/members/{id}/hr-voting` | HR, IO, NO, SECRETARY |
| POST | `/members/{id}/hr-voting` | SECRETARY + CSRF |
| POST | `/organization/hr-voting/{id}/end` | SECRETARY + CSRF |
| POST | `/organization/hr-voting/{id}/void` | SECRETARY + CSRF |

Produkcione rute i dalje ostaju zatvorene izvan `dev` profila. Na profilu člana u odeljku organizacije prikazuju se status, podobnost za prijem, periodi/reference i istorija. Sekretar bira HR dodelu i unosi pravo, prestanak ili ispravku. Ostale navedene uloge vide podatke bez komandi za izmene. Angular Signal Forms je dodat kroz `@angular/forms` iste verzije kao Angular; backend ostaje bez novih zavisnosti.

[OpenAPI ugovor](openapi/hr-voting.yaml). Nova migracija nema automatsko popunjavanje prava za postojeće HR članove. Za povratak koda prvo sačuvati novu evidenciju i vratiti kompatibilnu aplikaciju; V5 tabele ne brisati automatski i ne menjati ranije migracije.

## Završna provera — 13.12.2026.

Maven `verify` sa 28 testova prošao je na H2, od toga devet novih HR scenarija. Ista 28 testa prošla su i na PostgreSQL-u 18.7 u novom izdvojenom lokalnom QA klasteru. Pokriveni su uloge/CSRF/validacija, tuđa ili pogrešna dodela, kategorije, periodi, duplikati, istorija/verzije, prestanak/poništavanje HR-a i konkurentni upisi. V1–V5 su primenjene na obe QA baze; postojeći razvojni klaster nije korišćen.

Završni korak PostgreSQL `verify` pakovanja naišao je na Windows lock jer je browser-QA držao JAR otvoren. Posle zaustavljanja tog procesa `package -DskipTests` je uspešno ponovljen. Testovi su prethodno svi prošli; nisu nepotrebno ponavljani. Backend za UI zatim je ponovo pokrenut sa novom memorijskom H2 bazom. Upozorenje Flyway-a o H2 2.5 izvan njegovog verifikovanog H2 opsega ostaje iz postojeće razvojne konfiguracije; PostgreSQL provera je zato izvedena zasebno.

Finalni Angular build prolazi: 343.26 kB ukupno, procenjeni prenos 78.98 kB. Instalacija usklađenog `@angular/forms` prijavila je 0 poznatih ranjivosti. YAML ugovor je parsiran postojećim SnakeYAML-om 2.7, a svih 21 lokalnih `$ref` veza je razrešeno; nije izvedena potpuna validacija spoljnim OpenAPI validatorom.

U in-app browseru na `http://127.0.0.1:4201/` sa sintetičkim podacima potvrđeni su:

- HR dodela bez prava, forma sa obaveznim poljima i izbor tačne HR dodele;
- uspešan grant, prestanak i poništavanje sa istorijom;
- pravo mladog člana uz odsustvo prijemne podobnosti i osvežavanje podobnosti posle REGULAR prelaza;
- momentalno nevaženje prava posle poništavanja HR dodele i odsustvo automatskog prenosa na novu dodelu;
- uspešan upis nove odluke uz novu HR dodelu;
- NO pregled bez mutacionih kontrola;
- prikaz na 390px bez horizontalnog preliva, tastaturni fokus i odsustvo error/warn poruka u završnom browser prolazu.

Port 4201 korišćen je jer prethodno pokrenut server 4200 nije osvežio novu forms zavisnost; nije menjan njegov proces niti proxy konfiguracija. Snimci su kadrovi HR sekcije: [Desktop](screenshots/hr-voting-desktop.png) i [Mobilni prikaz](screenshots/hr-voting-mobile.png). Puna WCAG revizija i stvarno glasanje nisu deo ove funkcionalnosti.
