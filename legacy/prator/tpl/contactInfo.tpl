{if $state == 0}
<div class="akijuZaLjubav">
	<label>Kontakt osoba:</label>
		<select id="contacts" name="frmOsobe" onchange="OnChangeContact()">
			{foreach name="osobe" item=osoba key=i from=$kontaktosobe}
				<option value="{$osoba.id}" {if $osoba.id == $trazenaosoba.id} selected {/if}>{$osoba.ime}</option>
			{/foreach}
		</select>	
		
	{if $kontaktosobe|@count > 0}
	<img class="icon" onclick="OnEditContact({$trazenaosoba.id})" src="images/edit.png" title="Izmeni podatke"/>
	<img class="icon" onclick="OnDeleteContact({$trazenaosoba.id})" src="images/no.png" title="Obriši"/>
	<img class="icon" onclick="OnAddContact({$trazenaosoba.id})" src="images/new.png" title="Dodaj kontakt osobu"/>
	{else}
	<img class="icon" onclick="OnAddContact(-1)" src="images/new.png" title="Dodaj kontakt osobu"/>
	{/if}
</div>
<table>
	<tr><td>Telefon:</td><td>{$trazenaosoba.telefon}</td></tr>
	<tr><td>E-mail:</td><td>{$trazenaosoba.email}</td></tr>
	<tr><td>Funkcija:</td><td>{$trazenaosoba.funkcija}</td></tr>
	<tr><td>Napomena:</td><td>{$trazenaosoba.napomena}</td></tr>
</table>
{elseif  $state == 1}
<table>
	<tr><td>Ime:</td><td><input id="imeC" value="{$trazenaosoba.ime}"/></td></tr>
	<tr><td>Telefon:</td><td><input id="telC" value="{$trazenaosoba.telefon}"/></td></tr>
	<tr><td>E-mail:</td><td><input id="mailC" value="{$trazenaosoba.email}"/></td></tr>
	<tr><td>Funkcija:</td><td><input id="funC" value="{$trazenaosoba.funkcija}"/></td></tr>
	<tr><td>Napomena:</td><td><input id="napC" value="{$trazenaosoba.napomena}"/></td></tr>
	<tr><td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveContact({$trazenaosoba.id})" src="images/yes.png"/><img class="icon" onclick="OnNoSaveContact({$trazenaosoba.id})" src="images/no.png"/></td></tr>
</table>
{elseif  $state == 2}
<table>
	<tr><td>Ime:</td><td><input id="imeC" value=""/></td></tr>
	<tr><td>Telefon:</td><td><input id="telC" value=""/></td></tr>
	<tr><td>E-mail:</td><td><input id="mailC" value=""/></td></tr>
	<tr><td>Funkcija:</td><td><input id="funC" value=""/></td></tr>
	<tr><td>Napomena:</td><td><input id="napC" value=""/></td></tr>
	<tr><td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveContact(-1)" src="images/yes.png"/><img class="icon" onclick="OnNoSaveContact({$trazenaosoba.id})" src="images/no.png"/></td></tr>
</table>
{/if}
