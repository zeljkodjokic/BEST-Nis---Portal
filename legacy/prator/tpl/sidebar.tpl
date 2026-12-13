<div class="sidebar">			
	<h4>Izaberi:</h4>
	<br>
	<label>Dešavanja:</label>
	<br>
		<select name="eventi"  id="eventi" onchange="FilterCompanies()">
			<option value="sva">Sva dešavanja</option>
			<optgroup label="Dogadjaji">
			{foreach name="event" item=event key=i from=$dogadjaji}
				<option value="d{$event.id}">{$event.naziv}</option>
			{/foreach}
			</optgroup>
			<optgroup label="Projekti">
			{foreach name="event1" item=event1 key=i1 from=$projekti}
				<option value="p{$event1.id}" >{$event1.naziv}</option>
			{/foreach}
			</optgroup>
		</select>
		<br>
		<input id="mineCompanies" type="checkbox" name="moje" value="true" onchange="FilterCompanies()"/> Samo moji mediji
	<br><br>
	<label>Mediji:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
	<h4>PR vesti<img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '{$newsMax}')"/></h4>
	<br>
	<div id="newsPage">
		{include file='newsDiv.tpl'}
	</div>
	<br><br>
</div>
