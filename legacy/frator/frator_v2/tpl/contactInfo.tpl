{if $state == 0}
    <div class="akijuZaLjubav">
        <label>Kontakt osoba:</label>
        <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" id="contacts" name="frmOsobe"
                onchange="OnChangeContact()">
            {foreach name="osobe" item=osoba key=i from=$kontaktosobe}
                <option value="{$osoba.id}" {if $osoba.id == $trazenaosoba.id} selected {/if}>{$osoba.ime}</option>
            {/foreach}
        </select>

        {if $kontaktosobe|@count > 0}
            <img class="icon" onclick="OnEditContact({$trazenaosoba.id})" src="images/edit.png" title="Izmeni podatke"/>
            <img class="icon" onclick="OnDeleteContact({$trazenaosoba.id})" src="images/no.png" title="Obriši"/>
            <img class="icon" onclick="OnAddContact({$trazenaosoba.id})" src="images/new.png"
                 title="Dodaj kontakt osobu"/>
        {else}
            <img class="icon" onclick="OnAddContact(-1)" src="images/new.png" title="Dodaj kontakt osobu"/>
        {/if}
    </div>
    <br></br>
    <table>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable">{$trazenaosoba.telefon}</td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable">{$trazenaosoba.email}</td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable">{$trazenaosoba.funkcija}</td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable">{$trazenaosoba.napomena}</td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
{elseif  $state == 1}
    <table>
        <tr>
            <td style="width:75%">Ime:</td>
            <td class="contactInfoTable"><input id="imeC" value="{$trazenaosoba.ime}"/></td>
        </tr>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable"><input id="telC" value="{$trazenaosoba.telefon}"/></td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable"><input id="mailC" value="{$trazenaosoba.email}"/></td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable"><input id="funC" value="{$trazenaosoba.funkcija}"/></td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable"><input id="napC" value="{$trazenaosoba.napomena}"/></td>
        </tr>
        <tr>
            <td style="width:75%">Sačuvaj:</td>
            <td class="contactInfoTable"><img class="icon" onclick="OnSaveContact({$trazenaosoba.id})"
                                              src="images/yes.png"/><img class="icon"
                                                                         onclick="OnNoSaveContact({$trazenaosoba.id})"
                                                                         src="images/no.png"/></td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
{elseif  $state == 2}
    <table>
        <tr>
            <td style="width:75%">Ime:</td>
            <td class="contactInfoTable"><input id="imeC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable"><input id="telC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable"><input id="mailC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable"><input id="funC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable"><input id="napC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Sačuvaj:</td>
            <td class="contactInfoTable"><img class="icon" onclick="OnSaveContact(-1)" src="images/yes.png"/><img
                        class="icon" onclick="OnNoSaveContact({$trazenaosoba.id})" src="images/no.png"/></td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
{/if}
