# 14 Centar za glasanja i zajednički nalozi

> **Odluka korisnika.** Keycloak u sopstvenom hostingu je izabran za centralnu prijavu, uz zahtev bez novih plaćenih licenci i servisa. Keycloak je pod Apache 2.0 licencom. Kapacitet hosta i trošak infrastrukture ostaju za proveru. Kreiranje Google naloga i lista se planira preko zasebne Directory API integracije i uključuje se tek kada IT potvrdi da postojeći Workspace paket i raspoložive licence ne stvaraju dodatni trošak. [Licenca](https://github.com/keycloak/keycloak/blob/main/LICENSE.txt) · [Google nalozi i naplata](https://developers.google.com/workspace/admin/directory/v1/guides/manage-users)

## Potvrđeni pravac

Vlasnik predlaže jedan prostor za ankete i glasanja, sa više pitanja, rokom i izveštajem na izabranu mailing listu. Van Skupštine birači mogu biti članovi iz drugih kategorija, članovi IO, NO, oba organa ili članovi jednog ili više timova. Na Skupštini glasaju redovni članovi koji ispunjavaju uslove sednice. Član IO sa više pozicija ulazi jednom u običnu anketu namenjenu IO. Za formalno glasanje IO potrebno je potvrditi osnovicu za kvorum i većinu kada ista osoba drži više mesta. Svaki korisnik u okviru dozvoljenog pristupa može pokrenuti običnu anketu. Ovlašćenje da neko otvori zvanično glasanje u ime Skupštine, IO ili NO izvodi se iz uloge i nadležnosti. Pravila za formalne odluke ostaju u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

## Predlog ponašanja

| Oblast | Predlog |
|---|---|
| Vrste | U istom interfejsu prikazati običnu anketu i zvanične odluke odvojeno, sa jasnim statusom i nadležnim organom. Za formalne postupke koristiti šablon vezan za sednicu, organ i akt. |
| Birači | Prikazati kategorije članstva, organe, timove, core tim (CT) konkretnog događaja i pojedinačne osobe kao izvore birača. GO može za anketu svog događaja izabrati samo svoj CT ili kombinovati svoj CT i IO. Može i dodati konkretne osobe iz opsega za koji ima dozvolu. Podrazumevano je zbir označenih skupova, uz uklanjanje duplikata. Označavanje IO i NO znači svi podobni članovi iz oba organa. Posebna opcija »ograniči na kategorije« omogućava presek, npr. redovni članovi određenog tima. Pre objave prikazati broj birača i sažetak pravila. Konačnu podobnost proverava backend, uz važeći nalog i relevantna ograničenja. Pojedinačni izbor dopunjava publiku obične ankete u dozvoljenom opsegu. Zvanično glasanje proverava spisak prema odobrenom pravilu nadležnog organa. |
| Zamrznuti spisak | Pri otvaranju sačuvati pravilo, vreme preseka i jedinstven skup birača. Za Skupštinu primeniti potvrđeni spisak i uslove sednice. Zasebno utvrditi slučaj suspenzije ili greške otkrivene tokom glasanja. Za zvanično glasanje promenu rešavati dokumentovanim postupkom. |
| Pitanja | Jedno glasanje može imati više pitanja. Za svako pitanje urediti opcije, obaveznost i pravilo jednog izbora ili min/max više izbora. Brojanje i prikaz rezultata su po pitanju. Različite publike ili režime javnosti staviti u posebna glasanja kako se odgovori ne bi mogli povezati kroz isti listić. |
| Rok | Stanja su nacrt, zakazano, otvoreno, zatvoreno, objavljeno i otkazano. Server primenjuje rok i kada se obrada zatvaranja odloži. Vreme prikazati u Europe/Belgrade uz tačan datum. Rok, pitanja, birački spisak i pravila računanja se zaključavaju pri otvaranju formalnog glasanja. |
| Rezultat | Za običnu anketu predlog je automatsko objavljivanje rezultata nakon zatvaranja. Za zvanični postupak brojanje i objavljivanje prate odobreno pravilo, uz evidenciju validacije. Grafikon prati tabelu sa brojevima i imeniteljem. Kod više odgovora jasno prikazati da zbir procenata može preći 100% kada se računa prema broju birača koji su odgovorili. |
| Mejling lista | Autor bira dozvoljenu listu iz registra. Vlasnik liste odobrava svrhu, a opseg primalaca mora odgovarati pravu na rezultat. Za opšte ankete predlog su agregatni grafikoni i link. Za poverljive ili formalne rezultate predlog je kratko obaveštenje i link sa proverom prava u portalu. Posao slanja koristi jedinstven ključ, kontrolisani ponovni pokušaj i evidenciju dostave. |
| Tajnost | OIDC sesija potvrđuje pravo na listić. Pri tajnom glasanju prijava, kutija i izveštaj slede odvojene granice iz plana. Izveštaj po pitanju ne prikazuje pojedinačne listiće, ukrštena pitanja ili male podgrupe koje otkrivaju izbor. |

Za prijem proveriti da GO može da odabere svoj CT, da nema pristup tuđem CT bez odgovarajućeg ovlašćenja, da pri izboru CT + IO osoba koja je u oba i dodatno izabrana po imenu dobija jedan listić, da promena klijentske forme ne širi biračko pravo, da neovlašćeni član ne može da objavi zvaničnu odluku i da zahtev pristigao na ili posle roka bude odbijen. Proveriti i opcije van pitanja, ponovljene opcije, granice min/max, tačan imenilac, pristupačnu tabelu uz grafikon, autorizaciju liste i ponovljeni posao slanja.

## Prijava za više aplikacija

Predlog je jedan pružalac identiteta i po jedan OIDC klijent za opšti portal i svaku buduću aplikaciju. Spring Security radi OIDC Authorization Code tok sa PKCE gde je podešen, verifikuje identitet i otvara server-side sesiju za Angular na istom origin-u. Aplikacije povezuju korisnika po paru izdavalac i subjekt (`iss`, `sub`) nakon kontrolisanog povezivanja naloga. Promena e-pošte ne menja vezu. IdP drži autentifikaciju i MFA/passkeys, a opšti portal određuje članstvo, mandate, timove, pristup zapisima i biračko pravo iz svoje baze. Zatvaranje naloga mora da obuhvati IdP i aktivne lokalne sesije, prema proveri izabranog proizvoda. [Spring Security OAuth2 i OIDC](https://docs.spring.io/spring-security/reference/servlet/oauth2/)

| Opcija | Kada ima smisla | Operativna posledica |
|---|---|---|
| Keycloak | Prvi kandidat za više internih OIDC aplikacija ako IT može da preuzme održavanje. Podržava WebAuthn i passkeys. [Keycloak administracija](https://www.keycloak.org/docs/latest/server_admin/) | Zaseban servis, baza i akreditivi za IdP, nadogradnje, backup i proba oporavka. |
| Authentik | Dobar kandidat ako ga IT već održava ili želi konfigurabilne tokove prijave i oporavka. Podržava OIDC i WebAuthn/passkeys. [OIDC](https://docs.goauthentik.io/add-secure-apps/providers/oauth2) · [WebAuthn](https://docs.goauthentik.io/add-secure-apps/flows-stages/stages/authenticator_webauthn) | Zaseban servis uz održavanje tokova, provere pristupa, backup i proba oporavka. |
| Lokalni identitet | Najmanje servisa kada postoji samo portal i nema neposredne potrebe za SSO. | Portal preuzima oporavak naloga, MFA i migraciju korisnika kada SSO postane potreban. |

Uvesti najviše jednog IdP-a. Pre odluke proveriti pozivnicu, passkey/MFA, gubitak uređaja, deaktivaciju, odjavu iz više aplikacija, restore i primopredaju. Ako se usvoji IdP, plan je jedna poslovna PostgreSQL baza portala i jedna zasebna baza identiteta kada izabrani deployment to traži. One mogu početi na istom klasteru uz zasebne vlasnike i privilegije. Službena tajna kutija ima zasebne zahteve za poverenje. SSO može da objedini naloge budućeg FRator-a i PRator-a, uz zasebne aplikacije, baze i autorizaciju.

## Odluke za vlasnika

1. Da li nalog mladog, alumni ili počasnog člana može da pokrene običnu anketu za celo članstvo ili samo za timove kojima pripada? Da li obzerver ima portal nalog i pravo učešća u posebno namenjenim anketama?
2. Ko otvara, zatvara i potvrđuje rezultat zvaničnog glasanja za Skupštinu, IO i NO? Kod javnog glasanja ko sme da vidi pojedinačne glasove i od kada?
3. Dati jedan stvaran primer pitanja sa više izbora, uključujući maksimalan broj izbora i način određivanja ishoda. Da li je dozvoljena izmena predatog listića pre roka?
4. Ko odobrava liste i prima rezultate? Ko može da održava IdP i da li već postoji zajednički BEST nalog ili IdP koji je upotrebljiv za portal?

Detalji organizacionog modela su u [organima, departmanima i timovima](15_ORGANI_DEPARTMANI_I_TIMOVI.md).

## Šabloni i podsetnici

Prva verzija predviđa šablone za anketu CT-a, konsultaciju CT-a i IO i zvaničnu odluku Skupštine. Pre otvaranja prikazati birački skup, rok, vidljivost, pravilo računanja i odobrene primaoce. Za tajne glasove ciljane podsetnike uključiti samo ako pregledani protokol očuva tajnost i pri takvoj obradi. U drugom slučaju podsetnik ide celoj pozvanoj grupi. Zbirni rezultat po pitanju prikazuje broj podobnih birača, broj predatih listića i jasan imenilac za procentualni prikaz. Kada se rezultatom donese odluka, ovlašćeni korisnik može povezati odobreni zbir sa registrom odluka.

Centar za glasanja predviđa odeljak za formalni prijem, sa odvojenim HR i IO koracima. [Tok i biračka prava](17_PRIJEM_CLANOVA_I_NALOZI.md#formalni-prijem-u-centru-za-glasanja)

### Potvrđeno pravilo brojanja

Vlasnik sistema je potvrdio da u **svim glasanjima jedna osoba ima jedan glas**, bez obzira na broj pozicija ili članstvo u više grupa. Kada se kombinuju IO i NO birači ili se osoba nalazi u više izabranih grupa, osoba se računa jednom. Prosta većina je prvi ceo broj iznad polovine jedinstvenih podobnih birača: floor(N / 2) + 1; npr. šest članova IO znači prag od četiri glasa, čak i ako postoji sedam pozicija. Ovo ne zamenjuje zasebna pravila kvoruma, dvotrećinske većine, tajnosti ili uzdržanih glasova po vrsti formalne odluke.
