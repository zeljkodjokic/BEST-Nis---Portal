# 08 UI i korisničko iskustvo

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

## Predlog dizajna

Responzivni portal sa stalnom navigacijom na širokom ekranu, sažetom mobilnom navigacijom i početnim pregledom prilagođenim ulozi. Vizuelni identitet uskladiti sa odobrenim BEST Niš logom i bojama. Kandidat za tipografiju je Inter sa podrškom za srpske dijakritike. Dizajn tokeni definišu boju, kontrast, prostor, tipografiju, fokus, status i validaciju. Svetla i tamna tema prate sistem uz izbor korisnika. Boja i ikone uvek imaju i tekstualni ili pristupačni ekvivalent. Animacije koristiti za prelaz konteksta i feedback, poštovati reduced motion.

| Opcija | Prednosti | Ograničenja i preporuka |
|---|---|---|
| PrimeNG sa CSS tokenima | Tabele, filteri, kalendar i forme ubrzavaju rad. Jedan skup pravila teme. | Vizuelne i pristupačne obrasce proveriti na stvarnim ekranima. Preporučen kandidat uz probu kompatibilnosti, fokus, kliktanje i čitač ekrana. |
| PrimeNG i Tailwind CSS | Doslednije raspoređivanje i brzi responzivni ekrani. | Potreban dogovor o CSS slojevima i vlasništvu tema. Uvesti Tailwind za raspored samo ako smanjuje ponavljanje nakon probnog ekrana. |
| Angular CDK i sopstvene komponente | Veća kontrola i manje tuđih vizuelnih odluka. | Više rada na složenim tabelama, tastaturi i održavanju. Razumno za mali broj celina ili ako PrimeNG ne prođe proveru. |

Cilj je WCAG 2.2 AA. Uključiti skip link, semantičku strukturu, čitljive labele, pristup tastaturom i vidljiv fokus, validaciju tekstom, upravljanje fokusom dijaloga i poruke asistivnim tehnologijama. Proveriti tab redosled, kontrast, prelamanje pri uvećanju i dodirne ciljeve. Forme čuvaju unos pri rešivoj grešci i prikazuju grešku uz polje i zbir. Tabele imaju filtriranje, server-side paginaciju, pristupačno sortiranje i mobilni prikaz ključnih kolona. U skupim pogledima koristiti skeleton uz opis stanja, jasan prazan prikaz, retry i potvrdu posledica opasnih radnji. [WCAG 2.2](https://www.w3.org/TR/WCAG22/)

## Ekrani i predloženi prioriteti

| Oblast | MVP kandidat | Kasnije ili opciono |
|---|---|---|
| Početna i navigacija | Moje aktivnosti, nepročitane vesti, prečice prema dozvoli, lista predstojećih aktivnosti. | Podešavanje sadržaja, globalna pretraga iz više modula uz objektne dozvole. |
| Članstvo i HR | Filteri po statusu i timu, detalj sa odvojenim sekcijama za profil i HR, ograničen pristup mentorstvu prema odluci o obimu. | Onboarding kontrolna lista, podsetnici i izveštaji sa minimalnim ličnim podacima. |
| Članarina | Moja obaveza, potvrda transakcije, uski blagajnički pregled, korekcija uz razlog. | Izveštaji i odobreni izvoz, samo uz potvrdu finansijskih pravila. |
| Projekti i događaji | Kartice i tabela sa ulogama i učesnicima, moj kalendarski pregled. | Kanban, deljeni kalendar i odobrena iCalendar integracija. |
| Glasanje | Posle odluke o modelu, jasan tip glasanja, rok, potvrda prijema i objava u predviđenom trenutku. | Izveštaj o postupku i eksport agregata prema politici pristupa. |
| Dokumenti i fotografije | Privatna biblioteka, filteri, upload sa napretkom i statusom skeniranja, kontrolisani download. | Istorija verzija u UI, obaveštenja i odobravanje. |
| Značke i vesti | Vesti po podobnosti, značke prema potvrđenom prioritetu. | Moderiranje, personalizovane pretplate i podešavanje obaveštenja. |

Kalendar, izveštaje i globalnu pretragu širiti prema potražnji. PWA je opciona uz offline keširanje samo javne statike i proveru odjave. Opcioni AI ograničiti na odobrene sadržaje uz objektna prava, procenu obrade, bez slanja privatnih dokumenata neodobrenom dobavljaču. Za prijem proveriti pet ključnih tokova sa sinte­tičkim nalozima i različitim ulogama na telefonu i desktopu, uz tastaturu i čitač ekrana. Odabrani tipični ekrani treba da rade i sa sporom mrežom, praznim rezultatima, greškama i isteklom sesijom. [Funkcionalni kriterijumi](02_REQUIREMENTS.md)

## Predlozi unapređenja glavnog portala

| Prioritet | Predlog | Proverljiv ishod |
|---|---|---|
| Pilot | Vođena revizija i prijem članova | HR iz istog pregleda vidi obzervere za reviziju i evidentira odluku. Odobren prijem otvara korake za članski nalog i mentora. Odložena dodela ima vlasnika i rok. |
| Pilot | Kalendar sa prikazom obaveza | Moj BEST prikazuje rokove za glasanje, sastanke, zaduženja i događaje relevantne članu. Filtriranje i proveru vidljivosti radi backend. |
| Pilot | Jedinstveno mesto za odluke i važeća dokumenta | Član može da pronađe odobrenu odluku ili trenutnu verziju akta kom je ovlašćen da pristupi. Iz dokumenta se vidi verzija, datum važenja i vlasnik. |
| Pilot | Jasna stanja i samouslužni profil | Član može da ažurira dozvoljene kontakt podatke i vidi kome da se obrati za ispravku statusa, mandata ili zaduženja. Portal prikazuje uspeh, grešku i naredni korak. |
| Posle pilota | Pozivi, prijave i raspodela zaduženja | GO objavi poziv za događaj, pregleda prijave, dodeli uloge i vidi nepokrivene pozicije. Razlikovati prijavu, članstvo i administrativno pravo pristupa. |
| Posle pilota | Centar za obaveštenja i sažeci | Član bira sažetak za redovne novosti. Obavezni rokovi i pozivi slede pravila odgovarajućeg procesa. Destinacija i sadržaj proveravaju se prema pravima. |
| Posle pilota | Pretraga uz proveru prava | Pretraga povezuje imenik, događaje, dokumente i objavljene odluke. Rezultati i brojevi se filtriraju pre prikaza. Privatni HR zapisi imaju zaseban opseg pristupa. |
| Nakon potvrde pravila | Moj pregled članarine | Član vidi sopstveno stanje i evidentirane uplate. Blagajnik vidi izuzetke i korekcije uz audit. |

Predlog za sređivanje postojećih podataka je da se prvo usaglase statusi i nazivi timova, duplikati i istorijske uloge, pa tek onda mapiraju podaci. Nejasni zapisi imaju izuzetak za pregled vlasnika. Novi interfejs koristi srpski latinicom, pristupačne tabele na telefonu i dosledna stanja. [Migracija](10_MIGRATION_AND_TESTING.md)

QR kontakt na profilu je kasnije proširenje. [Opis funkcije](17_PRIJEM_CLANOVA_I_NALOZI.md#ideja-za-kasnije)
