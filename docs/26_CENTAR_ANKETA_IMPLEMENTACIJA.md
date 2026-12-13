# Centar anketa — prva isporuka

## Granica funkcionalnosti

Ova isporuka pokriva **neformalne ankete**. Ne koristi se za zvanične odluke Skupštine, IO, NO niti za formalne HR/IO korake prijema. Tajno glasanje nije implementirano; izbor `javno/tajno` nije ponuđen. Običan portal sa skrivanjem opcija u interfejsu ne bi bio tajna glasačka kutija.

## Ponašanje

- Nacrt sa naslovom, opisom, rokom, pitanjima i opcijama kreira HR, IO, NO ili sekretar. Prijavljeni članovi glasaju samo ako su na zamrznutom biračkom spisku; otvoriti, zatvoriti ili otkazati anketu mogu upravljačke uloge, uz ograničenje vlasništva definisano servisom.
- Biračka publika bira jednu ili više grupa: aktivni članovi sa povezanim nalogom, kategorije YOUNG/REGULAR/ALUMNI/HONORARY, IO, NO, CR/PR/HR/IT ili pojedinačni član. Pravilo ALL_MEMBERS, pojedinačni izbor, IO/NO i departmani uključuju povezane aktivne YOUNG/REGULAR članove; CATEGORY može namerno ciljati i ALUMNI/HONORARY. Backend računa podobnost, a preklapajući skupovi i IO pozicije deduplikuju se po članskom ID-u.
- Pri otvaranju se čuva zamrznuti birački spisak. Kasnije promene članstva ili mandata ga ne menjaju. Nepovezani ili nepodobni nalozi ne mogu predati glas.
- Birač predaje jedan listić po anketi. Listić sadrži odgovor na svako pitanje; opcije i granice proverava backend. Jedinstveni ključevi baze štite od duplog glasa i konkurentnih zahteva.
- Rezultati po opciji se ne vraćaju dok je anketa otvorena. Izlaznost kao broj glasalih i broj birača može biti vidljiva; agregat odgovora se objavljuje tek zatvaranjem. Istek roka zatvara anketu i objavljuje agregat pri sledećem pristupu.
- Za informaciju prikazuje se prag `floor(eligible / 2) + 1` (50% + 1 preko jedinstvenog zamrznutog biračkog skupa). To samo po sebi ne donosi formalnu odluku niti kvorum.
- Predlagač može otvoriti, zatvoriti ili otkazati svoj nacrt/anketu; zatvaranje je takođe dozvoljeno IO-u. Sadržaj nacrta je dostupan samo predlagaču.

## Pravilo „jedna osoba — jedan glas“

Korisnik je potvrdio pravilo za sve postupke: svaki jedinstveni član daje jedan glas, bez obzira na broj IO/NO pozicija ili broj izabranih biračkih grupa. Prosta većina formalnog glasanja koristi `floor(N / 2) + 1` nad jedinstvenim podobnim biračima (šest članova -> četiri glasa). Samo se deduplikacija biračkog skupa koristi u ovoj anketnoj implementaciji; formalni kvorum i većine po vrstama odluka ostaju van obima.

## Implementacija

- Backend: Flyway V8 `poll`, `poll_audience_rule`, zamrznuti `poll_voter`, pitanja/opcije, listić i izbori; servis u `polls/`.
- API ugovor: [`openapi/polls.yaml`](openapi/polls.yaml).
- Rute: `GET/POST /api/v1/polls`, `GET /api/v1/polls/{id}`, `POST /{id}/open`, `/{id}/vote`, `/{id}/close`, `/{id}/cancel`.
- Frontend: sekcija Glasanja sa listom anketa, formom nacrta, glasovima i zbirnim rezultatima.
- Provera: Angular `npm run build` prolazi (365.99 kB raw; 83.74 kB procenjeni prenos); Maven full `test` prolazi sa 32/32 na H2, uključujući Flyway V1–V8. `PollFlowTest` prolazi 2/2, uključujući preklapanje tri grupe, dva mandata jedne osobe i odbijanje ALUMNI kroz ALL_MEMBERS. OpenAPI YAML je parsiran lokalnim SnakeYAML proverivačem (6 putanja); pun OpenAPI validator nije korišćen.

## Ograničenja i sledeće

- Identitet glasača se traži preko tačnog para OIDC `issuer + subject`; razvojni / mock nalozi sami po sebi nisu članski identitet.
- Spisak formalne Skupštine treba da koristi prisustvo i proceduru sednice; običan snapshot aktivnih članova/mandata nije taj spisak.
- Nema formalnih vrsta odluka, kvoruma, većina po pravilniku, više krugova, papirnog rezultata, mailing liste/automatskog mejla, podsetnika ni tajne kutije.
- Treba uraditi browser smoke, PostgreSQL migraciju/test i security review pre staging-a.
