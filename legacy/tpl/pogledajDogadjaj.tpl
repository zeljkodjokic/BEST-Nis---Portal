{include file='header.tpl'}


<div id="content">

    <div id="page">

        <div class="innerpage">


            <br>

            <h2>{$dogadjaj.naziv}</h2><br>

            Organizator: {$dogadjaj.organizator}<br>

            Datum pocetka: {$dogadjaj.datumPocetak}<br>

            Datum zavrsetka: {$dogadjaj.datumKraj}<br>

            Mesto: {$dogadjaj.mesto}<br>

            Opis dogadjaja: {$dogadjaj.opis}<br>

            <br>

            {if $brUcesnika != 0}
                <h3>Učesnici:</h3>
                <br>
                {foreach name="ucLoop" item=ucesnik key=j from=$ucesnici}
                    <a href="podaci.php?idC={$ucesnik.id}"><b>{$ucesnik.ime} {$ucesnik.prezime}</b></a>
                    , uloga: {$ucesnik.uloga}
                    <br>
                    {if $ucesnik.napomena == "DA"}

                        Opis: {$ucesnik.opis}
                        <br>
                    {/if}
                    <br>
                {/foreach}

            {/if}


        </div>

    </div>

    <div id="sidebar">

        {include file='sidebar.tpl'}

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