{include file='header.tpl'}

{if $jeOdgovoranZaDogadja == 'true'}
    <style>

        .ui-button {
            margin-left: -1px;
        }

        .ui-button-icon-only .ui-button-text {
            padding: 0.35em;
        }

        .ui-autocomplete-input {
            margin: 0;
            padding: 0.48em 0 0.47em 0.45em;
        }

    </style>
    <label>Izaberite dogadjaj ili projekat:</label>
    <br>
    <script>

        EventKompAutocomplete()

        $(function () {

            $("#eventi").combobox();

            $("#toggle").click(function () {

                $("#eventi").toggle();

            });


        });

    </script>
    <div class="ui-widget">

        <select name="eventi" id="eventi"">

        {foreach name="event" item=event key=i from=$dogadjaji}
            <option value="d{$event.id}">{$event.naziv}</option>
        {/foreach}

        {foreach name="event1" item=event1 key=i1 from=$projekti}
            <option value="p{$event1.id}">{$event1.naziv}</option>
        {/foreach}

        </select>

    </div>
    <br>
    <div id="poruka"></div>
    <br>
    <label>Filtriranje medija:</label>
    <br>
    <div class="line"></div>
    <table style="width:100%;border-bottom:0px;">

        <tr>

            <td style="border-bottom:0px;">

                <label>Naziv medija:</label><br>

                <input type="text" value="" class="ui-autocomplete-input" id="searchInput" name="searchInput"
                       onkeyup="FilterCompaniesOverall()"/>

            </td>

            <!--<td style="border-bottom:0px;">

                <label>vrsta medija: </label><br>

                <select name="delatnost" id="delatnost" onchange="FilterCompaniesOverall()">

                    <option value="-1">- Sve vrste -</option>

                    {foreach name="delLoop" item=delatnost from=$delatnosti}

                    <option value="{$delatnost.naziv}">{$delatnost.naziv}</option>

                    {/foreach}]

                    <option value="Ostalo">Ostalo</option>

                </select>

            </td>

            <td style="border-bottom:0px;">

                <label>Grad: </label><br>

                <select name="mesto" id="mesto" onchange="FilterCompaniesOverall()">

                    <option value="-1">- Nebitno -</option>

                    {foreach name="gradLoop" item=grad key=i from=$gradovi}
                        <option value="{$grad.id}">{$grad.ime}</option>
                    {/foreach}

                </select>

            </td>-->

        </tr>

    </table>
    <div class="line"></div>
    <br>
    <br>
    Selektuj sve medije
    <input type="checkbox" onchange="SelectAllCompanies(this)"/>
    <div class="line"></div>
    <div id="companyCheckList">

        {include file='companyCheckList.tpl'}

    </div>
    <br>
    <div style="clear:both">

        Sačuvaj izmene: <img class="icon" onclick="SaveEventCompanyRel()" src="images/yes.png"/><img class="icon"
                                                                                                     onclick="prikaziSveKompanije(document.getElementById('eventi').value)"
                                                                                                     src="images/no.png"/>

    </div>
{else}

    {section name=foo start=0 loop=20 step=2}
        <br>
    {/section}
    <center><h3>Trenutno niste odgovorni ni za jedan dogadjaj ili projekat!</h3><br></center>
    {section name=foo start=0 loop=20 step=2}
        <br>
    {/section}

{/if}





{include file='footer.tpl'}

{include file='feedback.tpl'}
