{foreach item=komentar key=id from=$komentari2}
	<tr>
	{if ($komentar.clan.id == $podaciOclanu.id)}
		<td><br class="clanKomentar">{if $komentar.tip == "info"}
			<img src="images/info.png" title="Važna informacija"/>
		{elseif $komentar.tip == "uspesno"}
			<img src="images/happy.png" title="Uspešni pregovori"/>
		{elseif $komentar.tip == "neuspesno"}
			<img src="images/sad.png" title="Neuspešni pregovori"/>
		<span class="clanKomentar">{/if}{$komentar.clan.ime} {$komentar.clan.prezime} {if $komentar.clan.nadimak != ""} - {$komentar.clan.nadimak}{/if}, {$komentar.datum} {if ($komentar.event.naziv != '')}({$komentar.event.naziv}){/if}</span><br>

		<br><span class="komentratText">{$komentar.komentar}</span></td>
		<td><img class="icon" onclick="OnDeleteComentar({$komentar.id})" src="images/no.png"/></td>
	{else}
		<td><br>
		{if $komentar.tip == "info"}
			<img src="images/info.png" title="Važna informacija"/>
		{elseif $komentar.tip == "uspesno"}
			<img src="images/happy.png" title="Uspešni pregovori"/>
		{elseif $komentar.tip == "neuspesno"}
			<img src="images/sad.png" title="Neuspešni pregovori"/>
		{/if}
		<span class="clanKomentar">{$komentar.clan.ime} {$komentar.clan.prezime} {if $komentar.clan.nadimak != ""} - {$komentar.clan.nadimak}{/if}, {$komentar.datum} {if ($komentar.event.naziv != '')}({$komentar.event.naziv}){/if}</span><br>
		<span class="komentratText">{$komentar.komentar}</span></td><td></td>
	{/if}
	</tr>
{/foreach}
