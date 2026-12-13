# 16 Granice glavnog portala i aplikacija departmana

**Potvrđen redosled.** Prvo osposobiti glavni portal. Dalji obim specijalizovanih aplikacija potvrđuje se po departmanu. Članstvo, mandati, timovi, događaji, Skupština, glasanja i registar odluka su zajednička osnova. Departmani u portalu dobijaju radne prostore kada im treba pregled članova, zadataka i dokumenata uz postojeća prava. Posebnu aplikaciju uvesti za tok koji ima svog vlasnika i potrebna su mu specijalizovana pravila. FRator i PRator ostaju planirani kao zasebne buduće aplikacije. Departmani za odnose sa kompanijama (CR/FR), PR, HR i IT i Izvršni odbor (IO) imaju različite nadležnosti. [Organi i timovi](15_ORGANI_DEPARTMANI_I_TIMOVI.md)

## Alternative

| Pristup | Prednosti | Nedostaci |
|---|---|---|
| Sve kao moduli glavnog portala | Jedan deployment i navigacija. Zajedničke transakcije, prava i lakši backup. Pogodno za slične evidencije i zajedničke tokove. | Specijalizovani CRM i poverljiviji podaci proširuju opseg portala. Prava, nadogradnje i održavanje moraju ostati razdvojeni po modulima. |
| Posebna aplikacija za svaki tim odmah | Samostalan razvoj, jasna evidencija po departmanu i nezavisna prava. | Više aplikacija, baza, integracija i postupaka oporavka koje isti volonterski tim mora održavati. Više troška pre potvrde da departmani imaju zaista različite potrebe. |
| Glavni portal prvo, specijalizovane aplikacije fazno | Brzo uspostavlja zajedničku osnovu. Omogućava da vlasnici departmana utvrde šta se zaista koristi i kada je izdvajanje opravdano. | Treba od početka utvrditi vlasnike podataka i API granice. Kasnije izdvajanje zrelog toka zahteva kontrolisanu migraciju. Preporučeni pristup. |

## Gde koji tok pripada

| Oblast | Preporučena lokacija | Šta se vodi |
|---|---|---|
| IO | Glavni portal | Mandati, sednice, dnevni red, zapisnici, odluke, glasanja i praćenje izvršenja. Ograničen radni prostor IO koristi zajedničke podatke o članstvu i organima. |
| CR/FR | Budući zaseban CRM, prvi kandidat za pilot ako je najveća potreba | Registar firmi, kontakt osobe, odgovorna osoba, istorija kontakta, dogovoreni sledeći korak, rok i Kanban po fazama. Veza sa konkretnim događajem kroz stabilan ID iz portala. |
| PR | Buduća zasebna aplikacija ako postoje specijalizovani tokovi | Registar medija i kontakata, kampanje, kalendar objava, odobravanje i praćenje rezultata. Opšti kalendar i odgovorne osobe mogu ostati vidljivi u portalu prema dozvoli. |
| IT | Početi zajedničkim radnim prostorom ili postojećim alatom za projekte | Projekti, zahtevi, zaduženja i primopredaja. Repo, issue tracking i deploy mogu ostati u alatu koji ih već vodi. Posebna aplikacija ima smisla ako postoje ponovljivi IT procesi koje ti alati ne pokrivaju. |
| HR | Osnovni tokovi članstva u portalu. Osetljivi HR rad u ograničenom modulu ili kasnije posebnoj aplikaciji | Portal vodi obzervere, zvanične promene statusa i dodele mentora. Treninzi, HR plan aktivnosti i poverljive beleške i izveštaji imaju sopstvenu politiku pristupa. Odvojena aplikacija ima smisla ako su potrebni zaseban pristup, retention, odgovorno lice ili izolovan oporavak. |

## Podaci, pristupi i redosled

- Glavni portal je izvor za identifikator člana, kategoriju, mandat, pripadnost timu, događaj i zvaničnu odluku. Zasebna aplikacija je vlasnik svojih firmi, kontakata, kampanja ili drugih specijalizovanih evidencija. Kad rad u HR-u rezultuje promenom statusa, odobrena odluka se knjiži jednom u portalu.
- Za prvu verziju predlog je jedna poslovna PostgreSQL baza portala. Kada se uvede zasebna aplikacija, predlog je njena baza sa sopstvenim pristupom i obnovom, uz bezbednu razmenu minimalnih podataka preko API-ja. Stabilni ID-evi povezuju sisteme. Izbeći direktne upise i SQL spajanje između aplikacija.
- Jedan OIDC pružalac identiteta omogućava zajedničku prijavu. Svaka aplikacija dobija svog klijenta i objektna ovlašćenja. Matični portal može da ponudi navigaciju ka zasebnim aplikacijama. Pristup CRM ili HR zapisima proverava njihov vlasnik. [Glasanje i SSO](14_GLASANJA_I_SSO.md)
- Prvo realizovati odobrene prioritete glavnog portala. Posle pilota proveriti koji departman ima dovoljno različit tok, jasnog vlasnika i kapacitet za rad, zakrpe i backup. Za CR/FR pilot odabrati osnovne faze kontakta i dodele pre proširenja. Za PR i HR potvrditi svrhe i prava, a za IT šta već pokriva postojeći alat.
- Izdvajanje odobriti kada postoji merljiv problem u zajedničkom rešenju ili opravdana izolacija i kada korist pokriva dodatne troškove održavanja. Dokaz može biti različit životni ciklus zapisa, uža publika kontakata, nezavisni rokovi brisanja ili ponovljiv tok sa konkretnim vlasnikom.
