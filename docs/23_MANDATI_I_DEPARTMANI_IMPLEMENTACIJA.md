# 23 Evidencija mandata i departmana

## Implementirano

Profil člana prikazuje IO i NO mandate, pripadnost departmanima i istoriju dodela. Polazni skup ima sedam IO pozicija i tri mesta NO. Pozicije potpredsednika povezane su sa CR, PR, HR i IT departmanima. CR označava odnose sa kompanijama, koji se u delu legacy koda nazivaju FR.

Pravila potvrđena od vlasnika omogućavaju više različitih IO pozicija istoj osobi, jedno istovremeno mesto u NO i zabranu preklapanja IO i NO mandata. Jedna pozicija može imati jednu osobu za isti period. Početak naslednika na datum prestanka prethodnika je dozvoljen.

Za nove mandate proverava se aktuelna kategorija redovnog člana i datum upisa. Period traje najviše godinu dana. Izvor je Statut čl. 33.3 i 38.1, uz obavezu da sekretar unese stvarni rok iz odluke i sledeće izborne sednice. Migracija ranijih generacija i rekonstrukcija istorijske podobnosti zahtevaju poseban postupak.

## Datumi, odluke i ispravke

**Implementacioni izbor.** Period je poluotvoren. Početak je uključen, a datum prestanka je prvi dan bez dodele. Datum bez vremena prati Europe/Belgrade. Za članstvo u departmanu krajnji datum je opcioni. Evidencija po datumima nema preciznost za više legitimnih promena unutar istog dana.

Sekretar u ovoj fazi operativno evidentira izbor ili prestanak uz referencu već donete odluke. Pripadnost departmanu zahteva mladog ili redovnog člana i referencu mandata odgovornog potpredsednika koji važi na datum početka dodele. Prestanak mandata potpredsednika čuva ranije članove departmana. Njihove dodele imaju svoj životni ciklus.

Pogrešan upis može se označiti kao poništen, uz referencu ispravke i zadržanu istoriju. Mandat koji je osnov neponištene departmanske dodele ne može se poništiti, niti mu se kraj može pomeriti pre te dodele. Ispraviti zavisne zapise kroz isti evidentirani postupak. Prestanak dodele može skratiti ranije evidentirani period. Produženje i promena pozicije koriste novi mandat ili kasniji poseban postupak.

## Integritet i pristup

Dodele i promena kategorije člana koriste zajedničku transakcionu bravu u bazi. Time se serijalizuju trke koje bi inače mogle napraviti dva nosioca iste pozicije ili alumni člana sa novim važećim mandatom. Prelazak iz redovnih zahteva zatvaranje važećih i budućih mandata, a prelazak u alumni ili počasne i zatvaranje departmanskih dodela. Poništeni zapisi ostaju u istoriji.

Verzija zapisa štiti prestanak i ispravke od izgubljenih izmena. Svaki audit događaj čuva aktera, referencu, kod dodele i snimak datuma, tako da ranije evidentirani rok ostaje vidljiv. Preklapanja proverava aplikativna politika pod bravom. Produkciona DB prava treba da spreče nekontrolisane alternativne pisce.

HR, IO, NO i sekretar imaju razvojni pregled, a sekretar uređivačke operacije. Automatsko povezivanje stvarnog članskog identiteta sa mandatom, samostalne operacije potpredsednika i opoziv ovlašćenja stvarnog naloga dolaze pri povezivanju produkcione prijave. Članstvo u HR-u ne dodeljuje automatski posebno pravo glasa. Glasanja o HR pravu i birački spiskovi ostaju zaseban modul.

## Model

```mermaid
erDiagram
    portal_member ||--o{ organization_mandate : ima
    organization_position ||--o{ organization_mandate : popunjava
    portal_member ||--o{ department_membership : pripada
    organization_mandate ||--o{ department_membership : odobrava
    portal_member ||--o{ organization_event : istorija
    organization_mandate {
        uuid id PK
        uuid member_id FK
        string position_code FK
        date starts_on
        date ends_on
        boolean voided
        bigint version
    }
    department_membership {
        uuid id PK
        uuid member_id FK
        string department
        uuid approving_mandate_id FK
        date starts_on
        date ends_on
        boolean voided
        bigint version
    }
```

[Uslovi iz akata i potvrde vlasnika](15_ORGANI_DEPARTMANI_I_TIMOVI.md) · [API ugovor](openapi/organization.yaml) · [Lokalno pokretanje](22_LOCAL_DEVELOPMENT.md)
