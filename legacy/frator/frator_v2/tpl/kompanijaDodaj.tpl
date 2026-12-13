{include file='header.tpl'}
{if $fratorAdmin eq true}
<div id="content" class="content">
	{include file='addComp.tpl'}
</div>
{else}
<div id="content" class="content">
    <h3>Nemate pristupa dodavanju kompanija</h3>
    <div id="kompanije-spreadsheet-wrapper">
        <div id="kompanija-spreadsheet-container">
            <p class="kompanija-spreadsheet-text">Možete predložiti kompanije u tabeli ispod.</p>
            <p class="kompanija-spreadsheet-text">
                <a href="https://docs.google.com/spreadsheets/d/1l0tt7x2V1IuNdx7kmnBXHz3gmRI_pgPJIlY67XVrUak/edit?usp=sharing">
                    Link ka tabeli
                </a>
            </p>
        </div>
    </div>
</div>
{/if}
{include file='sidebarNewsOnly.tpl'}


{include file='footer.tpl'}