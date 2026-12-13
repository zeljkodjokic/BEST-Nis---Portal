{include file='header.tpl'}

<div id="content">

    <div id="page">

        <div class="innerpage">

            <center>

                {if $nlogin == "true"}<h2>Morate biti ulogovani da bi ste pristupili željenoj strani!</h2><br>{/if}

                <h3>Logovanje:</h3>

                {$error}<br>



                <form action="index.php" method="post">

                    <input type="hidden" name="mode" value="updatelogin">



                    <table>

                        <tr>

                            <td><label for="email">Email:</label></td>

                            <td><input type="text" name="korisnickoime" id="email" value=""/></td>

                        </tr>

                        <tr>

                            <td><label for="password">Šifra:</label></td>

                            <td><input type="password" name="lozinka" id="email" value=""/></td>

                        </tr>

                        <tr>

                            <td><label for="password">Zapamti me:</label></td>

                            <td><input type="checkbox" value="1" name="zapamti"></td>

                        </tr>

                    </table>

                    <input type="submit" name="login" class="formbutton" value="Login"/>

                </form>

                <br>

                <br>

                <a href="http://www.bestnis.rs"><img id="cocacola" src="images/bestLogo.jpg"

                                                          title="BEST Niš - website !"/></a><br><br><br>



            </center>

            <br>

        </div>

    </div>

    <div id="sidebar">

        <ul>

            <li><a href="index.php" class="selected">Home</a></li>

            <li><a href="http://www.bestnis.rs">Best Niš</a></li>

        </ul>

        <br>

        <center><p><span style="color:white">Broj poseta:</span><br><a href="http://www.easycounter.com/"><img

                            src="http://www.easycounter.com/counter.php?bataboki" border="0" alt="Website Hit Counter"></a>

            </p></center>

    </div>

    <div class="clear"></div>

</div>



<div id="footer">

    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>



</body>

</html>

