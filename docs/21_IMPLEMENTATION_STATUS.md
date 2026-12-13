# 21 Status implementacije

Backend koristi Java 27, Spring Boot 4.2.0 i Maven Wrapper sa Maven-om 3.10.3. Frontend koristi Angular 22.3.3 i TypeScript 6.0.3.

## Implementirani tokovi

- Predmeti prijema, HR odluke o obzerveru i mladom članu, potvrda IO i upis sekretara sa istorijom i referencama.
- Knjiga članova koja nastaje pri upisu. Postojeći upisi iz ranije lokalne verzije prenose se migracijom.
- Pretraga imena i prezimena, uključujući srpske dijakritike, filter po četiri kategorije i paginacija.
- Profil sa osnovnim kontakt podacima, sekretarskim ispravkama i evidencijom kategorije na osnovu već donete odluke.
- Evidencija IO/NO mandata i departmanskih dodela, prestanak i poništavanje pogrešnih upisa uz istoriju. Zabrana preklapanja pozicija i paralelnog IO/NO članstva; više različitih IO pozicija istoj osobi je dozvoljeno.
- Departmanska dodela zahteva mandat nadležnog potpredsednika na datum početka. Članstvo u HR departmanu samo po sebi ne daje HR pravo glasa.
- Posebna evidencija HR prava glasa uz HR dodelu, period/reference, sekretarske prestanak/ispravku i istoriju. Efektivni status prati HR dodelu i kategoriju; za prijemnu podobnost dodatno REGULAR. [Obim, API i provere](24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md)
- Validacija, CSRF, server-side sesije za razvoj i zaštita od izgubljenih izmena verzijom zapisa.

Upis prijema, novi član i istorija čuvaju se atomarno. Obzerver ne dobija zapis u knjizi članova. Čitanje knjige je u ovom koraku ograničeno na HR, IO, NO i sekretara. Sekretar ima uređivačka prava. Prikaz imenika i sopstvenog profila za sve članove dolazi uz povezivanje identiteta sa članom. [API prijema](openapi/admissions.yaml) · [API članstva](openapi/members.yaml)

## Provere

Devetnaest integracionih testova proverava uloge, CSRF, redosled, validaciju, ponovljene upise, atomarnost i konkurentne izmene. Obuhvaćeni su prijem, članstvo, mandati, departmani i trke između promene kategorije i dodele mandata. PostgreSQL 18.7 je odabran za lokalni razvoj u verifikovanom opsegu Flyway-a.

Završeni su backend `verify` na PostgreSQL-u 18.7, svih devetnaest testova na PostgreSQL-u i H2 i Angular build. Ceo tok prijema kroz Edge ponovljen je na PostgreSQL razvojnoj bazi, zajedno sa izmenom kontakta, kategorije i pretragom „čl“. Svi podaci u tim proverama su sintetički.

U Edge-u su provereni upis, nadogradnja ranijeg člana, kontakt ispravka, promena kategorije, ponovno učitavanje podataka i NO pristup samo za čitanje. Desktop i mobilni prikaz imaju snimke sa sintetičkim podacima. [Knjiga članova](screenshots/member-book-desktop.png) · [Mobilni profil](screenshots/member-book-mobile.png)

## Preostali rad

Poslovne rute van razvojnog profila ostaju zatvorene do povezivanja autentifikacije. Povezivanje identiteta, službena glasanja, tajna kutija, mentorstvo i timovi događaja su naredni moduli. Evidencija HR prava je implementirana; formalno glasanje o njihovoj dodeli čeka modul glasanja. Keycloak i Google integracija nisu postavljeni. Promene kategorije, organizacione dodele i HR prava trenutno evidentira sekretar uz referencu odluke, bez automatskog izvršavanja propisanog postupka ili izmene stvarnog naloga. Povratak iz alumni i počasnih i suspenzija/zamrzavanje čekaju poseban tok.

U Edge-u su proverene dve IO pozicije, odbijanje paralelnog NO mandata, dodela HR departmanu, sprečavanje nedozvoljene promene kategorije, trajnost podataka, NO pregled i mobilni prikaz. [Detalji mandata i departmana](23_MANDATI_I_DEPARTMANI_IMPLEMENTACIJA.md) · [Desktop](screenshots/member-organization-desktop.png) · [Mobilni prikaz](screenshots/member-organization-mobile.png) · [API](openapi/organization.yaml)

Privremeni razvojni korisnici i lokalni PostgreSQL proces služe sintetičkim podacima. Produkciono postavljanje baze, privilegija, šifrovanja, backup-a i prijave ima sopstveni prijem. [Lokalni razvoj](22_LOCAL_DEVELOPMENT.md)

## Frontend redizajn — završna provera 13.12.2026.

Interfejs koristi Tailwind CSS i Lucide Angular ikone, bez PrimeNG/PrimeUI/PrimeIcons zavisnosti ili oznaka u izvornim fajlovima. Ispravljene su četiri zaostale dekorativne ikone i eksplicitne SVG klase/dimenzije, uključujući mobilno skrivanje strelica. Backend i `portal-api.ts` nisu menjani; API ugovor je isti.

Završni Angular build je uspešan (252.57 kB ukupno, procenjeni prenos 58.64 kB). U in-app browseru na lokalnom portalu provereni su početna, prijava/odjava, čitav HR → IO → sekretar tok sintetičkog kandidata, knjiga, profil, kontakt forma, kategorijska forma, promena select/date polja departmana i disabled kontrole. NO ima knjigu/profil/istoriju bez komandi za izmene ili prikaza prijema. Ovaj prolaz koristi isključivo novu memorijsku H2 bazu, bez promena postojeće lokalne baze. Konzola proverenih prikaza nema error/warn poruke; nema licencnog obaveštenja.

Na 390/768/1024px potvrđeno odsustvo horizontalnog preliva dokumenta. Strelice su na mobilnom skrivene, na desktopu 13px; osnovne ikone 19px i dekoracija 56px. Tastaturni Tab pomera fokus uz vidljiv outline. Reduced-motion pravilo postoji u CSS-u, ali emulacija te sistemske postavke nije izvedena; puna WCAG revizija nije urađena. Ovim prolazom nisu ponavljana sva čuvanja kontakata/kategorija/mandata niti backend integracioni testovi. Zvanični lokalni BEST logo i dalje čeka dostupan/proveren asset.

Osveženi snimci završne Lucide verzije: [Početna](screenshots/best-redesign-desktop.png), [Prijava](screenshots/best-redesign-login.png), [Mobilna prijava](screenshots/best-redesign-mobile-login.png), [Knjiga/profil](screenshots/best-redesign-members.png), [Mobilna knjiga/profil](screenshots/best-redesign-members-mobile.png), [Prijem](screenshots/best-redesign-admissions.png).

## HR pravo glasa — završeno 13.12.2026.

Dodate su četiri HR API operacije i Angular prikaz u profilu člana, sa statusom/podobnošću, evidencijom, prestankom, ispravkom i istorijom. V5 migracija ne dodeljuje prava postojećim HR članovima automatski. Na H2 i izdvojenom PostgreSQL-u 18.7 prošlo je svih 28 integracionih testova (19 postojećih + 9 novih HR). Finalni Angular build i browser QA su uspešni. PostgreSQL repackage naleteo je na otvoreni QA JAR, a naknadni `package -DskipTests` posle zaustavljanja procesa uspešno je završen. [Detalji i ograničenja](24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md) · [API](openapi/hr-voting.yaml)
