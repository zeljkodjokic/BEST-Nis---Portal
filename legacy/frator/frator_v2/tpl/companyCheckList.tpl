<form id='companyCheckLisForm' name="companies" action="eventKompanije.php" method="get">
	{foreach name="kopLoop" item=kompanija key=i1 from=$kompanije}
		<div class="compListDiv">
		<input type="checkbox" name="kompanije" value="{$kompanija.id}" {if $kompanija.selected == "true"} checked {/if}>
			<a onclick="ShowCompany('{$kompanija.id}')" class="canClick">{$kompanija.ime}</a>
			<span class="delegation" style="color:red">
			{if $kompanija.clan != ""}
			({$kompanija.clan})
			{/if}
			</span>
			<input type="hidden" name="delegation" class="delegationId" value='{$kompanija.clanId}'/>
			<input type="hidden" name="delatnost" class="delatnostId" value='{$kompanija.delatnost}'/>
			<input type="hidden" name="grad" class="gradId" value='{$kompanija.grad}'/>
		</input>
		</div>
	{/foreach}
</form>