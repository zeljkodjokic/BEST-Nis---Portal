{include file='header.tpl'}
{if $isAdmin eq true}
    <div id="adminPanel">
        <h3>Lista već postojećih admina</h3>
        <div id="adminLista">
            {include file='adminListaFetch.tpl'}
        </div>
        <h3>Dodaj admina</h3>
        <div>
            <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="clanovi" id="clanovi"">
            {foreach name="clanovi" item=clan key=i from=$sviClanovi}
                <option value="{$clan.id}">{$clan.ime} {$clan.prezime} - {$clan.nadimak}</option>
            {/foreach}
            </select>
        </div>
        <div>
            <input type="button" style="float: left" value="Dodaj selektovanog člana u admin listu"
                   onclick="addToAdminList()">
        </div>
    </div>
{else}
    <h2>Niste admin!!!</h2>
{/if}
{include file='footer.tpl'}