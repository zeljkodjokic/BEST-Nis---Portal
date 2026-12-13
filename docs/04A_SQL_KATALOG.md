# Rečnik podataka i indeks SQL operacija

Ovo je inventar objekata koje imenuje poslovni kod. Nema zapisa iz baze, primera kredencijala ili pretpostavljenog DDL-a. Za svaki objekat navode se kolone pomenute u SQL-u ili pročitane iz rezultata. Fizička šema može imati dodatne kolone. Šifre, brojevi, tekstovi, datumi i novčani iznosi označavaju namenu; PHP poređenje ili konverzija ne dokazuju SQL tip. Čitanje `SELECT *` ne dokazuje primarni ključ.

U tabelama sažeti izvori znače **P** = `legacy/func.php`, **Z** = `legacy/badges.php`, **F** = `legacy/frator/func.php`, **F2** = `legacy/frator/frator_v2/func.php`, **R** = `legacy/prator/func.php`. Brojevi su redovi u tim fajlovima. CR, LF i CRLF računaju se kao po jedan kraj reda, što je važno za `badges.php` i `databaseBackup.php`. Ciljne grupe i transformacije su predlozi. Proveriti fizičke nazive kada se slova razlikuju u upitu i pri čitanju rezultata.

## Portal

| Imenovani objekat | Kolone potvrđene iz koda | Tumačenje i mapiranje | Dokaz |
|---|---|---|---|
| `hr_admin` | `id, user, pass` | Odvojena privilegovana prijava, aplikacija na osnovu korisničkog imena bira ulogu. Odobrene dužnosti dodeliti imenovanim nalozima uz proveru vlasnika. | P:51, 57, 121 |
| `hr_clan` | `id, ime, prezime, nadimak, eMail, brMobil, fakultet, status, tim, datumRodj, datumUcla, slika, napomena, lozinka` | Profil, status članstva i prijava su zajedno. Odvojiti identitet, članstvo i privatnu sliku. Razlikovati istupanje, suspenziju i alumni status uz odluku vlasnika. | P:208, 279, 350, 2391, 2393, 2470, 3287 |
| `hr_mapdodnos` | `id, idRod, idBebe, datum, napomena` | Dve različite veze ka članu. U novom modelu identifikovati obe osobe i sačuvati datumsko značenje. Proveriti da li je više aktivnih mentora dozvoljeno. | P:726, 871, 873, 986, 1051 |
| `hr_izvestaj` | `id, idKoPise, idOKome, tip, datum, program_ocena, odnos_ocena, kom_ocena, vodjstvo_ocena, prez_savet_ocena, tip_pomoc_ocena, org_briz_ocena, zadatak_opis, zadatak_ocena, odnos_plus_opis, promena_opis` | Autor i predmet vode ka članu. Sačuvati vrstu obrasca, skale i ograničen pristup. Ne zaključivati intervale ocena iz imena. | P:2530, 2532, 2534, 3040, 3056, 3093, 3102 |
| `hr_projekat` i `hr_dogadjaj` | `id, naziv, organizator, pocetak, kraj, mesto, opis, napomena, odgovoran, fratori` | Uvoz kao aktivnosti sa označenom vrstom. Stari ID ostaje u izvornom prostoru. Odgovorne i FR uloge izdvojiti u veze. | P:1240, 1242, 1304, 1329, 1331, 1492, 1494, 1575, 1639, 2094, 2133 |
| `hr_clanprojveza` | `id, idClana, idProjek, uloga, napomena, opis` | Učešće člana u projektu. Opis i napomena su odvojeni atributi. Razjasniti oznake odobrenja pre razdvajanja na status i belešku. | P:1404, 1406, 2002, 2188, 3529, 3610 |
| `hr_clandogveza` | `id, idClana, idDogadj, uloga, napomena, opis` | Učešće na događaju. Vrsta i stari ID vode ka odgovarajućoj aktivnosti. | P:1737, 1739, 2056, 2240, 3570, 3812 |
| `hr_clanarina` | `id, idClana, datum, datumKraj, iznos` | Uplata i period važenja. Provere koriste poređenje dana. Valuta, fizička preciznost i jedinstvenost po periodu su otvorene. | P:3347, 3378, 3416, 3461, 3502 |
| `hr_znacke` | `ID, NAZIV, PUTANJA, VREDNOST` | Katalog sa slikom i vrednošću. `IDZ` je alias u jednom rezultatu. | Z:34, 94, 102, 153, 261 |
| `hr_clanznackaveza` | `ID, IDCLAN, IDZNACKA, OPIS` | Dodela članu uz opis. Brisanje kataloške stavke u kodu prethodno briše dodele. Razmotriti arhiviranje ako vlasnik traži istoriju. | Z:34, 206, 309, 353, 364 |
| `hr_dokumenti` | `id, naziv, opis, lokacija` | Katalog dokumenta; referenca iz baze zahteva proveru postojanja i vlasništva nad fajlom. Dokaz ovde ne pokazuje veličinu, MIME, checksum ili ACL kolone. | P:3856, 3970 |
| `hr_vesti` | `vest, datum` | Unos vraća ID koji se koristi pri kreiranju glasanja. Ime fizičkog ključa proveriti u DDL-u. | P:3879, 3920, 4173, 4420, 4429, 4439 |
| `hr_vest` | `id` u jednom uslovu brisanja | Moguć pogrešan naziv u kodu. Ne praviti novi entitet dok vlasnik ne dostavi šemu i željeno ponašanje. | P:4534, 4536 |
| `hr_poruke` | `id, ko, kome, poruka, datum, status` | Pošiljalac, primalac, vreme i status čitanja. Proveriti posebne primaoce iz koda zasebno pre pretvaranja u FK. | P:4206, 4241, 4288, 4322, 4374; `legacy/menuClan.php:93`; F:514 |
| `hr_glasanje` | `id, ime, datumP/datum­p, datumK/datumk, koglasa, tip, idv, opis, prekraja, kokako` | Upis koristi pomešanu veličinu slova, rezultat i deo upita mala slova. Vreme i pravila vidljivosti potvrditi. `idv` povezuje vest nastalu pri objavi. | P:4439, 4689, 4700, 4708, 4881, 4915, 4921, 4923 |
| `hr_opcije` | `id, idg, ime` | Opcija pripada glasanju. Grupisanje rezultata po imenu može spojiti istoimene opcije. Čuvati ID opcije u mapiranju. | P:4497, 4719, 4763, 4940 |
| `hr_glas` | `id, idc, ido` | Povezuje člana sa opcijom. Istorijske izbore tretirati kao identifikujuće podatke. Status vidljivosti u interfejsu ne uklanja tu vezu. | P:4801, 4841, 4940, 5036, 5190 |
| `hr_fr_feedback` | `app, type, feedback` | Zajednički prijem povratnih informacija. Uvesti opseg uvida i rok pre uvoza slobodnog teksta. | P:5240; F:1452; F2:1597; R:1361; `legacy/viewFeedback.php:18`, `:24` |
| `hr_fr_ftplog` | `IDCLAN, AKCIJA, DATUM` | Trag operacija sa fajlovima iz sva četiri FTP pomoćna fajla. Nije potvrđen sveobuhvatan ili nepromenljiv audit. | `legacy/ftp.php:99`, `legacy/frator/ftp.php:111`, `legacy/frator/frator_v2/ftp.php:99`, `legacy/prator/ftp.php:217` |

## FRator, FRator v2 i PRator

| Imenovani objekat | Kolone potvrđene iz koda | Tumačenje i mapiranje | Dokaz |
|---|---|---|---|
| `kompanije` | `id, imeKompanije, delatnost, grad, opis, telefon, fax, email, adresa, webadresa, folder, datumPocetka, datumZavrsetka, user, password`; v2 i `aktivna` | Partner FR. Kod čita polja za pristup. Ne prenositi njihove vrednosti u nov sistem. Aktivnost iz v2 i vremenske atribute potvrditi u šemi. | F:397, 437, 1309, 1326; F2:414, 422, 428, 436, 455 |
| `pr_mediji` | `id, imeMedija, delatnost, grad, opis, telefon, fax, email, adresa, webadresa, folder` | Partner PR. Zadržati domen, istorijski ID i odvojeni pristup. Sam naziv ili grad nisu dovoljni za spajanje sa kompanijom. | R:338, 344, 351, 374, 1232 |
| `fr_grad` | `id, imeGrada` | Zajednički šifarnik. Razrešava se u oba modula. | F:1350, 1372; R:1256, 1278 |
| `fr_delatnost`, `pr_delatnost` | `id, naziv` | Zasebni šifarnici. Razrešiti da li se delatnost partnera čuva kao broj, naziv ili lista pre postavljanja FK. | F:1425; F2:1570; R:1332 |
| `fr_evkom`, `pr_evkom` | `idk, ide, dp` | Partner i aktivnost određena parom vrsta–ID. `idk` u PR označava medij. | F:144, 1263, 1288; F2:1408, 1433; R:120, 1169, 1194 |
| `fr_zaduzenja`, `pr_zaduzenja` | `idk, ide, dp, idc` | Član zadužen za partnera u okviru aktivnosti. Kandidate za jedinstvenost četvorke proveriti na dozvoljenim ponavljanjima. | F:171, 296, 323, 344; F2:340; R:147, 239, 266, 287 |
| `fr_kontaktosoba`, `pr_kontaktosoba` | `id, idk, ime, telefon, email, funkcija, napomena` | Kontakti povezani sa partnerom. Minimalan pristup i ograničeno čuvanje direktnih kontakata. | F:796, 847, 871, 892; F2:992; R:711, 762, 786, 807 |
| `fr_komentar`, `pr_komentar` | `id, idc, ide, idk, datum, komentar, tip, dp` | Autor, partner i kontekst aktivnosti. Izmena i brisanje dokazuju promenljivost zapisa. Uvoz slobodnog teksta zahteva odobrenje. | F:494, 913, 924, 1114, 1137; F2:515, 517; R:408, 828, 839, 1020, 1043 |
| `frator_admin` | `idClana` | v2 razdvaja niz i ponovo upisuje celu kolonu bez filtera reda. Svako odobreno članstvo mapirati u zasebnu dodelu konkretnom ID-u. PR koristi zasebnu logiku pristupa. | F:1482; F2:1632, 1654, 1665, 1703, 1738 |

## Napomene o obuhvatu

Skenirani su tekstualni PHP, šabloni, JavaScript, rezervne kopije koda i tekstualne datoteke u stablu. Poslovni SQL čine centralne funkcije portala i tri CRM varijante, četiri datoteke za rad sa FTP-om, značke, pregled feedback-a i pomoćni backup. Distribucijski Smarty primeri sa PDO pristupom MySQL bazi služe kao primeri resursa i keširanja, bez dokaza o korišćenju kao poslovne baze (npr. `legacy/prator/smarty/demo/plugins/resource.mysql.php`, `legacy/frator/frator_v2/smarty/demo/plugins/cacheresource.mysql.php`). HTML elementi `select` nisu SQL. Generisani prikazi i sadržaj datoteka ne koriste se za rekonstrukciju produkcionih redova. Potpunost stvarne šeme, objekti koje aplikacija ne pominje i dinamički izabrane tabele u backup funkciji ostaju otvoreni.
