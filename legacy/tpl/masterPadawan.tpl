{include file='header.tpl'}


<div id="content">

    <div id="page">

        <div class="innerpage">


            <center>


                {if $uspesno == 1}
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <h3> Uspešno sačuvane promene !!! </h3>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                {else}

                    {if $punopravni==3}
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <center><h2>Ovaj član ne moze da ima roditelja ili bebe !!!</h2></center>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                    {else}


                    <form method="post" action="masterpadawan.php?prom1={$idC}">


                        <table>

                        <tr>

                        {if $punopravni == 1 && $izabraneBebe==-1}
                            <td>

                                <label>Master:</label>

                            </td>
                            <td>

                                {$ime} {$prezime}

                            </td>
                            </tr>
                            <tr>

                                <td>

                                    <label>Izaberi bebe </label>

                                </td>

                                <td>

                                    <label> (bebe treba da budu oznacene) </label>

                                </td>

                            </tr>
                            <tr>

                                <td>

                                    <label>Bebe:</label>

                                </td>

                                <td>

                                    <select name="clanovi[]" id="clanovi" MULTIPLE size="20">

                                        {foreach name="clanrLoop" item=clan key=i from=$clanovi}

                                    <option value="{$clan.id}" {foreach name="bebaLoop" item=beba key=j
                                        from=$bebe}{if $clan.id==$beba.id} selected="true" {/if} {/foreach}>

                                    {$clan.ime} {$clan.prezime}

                                    </option>

                                    {/foreach}

                                    </select>

                                </td>

                            </tr>
                            </table>
                            <input type="submit" name="submit" value="Dalje" style="margin: 40px 100px"
                                   class="formbutton">
                            </form>


                        {/if}


                        {if $izabraneBebe == 1}
                            <form method="post" action="masterpadawan.php?prom1={$idC}">

                                Master: {$ime} {$prezime}


                                <table cellspacing="20" cellpadding="10">

                                    <tr>

                                        <td>

                                            <label> Beba </label>

                                        </td>

                                        <td>

                                            <label> datum (d-m-g) </label>

                                        </td>

                                        <td>

                                            <label> napomena </label>

                                        </td>

                                    </tr>

                                    {foreach name="izabraneBeberLoop" item=beba key=i from=$Nbebe}
                                        <input type="hidden" name="id[]" value="{$beba.id}">
                                        <tr>

                                            <td>

                                                {$beba.ime} {$beba.prezime}

                                            </td>

                                            <td>

                                                <select id="dan" name="dan[]" size="1">

                                                    {foreach name="daniLoop" item=id key=id from=$dani}
                                                        <option value="{$id}" {foreach name="odnosiBeberLoop" item=odnos key=j
                                                                from=$odnosi} {if $beba.id==$odnos.idBebe && $odnos.dan==$id }
                                                            selected=true{/if}{/foreach}>

                                                            {$id}

                                                        </option>
                                                    {/foreach}


                                                </select> -

                                                <select id="mesec" name="mesec[]" size="1">

                                                    {foreach name="meseciLoop" item=id key=id from=$meseci}
                                                        <option value="{$id}" {foreach name="odnosiBeberLoop" item=odnos key=j
                                                                from=$odnosi} {if $beba.id==$odnos.idBebe && $odnos.mesec==$id }
                                                            selected=true{/if}{/foreach}>

                                                            {$id}

                                                        </option>
                                                    {/foreach}

                                                </select> -

                                                <select NAME="godina[]">


                                                    {foreach name="godineLoop" item=id key=id from=$godine}
                                                        <option value="{$id}" {foreach name="odnosiBeberLoop" item=odnos key=j
                                                                from=$odnosi} {if $beba.id==$odnos.idBebe && $odnos.godina==$id }
                                                            selected=true{/if}{/foreach}>

                                                            {$id}

                                                        </option>
                                                    {/foreach}

                                                </select>

                                            </td>

                                            <td>

                                                <input type="text"
                                                       name="napomena[]" {foreach name="odnosiBeberLoop" item=odnos key=j
                                                        from=$odnosi} {if $beba.id==$odnos.idBebe } value="{$odnos.napomena}" {/if}{/foreach}>

                                            </td>

                                        </tr>
                                    {/foreach}


                                </table>


                                <input type="submit" name="submit1" value="Sačuvaj" style="margin: 40px 100px"
                                       class="formbutton">


                            </form>
                        {/if}


                    {/if} {/if}

            </center>


        </div>

    </div>

    <div id="sidebar">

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

            <li><a href="dokumenta.php">Dokumenta</a></li>

            <li><a href="dodajVest.php">Dodaj vest</a></li>

            <li><a href="index.php?mode=logout">Odjavi Se</a></li>

        </ul>

    </div>

    <div class="clear"></div>

</div>


<div id="footer">

    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>


</body>

</html>