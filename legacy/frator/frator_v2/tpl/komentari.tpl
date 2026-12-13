
<h3>Komentari:</h3>
<br>
	<label>Za dešavanje:</label>
	<select name="sviEventi"  id="sviEventi" onchange="FilterCommentsForCompany(this.value)" class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all">
			<option value="sva">Sva dešavanja</option>
			<optgroup label="Dogadjaji">
			{foreach name="event" item=event key=i from=$sviDogadjaji}
				<option value="d{$event.id}" {if $selectedEventId == "d"|cat:$event.id}selected{/if}>{$event.naziv}</option>
			{/foreach}
			</optgroup>
			<optgroup label="Projekti">
			{foreach name="event1" item=event1 key=i1 from=$sviProjekti}
				<option value="p{$event1.id}" {if $selectedEventId == "p"|cat:$event1.id}selected{/if}>{$event1.naziv}</option>
			{/foreach}
            </optgroup>
	</select>
	<br>
	<br>
<form>
	<table>
		<tr>
			<label for="tipKom">Dodaj komentar: </label>
			<select name="tipKom" id="tipKom" class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all">
				<option value="regular">Regularni komentar</option>
				<option value="info">Važna informacija</option>
				<option value="uspesno">Uspešni pregovori</option>
				<option value="neuspesno">Neuspešni pregovori</option>
			</select>
            {if $fratorAdmin eq true}
                <br>
                </br>
                <label for="datum_user">Datum: </label>
                <input type="text" id="datum" name="datum_user">
                <br />
                <i><small>Uneti kao "godina-mesec-dan sat-minut-sekunda"</small></i>
                <br />
                <i><small>Primer: 2016-07-08 11:50:50</small></i>
            {/if}
			<br>
			</br>
			<textarea class="komentarPolje" id="newKom">{$komentar.komentar}</textarea></td>
			<td><img class="icon" onclick="OnNewComentar()" src="images/yes.png"/></td>
		</tr>
	</table>
</form>
		<form id="komentariKompanija">
			{include file='komentariWrapper.tpl'}
		</form>
	<input id="fromComment" type="hidden" value="{$fromComment}"/>
	<input id="maxComment" type="hidden" value="{$maxComment}"/>
</table></form>
<br>

<label class="icon" onclick="MoreComments()" id="newPageSelected">Još komentara...</label>