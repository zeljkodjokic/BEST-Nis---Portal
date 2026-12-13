{include file='header.tpl'}

<div id="content">
    <div id="page">
        <div id="innerpage" class="innerpage">
            {include file="dokumentaTable.tpl"}
        </div>
    </div>
    <div id="sidebar">
        {if $admin == "true"}
            <ul>
                <li><a href="menu.php">Home</a></li>
                <li><a href="dodajClan.php">Dodaj Člana </a></li>
                <li><a href="editClan.php">Promeni Člana</a></li>
                <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>
                <li><a href="dogadjaji.php">Izmeni Događaj</a></li>
                <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>
                <li><a href="projekti.php">Izmeni Projekat</a></li>
                <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>
                <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>
                <li><a href="dodajZnacke.php">Bedževi</a></li>
                <li><a href="dokumenta.php">Dokumenta</a></li>
                <li><a href="dodajVest.php">Dodaj vest</a></li>
                <li><a href="index.php?mode=logout">Odjavi Se</a></li>
            </ul>
        {else}
            {include file='sidebar.tpl'}
        {/if}

    </div>
    <div class="clear"></div>
</div>

<div id="footer">
    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>
</div>
</div>

</body>
</html>

{include file='feedback.tpl'}