<?php /* Smarty version Smarty-3.1.21-dev, created on 2018-12-16 15:09:04
         compiled from "tpl/changePassword.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16543322595c165c80997d82-12009101%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '12f366d45fdc1bf9c43ccac4bf2f2fd27b9bc9e8' => 
    array (
      0 => 'tpl/changePassword.tpl',
      1 => 1544969318,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16543322595c165c80997d82-12009101',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'izmena' => 0,
    'p' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5c165c809c5324_91492783',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5c165c809c5324_91492783')) {function content_5c165c809c5324_91492783($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<div id="content">

    <div id="page">

        <div class="innerpage">

            <br>

            <center>

                <?php if ($_smarty_tpl->tpl_vars['izmena']->value==1) {?>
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
                <?php } else { ?>
                    <div style="margin: 40px 100px"> Unesite vašu staru i vašu novu lozinku i kliknite na potvrdi !
                    </div>
                    <?php echo $_smarty_tpl->tpl_vars['p']->value;?>

                    <form method="post" action="changePassword.php">

                        <input type="hidden" name="mode" value="updatelogin">

                        <b>Stara lozinka: </b><INPUT type="password" name="lozinkaStara" maxlength="50"/><br><br>

                        <b>Nova lozinka: </b><INPUT type="password" name="lozinka" maxlength="50"/><br>

                        <input type="submit" value="Potvrdi" style="margin: 40px 100px" name="submit"
                               class="formbutton">

                    </form>
                <?php }?>

            </center>

        </div>

    </div>

    <div id="sidebar">

        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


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


<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
