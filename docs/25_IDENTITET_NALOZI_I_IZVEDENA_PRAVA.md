# Povezivanje naloga člana i izvedena prava

## Obim

Član već mora biti upisan u knjigu pre izdavanja pozivnice. Sekretar je izdaje uz referencu odobrenog prijema/upisa. Pozivnica je slučajan jednokratni kod važeći 72 sata; u bazi se čuva samo SHA-256 sažetak. Korisnik se prijavljuje preko Keycloak OIDC-a i preuzima vezu sa tačnim parom `iss` + `sub`. Adresa e-pošte nije ključ identiteta. Za instalaciju Keycloak-a i OIDC klijenta čitaju se env vrednosti, ne ugrađuju se u izvorni kod.

Raskid veze briše aktivno mapiranje, ali zadržava audit zapis. Član može imati najviše jedan nalog, a isti OIDC identitet najviše jednu vezu. Izdavanje nove pozivnice zamenjuje prethodnu. Prosleđivanje pozivnice korisniku ostaje ručni, bezbedan korak; nije dodat email servis.

## Efektivna ovlašćenja

Posle povezivanja aplikacija računa role pri svakom zahtevu, prema datumu `Europe/Belgrade`: `ROLE_MEMBER` i kategorija člana; `ROLE_HR` tokom važeće HR dodele; `ROLE_HR_VOTER` uz aktivno posebno HR pravo; `ROLE_IO`/`ROLE_NO` po važećem mandatu; `ROLE_SECRETARY` za važeći mandat sekretara; `ROLE_IT` za važeći mandat VP IT. Kod povezanog naloga ovako izvedene role zamenjuju statičke development role. Nevezani razvojni nalozi zadržavaju postojeće razvojno ponašanje.

Postojeće kontrolerske provere koje koriste `HR` proveravaju pripadnost HR-u. Formalno glasanje i prava za zasebne zapise moraju koristiti dodatna, konkretna pravila biračkog skupa; samo `ROLE_MEMBER` ili departmanska pripadnost za to nisu dovoljni.

## OIDC pokretanje

Spring profil `oidc` uključuje OIDC Authorization Code prijavu, PKCE i povratak na `/`. Angular prikazuje dugme „Prijavi se preko BEST naloga“, koje otvara `/oauth2/authorization/keycloak`. Sesija portala ostaje server-side, uz postojeće HttpOnly, Secure, SameSite=Lax kolačiće i CSRF zaštitu. Keycloak issuer, client ID, client secret i redirect URI čitaju se iz `PORTAL_OIDC_ISSUER`, `PORTAL_OIDC_CLIENT_ID`, `PORTAL_OIDC_CLIENT_SECRET` i opcionog `PORTAL_OIDC_REDIRECT_URI`. Akreditivi nisu zapisani u repozitorijumu.

Logout trenutno opoziva lokalnu sesiju. Federisana Keycloak odjava i administratorsko gašenje naloga u IdP-u traže posebnu proveru i nisu deo ove isporuke. OIDC profil i redirect još nisu provereni sa stvarnim Keycloak realm-om; IT treba da postavi i proveri klijenta, redirect adresu i upravljanje tajnama pre staging-a.

## API

Ugovor je u [`openapi/member-account-link.yaml`](openapi/member-account-link.yaml). Sekretar čita stanje veze, izdaje pozivnicu i ukida vezu. Prijavljeni OIDC korisnik poziva `/session/member-link/claim`. Sve izmene zahtevaju CSRF. Migracije V6 i V7 dodaju mapiranje, audit događaje i pozivnice; ranije migracije nisu izmenjene.

## Ograničenja i sledeće

- Trenutni članovi nemaju automatski nalog; sekretar kreira pozivnicu na osnovu odobrenog upisa, a IT mora obezbediti način da se kod dostavi članu.
- Konkretni Keycloak realm, redirect URI, ko održava IdP, ko tačno dostavlja pozivnicu članu i federisana odjava ostaju operativne odluke.
- Angular build je uspešan. Maven `test` prolazi na H2: **30/30** integracionih testova, uključujući claim, jedinstvenost identiteta, prava izvedena iz HR dodele i raskid veze uz audit.
- Keycloak profil i redirect nisu testirani na staging realm-u jer IT podešavanja nisu dostupna. Produkcionu prijavu smatrati nepotvrđenom do tog prolaza.
- OpenAPI YAML je parsiran SnakeYAML-om; pronađene su 4 putanje. Nije pokrenut pun OpenAPI validator.
