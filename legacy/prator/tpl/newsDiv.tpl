<table>
	{foreach item=komentar key=id from=$komentari}
		<tr>
			<td><br>{if $komentar.tip == "info"}
				<img src="images/info.png" title="Važna informacija"/>
			{elseif $komentar.tip == "uspesno"}
				<img src="images/happy.png" title="Uspešni pregovori"/>
			{elseif $komentar.tip == "neuspesno"}
				<img src="images/sad.png" title="Neuspešni pregovori"/>
			{/if}
			<span class="komentratDetaljiText">{$komentar.clan.ime} {$komentar.clan.prezime}{if  $komentar.clan.nadimak != ""} - {$komentar.clan.nadimak}{/if}, {$komentar.datum} {if $komentar.event.naziv != ""} ({$komentar.event.naziv}) {/if}<br></span>
			<div class="canClick" onclick="ShowCompany('{$komentar.kompanija.id}')"><strong>[ {$komentar.kompanija.ime} ] </strong></div><br>
			<br>
			<span class="komentratText">{$komentar.komentar}</span></td>
		</tr>
	{/foreach}
</table>
<br>
<center>
{section name=pages loop=10 max=$brStr step=1}
  {assign var="page" value=$smarty.section.pages.index+1}
  <label {if $selectedPage == $page} id="newPageSelected" {else} class="icon" onclick="goToNewsPage('{$page}', '{$newsMax}')" {/if}>{$page}</label>
{/section}
</center>