<div class="sidebar">
	<div class="lineSidebarMobileView"></div>
	<h4 style="float: left">Izaberi dešavanja:</h4>
	<br>
	&nbsp;
	&nbsp;
		<select name="eventi"  id="eventi" onchange="FilterCompanies()" class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all">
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
		</br>
		<br>
	<a>
		<label for="mineCompanies">Samo moje kompanije:</label>
		&nbsp;
		<input id="mineCompanies" type="checkbox" name="moje" value="true" onchange="FilterCompanies()" style="float: right"/>
	</a>
	<br><br>
	<label>Kompanija:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '{$newsMax}')"/> </h4>
	<br>
	<div id="newsPage">
		{include file='newsDiv.tpl'}
	</div>
</div>