# 09 Infrastruktura i održavanje

Polazni predlog je jedan produkcioni host uz odvojenu, šifrovanu rezervnu kopiju i privatno administriranje. Lokalno razvojno i CI okruženje koriste sintetičke podatke, a pristup staging-u je ograničen i ima zasebne tajne, hostnames i baze. Podaci iz produkcije ulaze samo u odobreno migraciono okruženje. Pre planiranja kapaciteta prikupiti agregatne podatke koje dostavi vlasnik. Referentna struktura Nginx/PHP-FPM i alias potiču iz `AGENTS.md` §4.

```mermaid
flowchart LR
  U["Pregledač"] -->|HTTPS| X["Nginx - javni 443"]
  O["Održavalac"] -->|VPN ili ograničen SSH| M["Administrativna mreža"]
  subgraph H["Produkcioni host"]
    X -->|"/api"| A["Spring Boot - privatni port"]
    X --> F["Angular statika"]
    A --> P["PostgreSQL - privatna mreža"]
    A --> V["Privatni volume i karantin"]
    A --> T["Privatne metrike i logovi"]
    M --> A
  end
  P --> J["Konzistentan backup i manifest"]
  V --> J
  J --> B["Šifrovana rezerva van hosta"]
  B --> R["Izolovana proba restore-a"]
```

| Alternativa | Prednost | Cena i uslov |
|---|---|---|
| Jedan VPS i Compose ili systemd | Jednostavan rollout, malo infrastrukturnih komponenti. | Kvar može oboriti portal, DB i primarne fajlove. Operater održava OS, bazu i kopije. Compose je kandidat ako su kontejnerski postupci poznati timu. |
| VPS aplikacija i upravljani DB/storage | Manje lokalnog rada na zakrpama i pravilno ugovorena dostupnost pojedinih servisa. | Dodatni trošak, pretplata, ugovor, privatna povezanost, nezavisna obnova i izlazna strategija. Dobar kandidat ako dežurstvo ili RTO prevazilaze mogućnosti tima. |
| Više replika ili orkestracija | Izolacija kvara i nezavisnije skaliranje. | Load balancer, distribuisane sesije, deljeni storage, više alarma i složenije migracije. Uvesti po merljivim SLO i kapacitetu održavalaca. |

### Kapacitet i troškovi

Hipoteza za probu je do 200 naloga, 20 istovremenih aktivnih korisnika, početnih 20–50 GB dokumenata i fotografija, a osnovni host 2–4 vCPU i 4–8 GiB RAM. Oceniti JVM heap, DB cache, skener, paralelne upload-e, potreban privremeni prostor i lokalno zadržavanje loga. Prostor planirati iz veličine baze, aktivnih i istorijskih fajlova, karantina, privremenih kopija, logova i rasta uz operativnu rezervu. Prvi budžetski scenario je 15–40 EUR mesečno za host, 5–20 EUR za nezavisnu rezervu i dodatak za staging i email prema upotrebi. Ovo su interne radne procene, bez ponude provajdera, poreza i volonterskog rada. Alternative uporediti sa godišnjim ukupnim troškom, vremenom zakrpa, oporavka i primopredaje. Kapacitet postojećeg VPS-a ostaje otvoren.

Predloženi pilot ciljevi su p95 ispod 500 ms za tipične CRUD upite bez prenosa fajla pri dogovorenom opterećenju, RPO do 24 h i RTO do 8 h za jezgro, uz potvrdu vlasnika i probu. Tokom osetljivih izbornih termina ciljeve razmotriti posebno. Planirati alarm za disk, isteka TLS-a, neuspelo skeniranje, poslove zaglavljene iza očekivanog roka, neuspeo backup i vreme od poslednje uspešne restore probe.

### Deployment, bezbednost i primopredaja

- Cilj je isti verzionisani artefakt u staging i prod, release beleške, reproduktivan build i kontrolisan pristup registry-ju. CI proverava testove, ugovor API-ja, zavisnosti, tajne, kontejner i SBOM. Migracije šeme prvo idu u staging, uz kompatibilnost verzije aplikacije tokom rollout-a.
- DB, API port i operativni endpoint-i su privatni. TLS završava na edge-u, a privatni mrežni pristup je minimalno privilegovan. Odvojiti aplikativnu DB ulogu i migracionu ulogu. Tajne držati van Git-a u odobrenom secret store-u ili zaštićenim tajnim fajlovima sa rotacijom i evidencijom.
- Actuator je kandidat za privatne liveness/readiness provere. Pratiti stope 4xx/5xx, p95, DB pool, sporije upite, posao u redu, skener, DB i storage prostor. Struktura loga ima korelacioni ID, trajanje, ishod i naziv operacije užeg opsega. Ograničiti lične podatke, URL query i redakciju tajni prema bezbednosnom planu.
- Backup obuhvata DB, manifest objekata i odgovarajući presek privatnih fajlova, konfiguraciju i plan obnove tajni. Dogovoreni retention i automatski alarmi, generacijske kopije van hosta, odvojene privilegije i proba oporavka. Koristiti kratko zamrzavanje pisanja ili manifest nepromenljivih verzija za konzistentnost. U slučaju strožeg RPO razmotriti WAL/PITR uz odgovarajući storage plan. Kvartalno i pre većih prelaza zabeležiti dokaz restore-a, stvarno RTO/RPO i proveru pristupa.
- Primopredaja podrazumeva dva ovlašćena održavaoca, inventar naloga i isteka, vlasnike modula, uputstvo za izdanje, restore i incident, rotaciju i opoziv pristupa. Mesečno pregledati zakrpe i zadatke, kvartalno kapacitet i pristupe. Sledeći tim prolazi probu oporavka i release-a na staging-u.

U lokalnom kodu `legacy/databaseBackup.php:19–30,76–101,125–127` backup helper cilja pet FR tabela i upisuje i redove u SQL izlaz. Raspored, zaštita i rezultat probnog restore-a ostaju otvoreni. `legacy/birthdayReminder.php:61` poziva mail, a raspored nije potvrđen.
