<div class="sidebar">			
	<h4>Izaberi:</h4>
	<br>
	<label>Dešavanja:</label>
	<br>
		<select name="eventi"  id="eventi" onchange="FilterComments(this.value, '{$newsMax}')">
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
	<br><br>
	<label>Kompanija:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
</div>