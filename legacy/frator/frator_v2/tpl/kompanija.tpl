{include file='header.tpl'}

<div id="content" class="content">
	{if $dodeljeneKompanije == "Trenutno nemate dodeljenih kompanija!"}
		<h3>{$dodeljeneKompanije}</h3><br>
	{elseif $dodeljeneKompanije != ""}
		<h3>Trenutno dodeljene kompanije:</h3><br>
		{foreach item=kompanija key=id from=$dodeljeneKompanije}
			<div class="canClick" onclick="ShowCompany('{$kompanija.id}')">Kompanija: <i>{$kompanija.ime}</i></div><br>
		{/foreach}
	{else}
	{include file='kompanijaDetails.tpl'}
	{/if}
</div>

{include file='sidebar.tpl'}
{include file='footer.tpl'}
