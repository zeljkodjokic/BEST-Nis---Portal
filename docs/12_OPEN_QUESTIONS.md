# 12 Otvorena pitanja za vlasnika

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

| Prioritet | Pitanje i potreban dokaz | Predloženi vlasnik i odluka |
|---|---|---|
| Za odobrenje | Da li usvajamo modularni monolit, isti origin, jednu PostgreSQL bazu sa jednom poslovnom šemom i privatni volume kao radni početak? | Tehnički vlasnik potvrđuje ili bira obrazloženu alternativu. |
| Za odobrenje | Šta mora raditi pri gašenju starog portala i šta može preći kasnije? Da li okvir MVP-a uključuje članarinu, HR, ili glasanje? | Upravni odbor i vlasnici modula odobravaju granicu MVP-a i redosled. |
| Visok | Koji DBMS, verzija, šeme i kolacije su u radu? Dostaviti samo sanitizovani schema-only, uključujući DDL, indekse, FK, procedure, evente, okidače i view definicije bez poverljivih vrednosti. | Administrator postojeće baze. Konkretna fizička migracija zavisi od dokaza. |
| Visok | Ko formalno bira ili menja mentora, kako se razlikuju stari alumni i počasni zapisi i koje objektne dozvole ostaju otvorene? Ko sme da promeni ulogu, vidi mentorski izveštaj, ispravi uplatu i izvozi podatke? | Upravni odbor, HR i blagajnik potvrđuju matricu dozvola. |
| Visok | Kako Nadzorni odbor tumači razlike u kvorumu i većinama i koja pravila važe za objavu rezultata i čuvanje istorije? | Vlasnik glasanja uz pravnu proveru. Odluka obuhvata promenljivost glasa i obradu otvorenih anketa. |
| Visok | Da li već postoji održavan IdP sa potrebnim oporavkom i MFA? Ko potvrđuje identitet u proceduri oporavka i čuva rezervni pristup? | IT i vlasnik portala biraju lokalni model ili OIDC i pravila administriranja. |
| Visok | Koje kategorije dokumenata su javne, sa kojim nasleđivanjem prava? Dostaviti agregate prostora i broja fajlova po klasi i sanitizovani opis Nginx alias kontrole. | Vlasnik dokumenata i operator, uz odluku o storage-u i retention-u. |
| Visok | Koji su zakonski osnovi, rokovi brisanja, svrhe obrade, zahtevi vezani za rezidentnost, partnere, fotografije, finansije i glasove? | Vlasnik podataka i stručno lice proveravaju primenu prava i ugovore. |
| Operativni | Koji su budžet, kapacitet i dozvoljeni prozor rada, prihvatljivi RTO/RPO, maksimalni upload i period vršnog opterećenja? | Održavaoci predlažu realne ciljeve, vlasnik ih odobrava. |
| UX | Koje brend materijale BEST sme da koristi i koji uređaji i asistivne tehnologije su u pilotu? | Vlasnik dizajna potvrđuje identitet i korisnike za probu. |

## Sanitizacija sledeće kopije

Dostaviti kopiju sa sintetičkim fotografijama i imenima u `legacy/slike/clanovi/`, redigovanim DB dodelama u `legacy/database.php:3–11` i `legacy/frator/database.php:3–6`, FTP dodelama na početku `legacy/ftp.php`, `legacy/frator/ftp.php`, `legacy/frator/frator_v2/ftp.php` i `legacy/prator/ftp.php`. Redigovati kontakt adrese u `legacy/birthdayReminder.php:35,41` i fiksni identifikator privilegovanog člana u `legacy/frator/frator_v2/func.php:1620`. Pre nove razmene izostaviti ili zasebno sanitizovati `legacy/prator/error_log`, `legacy/prator/prator.zip`, Smarty cache i generisane šablone. Traženi prilozi su DDL bez redova, sanitizovani opis deployment-a i agregati. Vlasnik pristupa procenjuje status vrednosti i eventualnu rotaciju kroz svoj postupak.
