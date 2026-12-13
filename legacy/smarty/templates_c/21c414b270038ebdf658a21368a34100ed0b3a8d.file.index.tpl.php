<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:07:20
         compiled from "tpl/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13268015155f87304841a492-15493206%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '21c414b270038ebdf658a21368a34100ed0b3a8d' => 
    array (
      0 => 'tpl/index.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13268015155f87304841a492-15493206',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'nlogin' => 0,
    'error' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f87304845e151_68452600',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f87304845e151_68452600')) {function content_5f87304845e151_68452600($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content">

    <div id="page">

        <div class="innerpage">

            <center>

                <?php if ($_smarty_tpl->tpl_vars['nlogin']->value=="true") {?><h2>Morate biti ulogovani da bi ste pristupili željenoj strani!</h2><br><?php }?>

                <h3>Logovanje:</h3>

                <?php echo $_smarty_tpl->tpl_vars['error']->value;?>
<br>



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

<?php }} ?>
