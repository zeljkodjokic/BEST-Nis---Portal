{include file='header.tpl'}
{if $jeOdgovoranZaDogadja == 'true'}
<div id="StokaPokvarena">
	<style>
		.ui-button { margin-left: -1px; }
		.ui-button-icon-only .ui-button-text { padding: 0.35em; } 
		.ui-autocomplete-input { margin: 0; padding: 0.48em 0 0.47em 0.45em; }
	</style>
<br><div id="poruka"></div><br>
	<table >
		<tr style='margin-left:0px;'>
			<td style="border-bottom:0px solid;padding-left:0px;"><label style=>Izaberite dogadjaj ili projekat:</label><br/>
				<script>
					ClanEventAutocomplete();
					$(function() {
						$( "#eventiClan" ).combobox();
						$( "#toggle" ).click(function() {
							$( "#eventiClan" ).toggle();
						});
								
					});
				</script>
				<div class="ui-widget">
					<select name="eventiClan"  id="eventiClan">
						  <!--<optgroup label="Dogadjaji">-->
						{foreach name="event" item=event key=i from=$dogadjaji}
							<option value="d{$event.id}">{$event.naziv}</option>
						{/foreach}
						   <!--</optgroup>
						  <optgroup label="Projekti">-->
						{foreach name="event1" item=event1 key=i1 from=$projekti}
							<option value="p{$event1.id}" >{$event1.naziv}</option>
						{/foreach}
						  <!--</optgroup>-->
					</select>
				</div>
			</td>
			<td style="border-bottom:0px solid"><label>Izaberite člana:</label><br/>
				<script>
					//ClanEventAutocomplete
					$(function() {
						$( "#clanovi" ).combobox();
						$( "#toggle" ).click(function() {
							$( "#clanovi" ).toggle();
							//$( "#clanovi" ).autocomplete( "option", "disabled", true );
						});
								
					});
				</script>
				<div class="ui-widget">
					<select name="clanovi" id="clanovi" onchange="prikaziSveKompanijeEventClan(document.getElementById('eventiClan').value, this.value)">
						<option value="-2">Odbijeno</option> <!--value -2 za odbijene kompanije-->
						{foreach name="clanLoop" item=clan key=i from=$clanovi}
						<option value="{$clan.id}">{$clan.ime} {$clan.prezime} {if $clan.nadimak != ""}- {$clan.nadimak}{/if}</option>
						{/foreach}
					</select>
				</div>
			</td>
		</tr>
	</table>
	
	<br>
	<label>Filtriranje medija:</label><br>
	<div class="line"></div>
	<table style="width:100%;border-bottom:0px;">
	  <tr>
		    <td style="border-bottom:0px;">
		    <label>Naziv medija:</label><br>
		    <input type="text" value="" class="ui-autocomplete-input" id="searchInput" name="searchInput" onkeyup="FilterCompaniesOverall2()"/>
		    </td>
		    <td style="border-bottom:0px;">
		    <!--<label>Vrsta medija: </label><br>
				<select name="delatnost" id="delatnost" onchange="FilterCompaniesOverall2()">
						<option value="-1">- Sve delatnosti -</option>
						{foreach name="delLoop" item=delatnost from=$delatnosti}
							<option value="{$delatnost.naziv}">{$delatnost.naziv}</option>
						{/foreach}]
						<option value="Ostalo">Ostalo</option>
				</select>
		    </td>
		    <td style="border-bottom:0px;">
			   <label>Grad: </label><br>
			      <select name="mesto"  id="mesto" onchange="FilterCompaniesOverall2()"> 
				<option value="-1">- Nebitno -</option> 
				{foreach name="gradLoop" item=grad key=i from=$gradovi}
				<option value="{$grad.id}">{$grad.ime}</option>
				{/foreach}
			      </select> 
		    </td>
	            <td style="border-bottom:0px;">
			      <label>Samo delegirane članu: </label>
			      <input id="delegatedClan" type="checkbox" onchange="FilterCompaniesOverall2()"/>
		    </td>
		     <td style="border-bottom:0px;">
			      <label>Samo nedelegirani mediji: </label>
			      <input id="notDelegated" type="checkbox" onchange="FilterCompaniesOverall2()"/>
		    </td>-->
	  </tr>
	</table>
	<div class="line"></div>
	<br><br>
	Selektuj sve medije <input type="checkbox" onchange="SelectAllCompanies(this)"/> | 
	Prikaži delegirane članove: <input id="delegationCheck" type="checkbox" onchange="ShowDelegation(this)" checked/>
	<div class="line"></div>
	<div id="companyCheckList">
		{include file='companyCheckList.tpl'}
	</div>
	<br>
	<div style="clear:both">
	Sačuvaj izmene: <img class="icon" onclick="SaveEventCompanyClanRel()" src="images/yes.png"/><img class="icon" onclick="prikaziSveKompanijeEventClan(document.getElementById('eventiClan').value, document.getElementById('clanovi').value)" src="images/no.png"/>
	</div>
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
