# 05 Skladištenje fajlova

## Potvrđeno u kopiji

| Kategorija | Tok i dokaz | Granice dokaza |
|---|---|---|
| Opšti dokumenti | Forma i linkovi u `legacy/tpl/dokumentaTable.tpl:1–18,75–87`, AJAX u `legacy/script.js:245–321`, FTP lista i veličina u `legacy/dokumenta.php:271–313,381–405`. Upload preko FTP-a sa imenom iz forme i pragom 25.000.000 B u `legacy/dokumenta.php:183–231`. Prikaz se sortira po nazivu, ekstenziji i veličini. | Imena i ekstenzije dolaze sa FTP liste. Direktorijumi i prava produkcione kopije, MIME, vlasništvo i stvarne veličine su otvoreni. Relativni link za sadržaj na :391 zahteva zasebnu proveru zaštite na HTTP nivou. |
| FR i PR dokumenti | `legacy/frator/dokumenta.php:70–127,218–233`, `legacy/frator/frator_v2/dokumenta.php:58–105,183–195` i `legacy/prator/dokumenta.php:70–127,218–233` imaju isti tip toka. Dodavanje kompanije poziva upis kompanije pa FTP kreiranje foldera (`legacy/frator/kompanijaDodaj.php:32,49–56`). | Baza i FTP imaju odvojene neuspehe. Ime direktorijuma samo po sebi ne dokazuje vlasnika ili pravo pristupa. |
| Zaključani folderi i operativni log | `legacy/ftp.php:10–48` ima listu direktorijuma i proveru zaključavanja koja učestvuje u formiranju brisanja direktorijuma (`legacy/dokumenta.php:345–347`). `legacy/ftp.php:88–104`, `legacy/frator/ftp.php:100–115` i `legacy/prator/ftp.php:199–225` upisuju FTP akcije. | Pravila u UI nisu dovoljna za rekonstrukciju ACL-a. Prisustvo koda loga ne potvrđuje potpun trag. |
| Evidencija dokumenata | Helper-i `dodajDoc` i `nadjiDokumente` rade sa `hr_dokumenti` (`legacy/func.php:3837–3897,3943–3989`). | Odnos evidencije prema svakom FTP objektu i aktivni pozivaoci su otvoreni. |
| Fotografije članova | Kreiranje i izmena proveravaju prijavljeni JPEG MIME i praga od 1.000.000 i 550.000 B, uz putanju sastavljenu od ličnih polja (`legacy/dodajClan.php:49–66`, `legacy/editClan.php:103–157`). Grananja postavljaju grešku, a poziv za premeštanje ostaje u istom bloku. `legacy/tpl/briefClan.tpl:20–23` i `legacy/tpl/listaClanova.tpl:39–44` prikazuju slike. | U `legacy/slike/clanovi/` je 520 JPEG fajlova. Pregled je ograničen na inventar. Lokacija i imena zahtevaju sanitizaciju. |
| Ikone, značke i statika | PNG upload za značke koristi prag 20.000 B, upis putanje i generisanje sive varijante (`legacy/dodajZnacke.php:37–105`). `legacy/tpl/badges.tpl:10` prikazuje grafiku. `legacy/images/` i tematski resursi su kandidati za javnu statiku nakon pregleda. | Učlanjenje i dodela značke ostaju privatni podaci i kada je sama ikona javna. Verzije i prava nad brend materijalom potvrditi. |

Prema `AGENTS.md` §4 Nginx koristi alias za dokumente. U kopiji su `legacy/dokumenti_old/` i `legacy/temp/` prazni. Produkcioni alias, efektivna autentifikacija statike, snimci direktorijuma i stvarne kvote su otvoreni.

## Alternative i preporuka

| Opcija | Prednosti | Trošak, posledice i uslov |
|---|---|---|
| Lokalni namenski volume | Najjednostavniji za jedan host, nizak overhead i predvidivo kopiranje. Lokacija je izbor hostinga. | Jedan domen otkaza. Backup van hosta, šifrovanje diska i backup-a, alarm kvote i zajednički restore sa DB obavezni. Skaliranje na više instanci traži zajedničko skladište. |
| Self-hosted MinIO | S3 interfejs uz kontrolu lokacije. | Sopstvena nadogradnja, monitoring, kapacitet, obnova i provera licence. Zvanični repozitorijum opisuje Community izdanje kao izvorni kod i AGPLv3. Pre eventualnog izbora potvrditi model održavanja i podršku komercijalne ponude. [MinIO](https://github.com/minio/minio) |
| Amazon S3 | Upravljana usluga, izbor regiona, versioning, lifecycle i IAM dostupni po konfiguraciji. | Plaćanje skladišta, zahteva, transfera i kopija. DPA, region, role i test povratka proveriti. Verzije povećavaju iskorišćenje. [S3 versioning](https://docs.aws.amazon.com/AmazonS3/latest/userguide/versioning-workflows.html) |
| Cloudflare R2 | Upravljan S3-kompatibilni interfejs, naplata po prostoru i operacijama. Izlazni prenos R2 se prema cenovniku ne naplaćuje. | Lokacijska sugestija je best effort. Ako je potrebna teritorijalna garancija, proceniti jurisdiction opciju i ugovor. Proveriti tražene S3 operacije, verzije, retention i strategiju nezavisnog backupa. [Cene](https://developers.cloudflare.com/r2/pricing/) · [Lokacije](https://developers.cloudflare.com/r2/reference/data-location/) · [S3 kompatibilnost](https://developers.cloudflare.com/r2/api/s3/api/) |
| DB BLOB | Atomski zapis podataka i malog sadržaja, zajedničke kopije i ovlašćenja. | Rast DB, I/O i vreme restore-a. Razmotriti samo za mali, strogo ograničeni sadržaj kome takva atomika donosi merljivu korist. |

Za jedan host predlog je privatni volume sa nezavisnim šifrovanim backup-om i aplikativnim interfejsom za skladištenje. Model ključeva omogućava prelazak na upravljani S3 ili R2 ako probni restore premaši RTO, nastane potreba za više instanci ili očekivani prostor i saobraćaj učine upravljanu uslugu isplativijom. U trošak upoređivanja uključiti prostor za verzije i rezervne kopije, broj zahteva, mrežni prenos, skeniranje, rad održavaoca i povrat svih fajlova. Lokaciju podataka i ugovore potvrditi pre izbora servisa.

## Predloženi model i tok

`file_record` ima neproziran ID, vrstu, poslovni resurs i vlasništvo izvedeno iz tog resursa, status, retention klasu i datume. `file_version` ima neproziran jedinstven ključ objekta, naziv samo za prikaz, veličinu, utvrđeni MIME, SHA-256, vreme, autora i status skeniranja. Verzije su nepromenljive, zamena objavljuje novu verziju. Evidencija akcija beleži korisnika, objekat, odluku i vreme prema pravilima privatnosti. Folderi su logički resursi sa jasnim ACL pravilima. Disk i servisni nalozi imaju minimalan pristup, a dokumenti se skladište van javnog web root-a.

```mermaid
sequenceDiagram
  actor Clan
  participant API as Spring Boot
  participant DB as Metapodaci i ACL
  participant Q as Privatni karantin
  participant S as Privatno skladište
  Clan->>API: Upload uz sesiju i CSRF
  API->>DB: Provera prava, kvote i identifikatora zahteva
  API->>Q: Upis sa ograničenjem veličine i izračunavanje SHA-256
  API->>DB: PENDING_SCAN
  API->>Q: Pozadinska validacija i skeniranje
  alt Sadržaj prihvaćen
    API->>S: Objavi nepromenljivu verziju
    API->>DB: AVAILABLE
  else Odbijen ili skener nedostupan
    API->>DB: REJECTED ili ponovni pokušaj u karantinu
  end
  Clan->>API: Preuzimanje po ID-u
  API->>DB: Proveri resurs, korisnika, verziju i status
  API->>S: Čitaj dostupnu verziju nakon odobrenja
  API-->>Clan: Sadržaj i kontrolisani HTTP zaglavlja
```

Server generiše storage ključ, razrešava ga ispod dozvoljenog korena i odbija symlink i promene putanje. Naziv normalizovati za prikaz i bezbedno kodirati u Content-Disposition. MIME proveriti iz bajtova i, za fotografije, dekodiranjem i ponovnim kodiranjem uz ograničene dimenzije i uklanjanje EXIF podataka. Uskladiti limite reverse proxy-ja, stream-a, kategorije i ukupne kvote. Ograničiti veličinu i složenost arhiva ili ih isključiti iz MVP-a. Ako skener nije dostupan, fajl ostaje nedostupan. Uobičajen download servirati kroz autorizovani API, uz `nosniff`, kontrolisan `Content-Disposition` i privatni cache režim. Potpisani URL ima smisla za veće prenose posle provere prava. URL se tretira kao bearer pristup sa kratkim rokom, bez beleženja query parametara, i nosi rizik pristupa do isteka nakon opoziva prava. [R2 potpisani URL-ovi](https://developers.cloudflare.com/r2/api/s3/presigned-urls/)

Neuspeh između skladišta i DB rešava ponovljiv posao i periodično usaglašavanje. Provera siročadi koristi karantin i vremensku rezervu pre uklanjanja. Brisanje prvo ukida pristup, zatim briše sadržaj i verzije prema retention politici i pravnom zadržavanju. Kopije imaju sopstvene rokove i ograničen pristup.

## Migracija i prijem

Ovlašćeni operator kasnije pravi manifest u kontrolisanom okruženju, sa izvornom referencom, veličinom, checksum-om, klasom, mapiranim resursom i stanjem ACL. Upariti `hr_dokumenti`, FTP foldere i fotografije sa poslovnim zapisima. Nejasne dozvole, nedostajući i duplirani fajlovi zahtevaju odluku vlasnika. Migrirati po ponovljivim paketima, validirati svaki checksum i brojeve po kategoriji, proveriti duplikate, nepodržane formate, nedozvoljen pristup direktnim ID-jem i promenu uloga. Sadržaj sa nepoznatom klasifikacijom ostaje u karantinu. Obnova mora pokazati da DB metapodaci i privatne verzije vode na isti konzistentan presek. Probe koriste generisane dokumente i fotografije. [Plan prelaska](10_MIGRATION_AND_TESTING.md)
