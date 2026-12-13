{include file='header.tpl'}
<div>
<center>
<h3>Logovanje:</h3>
{$error}<br>
	<form action="index.php" method="post">
		<input type="hidden" name="mode" value="updatelogin">
		
		<table>
			<tr>
				<td><label for="email">Email:</label></td>
				<td><input type="text" name="korisnickoime" id="email" value="" /></td>
			</tr>
			<tr>
				<td><label for="password">Šifra:</label></td>
				<td><input type="password" name="lozinka" id="email" value="" /></td>
			</tr>
			<tr>
				<td><label for="password">Zapamti me:</label></td>
				<td><input type="checkbox" value="1" name="zapamti"></td>
			</tr>
		</table>
		<input type="submit" name="login" class="formbutton" value="Login" />
	</form>			
</center>
</div>
{include file='footer.tpl'}