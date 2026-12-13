# 10 Migracija, testiranje i oporavak

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

## Faze i podaci

1. Vlasnik dostavlja sanitizovani schema-only i odobrene agregate. Potvrditi DBMS, šifarnike, encoding, datumske formate, timezone, verzije FR/PR i javnost sadržaja. Vlasnici podataka potvrđuju pravila i izdvajaju istoriju čije bi unošenje proširilo pristup.
2. Definisati mapu sa verzijom, izvorom, legacy ID-em i ciljnim ID-em. Pripremiti pravila za kolizije, neispravne reference, duplikate i redove na čekanju. Odluke o transformaciji i izuzecima su ponovljive i imaju vlasnika.
3. Probati ekstrakciju i transformacije na sintetičkoj šemi, uključujući prazan skup, maksimum, redove sa starih verzija formata, karaktere i nevalidne veze. Učitavanje ide kroz kontrolisanu staging zonu i ponovljive pakete, sa bilansom ulaza, izlaza i karantina.
4. Tek uz odobrenje, operator pravi precizan presek DB i fajlova u kontrolisanom okruženju. Kopije su šifrovane i ograničenog trajanja. Log i radni izveštaj koriste agregate i bezlične šifre grešaka. Prvi prohod izračunava procene, drugi odobrene transformacije. No-op ponovni import istog snapshot-a je kriterijum prijema.
5. Pre prelaska zamrznuti upise na starom portalu ili obezbediti odobren deltu sa markerom. Izvesti finalni set, porediti brojeve, FK i poslovne zbirove, uskladiti DB i fajlove, potvrditi autentifikaciju i objektna prava. Preusmeravanje sledi posle formalnog go/no-go. Posle prelaska pratiti greške, prijave, upise i nedostupne resurse u dogovorenom prozoru.

| Oblast | Pravilo mapiranja i dokaz prijema |
|---|---|
| Članstvo i identitet | Odvojiti poslovni član od naloga. Uparivanje po stabilnom ID-u, provera normalizacije i sudara. Ponovni poziv za aktivaciju, novi faktori i sesije. Stari kredencijali, kolačići i fiksni privilegovani identifikatori su izvan mape. |
| HR i mentorstvo | Utvrditi status mentora i padawana na datum prelaza, potvrditi važeću vezu i vremenski opseg, sačuvati poreklo izveštaja uz dozvoljeni retention. Proveriti odvojeno vidljivost liste, detalja i izvoza. |
| Finansije | Mapirati uplate i status članarine tek po potvrdi valute, perioda i pravila storniranja. Uporediti broj zapisa i iznos po odobrenom preseku. |
| Projekti i događaji | Mapirati veze po ID-evima i eksplicitnim relacijama. String liste parsirati samo prema potvrđenoj gramatici. Višeznačne veze idu vlasniku. FR/PR prototipovi izuzeti su iz migracije. |
| Glasanje | Legacy zapis povezuje učesnika i opciju. Zadržavanje detalja ili samo agregata odlučuje vlasnik, uz pravnu proveru. Proveriti ponovljene glasove, opcije iz druge ankete, identičan tekst opcija, stanje otvorenih anketa i vidljivost rezultata. |
| Dokumenti | Manifest, checksum svake prihvaćene verzije, uparivanje sa vlasništvom, pregled izuzetaka i test prava direktnog sadržaja. [Plan skladišta](05_FILE_STORAGE.md) |

## Povratak i kriterijumi puštanja

Pragovi za povratak su neodobrena razlika u bilansu, neusklađen pristup, nedostupnost ključnog toka, nedokazana obnovljivost i kvar koji premašuje dogovoreni RTO. Pre javnog otvaranja modernog portala povratak je vraćanje saobraćaja na stari, odmrzavanje starih upisa i izolacija neuspelog uvoza. Posle prvog prihvaćenog novog upisa neophodan je dogovoren plan očuvanja tog upisa. Zamrznuti upise, napraviti presek i pregled novih promena. Stari portal otvoriti za pisanje tek kada nadležni tim reši pomirenje oba stanja. U slučajevima bez bezbedne povratne mape primeniti popravku unapred. Redovno probati oba scenarija na sintetičkim podacima i meriti vreme.

| Paket provere | Način i kriterijum |
|---|---|
| Domen i DB | Jedinični testovi pravila, integracioni testovi na ciljnom DB-u kroz Testcontainers kao kandidat. Kontrolisani paralelni unos uplate, dodele, glasa i ponovljivog posla. Nema neodobrenih FK i duplikata. |
| API i autorizacija | OpenAPI ugovor, validacija i greške. Pozitivni i negativni testovi za svaku ulogu, drugi objekat i neaktivni nalog. Proveriti i liste, pretragu, audit i izvoze. |
| Sesije i bezbednost | Proveriti MFA, opoziv, CSRF, bezbedno renderovanje, parametrizaciju SQL upita i privatnost logova. Upload testira granice, tip, karantin i nedostupan skener. [Bezbednosni plan](06_SECURITY.md) |
| E2E i pristupačnost | Playwright kao kandidat za glavne tokove na telefonu i desktopu. Ručni pregled tastature, čitača ekrana, tema i stanja greške. |
| Performanse i oporavak | Meriti p95 prema modelu opterećenja, prostor i dužinu reda. Proba potpunog restore-a vraća konzistentne DB i fajlove u okviru cilja. |
| Prihvatanje | Vlasnik potpisuje obim i izuzetke. Održavalac potvrđuje rollout, alerting i povratak. Vlasnici HR, finansija, FR/PR i dokumenata potvrđuju podatke i prava za oblasti koje ulaze u izdanje. |

Evidencija prijema za svaki kriterijum sadrži očekivanje, rezultat, referencu dokaza, datum, vlasnika i odluku. Za puštanje rešiti svaku kritičnu grešku autorizacije i gubitka podataka, zatvoriti razlike ili odobriti dokumentovane izuzetke i obnovu u staging-u. [Otvorene odluke](12_OPEN_QUESTIONS.md)
