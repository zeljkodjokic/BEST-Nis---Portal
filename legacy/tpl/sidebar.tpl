<ul>
    <li><a href="menuClan.php" {if $menuItem== "pocetna"} class="selected"{/if}>Početna</a></li>
    <li><a href="mojiPodaci.php" {if $menuItem== "licniPodaci"} class="selected"{/if}>Lični podaci</a></li>
    <li><a href="listaClanova.php" {if $menuItem== "listaClanova"} class="selected"{/if}>Lista Članova</a></li>
    <li><a href="glasanje.php" {if $menuItem== "glasanja"} class="selected"{/if}>Glasanja</a></li>
    {if $menuItem == "glasanja"}
        <ul style="margin: 7px 0px 7px 15px">
            <li><a href="glasanje.php" {if $subMenuItem== "glasanja"} class="selected"{/if}>Aktivna glasanja</a></li>
            <li><a href="rezultatiGlasanja.php" {if $subMenuItem== "rezultati"} class="selected"{/if}>Rezultati
                    glasanja</a></li>
        </ul>
    {/if}
    <li><a href="pogledPoruke.php" {if $menuItem== "poruke"} class="selected"{/if}>Poruke</a></li>
    <li><a href="opisZaduzenja.php" {if $menuItem== "opisZad"} class="selected"{/if}>Opis zadataka</a></li>
    <li><a href="odobriOpise.php" {if $menuItem== "odobri"} class="selected"{/if}>Odobravanje opisa zadataka</a>
    </li>
    <li><a href="dodajIzvestaj.php" {if $menuItem== "mpOdnos"} class="selected"{/if}>Napiši (M/P) izveštaj</a></li>
    <li><a href="clandogadjaji.php" {if $menuItem== "pogledD"} class="selected"{/if}>Pogledaj događaje</a></li>
    <li><a href="clanprojekti.php" {if $menuItem== "pogledP"} class="selected"{/if}>Pogledaj projekte</a></li>
    <li><a href="dokumenta.php" {if $menuItem== "dokumenta"} class="selected"{/if}>Dokumenta</a></li>
    <li><a href="changePassword.php" {if $menuItem== "lozinka"} class="selected"{/if}>Promeni lozinku</a></li>
    <!--<li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>-->
    <li><a href="frator_v2/index.php" class="frapp">FR aplikacija - v2</a></li>
    <li><a href="prator/index.php" class="frapp">PR aplikacija (BETA)</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
