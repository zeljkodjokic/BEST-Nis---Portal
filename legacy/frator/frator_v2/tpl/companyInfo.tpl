{if $edit == "false"}
	<div class="akijuZaLjubav">
	<a><span class="ourHeading" id="imeK"><strong>{$kompanija.ime}</strong></span>
	<img class="icon" onclick="OnEditCompany()" src="images/edit.png" title="Izmeni podatke"/>
	{*<img class="icon" onclick="ShowFiles('{$kompanija.folder}', '{$kompanija.ime}')" src="images/files.png" title="Preuzimanje i dodavanje fajlova"/>*}
    {if $fratorAdmin eq true}{*ovo je da proveri da li je admin. mrzi me da preimenujem promenljivu - duka*}
        <img class="icon" onclick="OnDeleteCompany()" src="images/no.png" title="Obriši">
    {/if}</a>
	</div>
	<br></br>
    <i style="color: #ff702f; font-weight: bold">Uzmite u obzir da je opcija za aktivnost kompanije nova.
        Moguće je da FRovci još uvek nisu popunili tu informaciju za sve kompanije.</i>
    <br></br>
	<table>
		<tr>
			<td>Adresa:</td><td class="companyInfoTable" style="width:75%" id="adresaK">{$kompanija.adresa}</td>
		</tr>
		<tr>
			<td>Telefon:</td><td class="companyInfoTable" style="width:75%" id="telefonK">{$kompanija.telefon}</td>
		</tr>
		<tr>
			<td>Fax:</td><td class="companyInfoTable" style="width:75%" id="faxK">{$kompanija.fax}</td>
		</tr>
		<tr>
			<td>E-mail:</td><td class="companyInfoTable" style="width:75%" id="mailK">{$kompanija.email}</td>
		</tr>
		<tr>
			<td>WebAdresa:</td><td class="companyInfoTable" style="width:75%" id="webK"><a href="http://{$kompanija.webadresa}">{$kompanija.webadresa}</a></td>
		</tr>
		<tr>
			<td>Grad:</td><td class="companyInfoTable" style="width:75%" id="gradK">{$kompanija.gradNaziv}</td>
		</tr>
        <tr>
            <td>Aktivna/Neaktivna:</td><td class="companyInfoTable" style="width:75%" id="aktivnaK">{if $kompanija.aktivna eq 1}Aktivna{else}Neaktivna{/if}</td>
        </tr>
		<tr>
			<td>Delatnost:</td><td class="companyInfoTable"  style="width:75%" id="delatnostK">{$kompanija.delatnost}</td>
		</tr>
		<tr>
			<td>Opis:</td><td class="companyInfoTable" style="width:75%" style="text-align:justify;" id="opisK">{$kompanija.opis}</td>
		</tr>
	</table>
	<div class="lineSidebarMobileView"></div>
{else}
	<table>
		<tr>
			<td class="companyInfoTable" >Ime:</td><td><input id="imeK" value="{$kompanija.ime}"/></td>
		</tr>
		<tr>
			<td class="companyInfoTable" >Adresa:</td><td><input id="adresaK" value="{$kompanija.adresa}"/></td>
		</tr>
		<tr>
			<td>Telefon:</td><td><input id="telefonK" value="{$kompanija.telefon}"/></td>
		</tr>
		<tr>
			<td>Fax:</td><td><input id="faxK" value="{$kompanija.fax}"/></td>
		</tr>
		<tr>
			<td>E-mail:</td><td><input id="mailK" value="{$kompanija.email}"/></td>
		</tr>
		<tr>
			<td>WebAdresa:</td><td><input id="webK" value="{$kompanija.webadresa}"/></td>
		</tr>
		<tr>
			<td>Grad:</td><td>
				<select name="mesto"  id="gradK">
				{foreach name="gradLoop" item=grad key=i from=$gradovi}
				<option value="{$grad.id}" {if $grad.id == $kompanija.grad}selected{/if}>{$grad.ime}</option>
				{/foreach}
			    </select>
			</td>
		</tr>
        <tr>
            <td>Aktivna/Neaktivna:</td>
            <td>
                <select name="aktivna" id="aktivnaK">
                    <option value="1" {if $kompanija.aktivna eq true}selected{/if}>Aktivna</option>
                    <option value="0" {if $kompanija.aktivna eq false}selected{/if}>Neaktivna</option>
                </select>
            </td>
        </tr>
		<tr>
			<td>Delatnost:</td><td>
			     <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="delatnost" id="delatnostK">
					{foreach name="delLoop" item=delatnost from=$delatnosti}
						<option value="{$delatnost.naziv}">{$delatnost.naziv}</option>
					{/foreach}]
					<option value="Ostalo">Ostalo</option>
				</select>
			</td>
		</tr>
		<tr>
			<td>Opis:</td><td><textarea  cols="50"  rows="8" style="text-align:justify;" id="opisK" value="">{$kompanija.opis}</textarea></td>
		</tr>
		<tr>
			<td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveCompany()" src="images/yes.png"/><img class="icon" onclick="OnNoSaveCompany()" src="images/no.png"/></td>
		</tr>
	</table>
	<div class="lineSidebarMobileView"></div>
{/if}