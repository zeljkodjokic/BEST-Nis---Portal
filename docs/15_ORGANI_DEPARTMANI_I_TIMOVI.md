# 15 Organi, tela, departmani i timovi

| Vrsta | Potvrđeno u aktima | Predlog za portal |
|---|---|---|
| Skupština | Najviši organ, bira i razrešava IO, NO i koordinatore organizacionih timova. Statut čl. 24, 26–28, str. 8–10. | Sednice, sastav, dnevni red, zapisnici, glasanja i odluke uz zasebne uslove biračkog prava. |
| Predsednik | Organ i zastupnik organizacije, istovremeno predsednik IO. Statut čl. 24, 31–32, str. 8 i 11. | Mandat i poslovne nadležnosti, uz vezu sa predsedavanjem IO. |
| Izvršni odbor | Sedam mesta. Predsednik, sekretar, blagajnik i četiri potpredsednika za FR, PR, HR i IT. IO može da osniva radne grupe i imenuje predsedavajućeg. Statut čl. 33.2, 34.1.15, str. 11–12. | Članstvo u organu izvodi se iz važećih mandata na konkretnim mestima. Prema vlasniku, jedna osoba može istovremeno držati više pozicija u IO. Prikaz slobodnih mesta i primopredaja. |
| Nadzorni odbor | Tri člana, odvojeno od članstva u IO. Nadzor, tumačenje akata i kontrola finansija. Statut čl. 36–38, str. 13. | Mandati i uvid u odobrene dokumente i evidencije. Prema vlasniku, jedna osoba može zauzeti samo jedno mesto u NO u istom periodu. |
| Predsedavajuća komisija | Radno predsedništvo čine predsedavajući, zapisničar i facilitator za konkretnu sednicu. Predsedava redovni ili počasni član. Zapisničar i facilitator mogu biti i mladi članovi ako su prisutni. Vlasnik je potvrdio pravila iz Poslovnika čl. 12, str. 7. | Privremena dodela po sednici. Predsedavanje i pravo glasa se proveravaju odvojeno. Za prvo izdanje dovoljna je jednostavna evidencija tri dodele po sednici. |
| Departmani | Stalni IT, HR, odnosi sa javnošću i odnosi sa kompanijama. Vode ih nadležni članovi IO. Statut čl. 19–20, str. 7–8. | Kontinuiran prostor za članove, dokumente i rad, nezavisan od mandata koordinatora. Odlazak sa pozicije gasi ovlašćenja, uz očuvanje istorije. |
| Organizacijski tim događaja | Privremen, radi na konkretnom događaju. Koordinator je aktivni član i bira se na Skupštini. Koordinator formira tim, vodi njegov rad i podnosi izveštaj. Statut čl. 21, str. 8 i Pravilnik čl. 42–43, str. 16–17. | Tim vezati za događaj i izdanje događaja. Skupština bira jednog ili više glavnih organizatora (GO). GO potom biraju članove tima. GO i članovi tima mogu biti mladi ili redovni članovi. Pratiti sastav, pozicije, plan, predlog budžeta, izveštaj i odobreno zatvaranje. Održati otvoren izveštaj i posle završetka događaja. |
| Radna grupa | Privremena i vezana za zadatak. Inicijativu daje IO ili aktivan član predlogom IO-u. Predlog sadrži koordinatore, cilj i okvirno trajanje. Koordinator može biti aktivan ili počasni član. Završetak vezan za izvršenje zadatka i izglasavanje izveštaja. Statut čl. 22, 34.1.15, str. 8 i 12. | Predlog, odluka o formiranju, mandat grupe, članovi, zadatak i završni izveštaj. Veza ka projektu je opciona i zavisi od načina rada. |
| Druga tela | Statut čl. 19.3 i 23 dopušta dodatna tela, sekcije i biltene, str. 7–8. | Model proširiti prema konkretnom telu i odluci o osnivanju. |

## Core tim i postojeći portal

Dostavljeni akti uređuju organizacioni tim i koordinatora događaja, a Pravilnik čl. 33.1.8, 34.1.10 i 36.1.7 potvrđuje nadzor nad ulogama u organizacionim timovima koje odgovaraju departmanima. U njima nisu pronađeni naziv »core tim« ni standardni sastav po vrstama događaja. Legacy ima vezu član–događaj, uloge učesnika i odvojena polja odgovornosti. To potvrđuje dodelu uloga, dok pripadnost užem timu ostaje otvorena. Dokazi su `legacy/tpl/ulogeDogadjaj.tpl:14`, `legacy/ulogeDogadjaj.php:47` i `legacy/func.php:1737,2653`.

Radni predlog je da core tim bude skup odgovornih pozicija unutar organizacionog tima konkretnog događaja. Zaduženja se dodeljuju po događaju, sa početkom, krajem, osobom i eventualnom vezom prema departmanu. Uloge i nazivi ostaju podesivi po tipu događaja. Ako BEST u praksi vodi core kao zaseban sastav sa sopstvenim pravilima, model može da ga vodi kao podtim. Za konačan šablon treba primer aktuelnog sastava i potvrda da li core ima posebne dozvole.

## Ograničenja mandata i dodela

- Za IO se popunjenost i istorija vode po poziciji. Ista osoba može voditi više departmana kada za njih ima važeće IO mandate. Potvrditi tačno tumačenje kvoruma i većine za formalne odluke IO kada više mesta drži jedna osoba. Odvojeno čuvati broj važećih mesta, broj osoba i pravilo konkretnog glasanja.
- Za NO proveravati da ista osoba nema dva vremenski preklopljena mandata unutar NO. Odbiti preklapanje mandata iste osobe između IO i NO, uključujući unose unazad i paralelne izmene. Uzastopni mandati u različitim organima su dopušteni kada se vremenski ne preklapaju. Pravilo iz Statuta čl. 36.2 potvrđeno je i od vlasnika.
- Za GO evidentirati odluku Skupštine i efektivni period za svaku izabranu osobu. GO dodeljuju članove samo u svom događaju. Backend pri dodeli proverava da je osoba mladi ili redovni član. Pravilo zajedničkog odlučivanja više GO i postupanje kad GO ili član tima izgubi aktivni status ostaju otvoreni.

## Model i veza sa glasanjem

Evidentirati **organ i mandat**, **departman i pripadnost**, **tim i dodelu na poziciju** kao povezane poslovne podatke. Član može istovremeno biti u više timova, a dodela na jednom događaju daje prava samo u njegovom opsegu. Promena osobe na poziciji čuva istoriju i omogućava primopredaju. U centru za glasanja članstvo u IO/NO čita se iz važećih mandata, a filteri za departman, organizacioni tim, radnu grupu i eventualni core iz njihovih važećih dodela. Spisak birača i pravilo se dokumentuju pri otvaranju. Formalni tipovi i dalje koriste posebna pravila nadležnosti i biračkog prava. [Glasanja i SSO](14_GLASANJA_I_SSO.md)

Za potvrdu ostaju sastavi i prava core timova po tipovima događaja, način zajedničke odluke kad događaj ima više GO, postojanje zasebnih podtimova i lista, kao i stvarni nazivi ostalih tela i aktivnih radnih grupa.

Predlog izbora članova departmana i posebnog HR prava glasa. [Departmani, IT projekti i pristup](18_DEPARTMANI_PROJEKTI_I_PRISTUP.md)
