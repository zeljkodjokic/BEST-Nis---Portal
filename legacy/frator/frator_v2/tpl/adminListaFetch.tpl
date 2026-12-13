<ul>
{foreach name="admini" item=adminClan key=i from=$admini}
        <li>{$adminClan.ime} {$adminClan.prezime} - {$adminClan.nadimak}
            <input type="button" style="float: right" value="Obriši admina" onclick="deleteFromAdminList({$adminClan.id})">
        </li>
{/foreach}
</ul>