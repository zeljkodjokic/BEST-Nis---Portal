# 04 · Baza podataka

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

**Predlog za odobrenje.** Za početni obim koristiti jednu relacionu bazu PostgreSQL, jednu aplikativnu šemu i modularno vlasništvo nad tabelama. Član, učešće, CRM zaduženje i pravo pristupa moraju se usaglasiti u istom trenutku. Kod već spaja člana i zaduženje u jednom upitu, a komentar čita projekat ili događaj prema tipu veze. Jedna baza olakšava i dokaz da su sačuvane sve veze pri migraciji. Izbor PostgreSQL-a je uslovljen probnim prenosom na sintetičkom skupu, dostupnim održavaocem i uspešnom probom oporavka. [Dokazi](../legacy/frator/func.php#L171) · [Razrešavanje aktivnosti](../legacy/prator/func.php#L839)

## Šta se može utvrditi iz koda

| Potvrđeno statičkim pregledom | Dokaz iz lokalnih izvora | Granica zaključka |
|---|---|---|
| Klijent koristi MySQL protokol, funkcije `mysqli_*` i stariji `mysql_*`. SQL sadrži `INSERT … SET`, `SHOW TABLES` i `SHOW CREATE TABLE`. | `legacy/func.php:46`, `legacy/badges.php:20`, `legacy/frator/func.php:323`, `legacy/databaseBackup.php:55`, `:83` | MySQL-kompatibilna porodica. Proizvođač, verzija, engine, SQL režim, dostupnost ekstenzija i stvarna konfiguracija nisu utvrđeni. |
| Veza glavnog portala bira `utf8`. Poređenja koriste `LIKE`, pretraga normalizuje telefon pomoću `REPLACE`, sortiranje zavisi od baze. | `legacy/func.php:9`, `:20`, `:3145`, `:3287` | Izbor klijentskog kodiranja ne određuje charset ili kolaciju svake kolone. |
| Veze često znače isti ID u upitu ili dodatnom pozivu. PHP koristi rezultat unosa kao identifikator. | `legacy/func.php:893`, `:2002`, `:3093`, `legacy/frator/func.php:144`, `:171` | Mogući identifikatori i logičke veze. Nema dokaza o fizičkim PK/FK, sekvencama, jedinstvenosti, indeksima i kaskadama. |
| U dostavljenom stablu nema izdvojenog SQL/DDL fajla. Backup funkcija može da generiše DDL i redove. Konkretan poziv bira pet FR tabela. | `legacy/databaseBackup.php:19`, `:21`, `:23`, `:25`, `:27`, `:30`, `:83`, `:101`, `:127` | Ova skripta nije izvoz šeme niti dokaz rasporeda, uspeha ili potpunosti rezervnih kopija. |
| Više uzastopnih upisa menja povezane podatke. U poslovnim PHP fajlovima nisu pronađeni eksplicitni početak transakcije, commit ili rollback. | Vest pa glasanje `legacy/func.php:4420`, `:4439`; zatim opcije `:4497`. Brisanje dodela pa značke `legacy/badges.php:353`, `:364`. | Atomarnost nije dokazana. Stanje autocommit-a, okidača i procedura proveriti iz sanitizovane šeme i metapodataka. |

[Rečnik i katalog SQL operacija](04A_SQL_KATALOG.md) grupiše imenovane tabele i kolone po vlasniku i daje tačke čitanja/pisanja za sve tri CRM varijante. Naziv kolone koja se koristi kao datum, iznos ili ID daje poslovno značenje. Tačan fizički tip, dužina, preciznost, dozvoljeni NULL i podrazumevana vrednost ostaju otvoreni.

## Rekonstruisani logički model

Veze na slici predstavljaju smer kojim aplikacija pronalazi podatke. Oznake 1:N opisuju očekivanu upotrebu u kodu. Obaveznost i jedinstvenost treba proveriti iz DDL-a. Dve veze sa istom tabelom kod mentorstva i izveštaja imaju različita značenja. FR i PR koriste posebne tabele. Zajedničko im je čitanje članova, aktivnosti i gradova.

```mermaid
erDiagram
    hr_clan ||--o{ hr_mapdodnos : mentor
    hr_clan ||--o{ hr_mapdodnos : mentorisani
    hr_clan ||--o{ hr_izvestaj : autor
    hr_clan ||--o{ hr_izvestaj : predmet
    hr_clan ||--o{ hr_clanarina : uplata
    hr_clan ||--o{ hr_clanprojveza : ucesnik
    hr_projekat ||--o{ hr_clanprojveza : projekat
    hr_clan ||--o{ hr_clandogveza : ucesnik
    hr_dogadjaj ||--o{ hr_clandogveza : dogadjaj
    hr_clan ||--o{ hr_clanznackaveza : primalac
    hr_znacke ||--o{ hr_clanznackaveza : znacka
    hr_glasanje ||--o{ hr_opcije : nudi
    hr_opcije ||--o{ hr_glas : izbor
    hr_clan ||--o{ hr_glas : glasac
    kompanije ||--o{ fr_kontaktosoba : kontakt
    kompanije ||--o{ fr_evkom : partner
    kompanije ||--o{ fr_zaduzenja : zadatak
    kompanije ||--o{ fr_komentar : beleska
    hr_clan ||--o{ fr_zaduzenja : zaduzen
    pr_mediji ||--o{ pr_kontaktosoba : kontakt
    pr_mediji ||--o{ pr_evkom : medij
    pr_mediji ||--o{ pr_zaduzenja : zadatak
    pr_mediji ||--o{ pr_komentar : beleska
    hr_clan ||--o{ pr_zaduzenja : zaduzen
    fr_grad ||--o{ kompanije : grad
    fr_grad ||--o{ pr_mediji : grad
```

**Odnosi koji se ne svode na prost FK.** U komentarima `dp = 0` bira događaj, druga grana projekat. Sam `ide` nije dovoljan da razreši zapis. Podatak o odgovornima i FR koordinatorima nalazi se i u poljima aktivnosti koja se pretražuju pomoću `LIKE`. FR v2 čita i menja listu identifikatora u `frator_admin.idClana`. Vest vezana za glasanje upisuje se u `hr_vesti`, dok se pri brisanju cilja `hr_vest`. Postojanje zasebne fizičke tabele u jednini ostaje nepoznato. Dokazi su `legacy/frator/func.php:924`, `legacy/prator/func.php:839`, `legacy/func.php:3665`, `legacy/frator/func.php:589`, `legacy/frator/frator_v2/func.php:1665`, `:1703`, `legacy/func.php:4420`, `:4439`, `:4536`.

## Poređenje organizacije podataka

| Opcija | Prednosti | Cena, rizici, uslov izbora |
|---|---|---|
| Jedna baza i jedna aplikativna šema | FK, transakcije i dosledan presek kroz module; jedan skup migracija, jedan restore; lakša primopredaja. Tabele pripadaju poslovnim paketima u kodu. | Pogrešno širok grant ili administrativna greška može obuhvatiti više modula. Razdvojiti vlasnika šeme, migracioni nalog, runtime, backup i kontrolisano čitanje audita. Preporučena polazna tačka. |
| Jedna PostgreSQL baza sa više šema | I dalje su mogući FK, JOIN i lokalne transakcije. Šeme olakšavaju odvojene grupe privilegija i podelu rada. | Zajednički kvar, backup i vreme oporavka ostaju isti. Migracije moraju urediti zavisnosti i kvalifikovane nazive. Uvesti kad različiti timovi ili servisi već imaju zasebne DB identitete i merljiv zahtev za ograničenjem pristupa. |
| Više nezavisnih baza | Izolovani privilegovani korisnici, životni ciklusi, resursi i oporavak domena uz odvojenu infrastrukturu. | Nema običnog FK preko baza. Nezavisna vraćanja podataka mogu razdvojiti člana i njegovu uplatu ili CRM ulogu. Potrebni su ugovori, idempotentna razmena, ponavljanje događaja i usaglašavanje. Opravdati potrebom za nezavisnim restore-om, zakonskom izolacijom ili izmerenim uskim grlom. |
| Posebna baza za identitet ili audit | Ima smisla uz potvrđeni nezavisni IdP ili nezavisnog čuvara zapisa. Odvojene privilegije i mesto čuvanja ograničavaju uticaj kompromitacije. | Dodatne tajne, nadogradnje, monitoring i procedura oporavka. Za početak zaseban model naloga i strogo ograničen audit sa dodatnom zaštićenom kopijom; poseban servis samo uz vlasnika, SLA i razlog izolacije. |

### Izbor sistema baze

| Kandidat | Prednost za portal | Nedostatak i probni uslov |
|---|---|---|
| PostgreSQL | Jednobazni model sa imenovanim šemama, transakcijama, FK, jedinstvenim i uslovnim indeksima odgovara članstvu, glasanju i vezama aktivnosti. Pretraga u SQL-u i indeksirani filteri omogućavaju početak bez posebnog servisa. | Potrebno je mapiranje tipova, generisanja ID-a, kodiranja, sortiranja, funkcija i datuma. Ne prenositi SQL tekst. Uporediti ponašanje filtera, vreme obnove i odziv na referentnim sintetičkim podacima. |
| Zadržati potvrđeni MySQL-kompatibilni proizvod | Niži trošak promene dijalekta i operativnog znanja ako postoji održavalac. Podržan transakcioni engine takođe može obezbediti FK i transakcije. | Najpre identifikovati proizvod i verziju, engine, kolacije i model održavanja. Zadržavanje proizvoda samo po sebi ne rešava tekstualne veze, privatnost glasanja i nepotpune transakcije. |

**Uslov za odluku.** Napraviti iste probne slučajeve za oba kandidata nakon odobrenja implementacije. Proveriti srpska slova i sortiranje imena, potpune i delimične podudarnosti, nevažeće i nulte datume, istek na granici dana, procenat nepovezanih relacija, obradu decimalnih iznosa i performanse sa indeksima. Prethodno potvrditi podržane verzije DBMS-a, JDBC drajvera, Spring Boot-a i alata za migraciju u zvaničnoj dokumentaciji. Provera verzija ostaje otvorena u ovoj lokalnoj fazi.

## Predloženi ciljni model i integritet

| Vlasnik podataka | Predlog tabela i transakcione granice |
|---|---|
| Identitet i članstvo | `account`, `member`, `role_grant`, `membership_status_history`. Odvojiti prijavu, profil i dodelu uloga sa periodom važenja. Opciona eksplicitna veza nalog–član ima jedinstven ključ. Gašenje naloga i opoziv sesija čine jednu poslovnu operaciju. |
| Aktivnosti i mentorstvo | `activity` sa vrstom projekat/događaj, `activity_member`, `activity_assignment`, `mentorship`, `mentoring_report`. Veze nose FK ka članu i kanonskoj aktivnosti; uloge se čuvaju u redovima. Uslov kraj ≥ početak kada su oba datuma poznata. Više uloga za istog člana dozvoliti prema potvrđenim pravilima. |
| Finansije | `membership_payment` sa članom, intervalom važenja, datumom i decimalnim iznosom, valutom i statusom. Pravila valute, pozitivnih iznosa, preklapanja, korekcije i storna potvrđuje blagajnik. Izmena i revizioni zapis zajedno; ograničiti uvid u pojedinačne uplate. |
| CRM i prepoznavanje doprinosa | `partner` sa vrstom i opsegom FR/PR, `contact`, `activity_partner`, `crm_assignment`, `interaction`, `city` i šifarnici delatnosti po domenu. FK zaduženja ka paru partner–aktivnost. Odvojeni CRM opsezi ovlašćenja. `badge` i `badge_award` imaju katalog i istoriju dodele. |
| Glasanje i komunikacija | `poll`, `poll_option`, `eligibility` i zapis predaje sa proverom tipa i perioda u istoj transakciji. Za imenovano glasanje FK ka glasaču. Za tajno, prethodno odobriti model koji sprečava vezivanje identiteta za izbor i testirati metapodatke, rezervne kopije i logove. `news`, `message`, `feedback` imaju sopstvenu politiku vidljivosti i trajanja. |
| Fajlovi i revizija | `file_asset` i eksplicitne veze sa vlasničkim resursom, trajanje, stanje i kontrolni zbir. Podaci o operaciji i minimalan audit zajedno sa promenom u bazi. Stanje fajla prelazi u dostupno posle provere sadržaja. [Skladište](05_FILE_STORAGE.md) |

Koristiti stabilne cilj­ne ID-eve i FK sa dokumentovanim pravilima brisanja. Za finansije, glasanja i izveštaje početi ograničenjem brisanja povezane stavke. Predlog indeksa za probu obuhvata jedinstveni aktivni identitet posle dogovorene normalizacije, `(member_id, valid_until)` za članarine, `(activity_id, member_id)` za učešća, `(partner_id, occurred_at)` za CRM, `(recipient_id, read_at)` za poruke i `poll_option(poll_id)`. Obezbediti indeks na strani FK ako ga DBMS ne obezbeđuje automatski. Na reprezentativnom sintetičkom volumenu proveriti planove, p95 i trošak upisa. Parcijalni indeksi i detalji migracija zavise od odobrenog DBMS-a.

**Istorija.** Datum uplate, period aktivnosti, datum komentara, poruke ili mentorskog izveštaja čuvaju deo poslovne istorije. Uplate i komentar mogu da se obrišu, a dodele mogu da se zamene. Nema dokaza o verziji svake promene. Izvorni datum bez vremena ostaje datum. Za novi audit čuvati vremenski trenutak, vrstu promene i ovlašćenog izvršioca uz dogovoreni rok, bez sadržaja beležaka i izbora glasača. Dokazi su `legacy/func.php:3378`, `:3502`, `legacy/frator/func.php:1114`, `:1137`, `:1263`, `:1288`.

## Uslovi migracije i prijema

1. Od vlasnika tražiti sanitizovani **schema-only** izvoz bez redova, pristupnih podataka, klauzula sa identitetima vlasnika i produkcionih putanja. Potrebni su tipovi, charset/kolacije, podrazumevane vrednosti, indeksi, ograničenja, okidači, pogledi i engine. Dostaviti i odvojenu, bezličnu potvrdu DBMS proizvoda/verzije, vremenske zone i SQL režima.
2. U planu mapiranja vezati svaki izvorni identitet za `(sistem, tabela, stari_id)` i ciljni ID. Za veze `dp/ide` uključiti vrstu aktivnosti. Za FR/PR ne spajati organizacije, kontakte ili šifarnike po imenu. Ručno razrešenje i odobrenje zabeležiti bez stvarnih vrednosti u razvojnom okruženju.
3. Početi sa šifarnicima, članovima i aktivnostima. Zatim preneti istorijske veze i sadržaj prema odobrenom obimu. Za tekstualne liste napraviti korisnički potvrđen parser, beležiti dvosmislene stavke za ručno razrešenje. Za prijavu planirati novu aktivaciju ili povezivanje sa odobrenim IdP-om. Stare tajne, sesije i partnerske akreditive izuzeti.
4. Sintetički skup treba da sadrži projekat i događaj sa istim starim ID-em, člana sa više uloga, iznos sa decimalama, ćirilične i latinične nazive, nerazrešiv kontakt, dve istoimene opcije i ponovljenu predaju. Uporediti brojeve po izvoru i statusu odluke, zbir uplata po periodu i valuti posle potvrde, broj ispravnih veza, duplikate i odbijanja. Rezultate glasanja usaglasiti po ID-u opcije uz prethodno odobren pravni i privatnosni tretman.
5. Pre preseka usloviti prihvatanje sa nula nenamernih duplih unosa, nula izgubljenih veza i nula neobjašnjenih razlika u finansijama. Svaka izuzeta kategorija mora imati vlasnika i potpisanu odluku. Fajlove i metapodatke proveriti iz istog preseka. Isprobati idempotentno ponavljanje i vraćanje tog preseka u izolovanom okruženju.
6. Za presek zamrznuti upise prema odobrenom planu, sačuvati zaštićen stari sistem i verifikovanu kopiju. Vratiti se na stari sistem ako kontrolne provere padnu pre otvaranja upisa. Posle prvog novog upisa potreban je zaseban kontrolisan povrat promena ili popravka uz usaglašavanje, jer samo preusmeravanje saobraćaja može izgubiti nove transakcije. [Faze migracije i testovi](10_MIGRATION_AND_TESTING.md)
