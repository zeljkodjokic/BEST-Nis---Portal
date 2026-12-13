{include file='header.tpl'}


<div id="content">

    <div id="page">

        <center>

            <div id="searchAsYouType">

                <label>Pretraga:</label><br>

                <input style="border: solid 1px; margin-top: 7px" type="text" name="pretraga" maxlength="40" value=""
                       onkeyup="searchAsYouType()"/>

                <!-- Poziva se da bi se nakon ucitavanja strane dodelio fukus texboxu-->

                <script type="text/javascript"> document.getElementsByName("pretraga")[0].focus();</script>

            </div>

        </center>

        <br>

        {foreach name="studentLoop" item=clan key=id from=$clanovi}
            <div class="okvir">

                <table id="tabela" cellpadding="0" cellspacing="0">

                    <tr>

                        <td align="left" width="90px">

                            <div id="pozSlika">

                                {if $clan.slika == ""}
                                    <a href="podaci.php?idC={$clan.id}"><img src="slike/clanovi/noImage.jpg"
                                                                                  id="clanSlikaID"
                                                                                  title="Klikni za više informacija
                                                                                  loading="lazy"/></a>
                                {else}
                                    <a href="podaci.php?idC={$clan.id}"><img src="{$clan.slika}" id="clanSlikaID"
                                                                                  title="Klikni za više informacija"
                                                                                  loading="lazy"/></a>
                                {/if}

                            </div>

                        </td>

                        <td align="left">

                            <div id="podaci">

                                <label style="font-weight: bold">{$clan.nadimak}</label><br>

                                <label>{$clan.ime}</label> <label>{$clan.prezime}</label><br>

                                <label>{$clan.eMail}</label><br>

                                <label>{$clan.brMobil}</label><br><br>

                                {$clan.status}<label>, </label>{$clan.tim}<br><br>

                            </div>

                        </td>

                    </tr>

                </table>

            </div>
        {/foreach}

    </div>

    <div id="sidebar">

        <ul>

            {include file='sidebar.tpl'}

        </ul>

    </div>

    <div class="clear"></div>

</div>


<div id="footer">
    <p>&copy; 2009-{$currentYear} BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>


</body>

</html>


{include file='feedback.tpl'}
