{include file='header.tpl'}


<div id="content">

    <div id="page">

        <div class="innerpage">

            <br>

            <center>

                {if $izmena == 1}
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <center><h2>Uspešno ste promenili lozinku !!!</h2></center>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                {else}
                    <div style="margin: 40px 100px"> Unesite vašu staru i vašu novu lozinku i kliknite na potvrdi !
                    </div>
                    {$p}
                    <form method="post" action="changePassword.php">

                        <input type="hidden" name="mode" value="updatelogin">

                        <b>Stara lozinka: </b><INPUT type="password" name="lozinkaStara" maxlength="50"/><br><br>

                        <b>Nova lozinka: </b><INPUT type="password" name="lozinka" maxlength="50"/><br>

                        <input type="submit" value="Potvrdi" style="margin: 40px 100px" name="submit"
                               class="formbutton">

                    </form>
                {/if}

            </center>

        </div>

    </div>

    <div id="sidebar">

        {include file='sidebar.tpl'}

    </div>

    <div class="clear"></div>

</div>


<div id="footer">

    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>


</body>

</html>


<html>

<head>

    <title> Promena lozinke </title>

</head>

<body>


</body>

</html>


{include file='feedback.tpl'}