# 18 Departmansko članstvo, IT projekti, skladište i pristup

## Departmani i pravo glasa u HR-u

**Dopuna 13.12.2026:** korisnik je odobrio implementaciju posebne evidencije već donetih odluka. Sekretar evidentira pravo za mladog ili redovnog člana uz konkretnu HR dodelu i referencu; pravo važi najduže dok ta dodela traje. Za prijemna glasanja dodatno ostaje uslov redovnog članstva. Stvarno glasanje, pragovi i prvi skup birača ostaju za naredni modul. [Obim i implementacija](24_HR_PRAVO_GLASA_IMPLEMENTACIJA.md)

Vlasnik predlaže da nadležni potpredsednik bira i raspoređuje članove svog departmana. U portalu izbor ili poziv beleži člana, departman, važenje dodele i ovlašćenog potpredsednika. Osoba koja vodi više departmana dobija zaseban opseg po svakom važećem mandatu. Operativna uloga i pristup privatnim dokumentima određuju se prema departmanu i konkretnom poslu.

U HR-u se članstvo u departmanu i pravo glasa evidentiraju odvojeno. Vlasnik potvrđuje da **o sticanju prava glasa odlučuju postojeći članovi HR-a sa pravom glasa zajedno sa potpredsednikom za HR**. Ako je potpredsednik već u biračkom skupu, evidentira se jednom. Ovlašćeni HR otvara poseban formalni šablon u Centru za glasanja. Kandidat je vezan za aktivnu HR dodelu. Birački spisak se zaključava pri otvaranju prema pravilima koja važe za konkretan postupak. Tek pozitivan i zatvoren ishod evidentira novu dozvolu sa vremenom važenja i referencom odluke. Za glasanja o prijemu zadržava se uslov da je birač redovni član. Pravilnik čl. 6.1, 7.1 i 9.3 opisuje krug punopravnih HR članova, dok dodatno pravilo sticanja prava glasa treba formalno potvrditi pre primene na te postupke. [Formalni prijem](17_PRIJEM_CLANOVA_I_NALOZI.md)

Potvrditi ko može postati glasač HR-a, ko ima pravo da otvori glasanje, potrebnu većinu, trajanje i opoziv prava, postupak ako nema važećih glasača i da li postoje posebna pravila za pojedine vrste odluke. Do tada dodatno pravo tretirati kao predloženu novu politiku, bez automatskog uskraćivanja prava propisanih aktima. Prijemni scenariji obuhvataju dodavanje u HR bez automatske dodele glasa, pozitivan i negativan ishod, pokušaj glasanja van kruga i odsustvo retroaktivnog uticaja na stare biračke spiskove.

## IT projekti i profil

Predlog za **prvo izdanje** je jednostavna evidencija IT projekata u glavnom portalu, ako IT želi da je koristi odmah. Potpredsednik za IT ili lice sa izričito dodeljenim pravom kreira projekat i evidentira naziv, opis, stanje, datume, vidljivost i članove tima sa ulogama. Na profilu člana prikazuju se njegovi aktuelni i završeni projekti koje posmatrač sme da vidi. Vredi razlikovati dodelu na projektu od pristupa repozitorijumu i pravima nad servisima. Repo, detaljni zadaci i deployment mogu ostati u postojećim alatima. Napredne table, integracije i zasebna IT aplikacija idu posle potvrde potrebe. [Granice portala i departmana](16_GRANICE_PORTALA_I_DEPARTMANA.md)

## Dokumenti i fajlovi

Za prvo izdanje predlog je privatna biblioteka sa osnovnim upload-om, download-om, verzijom važećeg akta i vezom prema sednici, odluci, događaju, projektu ili departmanu. Svaki dokument ima vlasnika, klasu vidljivosti i pravilo pristupa po konkretnom resursu. Za poverljive HR dokumente i audit glasanja potreban je uži opseg. Pre puštanja proveriti pristup direktnim linkom, opoziv pristupa, karantin i povrat iz šifrovane kopije.

Ako produkcija počinje na jednom hostu i proba oporavka zadovolji ciljeve, preporuka ostaje privatni namenski volume van web root-a i PostgreSQL za metapodatke. U aplikaciji koristiti stabilne storage ključeve i ograničen interfejs, da prelaz na S3 ili R2 ne menja poslovne reference. S3/R2 razmotriti ako više instanci treba da deli fajlove, rast prostora menja ukupni trošak ili proba oporavka pokaže da volume ne postiže cilj. Ugovor, lokaciju, backup i kompatibilnost proveriti pre izbora. [Detaljna analiza skladišta](05_FILE_STORAGE.md)

## Registracija, autentifikacija i autorizacija

| Oblast | Predlog za glavnu aplikaciju |
|---|---|
| Prijava za članstvo | Poseban obrazac vodi kandidata u HR evidenciju. Potvrda prijema u probni period formira status obzervera. Obrazac je radni ulaz za prijem u udruženje. |
| Aktivacija naloga | Posle potvrde IO i upisa mladog člana u knjigu, IT dobija zadatak ili odobreni IdP pokreće pozivnicu. Član aktivira nalog jednokratnom pozivnicom i upisuje svoj faktor. Obzerver nema nalog portala. Prva aktivacija je tek po prijemu i upisu u članstvo. |
| Autentifikacija | Ako se usvoji Keycloak ili Authentik, Spring Security koristi OIDC, a Angular radi sa server-side sesijom portala. Lokalni identitet je alternativa ako IdP još nema održavaoca i plan oporavka. Za privilegovane uloge planirati jaku autentifikaciju i kontrolisan oporavak. |
| Autorizacija | Backend proverava kategoriju članstva, važeći mandat, dodelu u departmanu/projektu, posebno HR glasačko pravo i pravila konkretnog resursa. Za Skupštinu, HR i IO svaki formalni šablon koristi sopstveni potvrđeni birački spisak. |
| Promene i odlazak | Promena statusa, članstva u timu ili mandata osvežava ovlašćenja. Suspenzija i deaktivacija opozivaju pristup po odobrenom pravilu. Izdavanje naloga, promene prava i opoziv imaju audit. |

Pre implementacije potvrditi ko tehnički izdaje pozivnice, koji IdP se može održavati i ko vidi projekte na tuđem profilu. [Prijem i nalozi](17_PRIJEM_CLANOVA_I_NALOZI.md) · [SSO](14_GLASANJA_I_SSO.md)
