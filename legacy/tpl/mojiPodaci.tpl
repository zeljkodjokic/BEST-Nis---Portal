{include file='header.tpl'}


<div id="content">

    <div id="page">

        <div class="innerpage">

            <form action="mojiPodaci.php" method="POST">

                {if $upis == 1}

                    Uspesno ste izmenili podatke!!!
                    <br>
                    <br>
                {/if}

                {if $upis == 2}

                    Podaci nisu sacuvani!!!
                    <br>
                    <br>
                {/if}


                U BEST-u ste: <b>{$days}</b><label> dana!</label><br>

                {if $status == "punopravni" || $status == "beba" }

                    {if $clanarina != null}
                        <b style="color:#009900">Članarina do: {$clanarina}</b>
                    {else}
                        <label style="color:#990000">Vaša članarina je istekla!</label>
                    {/if}

                {/if}

                <br><br>


                <table>

                    <tr>

                        <td align="left" width="120px">

                            <div id="pozSlika">

                                {if $slika == ""}
                                    <img src="slike/clanovi/noImage.jpg" id="clanSlika"/>
                                {else}
                                    <img src="{$slika}" id="clanSlika"/>
                                {/if}

                            </div>

                        </td>

                        <td align="left">

                            <b><label>Nadimak: </label></b> {$nadimak}<br>

                            <b><label>Ime: </label></b> {$ime}<br>

                            <b><label>Prezime:</label></b> {$prezime}<br>

                            <br>

                            <b><label>Fakultet:</label></b> {$fax}<br>

                            <b><label>Status:</label></b> {$status}<br>

                            <b><label>Tim:</label></b> {$tim}<br>

                            <br>

                            <b><label>Rodjendan:</label></b> {$datumR}<br>

                            <b><label>Datum uclanjenja:</label></b> {$datumU}

                        </td>

                    </tr>

                </table>


                <br>

                <b><label>E-mail:</label></b><input type="text" name="emailClana" value="{$mail}"><br>

                <b><label>Broj Mobilnog:</label></b><input type="text" name="brmobClana" value="{$mob}"><br>

                <input type="submit" name="submit" value="Prihvati Promene" class="formbutton"/><br><br>

            </form>



            <b>Roditelj: </b>
            <br>
            {$roditelj.ime} {$roditelj.prezime}
            <br>

            {if $brBeba != 0}
                <b><label>Bebe:</label></b>
                <br>
                {foreach name="bebeLoop" item=beba key=j from=$bebe}

                    {$beba.ime} {$beba.prezime}{if $beba.redBr != $brBeba }

                    ,

                {/if}

                {/foreach}

            {/if}


            {if isset($znacke)}

                {include file="badges.tpl"}

            {else}
                <br>
            {/if}


            <div style="clear:both">

                {if $brDogadjaja != 0}
                    <br>
                    <h2>Dogadjaji:</h2>
                    <br>
                    {foreach name="dogLoop" item=dog key=j from=$dogadjaji}
                        <b>{$dog.naziv}</b>
                        , uloga: {$dog.uloga}
                        <br>
                        {if $dog.napomena == "DA"}

                            Opis: {$dog.opisUloge}
                            <br>
                        {/if}

                    {/foreach}

                {/if}


                {if $brProjekta != 0}
                    <br>
                    <h2>Projekti:</h2>
                    <br>
                    {foreach name="projLoop" item=proj key=j from=$projekti}
                        <b>{$proj.naziv}</b>
                        , uloga: {$proj.uloga}
                        <br>
                        {if $proj.napomena == "DA"}

                            Opis: {$proj.opisUloge}
                            <br>
                        {/if}

                    {/foreach}

                {/if}

            </div>

            {if isset($znacke)}

                {include file="badges.tpl"}

            {/if}

        </div>

    </div>

    <div id="sidebar">

        <ul>

            {include file='sidebar.tpl'}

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


{include file='feedback.tpl'}