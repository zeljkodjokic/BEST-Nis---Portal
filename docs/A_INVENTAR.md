# Dodatak A — inventar lokalne kopije

Popis obuhvata svih 3157 regularnih fajlova u direktorijumu `legacy/`, uključuje skrivene fajlove. Tabele izdvajaju 268 aplikacionih PHP, JS, CSS i Smarty fajlova i rezervnih šablona. Za preostale fajlove dat je zbir po direktorijumu i nastavku. Imena fotografija, sadržaj korisničkih fajlova i identifikatori keša su izostavljeni. Prazni direktorijumi prve dubine su `legacy/temp/` i `legacy/dokumenti_old/`.

Broj tekstualnih redova uključuje završni prazan red ako ga ima. CR-niz ispred LF se računa kao jedan prelom. Veze su statički literali imena postojećih PHP/TPL fajlova (bez razrešavanja osnovnog direktorijuma). Mogu uključiti komentare ili alternativne putanje. Crta označava da skener nije izdvojio takav literal. Za ponašanje i uslove pristupa videti [analizu](01_LEGACY_ANALYSIS.md) i [dozvole](03_ROLES_AND_PERMISSIONS.md).

## legacy

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `MySmarty.php` | 15 | — |
| `badges.php` | 388 | — |
| `badgesAddDiv.php` | 33 | func.php, badges.php, MySmarty.php, badgesAddToMemberDiv.tpl |
| `badgesAddToMember.php` | 28 | func.php, badges.php |
| `badgesDeleteBadgeFromMember.php` | 36 | func.php, badges.php, MySmarty.php, badgesDiv.tpl |
| `badgesDeleteBadgeFromSystem.php` | 30 | func.php, badges.php, MySmarty.php, dodajZnackeDiv.tpl |
| `badgesDiv.php` | 36 | func.php, badges.php, MySmarty.php, badgesDiv.tpl |
| `badgesInfo.php` | 59 | func.php, badges.php, MySmarty.php, badgesInfo.tpl |
| `birthdayReminder.php` | 65 | func.php |
| `briefClan.php` | 213 | func.php, badges.php, MySmarty.php, briefClan.tpl |
| `changePassword.php` | 80 | func.php, MySmarty.php, index.php, changePassword.tpl |
| `clanarina.php` | 199 | func.php, MySmarty.php, index.php, clanarina.tpl |
| `clandogadjaji.php` | 77 | func.php, MySmarty.php, index.php, clanDogadjaji.tpl |
| `clanprojekti.php` | 75 | func.php, MySmarty.php, index.php, clanProjekti.tpl |
| `database.php` | 14 | — |
| `databaseBackup.php` | 133 | database.php |
| `datum.php` | 5 | — |
| `detaljiClan.php` | 1 | func.php, badges.php, MySmarty.php, briefClan.php |
| `dodajClan.php` | 83 | func.php, MySmarty.php, index.php, dodajClan.tpl |
| `dodajDogadjaj.php` | 154 | func.php, MySmarty.php, index.php, ulogeDogadjaj.tpl, dodajdogadjaj.tpl |
| `dodajGlasanje.php` | 142 | func.php, MySmarty.php, index.php, dodajGlasanje.tpl |
| `dodajIzvestaj.php` | 89 | func.php, MySmarty.php, dodajIzvestaj.tpl |
| `dodajProjekat.php` | 110 | func.php, MySmarty.php, index.php, ulogeProjekat.tpl, dodajprojekat.tpl |
| `dodajVest.php` | 56 | func.php, MySmarty.php, index.php, dodajVest.tpl |
| `dodajZnacke.php` | 134 | func.php, badges.php, MySmarty.php, index.php, dodajZnacke.tpl |
| `dogadjaji.php` | 55 | func.php, MySmarty.php, index.php, dogadjaji.tpl |
| `dokumenta.php` | 626 | ftp.php, func.php, MySmarty.php, dokumentaTable.tpl, dokumenta.tpl, index.php |
| `duznici.php` | 85 | func.php, MySmarty.php, index.php, duznici.tpl |
| `editClan.php` | 232 | func.php, MySmarty.php, index.php, editClan.tpl |
| `eventKompanije.php` | 93 | func.php, MySmarty.php, companyCheckList.tpl, eventKompanije.tpl |
| `evidencija.php` | 96 | func.php, MySmarty.php, index.php, evidencija.tpl |
| `ftp.php` | 143 | database.php |
| `func.php` | 5260 | database.php |
| `glasaj.php` | 98 | func.php, MySmarty.php, index.php, glasaj.tpl |
| `glasanje.php` | 100 | func.php, MySmarty.php, index.php, glasanje.tpl |
| `index.php` | 74 | func.php, MySmarty.php, index.tpl, menuClan.php, menuBlagajnik.php, menuHR.php, menu.php |
| `izmenidogadjaj.php` | 115 | func.php, MySmarty.php, index.php, izmeniDogadjaj.tpl |
| `izmeniprojekat.php` | 117 | func.php, MySmarty.php, index.php, izmeniProjekat.tpl |
| `izmeniulogedogadjaj.php` | 118 | func.php, MySmarty.php, index.php, izmeniUlogeDogadjaj.tpl |
| `izmeniulogeprojekat.php` | 120 | func.php, MySmarty.php, index.php, izmeniUlogeProjekat.tpl |
| `kojekakoglasao.php` | 89 | func.php, MySmarty.php, index.php, kojekakoglasao.tpl |
| `kompanijaDodaj.php` | 99 | MySmarty.php, func.php, ftp.php, addComp.tpl, kompanija.php, kompanijaDodaj.tpl |
| `listaClanova.php` | 50 | func.php, MySmarty.php, index.php, listaClanova.tpl |
| `masterpadawan.php` | 112 | func.php, MySmarty.php, index.php, padawanmaster.tpl, masterPadawan.tpl |
| `menu.php` | 96 | func.php, MySmarty.php, index.php, menu.tpl |
| `menuBlagajnik.php` | 83 | func.php, MySmarty.php, index.php, menuBlagajnik.tpl |
| `menuClan.php` | 166 | func.php, MySmarty.php, index.php, menuClan.tpl |
| `menuHR.php` | 83 | func.php, MySmarty.php, index.php, menuHR.tpl |
| `mojiPodaci.php` | 238 | func.php, MySmarty.php, index.php, mojiPodaci.tpl |
| `obrisiGlasanje.php` | 48 | func.php, MySmarty.php, index.php, obrisiGlasanje.tpl |
| `odobriOpise.php` | 120 | func.php, MySmarty.php, index.php, ospesnoOdobrenje.tpl, odobriOpise.tpl |
| `opisZaduzenja.php` | 179 | func.php, MySmarty.php, index.php, uspesanOpis.tpl, opisZaduzenja.tpl |
| `padawanmaster.php` | 104 | func.php, MySmarty.php, index.php, padawanmaster.tpl |
| `phpinfo.php` | 5 | — |
| `podaci.php` | 192 | func.php, badges.php, MySmarty.php, briefClan.php, podaci.tpl |
| `podaciClan.php` | 1 | func.php, badges.php, MySmarty.php, index.php, podaciClan.tpl |
| `podaciclandogadjaj.php` | 81 | func.php, MySmarty.php, index.php, podaciClanDogadjaj.tpl |
| `podaciclanprojekat.php` | 81 | func.php, MySmarty.php, index.php, podaciClanProjekat.tpl |
| `pogledPoruke.php` | 72 | func.php, MySmarty.php, index.php, pogledPoruke.tpl |
| `pogledajDogadjaj.php` | 85 | func.php, MySmarty.php, index.php, pogledajDogadjaj.tpl |
| `pogledajIzvestaji.php` | 109 | func.php, MySmarty.php, index.php, pogledajIzvestaji.tpl |
| `pogledajProjekat.php` | 91 | func.php, MySmarty.php, index.php, pogledajProjekat.tpl |
| `pretragaClan.php` | 154 | func.php, MySmarty.php, index.php |
| `projekti.php` | 62 | func.php, MySmarty.php, index.php, projekti.tpl |
| `promenaLozinke.php` | 1 | func.php, MySmarty.php, index.php |
| `rezultatiGlasanja.php` | 42 | func.php, MySmarty.php, index.php, rezultatiGlasanja.tpl |
| `script.js` | 907 | badgesDiv.php, badgesAddDiv.php, badgesAddToMember.php, badgesDeleteBadgeFromSystem.php, badgesDeleteBadgeFromMember.php, dokumenta.php, dodajDogadjaj.php, izmeniulogedogadjaj.php, dodajProjekat.php, izmeniulogeprojekat.php, sendfeedback.php |
| `sendfeedback.php` | 18 | func.php |
| `style.php` | 0 | — |
| `styles.css` | 1 | — |
| `ulogeDogadjaj.php` | 69 | func.php, MySmarty.php, index.php, uspesanDogadjaj.tpl |
| `ulogeProjekat.php` | 69 | func.php, MySmarty.php, index.php, uspesanProjekat.tpl |
| `uspesnaizmenadogadjaja.php` | 92 | func.php, MySmarty.php, index.php, uspesnaIzmenaDogadjaja.tpl |
| `uspesnaizmenaprojekta.php` | 92 | func.php, MySmarty.php, index.php, uspesnaIzmenaProjekta.tpl |
| `viewFeedback.php` | 47 | func.php, database.php |

## legacy/frator

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `MySmarty.php` | 15 | — |
| `PretragaEventiKompanije.php` | 55 | database.php, func.php |
| `clanEvent.php` | 84 | func.php, MySmarty.php, companyCheckList.tpl, clanEvent.tpl |
| `companyEdit.php` | 35 | func.php, MySmarty.php, companyInfo.tpl |
| `contactInfo.php` | 63 | func.php, MySmarty.php, contactInfo.tpl |
| `database.php` | 8 | — |
| `dokumenta.php` | 389 | ftp.php, func.php, MySmarty.php, dokumenta.tpl |
| `eventKompanije.php` | 94 | func.php, MySmarty.php, companyCheckList.tpl, eventKompanije.tpl |
| `filterComments.php` | 38 | func.php, MySmarty.php, newsDiv.tpl |
| `filterCompanies.php` | 59 | func.php |
| `frscript.js` | 1365 | companyEdit.php, news.php, contactInfo.php, komentari.php, filterCompanies.php, eventKompanije.php, clanEvent.php, kompanija.php, kompanijaDodaj.php, dokumenta.php, PretragaEventiKompanije.php, searchCompany.php, sendfeedback.php, filterComments.php, filtereventKompanije.php |
| `ftp.php` | 167 | database.php |
| `func.php` | 1493 | — |
| `index.php` | 35 | func.php, MySmarty.php, newsContent.tpl |
| `komentari.php` | 79 | func.php, MySmarty.php, komentari.tpl, komentariKompanija.tpl |
| `kompanija.php` | 97 | func.php, MySmarty.php, kompanija.tpl |
| `kompanijaDetails.php` | 66 | func.php, MySmarty.php, kompanijaDetails.tpl |
| `kompanijaDodaj.php` | 99 | MySmarty.php, func.php, ftp.php, addComp.tpl, kompanija.php, kompanijaDodaj.tpl |
| `login.php` | 73 | func.php, MySmarty.php, login.tpl, index.php, menuBlagajnik.php, menuHR.php, menu.php |
| `news.php` | 26 | func.php, MySmarty.php, newsDiv.tpl |
| `searchCompany.php` | 10 | database.php, func.php |
| `sendfeedback.php` | 9 | func.php |
| `styles.css` | 538 | — |

## legacy/frator/frator_v2

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `MySmarty.php` | 15 | — |
| `PretragaEventiKompanije.php` | 55 | func.php |
| `adminPanel.php` | 85 | func.php, MySmarty.php, adminListaFetch.tpl, adminPanel.tpl |
| `clanEvent.php` | 84 | func.php, MySmarty.php, companyCheckList.tpl, clanEvent.tpl |
| `companyEdit.php` | 65 | func.php, MySmarty.php, companyInfo.tpl |
| `contactInfo.php` | 63 | func.php, MySmarty.php, contactInfo.tpl |
| `dokumenta.php` | 315 | ftp.php, func.php, MySmarty.php, dokumenta.tpl |
| `eventKompanije.php` | 84 | func.php, MySmarty.php, companyCheckList.tpl, eventKompanije.tpl |
| `filterComments.php` | 38 | func.php, MySmarty.php, newsDiv.tpl |
| `filterCompanies.php` | 59 | func.php |
| `filtereventKompanije.php` | 43 | func.php, MySmarty.php, companyCheckList.tpl |
| `frscript.js` | 1457 | companyEdit.php, news.php, contactInfo.php, komentari.php, filterCompanies.php, eventKompanije.php, clanEvent.php, kompanija.php, kompanijaDodaj.php, dokumenta.php, PretragaEventiKompanije.php, searchCompany.php, sendfeedback.php, filterComments.php, filtereventKompanije.php, adminPanel.php |
| `ftp.php` | 152 | — |
| `func.php` | 1746 | filtereventKompanije.php |
| `index.php` | 35 | func.php, MySmarty.php, newsContent.tpl |
| `komentari.php` | 92 | func.php, MySmarty.php, komentari.tpl, komentariKompanija.tpl |
| `kompanija.php` | 102 | func.php, MySmarty.php, kompanija.tpl |
| `kompanijaDetails.php` | 66 | func.php, MySmarty.php, kompanijaDetails.tpl |
| `kompanijaDodaj.php` | 99 | MySmarty.php, func.php, ftp.php, addComp.tpl, kompanija.php, kompanijaDodaj.tpl |
| `login.php` | 73 | func.php, MySmarty.php, login.tpl, index.php, menuBlagajnik.php, menuHR.php, menu.php |
| `module.php` | 0 | — |
| `news.php` | 26 | func.php, MySmarty.php, newsDiv.tpl |
| `searchCompany.php` | 10 | func.php |
| `sendfeedback.php` | 9 | func.php |
| `styles.css` | 703 | — |

## legacy/frator/frator_v2/fratormenu

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `script.js` | 51 | — |
| `styles.css` | 371 | — |

## legacy/frator/frator_v2/tpl

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `addComp.tpl` | 84 | — |
| `adminListaFetch.tpl` | 7 | — |
| `adminPanel.tpl` | 24 | header.tpl, adminListaFetch.tpl, footer.tpl |
| `clanEvent.tpl` | 123 | header.tpl, companyCheckList.tpl, footer.tpl |
| `companyCheckList.tpl` | 17 | eventKompanije.php |
| `companyInfo.tpl` | 100 | — |
| `contactInfo.tpl` | 101 | — |
| `dokumenta.tpl` | 4 | dokumentaTable.tpl |
| `dokumentaTable.tpl` | 94 | dokumenta.php |
| `eventKompanije.tpl` | 118 | header.tpl, companyCheckList.tpl, footer.tpl |
| `footer.tpl` | 9 | — |
| `header.tpl` | 69 | index.php, adminPanel.php, kompanijaDodaj.php, kompanija.php, eventKompanije.php, clanEvent.php |
| `komentari.tpl` | 55 | komentariWrapper.tpl |
| `komentariKompanija.tpl` | 28 | — |
| `komentariWrapper.tpl` | 3 | komentariKompanija.tpl |
| `kompanija.tpl` | 18 | header.tpl, kompanijaDetails.tpl, sidebar.tpl, footer.tpl |
| `kompanijaDetails.tpl` | 14 | companyInfo.tpl, contactInfo.tpl, komentari.tpl |
| `kompanijaDodaj.tpl` | 24 | header.tpl, addComp.tpl, sidebarNewsOnly.tpl, footer.tpl |
| `login.tpl` | 27 | header.tpl, index.php, footer.tpl |
| `news.tpl` | 6 | newsDiv.tpl |
| `newsContent.tpl` | 9 | header.tpl, news.tpl, sidebarNews.tpl, footer.tpl |
| `newsDiv.tpl` | 25 | — |
| `newsPage.tpl` | 9 | header.tpl, news.tpl, sidebarNews.tpl, footer.tpl |
| `sidebar.tpl` | 41 | newsDiv.tpl |
| `sidebarNews.tpl` | 29 | — |
| `sidebarNewsOnly.tpl` | 8 | newsDiv.tpl |

## legacy/js

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `jquery-2.1.3.min.js` | 5 | — |
| `script.js` | 907 | badgesDiv.php, badgesAddDiv.php, badgesAddToMember.php, badgesDeleteBadgeFromSystem.php, badgesDeleteBadgeFromMember.php, dokumenta.php, dodajDogadjaj.php, izmeniulogedogadjaj.php, dodajProjekat.php, izmeniulogeprojekat.php, sendfeedback.php |
| `styles.css` | 1 | — |
| `tool.php` | 0 | — |

## legacy/prator

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `MySmarty.php` | 15 | — |
| `PretragaEventiKompanije.php` | 55 | database.php, func.php |
| `clanEvent.php` | 84 | func.php, MySmarty.php, companyCheckList.tpl, clanEvent.tpl |
| `companyEdit.php` | 35 | func.php, MySmarty.php, companyInfo.tpl |
| `contactInfo.php` | 63 | func.php, MySmarty.php, contactInfo.tpl |
| `dokumenta.php` | 387 | ftp.php, func.php, MySmarty.php, dokumenta.tpl |
| `eventKompanije.php` | 83 | func.php, MySmarty.php, companyCheckList.tpl, eventKompanije.tpl |
| `filterComments.php` | 38 | func.php, MySmarty.php, newsDiv.tpl |
| `filterCompanies.php` | 59 | func.php |
| `ftp.php` | 327 | database.php |
| `func.php` | 1373 | — |
| `index.php` | 35 | func.php, MySmarty.php, newsContent.tpl |
| `komentari.php` | 79 | func.php, MySmarty.php, komentari.tpl, komentariKompanija.tpl |
| `kompanija.php` | 192 | func.php, MySmarty.php, kompanija.tpl |
| `kompanijaDetails.php` | 66 | func.php, MySmarty.php, kompanijaDetails.tpl |
| `kompanijaDodaj.php` | 182 | MySmarty.php, func.php, ftp.php, addComp.tpl, kompanija.php, kompanijaDodaj.tpl |
| `login.php` | 73 | func.php, MySmarty.php, login.tpl, index.php, menuBlagajnik.php, menuHR.php, menu.php |
| `news.php` | 26 | func.php, MySmarty.php, newsDiv.tpl |
| `prscript.js` | 1418 | companyEdit.php, news.php, contactInfo.php, komentari.php, filterCompanies.php, eventKompanije.php, clanEvent.php, kompanija.php, kompanijaDodaj.php, dokumenta.php, PretragaEventiKompanije.php, searchCompany.php, sendfeedback.php, filterComments.php |
| `searchCompany.php` | 10 | database.php, func.php |
| `sendfeedback.php` | 9 | func.php |
| `styles.css` | 495 | — |

## legacy/prator/tpl

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `addComp.tpl` | 125 | feedback.tpl |
| `clanEvent.tpl` | 127 | header.tpl, companyCheckList.tpl, footer.tpl, feedback.tpl |
| `companyCheckList.tpl` | 17 | eventKompanije.php |
| `companyInfo.tpl` | 81 | — |
| `contactInfo.tpl` | 43 | — |
| `dokumenta.tpl` | 4 | dokumentaTable.tpl |
| `dokumentaTable.tpl` | 181 | dokumenta.php |
| `eventKompanije.tpl` | 151 | header.tpl, companyCheckList.tpl, footer.tpl, feedback.tpl |
| `feedback.tpl` | 26 | — |
| `footer.tpl` | 18 | — |
| `header.tpl` | 92 | index.php, kompanija.php, kompanijaDodaj.php, eventKompanije.php, clanEvent.php |
| `komentari.tpl` | 79 | komentariWrapper.tpl |
| `komentariKompanija.tpl` | 28 | — |
| `komentariWrapper.tpl` | 3 | komentariKompanija.tpl |
| `kompanija.tpl` | 40 | header.tpl, kompanijaDetails.tpl, sidebar.tpl, footer.tpl, feedback.tpl |
| `kompanijaDetails.tpl` | 14 | companyInfo.tpl, contactInfo.tpl, komentari.tpl |
| `kompanijaDodaj.tpl` | 10 | header.tpl, addComp.tpl, sidebarNewsOnly.tpl, footer.tpl |
| `login.tpl` | 27 | header.tpl, index.php, footer.tpl |
| `news.tpl` | 6 | newsDiv.tpl |
| `newsContent.tpl` | 10 | header.tpl, news.tpl, sidebarNews.tpl, footer.tpl, feedback.tpl |
| `newsDiv.tpl` | 24 | — |
| `newsPage.tpl` | 9 | header.tpl, news.tpl, sidebarNews.tpl, footer.tpl |
| `sidebar.tpl` | 36 | newsDiv.tpl |
| `sidebarNews.tpl` | 27 | — |
| `sidebarNewsOnly.tpl` | 8 | newsDiv.tpl |

## legacy/tpl

| Fajl | Redovi | Reference po imenu |
|---|---:|---|
| `badges.tpl` | 18 | — |
| `badgesAddNewBadgeDiv.tpl` | 15 | — |
| `badgesAddToMemberDiv.tpl` | 39 | — |
| `badgesDiv.tpl` | 11 | badges.tpl |
| `badgesInfo.tpl` | 74 | header.tpl, menuClan.php, podaciClan.php, glasanje.php, pogledPoruke.php, opisZaduzenja.php, odobriOpise.php, dodajIzvestaj.php, clandogadjaji.php, clanprojekti.php, dokumenta.php, promenaLozinke.php, index.php |
| `briefClan.tpl` | 119 | header.tpl, badges.tpl |
| `changePassword.tpl` | 97 | header.tpl, changePassword.php, sidebar.tpl, feedback.tpl |
| `clanDogadjaji.tpl` | 126 | header.tpl, pogledajDogadjaj.php, clandogadjaji.php, sidebar.tpl, feedback.tpl |
| `clanProjekti.tpl` | 118 | header.tpl, pogledajProjekat.php, clanprojekti.php, sidebar.tpl, feedback.tpl |
| `clanarina.tpl` | 231 | header.tpl, clanarina.php, menuBlagajnik.php, evidencija.php, duznici.php, index.php |
| `dodajClan.tpl` | 231 | header.tpl, masterpadawan.php, dodajClan.php, menu.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `dodajGlasanje.tpl` | 255 | header.tpl, dodajGlasanje.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `dodajIzvestaj.tpl` | 294 | header.tpl, dodajIzvestaj.php, sidebar.tpl, feedback.tpl |
| `dodajVest.tpl` | 93 | header.tpl, dodajVest.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, index.php |
| `dodajZnacke.tpl` | 212 | header.tpl, dodajZnacke.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dokumenta.php, dodajVest.php, index.php |
| `dodajZnackeDiv.tpl` | 125 | dodajZnacke.php |
| `dodajdogadjaj.tpl` | 293 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `dodajprojekat.tpl` | 292 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `dogadjaji.tpl` | 124 | izmenidogadjaj.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `dokumenta.tpl` | 42 | header.tpl, dokumentaTable.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php, sidebar.tpl, feedback.tpl |
| `dokumentaTable.tpl` | 94 | dokumenta.php |
| `duznici.tpl` | 84 | header.tpl, menuBlagajnik.php, clanarina.php, evidencija.php, duznici.php, index.php |
| `editClan.tpl` | 272 | header.tpl, editClan.php, masterpadawan.php, menu.php, dodajClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `evidencija.tpl` | 98 | header.tpl, evidencija.php, menuBlagajnik.php, clanarina.php, duznici.php, index.php |
| `feedback.tpl` | 55 | — |
| `glasaj.tpl` | 115 | header.tpl, glasaj.php, sidebar.tpl, feedback.tpl |
| `glasanje.tpl` | 141 | header.tpl, glasaj.php, sidebar.tpl, feedback.tpl |
| `header.tpl` | 48 | — |
| `index.tpl` | 115 | header.tpl, index.php |
| `index.tpl.bak` | 72 | login.php, index.php |
| `izmeniDogadjaj.tpl` | 311 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `izmeniProjekat.tpl` | 311 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `izmeniUlogeDogadjaj.tpl` | 124 | header.tpl, uspesnaizmenadogadjaja.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `izmeniUlogeProjekat.tpl` | 126 | header.tpl, uspesnaizmenaprojekta.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `kojekakoglasao.tpl` | 100 | header.tpl, menuClan.php, podaciClan.php, listaClanova.php, glasanje.php, rezultatiGlasanja.php, opisZaduzenja.php, odobriOpise.php, dodajIzvestaj.php, clandogadjaji.php, clanprojekti.php, promenaLozinke.php, index.php |
| `listaClanova.tpl` | 109 | header.tpl, podaci.php, sidebar.tpl, feedback.tpl |
| `masterPadawan.tpl` | 308 | header.tpl, masterpadawan.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dokumenta.php, dodajVest.php, index.php |
| `menu.tpl` | 83 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `menuBlagajnik.tpl` | 133 | header.tpl, menuBlagajnik.php, clanarina.php, evidencija.php, duznici.php, index.php, feedback.tpl |
| `menuClan.tpl` | 219 | header.tpl, pogledPoruke.php, podaci.php, pogledajDogadjaj.php, glasaj.php, pogledajProjekat.php, menuClan.php, sidebar.tpl, feedback.tpl |
| `menuHR.tpl` | 110 | header.tpl, menuHR.php, pogledajIzvestaji.php, index.php, feedback.tpl |
| `mojiPodaci.tpl` | 211 | header.tpl, mojiPodaci.php, badges.tpl, sidebar.tpl, feedback.tpl |
| `obrisiGlasanje.tpl` | 81 | header.tpl, obrisiGlasanje.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `odobriOpise.tpl` | 154 | header.tpl, odobriOpise.php, sidebar.tpl, feedback.tpl |
| `opisZaduzenja.tpl` | 112 | header.tpl, opisZaduzenja.php, sidebar.tpl, feedback.tpl |
| `ospesnoOdobrenje.tpl` | 102 | header.tpl, sidebar.tpl |
| `padawanmaster.tpl` | 227 | header.tpl, padawanmaster.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajVest.php, index.php |
| `podaci.tpl` | 194 | header.tpl, badges.tpl, sidebar.tpl, feedback.tpl |
| `podaciClan.tpl` | 138 | header.tpl, podaciClan.php, badges.tpl, sidebar.tpl, feedback.tpl |
| `podaciClanDogadjaj.tpl` | 358 | header.tpl, clandogadjaji.php, menuClan.php, podaciClan.php, dodajIzvestaj.php, clanprojekti.php, promenaLozinke.php, index.php |
| `podaciClanProjekat.tpl` | 360 | header.tpl, clanprojekti.php, menuClan.php, menu.php, podaciClan.php, dodajIzvestaj.php, clandogadjaji.php, promenaLozinke.php, index.php |
| `pogledPoruke.tpl` | 130 | header.tpl, pogledPoruke.php, sidebar.tpl, feedback.tpl |
| `pogledajDogadjaj.tpl` | 74 | header.tpl, podaci.php, sidebar.tpl, feedback.tpl |
| `pogledajIzvestaji.tpl` | 230 | header.tpl, pogledajIzvestaji.php, menuHR.php, index.php |
| `pogledajProjekat.tpl` | 74 | header.tpl, sidebar.tpl, feedback.tpl |
| `projekti.tpl` | 91 | header.tpl, izmeniprojekat.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `rezultatiGlasanja.tpl` | 85 | header.tpl, kojekakoglasao.php, sidebar.tpl, feedback.tpl |
| `rezultatiGlasanja.tpl.bak` | 67 | menuClan.php, podaciClan.php, listaClanova.php, glasanje.php, rezultatiGlasanja.php, opisZaduzenja.php, odobriOpise.php, dodajIzvestaj.php, clandogadjaji.php, clanprojekti.php, promenaLozinke.php, index.php |
| `sidebar.tpl` | 27 | menuClan.php, mojiPodaci.php, listaClanova.php, glasanje.php, rezultatiGlasanja.php, pogledPoruke.php, opisZaduzenja.php, odobriOpise.php, dodajIzvestaj.php, clandogadjaji.php, clanprojekti.php, dokumenta.php, changePassword.php, index.php |
| `ulogeDogadjaj.tpl` | 106 | header.tpl, ulogeDogadjaj.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `ulogeProjekat.tpl` | 106 | header.tpl, ulogeProjekat.php, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `uspesanDogadjaj.tpl` | 130 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `uspesanOpis.tpl` | 102 | header.tpl, sidebar.tpl |
| `uspesanProjekat.tpl` | 130 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `uspesnaIzmenaDogadjaja.tpl` | 130 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |
| `uspesnaIzmenaProjekta.tpl` | 130 | header.tpl, menu.php, dodajClan.php, editClan.php, dodajDogadjaj.php, dogadjaji.php, dodajProjekat.php, projekti.php, dodajGlasanje.php, obrisiGlasanje.php, dodajZnacke.php, dokumenta.php, dodajVest.php, index.php |

## Ostali fajlovi

| Direktorijum | Broj | Nastavci i broj |
|---|---:|---|
| `legacy` | 5 | (bez nastavka) × 3, .html × 1, .txt × 1 |
| `legacy/frator/frator_v2/fratormenu` | 1 | .html × 1 |
| `legacy/frator/frator_v2/images` | 36 | .png × 30, .ico × 1, .psd × 1, .gif × 4 |
| `legacy/frator/frator_v2/jquery/css/custom-theme/images` | 13 | .png × 13 |
| `legacy/frator/frator_v2/jquery/css/custom-theme` | 1 | .css × 1 |
| `legacy/frator/frator_v2/jquery/css/jquery-ui-1.11.4/ui-darkness/images` | 14 | .png × 14 |
| `legacy/frator/frator_v2/jquery/css/jquery-ui-1.11.4/ui-darkness` | 3 | .css × 3 |
| `legacy/frator/frator_v2/jquery/css/jquery-ui-1.11.4/ui-lightness/images` | 14 | .png × 14 |
| `legacy/frator/frator_v2/jquery/css/jquery-ui-1.11.4/ui-lightness` | 3 | .css × 3 |
| `legacy/frator/frator_v2/jquery/css/ui-lightness/images` | 14 | .png × 14 |
| `legacy/frator/frator_v2/jquery/css/ui-lightness` | 1 | .css × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle` | 5 | .txt × 4, .js × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/accordion` | 9 | .html × 9 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/addClass` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/animate` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/autocomplete` | 15 | .html × 13, .xml × 1, .php × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/autocomplete/images` | 5 | .png × 4, .gif × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/button` | 7 | .html × 7 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/datepicker` | 15 | .html × 15 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/datepicker/images` | 1 | .gif × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos` | 2 | .css × 1, .html × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/dialog` | 7 | .html × 7 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/draggable` | 12 | .html × 12 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/droppable` | 8 | .html × 8 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/droppable/images` | 8 | .jpg × 8 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/effect` | 3 | .html × 3 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/hide` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/images` | 7 | .gif × 7 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/position` | 3 | .html × 3 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/position/images` | 3 | .jpg × 3 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/progressbar` | 4 | .html × 4 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/progressbar/images` | 1 | .gif × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/removeClass` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/resizable` | 12 | .html × 12 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/selectable` | 4 | .html × 4 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/show` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/slider` | 13 | .html × 13 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/sortable` | 10 | .html × 10 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/switchClass` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/tabs` | 10 | .html × 10 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/tabs/ajax` | 4 | .html × 2, .php × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/toggle` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/demos/toggleClass` | 2 | .html × 2 |
| `legacy/frator/frator_v2/jquery/development-bundle/docs` | 23 | .html × 23 |
| `legacy/frator/frator_v2/jquery/development-bundle/external` | 5 | .js × 4, .css × 1 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/base/images` | 13 | .png × 13 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/base` | 14 | .css × 14 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/custom-theme/images` | 13 | .png × 13 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/custom-theme` | 15 | .css × 15 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/ui-lightness/images` | 14 | .png × 14 |
| `legacy/frator/frator_v2/jquery/development-bundle/themes/ui-lightness` | 15 | .css × 15 |
| `legacy/frator/frator_v2/jquery/development-bundle/ui/i18n` | 62 | .js × 62 |
| `legacy/frator/frator_v2/jquery/development-bundle/ui` | 32 | .js × 32 |
| `legacy/frator/frator_v2/jquery/development-bundle/ui/minified` | 31 | .js × 31 |
| `legacy/frator/frator_v2/jquery/js` | 4 | .js × 4 |
| `legacy/frator/frator_v2/jquery/plugins` | 3 | .js × 2, .css × 1 |
| `legacy/frator/frator_v2/jquery/plugins/scrolltb/images` | 2 | .png × 2 |
| `legacy/frator/frator_v2/jquery/plugins/scrolltb` | 4 | .html × 1, .js × 2, .css × 1 |
| `legacy/frator/frator_v2/jquery/plugins/scrolltb/ui/css/images` | 31 | .gif × 2, .png × 29 |
| `legacy/frator/frator_v2/jquery/plugins/scrolltb/ui/css` | 1 | .css × 1 |
| `legacy/frator/frator_v2/jquery/plugins/scrolltb/ui` | 1 | .js × 1 |
| `legacy/frator/frator_v2/jquery/plugins/watermark` | 3 | .js × 3 |
| `legacy/frator/frator_v2/smarty` | 6 | .lib × 1, (bez nastavka) × 1, .txt × 4 |
| `legacy/frator/frator_v2/smarty/demo/configs` | 1 | .conf × 1 |
| `legacy/frator/frator_v2/smarty/demo` | 1 | .php × 1 |
| `legacy/frator/frator_v2/smarty/demo/plugins` | 6 | .php × 6 |
| `legacy/frator/frator_v2/smarty/demo/templates` | 3 | .tpl × 3 |
| `legacy/frator/frator_v2/smarty/libs` | 3 | .php × 2, .tpl × 1 |
| `legacy/frator/frator_v2/smarty/libs/plugins` | 47 | .php × 47 |
| `legacy/frator/frator_v2/smarty/libs/sysplugins` | 70 | .php × 70 |
| `legacy/frator/frator_v2/smarty/templates_c` | 126 | .php × 126 |
| `legacy/images` | 23 | .jpg × 2, .png × 17, .ico × 1, .gif × 3 |
| `legacy/jquery/css/custom-theme/images` | 13 | .png × 13 |
| `legacy/jquery/css/custom-theme` | 1 | .css × 1 |
| `legacy/jquery/development-bundle` | 5 | .txt × 4, .js × 1 |
| `legacy/jquery/development-bundle/demos/accordion` | 9 | .html × 9 |
| `legacy/jquery/development-bundle/demos/addClass` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/animate` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/autocomplete` | 15 | .html × 13, .xml × 1, .php × 1 |
| `legacy/jquery/development-bundle/demos/autocomplete/images` | 5 | .png × 4, .gif × 1 |
| `legacy/jquery/development-bundle/demos/button` | 7 | .html × 7 |
| `legacy/jquery/development-bundle/demos/datepicker` | 15 | .html × 15 |
| `legacy/jquery/development-bundle/demos/datepicker/images` | 1 | .gif × 1 |
| `legacy/jquery/development-bundle/demos` | 2 | .css × 1, .html × 1 |
| `legacy/jquery/development-bundle/demos/dialog` | 7 | .html × 7 |
| `legacy/jquery/development-bundle/demos/draggable` | 12 | .html × 12 |
| `legacy/jquery/development-bundle/demos/droppable` | 8 | .html × 8 |
| `legacy/jquery/development-bundle/demos/droppable/images` | 8 | .jpg × 8 |
| `legacy/jquery/development-bundle/demos/effect` | 3 | .html × 3 |
| `legacy/jquery/development-bundle/demos/hide` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/images` | 7 | .gif × 7 |
| `legacy/jquery/development-bundle/demos/position` | 3 | .html × 3 |
| `legacy/jquery/development-bundle/demos/position/images` | 3 | .jpg × 3 |
| `legacy/jquery/development-bundle/demos/progressbar` | 4 | .html × 4 |
| `legacy/jquery/development-bundle/demos/progressbar/images` | 1 | .gif × 1 |
| `legacy/jquery/development-bundle/demos/removeClass` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/resizable` | 12 | .html × 12 |
| `legacy/jquery/development-bundle/demos/selectable` | 4 | .html × 4 |
| `legacy/jquery/development-bundle/demos/show` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/slider` | 13 | .html × 13 |
| `legacy/jquery/development-bundle/demos/sortable` | 10 | .html × 10 |
| `legacy/jquery/development-bundle/demos/switchClass` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/tabs` | 10 | .html × 10 |
| `legacy/jquery/development-bundle/demos/tabs/ajax` | 4 | .html × 2, .php × 2 |
| `legacy/jquery/development-bundle/demos/toggle` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/demos/toggleClass` | 2 | .html × 2 |
| `legacy/jquery/development-bundle/docs` | 23 | .html × 23 |
| `legacy/jquery/development-bundle/external` | 5 | .js × 4, .css × 1 |
| `legacy/jquery/development-bundle/themes/base/images` | 14 | .php × 1, .png × 13 |
| `legacy/jquery/development-bundle/themes/base` | 14 | .css × 14 |
| `legacy/jquery/development-bundle/themes/custom-theme/images` | 13 | .png × 13 |
| `legacy/jquery/development-bundle/themes/custom-theme` | 15 | .css × 15 |
| `legacy/jquery/development-bundle/ui/i18n` | 62 | .js × 62 |
| `legacy/jquery/development-bundle/ui` | 32 | .js × 32 |
| `legacy/jquery/development-bundle/ui/minified` | 31 | .js × 31 |
| `legacy/jquery/js` | 4 | .js × 4 |
| `legacy/prator` | 1 | (bez nastavka) × 1 |
| `legacy/prator (log)` | 1 | (bez nastavka) × 1 |
| `legacy/prator/images` | 35 | .png × 29, .ico × 1, .psd × 1, .gif × 4 |
| `legacy/prator/jquery/css/custom-theme/images` | 13 | .png × 13 |
| `legacy/prator/jquery/css/custom-theme` | 1 | .css × 1 |
| `legacy/prator/jquery/css/ui-lightness/images` | 14 | .png × 14 |
| `legacy/prator/jquery/css/ui-lightness` | 1 | .css × 1 |
| `legacy/prator/jquery/development-bundle` | 5 | .txt × 4, .js × 1 |
| `legacy/prator/jquery/development-bundle/demos/accordion` | 9 | .html × 9 |
| `legacy/prator/jquery/development-bundle/demos/addClass` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/animate` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/autocomplete` | 15 | .html × 13, .xml × 1, .php × 1 |
| `legacy/prator/jquery/development-bundle/demos/autocomplete/images` | 5 | .png × 4, .gif × 1 |
| `legacy/prator/jquery/development-bundle/demos/button` | 7 | .html × 7 |
| `legacy/prator/jquery/development-bundle/demos/datepicker` | 15 | .html × 15 |
| `legacy/prator/jquery/development-bundle/demos/datepicker/images` | 1 | .gif × 1 |
| `legacy/prator/jquery/development-bundle/demos` | 2 | .css × 1, .html × 1 |
| `legacy/prator/jquery/development-bundle/demos/dialog` | 7 | .html × 7 |
| `legacy/prator/jquery/development-bundle/demos/draggable` | 12 | .html × 12 |
| `legacy/prator/jquery/development-bundle/demos/droppable` | 8 | .html × 8 |
| `legacy/prator/jquery/development-bundle/demos/droppable/images` | 8 | .jpg × 8 |
| `legacy/prator/jquery/development-bundle/demos/effect` | 3 | .html × 3 |
| `legacy/prator/jquery/development-bundle/demos/hide` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/images` | 7 | .gif × 7 |
| `legacy/prator/jquery/development-bundle/demos/position` | 3 | .html × 3 |
| `legacy/prator/jquery/development-bundle/demos/position/images` | 3 | .jpg × 3 |
| `legacy/prator/jquery/development-bundle/demos/progressbar` | 4 | .html × 4 |
| `legacy/prator/jquery/development-bundle/demos/progressbar/images` | 1 | .gif × 1 |
| `legacy/prator/jquery/development-bundle/demos/removeClass` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/resizable` | 12 | .html × 12 |
| `legacy/prator/jquery/development-bundle/demos/selectable` | 4 | .html × 4 |
| `legacy/prator/jquery/development-bundle/demos/show` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/slider` | 13 | .html × 13 |
| `legacy/prator/jquery/development-bundle/demos/sortable` | 10 | .html × 10 |
| `legacy/prator/jquery/development-bundle/demos/switchClass` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/tabs` | 10 | .html × 10 |
| `legacy/prator/jquery/development-bundle/demos/tabs/ajax` | 4 | .html × 2, .php × 2 |
| `legacy/prator/jquery/development-bundle/demos/toggle` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/demos/toggleClass` | 2 | .html × 2 |
| `legacy/prator/jquery/development-bundle/docs` | 23 | .html × 23 |
| `legacy/prator/jquery/development-bundle/external` | 5 | .js × 4, .css × 1 |
| `legacy/prator/jquery/development-bundle/themes/base/images` | 13 | .png × 13 |
| `legacy/prator/jquery/development-bundle/themes/base` | 14 | .css × 14 |
| `legacy/prator/jquery/development-bundle/themes/custom-theme/images` | 13 | .png × 13 |
| `legacy/prator/jquery/development-bundle/themes/custom-theme` | 15 | .css × 15 |
| `legacy/prator/jquery/development-bundle/themes/ui-lightness/images` | 14 | .png × 14 |
| `legacy/prator/jquery/development-bundle/themes/ui-lightness` | 15 | .css × 15 |
| `legacy/prator/jquery/development-bundle/ui/i18n` | 62 | .js × 62 |
| `legacy/prator/jquery/development-bundle/ui` | 32 | .js × 32 |
| `legacy/prator/jquery/development-bundle/ui/minified` | 31 | .js × 31 |
| `legacy/prator/jquery/js` | 4 | .js × 4 |
| `legacy/prator/jquery/plugins/scrolltb/images` | 2 | .png × 2 |
| `legacy/prator/jquery/plugins/scrolltb` | 4 | .html × 1, .js × 2, .css × 1 |
| `legacy/prator/jquery/plugins/scrolltb/ui/css/images` | 31 | .gif × 2, .png × 29 |
| `legacy/prator/jquery/plugins/scrolltb/ui/css` | 1 | .css × 1 |
| `legacy/prator/jquery/plugins/scrolltb/ui` | 1 | .js × 1 |
| `legacy/prator/jquery/plugins/watermark` | 3 | .js × 3 |
| `legacy/prator (arhiva)` | 1 | .zip × 1 |
| `legacy/prator/smarty` | 6 | .lib × 1, (bez nastavka) × 1, .txt × 4 |
| `legacy/prator/smarty/demo/configs` | 1 | .conf × 1 |
| `legacy/prator/smarty/demo` | 1 | .php × 1 |
| `legacy/prator/smarty/demo/plugins` | 6 | .php × 6 |
| `legacy/prator/smarty/demo/templates` | 3 | .tpl × 3 |
| `legacy/prator/smarty/libs` | 3 | .php × 2, .tpl × 1 |
| `legacy/prator/smarty/libs/plugins` | 47 | .php × 47 |
| `legacy/prator/smarty/libs/sysplugins` | 70 | .php × 70 |
| `legacy/prator/smarty/templates_c` | 57 | .php × 57 |
| `legacy/slike` | 22 | .gif × 19, .png × 2, .jpg × 1 |
| `legacy/slike/badges` | 27 | .png × 26, (bez nastavka) × 1 |
| `legacy/slike/clanovi` | 520 | .jpg × 520 |
| `legacy/smarty` | 6 | .lib × 1, (bez nastavka) × 1, .txt × 4 |
| `legacy/smarty/cache` | 14 | .php × 14 |
| `legacy/smarty/demo` | 1 | .php × 1 |
| `legacy/smarty/libs` | 3 | .php × 2, .tpl × 1 |
| `legacy/smarty/libs/plugins` | 47 | .php × 47 |
| `legacy/smarty/libs/sysplugins` | 70 | .php × 70 |
| `legacy/smarty/templates_c` | 179 | .php × 179 |
