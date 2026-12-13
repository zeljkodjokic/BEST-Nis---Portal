{include file='header.tpl'}

<div id="content">

    <div id="page">

        <div class="innerpage">

            <div id="dobrodosli"><h2><b>Dobrodošli</b> - {$korisnik.ime} {$korisnik.prezime} -</div>

            <br>

            <div align="center"><FONT color="#333333" size="+1">
                    <MARQUEE bgcolor="#FFFFFF" direction="left" loop="70" width="99%"><STRONG>{$vesti}</STRONG>
                    </MARQUEE>
                </FONT></DIV>

            {$djendan}

            <br>

            <br>

            <table style="width:100%; padding-right:10px">
                <tr>
                    <td style="min-width:300px; vertical-align:top">

                        {if $brojNeProcitanihPoruka > 0}
                            <h2><b>Broj novih poruka: <a href="pogledPoruke.php"> {$brojNeProcitanihPoruka} </a></b>
                            </h2>
                            <br/>
                            <br/>
                        {/if}

                        <h2><b>Rodjendani:</b></h2>

                        <font size="+1"><p>

                                {if $BrrodjendanciDanas == 0}

                                    Danas nema slavljenika...
                                    <br>
                                {else}

                                    Danas:
                                    <br>
                                    {foreach name="clanrLoop" item=clan key=i from=$rodjendanciDanas}
                                        <a href="podaci.php?idC={$clan.id}">{$clan.ime} {$clan.prezime}</a>
                                        <br>
                                    {/foreach}

                                {/if}


                                {if $BrrodjendanciSutra ==0}

                                    Sutra nema slavljenika...
                                    <br>
                                {else}

                                    Sutra:
                                    <br>
                                    {foreach name="clanrLoop" item=clan key=i from=$rodjendanciSutra}
                                        <a href="podaci.php?idC={$clan.id}">{$clan.ime} {$clan.prezime}</a>
                                        <br>
                                    {/foreach}

                                {/if}

                                <br>

                            </p></font>

                        <h2><b>Aktuelni događaji:</b></h2>

                        <font size="+1"><p>

                                {if $Brdogadjaji == 0}

                                Nema aktuelnih događaja...

                                {else }

                                {foreach name="projekatLoop" item=dogadjaj key=i from=$dogadjaji}

                            <form action="pogledajDogadjaj.php" id="d{$dogadjaj.id}" method="post"
                                  style="display: none;">

                                <input type="hidden" name="dogadjaji" value="{$dogadjaj.id}"/>

                            </form>

                            <a href="javascript:"
                               onclick="document.getElementById('d{$dogadjaj.id}').submit()">{$dogadjaj.naziv}</a>
                            <br>

                            {/foreach}

                            {/if}

                            <br>

                            </p></font>

                        {assign var="mycount" value=$glasanja|@count}

                        {if $mycount > 0}
                            <h2><b>Aktuelna glasanja:</b></h2>
                            <font size="+1"><p>

                                    {foreach name="GlasanjaLoop" item=gl key=i from=$glasanja}
                                        <a href="glasaj.php?idg={$gl.id}">{$gl.ime}</a>
                                        <br>
                                    {/foreach}

                                </p></font>
                        {/if}

                        <br>

                        <h2><b>Aktuelni projekti:</b></h2>

                        <font size="+1"><p>

                                {if $Brprojekti == 0}

                                Nema aktuelnih projekata...<br>

                                {else}

                                {foreach name="projekatLoop" item=projekat key=i from=$projekti}

                            <form action="pogledajProjekat.php" id="p{$projekat.id}" method="post"
                                  style="display: none;">

                                <input type="hidden" name="projekti" value="{$projekat.id}"/>

                            </form>

                            <a href="javascript:"
                               onclick="document.getElementById('p{$projekat.id}').submit()">{$projekat.naziv}</a>
                            <br>

                            {/foreach}

                            {/if}

                            </p></font>

        </div>

        </td>
        <td style="width:150px; vertical-align:top">

            {if $pstate == "A"}
                <br>
                <center><h3>Poruka poslata administratoru!</h3></center>
                <br>
            {else}
                <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">

                    <label>Poruka za administratora:</label><br>

                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>

                    <center><input type="submit" name="submitA" value="Pošalji poruku" class="formbutton"></center>

                </form>
            {/if}

            <br>

            {if $pstate == "W"}
                <center><h3>Poruka poslata developerima!</h3></center>
            {else}
                <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">

                    <label>Poruka za developere:</label><br>

                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>

                    <center><input type="submit" name="submitW" value="Pošalji poruku" class="formbutton"></center>

                </form>
            {/if}

        </td>
        </tr></table>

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