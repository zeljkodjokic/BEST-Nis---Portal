<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-15 13:58:26
         compiled from "tpl/changePassword.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11099247785f8839620fae24-49780680%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f7ae12e8a92ac83d1d6ec25b4d33b3d9a46d6fe2' => 
    array (
      0 => 'tpl/changePassword.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11099247785f8839620fae24-49780680',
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
  'unifunc' => 'content_5f8839621488e0_49062125',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f8839621488e0_49062125')) {function content_5f8839621488e0_49062125($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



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
