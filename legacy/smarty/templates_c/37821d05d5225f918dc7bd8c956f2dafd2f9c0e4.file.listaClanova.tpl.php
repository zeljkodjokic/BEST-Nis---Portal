<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-04-05 23:18:30
         compiled from "tpl/listaClanova.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1275133055f873052a7ba33-11714853%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '37821d05d5225f918dc7bd8c956f2dafd2f9c0e4' => 
    array (
      0 => 'tpl/listaClanova.tpl',
      1 => 1775423907,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1275133055f873052a7ba33-11714853',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f873052a8c9b0_99442982',
  'variables' => 
  array (
    'clanovi' => 0,
    'clan' => 0,
    'currentYear' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f873052a8c9b0_99442982')) {function content_5f873052a8c9b0_99442982($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<div id="content">

    <div id="page">

        <center>

            <div id="searchAsYouType">

                <label>Pretraga:</label><br>

                <input style="border: solid 1px; margin-top: 7px" type="text" name="pretraga" maxlength="40" value=""
                       onkeyup="searchAsYouType()"/>

                <!-- Poziva se da bi se nakon ucitavanja strane dodelio fukus texboxu-->

                <?php echo '<script'; ?>
 type="text/javascript"> document.getElementsByName("pretraga")[0].focus();<?php echo '</script'; ?>
>

            </div>

        </center>

        <br>

        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>
            <div class="okvir">

                <table id="tabela" cellpadding="0" cellspacing="0">

                    <tr>

                        <td align="left" width="90px">

                            <div id="pozSlika">

                                <?php if ($_smarty_tpl->tpl_vars['clan']->value['slika']=='') {?>
                                    <a href="podaci.php?idC=<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><img src="slike/clanovi/noImage.jpg"
                                                                                  id="clanSlikaID"
                                                                                  title="Klikni za više informacija
                                                                                  loading="lazy"/></a>
                                <?php } else { ?>
                                    <a href="podaci.php?idC=<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><img src="<?php echo $_smarty_tpl->tpl_vars['clan']->value['slika'];?>
" id="clanSlikaID"
                                                                                  title="Klikni za više informacija"
                                                                                  loading="lazy"/></a>
                                <?php }?>

                            </div>

                        </td>

                        <td align="left">

                            <div id="podaci">

                                <label style="font-weight: bold"><?php echo $_smarty_tpl->tpl_vars['clan']->value['nadimak'];?>
</label><br>

                                <label><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
</label> <label><?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</label><br>

                                <label><?php echo $_smarty_tpl->tpl_vars['clan']->value['eMail'];?>
</label><br>

                                <label><?php echo $_smarty_tpl->tpl_vars['clan']->value['brMobil'];?>
</label><br><br>

                                <?php echo $_smarty_tpl->tpl_vars['clan']->value['status'];?>
<label>, </label><?php echo $_smarty_tpl->tpl_vars['clan']->value['tim'];?>
<br><br>

                            </div>

                        </td>

                    </tr>

                </table>

            </div>
        <?php } ?>

    </div>

    <div id="sidebar">

        <ul>

            <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


        </ul>

    </div>

    <div class="clear"></div>

</div>


<div id="footer">
    <p>&copy; 2009-<?php echo $_smarty_tpl->tpl_vars['currentYear']->value;?>
 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>


</body>

</html>


<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php }} ?>
