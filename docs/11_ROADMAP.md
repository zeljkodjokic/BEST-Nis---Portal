# 11 Plan faza

> **Prioritet prve verzije.** Glavni portal ima prioritet. Prvo izdanje predviđa Keycloak za prijavu i ručno ili lokalno vođen postupak aktivacije posle upisa. Gmail, Workspace SSO, otvaranje Google naloga i automatsko upravljanje Google Groups su kasnije proširenje i ne uslovljavaju prvo izdanje.

> **Ažuriranje obima i pravila.** FRator i PRator su buduće zasebne aplikacije. Legacy dokazi za njih ostaju u inventaru. Važeći predlog za opšti portal, članstvo, organe i tajno glasanje je u [dopuni na osnovu akata](13_CLANSTVO_I_SKUPSTINA.md).

| Faza | Predloženi prioritet i rezultat | Zavisnost i kriterijum prelaza |
|---|---|---|
| 0. Analiza i odobrenje | Popis, potvrđeni tokovi, arhitektonske odluke i vlasnici, skica migracije. | Saglasnost za arhitekturu i MVP. Sanitizacija kopije, šema i poslovne nepoznanice imaju vlasnika i rok. |
| 1. Tehnička osnova | Posle odobrenja, monorepo, build, CI, razvojno i staging okruženje, API ugovor, referentni ekran i probna obnova. | Potvrda verzija, izabran storage i DB, autorizacija i sesija proverene na sintetičkim podacima. |
| 2. MVP jezgro | Nalozi i dozvole, članstvo i mandati, prostor izdanja događaja, Centar za glasanja, registar odluka i početni ekran Moj BEST. Osnovni dokumenti vezani za ove tokove podležu proverenoj autorizaciji. | Funkcionalni kriterijumi, objektna prava, testovi upload-a, pristupačnost, dostupnost i primopredaja. |
| 3. Osetljivi i specijalizovani tokovi | Službeno digitalno tajno glasanje posle posebnog prijema. Širenje na HR izveštaje, članarine i značke prema potvrđenim prioritetima. Prvi mogući redosled je čitanje, validirani upis i istorija, sa posebnim prihvatanjem po oblasti. | Pravila poverljivosti i dopustivosti, potvrda pravila Skupštine i zaseban prijem tajne kutije. |
| 4. Prelazak i stabilizacija | Probna migracija, preseci, read-only period, puštanje, monitoring i mogućnost povratka. | Prihvaćen bilans, operativno vlasništvo, plan sačuvanih novih upisa i dogovoren RTO/RPO. |
| 5. Dodatne funkcije | Uvedi potvrđene prioritete po upotrebi, npr. Kanban, onboarding, kalendar i izveštaje. Opciono SSO, PWA i upravljano skladište po kriterijumima iz ADR. | Merljivo rasterećenje tima ili iskustvo članova, uz poznate troškove i bezbednosne uslove. |

Pre gašenja legacy portala vlasnik odlučuje šta mora da bude spremno istog dana i gde je prihvatljiv fazni prelaz. Ako modul ostaje privremeno u legacy-ju, unapred definisati jedan sistem upisa po vrsti podatka, read-only granice, rok i vlasnika. U sledeću generaciju prenose se odluke, plan izdanja, video ili pisano uputstvo, probni restore i spisak ovlašćenja. [Kriterijumi prihvatanja](02_REQUIREMENTS.md) · [Migracija i testiranje](10_MIGRATION_AND_TESTING.md)

## Prihvaćeni prioritet prve verzije

Vlasnik je prihvatio zajednički predlog članstva i mandata, prostora događaja, Centra za glasanja, registra odluka i početnog pregleda Moj BEST. Ovo je potvrda planskog obima. Arhitektura spremna za implementaciju, redosled gašenja starih funkcija i izbor rešenja za službeno tajno glasanje traže odgovarajuću odluku. [Kriterijumi](02_REQUIREMENTS.md)

Predlog za fazno uvođenje radnih prostora i zasebnih aplikacija je u [granicama portala i departmana](16_GRANICE_PORTALA_I_DEPARTMANA.md).

Predlozi za osnovne IT projekte, privatne dokumente i aktivaciju naloga u prvoj verziji. [Departmani, IT projekti i pristup](18_DEPARTMANI_PROJEKTI_I_PRISTUP.md)
