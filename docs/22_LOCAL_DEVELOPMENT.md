# 22 Lokalno pokretanje

Koristiti Java 27 i Maven Wrapper. Podaci i preuzeti alati za razvoj ostaju u ignorisanom direktorijumu `backend/.local/`. Unositi sintetičke podatke.

## PostgreSQL na Windows-u

Iz korena projekta, uz JDK 27 i Windows tar:

```powershell
$env:JAVA_HOME = 'C:/Program Files/Java/jdk-27.0.1.1'
$secret = Read-Host 'Lokalna DB lozinka (16+ znakova)' -AsSecureString
$env:PORTAL_LOCAL_DB_PASSWORD = [System.Net.NetworkCredential]::new('', $secret).Password
.\scripts\local-postgres.ps1 Start
```

Skripta koristi Zonky test paket PostgreSQL 18.7, proverava SHA-256 pre prvog raspakivanja i pokreće zaseban proces na `127.0.0.1:55432` sa SCRAM prijavom i UTC vremenskom zonom. Pri ponovnom pokretanju zadržava postojeći razvojni klaster i njegovu lozinku. Zaustavljanje je `./scripts/local-postgres.ps1 Stop`. Binarni paket služi lokalnoj proveri. Produkcija zahteva zaseban odobren deployment i aplikativne privilegije. [Zonky test binarni paketi](https://github.com/zonkyio/embedded-postgres-binaries)

Prvi build preuzima JDBC driver. Zatim se iz istog korenskog terminala kreiraju prazne baze:

```powershell
Push-Location backend
.\mvnw.cmd -DskipTests package
Pop-Location
$driver = Get-ChildItem "$env:USERPROFILE/.m2/repository/org/postgresql/postgresql/*/postgresql-*.jar" -File |
    Where-Object { $_.Name -match '^postgresql-\d+(\.\d+)+\.jar$' } |
    Sort-Object LastWriteTime -Descending | Select-Object -First 1
& "$env:JAVA_HOME/bin/java.exe" --class-path $driver.FullName scripts/LocalDatabaseSetup.java
```

Kreira se `portal_dev` za ručnu probu i odvojeni `portal_test` za testove. Postojeće baze ostaju sačuvane. Testovi brišu samo sadržaj aplikativnih tabela svoje test baze. Java pomoćna skripta koristi fiksnu lokalnu adresu i ta dva naziva.

## Backend i frontend

U terminalu sa navedenim DB promenljivama:

```powershell
$env:SPRING_PROFILES_ACTIVE = 'dev'
$env:PORTAL_DB_PASSWORD = $env:PORTAL_LOCAL_DB_PASSWORD
$loginSecret = Read-Host 'Razvojna lozinka naloga (16+ znakova, najviše 72 UTF-8 bajta)' -AsSecureString
$env:PORTAL_DEV_PASSWORD = [System.Net.NetworkCredential]::new('', $loginSecret).Password
Set-Location backend
.\mvnw.cmd spring-boot:run
```

Razvojni korisnici su `hr`, `io`, `sekretar` i `no` sa zasebnim ulogama, uz unetu razvojnu lozinku. Privremeni lokalni korisnici i BCrypt heš su u memoriji. Produkciona prijava i Argon2id pripadaju povezivanju Keycloak-a. Backend sluša na `127.0.0.1:8080`. Produkcione poslovne rute ostaju zatvorene.

U drugom terminalu, iz `frontend/`:

```powershell
npm ci
npm start
```

Otvoriti `http://127.0.0.1:4200/` i izabrati Članstvo. Podpregledi su Knjiga članova i Prijem kandidata. NO vidi knjigu, dok HR, IO i sekretar imaju i odgovarajuće radnje prijema. Angular prosleđuje `/api` backend-u, uz istu origin sesiju i CSRF. U podrazumevanom razvojnom profilu koristi se PostgreSQL. Za probu bez PostgreSQL-a postaviti `SPRING_PROFILES_ACTIVE=dev,dev-h2`. Postojeća H2 baza ostaje u `backend/.local/portal` i koristi prvobitnu razvojnu lozinku.

## Provere

```powershell
# Iz backend/ za H2 testove
.\mvnw.cmd verify

# Iz backend/ za izolovani lokalni PostgreSQL
$env:PORTAL_TEST_DB_PASSWORD = $env:PORTAL_LOCAL_DB_PASSWORD
.\mvnw.cmd test '-Dportal.test.db.url=jdbc:postgresql://127.0.0.1:55432/portal_test' '-Dportal.test.db.user=portal_local'

# Iz frontend/
npm run build
```

Devetnaest integracionih testova proverava prijem, članstvo, mandate i departmane, uključujući odbijene pristupe, konkurentne izmene, ispravke, istoriju kategorija i Unicode pretragu. PostgreSQL test profil prihvata samo naznačenu lokalnu test adresu. Službeno glasanje i aktivacija stvarnog naloga su naredne faze.

Na profilu člana nalazi se odeljak „Mandati i departmani“. Sekretar može evidentirati mandat ili departmansku dodelu, prestanak i ispravku pogrešnog upisa. Datum prestanka je prvi dan bez dodele. Za departman se bira mandat nadležnog potpredsednika koji važi na datum početka. Svaka promena zahteva referencu odluke. Ostale razvojne uloge imaju pregled. [Pravila i ograničenja](23_MANDATI_I_DEPARTMANI_IMPLEMENTACIJA.md)
