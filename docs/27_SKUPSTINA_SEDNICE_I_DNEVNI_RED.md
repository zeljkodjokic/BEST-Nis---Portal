# Skupština: sednice i dnevni red — prva implementacija

## Obim

Ova iteracija uvodi osnovnu evidenciju sednice: nacrt, dodavanje tačaka dnevnog reda, objavu poziva sa referencom i otkazivanje uz referencu. Dnevni red se zaključava objavom. Nema prisustva, zapisnika, formalnih odluka, kvoruma ni glasačke kutije.

## Pravila i pristup

- IO ili sekretar mogu kroz API da kreiraju sednicu i poziv.
- Autor nacrta može dodavati dnevni red; samo autor može objaviti ili otkazati zapis koji je kreirao.
- Objavljene i otkazane sednice vidljive su povezanim članovima i organima koji imaju pristup portalu. Nacrt vidi samo njegov autor.
- Termin je budući datum i vreme; pre objave mora postojati najmanje jedna tačka dnevnog reda i referenca poziva.
- Izmena dnevnog reda posle objave nije dozvoljena. Svaka tačka ima autora i vreme unosa.
- Sistem ne obračunava biračko pravo, kvorum ili većinu. Dok se pravila sednice i odluke ne potvrde, sadržaj je samo organizaciona evidencija.

## Stanja

```text
DRAFT -> ANNOUNCED -> CANCELLED
   \----------------> CANCELLED
```

Objavljena sednica ne može da se vrati u nacrt. Za otkazivanje je obavezna referenca. `COMPLETED` je vrednost šeme za kasniji korak; ova iteracija nema operaciju za označavanje održane sednice.

## API

Ugovor je u [`openapi/assembly.yaml`](openapi/assembly.yaml).

- `GET /api/v1/assembly/meetings` — objavljene/otkazane sednice i sopstveni nacrti.
- `GET /api/v1/assembly/meetings/{id}` — detalj i sortirani dnevni red.
- `POST /api/v1/assembly/meetings` — kreira nacrt.
- `POST /api/v1/assembly/meetings/{id}/agenda` — dodaje tačku u nacrt.
- `POST /api/v1/assembly/meetings/{id}/announce` — objavljuje poziv uz obaveznu referencu.
- `POST /api/v1/assembly/meetings/{id}/cancel` — otkazuje nacrt ili objavljenu sednicu uz obaveznu referencu.

## Implementacija i provere

- Flyway V9: `assembly_meeting` i `assembly_agenda_item`, sa FK, jedinstvenim redosledom tačaka i indeksima za listanje.
- Backend kontroler i servis u `backend/src/main/java/rs/bestnis/portal/assembly/`.
- Angular komponenta `frontend/src/app/assembly.component.*`, API ugovor u `frontend/src/app/portal-api.ts`; ulazna tačka je navigacija Skupštine.
- Testovi `AssemblyFlowTest`: dozvole za IO/sekretara naspram HR-a, privatnost nacrta, obavezan dnevni red pre objave, stabilan redosled, zaključavanje izmena i referenca otkazivanja.
- Provere: Angular build uspešan (380.67 kB raw; 85.92 kB estimated transfer), backend full suite 35/35 na H2, Flyway V1–V9 primenjene; `assembly.yaml` parsiran lokalnim SnakeYAML-om. Nije korišćen pun OpenAPI validator.

## Sledeći koraci

1. Pregledati browser prikaz, uključujući mobilni raspored i stvarne uloge `io`/`sekretar`.
2. Po potrebi dodati uređivanje/uklanjanje tačaka dok je sednica nacrt i operaciju za označavanje održane sednice sa referencom zapisnika.
3. Zasebno projektovati evidenciju prisustva i registar odluka; ne automatizovati kvorum i većine po vrsti odluke bez potvrde Nadzornog odbora.
4. Digitalna tajna glasačka kutija ostaje posebna bezbednosna granica i nije dostupna u ovoj implementaciji.
