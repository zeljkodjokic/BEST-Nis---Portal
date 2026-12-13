# 20 Google nalozi i mejling liste

> **Prioritet prve verzije.** Ovaj dokument opisuje buduću integraciju. Google nalog, Workspace SSO i automatizacija Google Groups nisu zavisnosti izrade i puštanja prve verzije glavnog portala.

> **Odluka korisnika.** Keycloak u sopstvenom hostingu je izabran za centralnu prijavu, uz zahtev bez novih plaćenih licenci i servisa. Keycloak je pod Apache 2.0 licencom. Kapacitet hosta i trošak infrastrukture ostaju za proveru. Kreiranje Google naloga i lista se planira preko zasebne Directory API integracije i uključuje se tek kada IT potvrdi da postojeći Workspace paket i raspoložive licence ne stvaraju dodatni trošak. [Licenca](https://github.com/keycloak/keycloak/blob/main/LICENSE.txt) · [Google nalozi i naplata](https://developers.google.com/workspace/admin/directory/v1/guides/manage-users)

**Potvrđeno od vlasnika.** Gmail služi komunikaciji na domenu BEST Niš. Postoje mejling liste članstva, core timova i događaja. Vlasnik potvrđuje da se liste kreiraju u Google Groups na groups.google.com. Komunikacija se vodi kroz Gmail i Google Groups. Portal prikazuje informacije i opis. Tipovi individualnih službenih Google naloga ostaju za potvrdu.

Prijava, poslovna prava i Google resursi imaju različite vlasnike. Portal zna ko je primljen, ko ima važeći mandat i ko je član konkretnog tima. Izabrani IdP proverava identitet i upravlja faktorima prijave. Google Workspace, ako se potvrdi za te resurse, izvršava administraciju sandučića, grupa i članstva. Keycloak ili Authentik mogu pružiti zajedničku prijavu za portal i buduće aplikacije. Automatsko otvaranje Google resursa zahteva zasebnu integraciju sa Google Admin SDK-om. [Odluka o prijavi](19_ODLUKA_O_PRIJAVI.md) · [Google Directory API pregled](https://developers.google.com/workspace/admin/directory/v1/guides)

| Faza | Predlog |
|---|---|
| Glavni portal | Vodi člana, mandat, događaj, core tim i zadatak za IT. Za postojeće Google grupe zabeležiti naziv, opis, link, adresu liste, vlasnika i vezu sa događajem, core timom ili članstvom. Vidljivost informacija prati prava u portalu. IT izvršava zahteve kroz postojeći postupak. |
| Proba posle MVP-a | Ako se odobri automatizacija, proveriti mapiranje Google grupe na jedan kontrolisan testni događaj. Prvo prikaz predloženih promena i razlika, zatim potvrđen upis članstva na probnoj listi. |
| Upravljanje listama | Kada se odobri događaj i sastav tima, portal može pripremiti zasebne liste događaja i core tima i uskladiti novo i završeno članstvo. Lista opšteg članstva dobija zasebna pravila za kategorije, zamrzavanje i prestanak. Definisati vlasnika, rezervnog vlasnika, prava slanja, pristup arhivi i postupak po završetku događaja. |
| Kreiranje Google naloga | Posle upisa člana pripremiti kreiranje naloga uz odobrene nazive, licencu i politiku aktivacije. Ovu fazu odvojiti od upravljanja članstvom u grupama. Potrebno je potvrditi cenovni plan i pravo na licencu. [Google upravljanje korisnicima](https://developers.google.com/workspace/admin/directory/v1/guides/manage-users) |

Integracija procesira odobrene zahteve ponovljivim poslovima i pamti Google identifikatore grupa i korisnika. Poseban nalog integracije ima samo potrebne privilegije. Prikaz razlika mora razlikovati članove kojima portal upravlja i ručne izuzetke. Promena mandata, sastava CT-a ili statusa označava potrebnu proveru pristupa. Masovne izmene i gašenje lista idu uz pregled i audit. Rešenje proveriti na ručnom izuzetku, ponovljenom zahtevu, delimičnom uspehu, postojećoj adresi i ukidanju pristupa. [Google grupe i članstvo](https://developers.google.com/workspace/admin/directory/v1/guides/manage-group-members)

## Ciljna ideja vlasnika — centralna prijava i otvaranje naloga

Kada IO potvrdi prijem i sekretar evidentira upis, jedan odobren postupak u portalu pokreće otvaranje centralnog BEST identiteta, vezivanje za zapis člana, aktivaciju pristupa portalu i kreiranje ili povezivanje postojećeg Google Workspace naloga. Za portal je predlog OIDC sa jednim IdP-om. Za Gmail se može proveriti Workspace SAML SSO u kome je isti BEST IdP pružalac identiteta. Kreiranje Workspace naloga i SSO su dva odvojena koraka istog procesa. Potrebna je raspoloživa licenca za odgovarajući Workspace servis. [Google Workspace nalozi](https://developers.google.com/workspace/admin/directory/v1/guides/manage-users)

| Varijanta | Sastav |
|---|---|
| Authentik | OIDC za portal. Google Workspace provider koji sinhronizuje korisnike i grupe označen je kao Enterprise. Pre izbora proveriti cenu, ponašanje nad postojećim korisnicima i grupama, i minimalni opseg. Workspace SAML podešava se posebno. [Google Workspace provider](https://docs.goauthentik.io/add-secure-apps/providers/gws/) |
| Keycloak | OIDC za portal i kandidat za SAML prema Workspace-u. Planirati zasebnu integraciju za Google Directory API i njeno održavanje. [Keycloak](https://www.keycloak.org/docs/latest/server_admin/) · [Google Directory API](https://developers.google.com/workspace/admin/directory/v1/guides) |

Izabran je Keycloak sa zasebnom integracijom, uz uslov da automatizacija ne traži nove plaćene licence ili servise. Registar članstva ostaje u portalu, identitet i faktori ostaju u odabranom IdP-u, a nalog i liste u Workspace-u.

Za pilot testirati postojeći nalog, novi nalog, aktivaciju passkey/MFA, konflikt adrese, delimičan neuspeh, bezbedno ponovno pokretanje i opoziv. Portal prikazuje status po sistemu i veže postojeće naloge tek posle kontrole identiteta. Pri otkazu ili suspenziji primeniti odobren opoziv po resursu, uz odvojenu politiku za poštansko sanduče. Ako se testira Workspace SSO, ograničiti pilot i potvrditi povratak i nezavisan administratorski oporavak pre širenja na domen.

**Potvrda vlasnika.** BEST koristi Google Workspace za neprofitne organizacije. Google nudi osnovnu ediciju bez naknade. IT treba da potvrdi tačnu aktivnu ediciju, raspoloživu kvotu i da pilot neće aktivirati plaćeni dodatak. Izabrani plan je sopstveni Keycloak za centralnu prijavu i naknadna proba otvaranja Google naloga i upravljanja postojećim Google Groups putem zasebne integracije. [Google Workspace za neprofitne organizacije](https://support.google.com/nonprofits/answer/2858465?hl=en)
