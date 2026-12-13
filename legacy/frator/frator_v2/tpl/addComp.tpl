<h3>{$sacuvano}</h3>
<form>
    <table>
		<tr>
			<td><label >Ime:</label ></td> 
			<td><INPUT id="ime" type="text" name="ime" value="{$ime}" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >   Telefon:</label ></td> 
			<td> <INPUT id="telefon" type="text" name="telefon" value="{$telefon}" maxlength="50" style="width:250px" style="width:250px"></td>
		</tr>
		<tr>
			<td>  <label > Fax:</label ></td> 
			<td><INPUT id="fax" type="text" name="fax" value="{$fax}" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label > e-mail:</label ></td>
			<td><INPUT id="email" type="text" name="email" value="{$email}" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Delatnost: </label ></td>
			<td>
				<select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="delatnost" id="delatnost">
					{foreach name="delLoop" item=delatnost from=$delatnosti}
						<option value="{$delatnost.naziv}">{$delatnost.naziv}</option>
					{/foreach}
					<option value="Ostalo">Ostalo</option>
				</select>
			</td>
		</tr>
        {*
		<tr>
			<td><label> Vrsta FR-a: </label></td>
			<select name="vrsta_fr" id="vrsta_fr">
				//implementiraj sledece promenjive u php i u bazi
				{foreach name="vrsta_frLoop" item=vrsta from=$vrste}
					<option value="{$vrsta}">{$vrsta}</option>
				{/foreach}
			</select>
		</tr>
		*}
		<tr>
			<td><label >  Adresa: </label ></td>
			<td> <INPUT id="adresa" type="text" name="adresa" value="{$adresa}" maxlength="255" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Grad: </label ></td>
			<td>
			     <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="mesto"  id="mesto">
				<option value="-1">- Odaberite Mesto -</option> 
				{foreach name="gradLoop" item=grad key=i from=$gradovi}
				<option value="{$grad.id}">{$grad.ime}</option>
				{/foreach}
			    </select> 
			</td>
		</tr>
		<tr>
			<td><label >  Webadresa: </label ></td>
			<td> <INPUT id="webadresa" type="text" name="webadresa" value="{$webadresa}" maxlength="255" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Opis: </label ></td>
			<td> <textarea class="komentarPolje" id="opis">{$komentar.komentar}</textarea></td></td>
		</tr>
		<tr>
			<td>Sačuvaj:</td>
			<td><img class="icon" onclick="OnAddCompany()" src="images/yes.png"/><img class="icon" onclick="OnAddCompanyCancel()" src="images/no.png"/></td>
		</tr>
	</table>
	
</form>

<div id="content" class="content">
    <h3>Link ka listi predloženih kompanija</h3>
    <div id="kompanije-spreadsheet-wrapper">
        <div id="kompanija-spreadsheet-container">
            <p class="kompanija-spreadsheet-text">
                <a href="https://docs.google.com/spreadsheets/d/1l0tt7x2V1IuNdx7kmnBXHz3gmRI_pgPJIlY67XVrUak/edit?usp=sharing">
                    Link ka tabeli
                </a>
            </p>
        </div>
    </div>
</div>