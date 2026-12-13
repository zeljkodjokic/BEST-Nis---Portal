{if $edit == "false"}
	<div class="akijuZaLjubav">
	<span class="ourHeading" id="imeK">{$kompanija.ime}</span>
	<img class="icon" onclick="OnEditCompany()" src="images/edit.png" title="Izmeni podatke"/>
	<img class="icon" onclick="ShowFiles('{$kompanija.folder}', '{$kompanija.ime}')" src="images/files.png" title="Preuzimanje i dodavanje fajlova"/>
	</div>
	<table>
		<tr>
			<td>Adresa:</td><td style="width:75%" id="adresaK">{$kompanija.adresa}</td>
		</tr>
		<tr>
			<td>Telefon:</td><td style="width:75%" id="telefonK">{$kompanija.telefon}</td>
		</tr>
		<tr>
			<td>Fax:</td><td style="width:75%" id="faxK">{$kompanija.fax}</td>
		</tr>
		<tr>
			<td>E-mail:</td><td style="width:75%" id="mailK">{$kompanija.email}</td>
		</tr>
		<tr>
			<td>WebAdresa:</td><td style="width:75%" id="webK"><a href="http://{$kompanija.webadresa}">{$kompanija.webadresa}</a></td>
		</tr>
		<tr>
			<td>Grad:</td><td style="width:75%" id="gradK">{$kompanija.gradNaziv}</td>
		</tr>
		<tr>
			<td>Vrsta medija:</td><td  style="width:75%" id="delatnostK">{$kompanija.delatnost}</td>
		</tr>
		<tr>
			<td>Opis:</td><td style="width:75%" style="text-align:justify;" id="opisK">{$kompanija.opis}</td>
		</tr>
	</table>
{else}
	<table>
		<tr>
			<td >Ime:</td><td><input id="imeK" value="{$kompanija.ime}"/></td>
		</tr>
		<tr>
			<td >Adresa:</td><td><input id="adresaK" value="{$kompanija.adresa}"/></td>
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
			<td>Vrsta medija:</td><td>
			     <select name="delatnost" id="delatnostK">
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
	
{/if}
