<?php /* Smarty version Smarty-3.1.21-dev, created on 2018-11-22 01:15:32
         compiled from "tpl/masterPadawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:113447915854f73d3fd5f0a3-75113257%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '47e538adf36f2b2dc8321fda93415d85f5b79940' => 
    array (
      0 => 'tpl/masterPadawan.tpl',
      1 => 1542838310,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '113447915854f73d3fd5f0a3-75113257',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54f73d40438426_52961019',
  'variables' => 
  array (
    'uspesno' => 0,
    'punopravni' => 0,
    'idC' => 0,
    'izabraneBebe' => 0,
    'ime' => 0,
    'prezime' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'bebe' => 0,
    'beba' => 0,
    'Nbebe' => 0,
    'dani' => 0,
    'id' => 0,
    'odnosi' => 0,
    'odnos' => 0,
    'meseci' => 0,
    'godine' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54f73d40438426_52961019')) {function content_54f73d40438426_52961019($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<div id="content">

    <div id="page">

        <div class="innerpage">


            <center>


                <?php if ($_smarty_tpl->tpl_vars['uspesno']->value==1) {?>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <h3> Uspešno sačuvane promene !!! </h3>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                <?php } else { ?>

                    <?php if ($_smarty_tpl->tpl_vars['punopravni']->value==3) {?>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <center><h2>Ovaj član ne moze da ima roditelja ili bebe !!!</h2></center>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                    <?php } else { ?>


                    <form method="post" action="masterpadawan.php?prom1=<?php echo $_smarty_tpl->tpl_vars['idC']->value;?>
">


                        <table>

                        <tr>

                        <?php if ($_smarty_tpl->tpl_vars['punopravni']->value==1&&$_smarty_tpl->tpl_vars['izabraneBebe']->value==-1) {?>
                            <td>

                                <label>Master:</label>

                            </td>
                            <td>

                                <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
 <?php echo $_smarty_tpl->tpl_vars['prezime']->value;?>


                            </td>
                            </tr>
                            <tr>

                                <td>

                                    <label>Izaberi bebe </label>

                                </td>

                                <td>

                                    <label> (bebe treba da budu oznacene) </label>

                                </td>

                            </tr>
                            <tr>

                                <td>

                                    <label>Bebe:</label>

                                </td>

                                <td>

                                    <select name="clanovi[]" id="clanovi" MULTIPLE size="20">

                                        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>

                                    <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
" <?php  $_smarty_tpl->tpl_vars['beba'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['beba']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['bebe']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['beba']->key => $_smarty_tpl->tpl_vars['beba']->value) {
$_smarty_tpl->tpl_vars['beba']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['beba']->key;
if ($_smarty_tpl->tpl_vars['clan']->value['id']==$_smarty_tpl->tpl_vars['beba']->value['id']) {?> selected="true" <?php }?> <?php } ?>>

                                    <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>


                                    </option>

                                    <?php } ?>

                                    </select>

                                </td>

                            </tr>
                            </table>
                            <input type="submit" name="submit" value="Dalje" style="margin: 40px 100px"
                                   class="formbutton">
                            </form>


                        <?php }?>


                        <?php if ($_smarty_tpl->tpl_vars['izabraneBebe']->value==1) {?>
                            <form method="post" action="masterpadawan.php?prom1=<?php echo $_smarty_tpl->tpl_vars['idC']->value;?>
">

                                Master: <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
 <?php echo $_smarty_tpl->tpl_vars['prezime']->value;?>



                                <table cellspacing="20" cellpadding="10">

                                    <tr>

                                        <td>

                                            <label> Beba </label>

                                        </td>

                                        <td>

                                            <label> datum (d-m-g) </label>

                                        </td>

                                        <td>

                                            <label> napomena </label>

                                        </td>

                                    </tr>

                                    <?php  $_smarty_tpl->tpl_vars['beba'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['beba']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['Nbebe']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['beba']->key => $_smarty_tpl->tpl_vars['beba']->value) {
$_smarty_tpl->tpl_vars['beba']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['beba']->key;
?>
                                        <input type="hidden" name="id[]" value="<?php echo $_smarty_tpl->tpl_vars['beba']->value['id'];?>
">
                                        <tr>

                                            <td>

                                                <?php echo $_smarty_tpl->tpl_vars['beba']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['beba']->value['prezime'];?>


                                            </td>

                                            <td>

                                                <select id="dan" name="dan[]" size="1">

                                                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>
                                                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php  $_smarty_tpl->tpl_vars['odnos'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['odnos']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['odnosi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['odnos']->key => $_smarty_tpl->tpl_vars['odnos']->value) {
$_smarty_tpl->tpl_vars['odnos']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['odnos']->key;
?> <?php if ($_smarty_tpl->tpl_vars['beba']->value['id']==$_smarty_tpl->tpl_vars['odnos']->value['idBebe']&&$_smarty_tpl->tpl_vars['odnos']->value['dan']==$_smarty_tpl->tpl_vars['id']->value) {?>
                                                            selected=true<?php }
} ?>>

                                                            <?php echo $_smarty_tpl->tpl_vars['id']->value;?>


                                                        </option>
                                                    <?php } ?>


                                                </select> -

                                                <select id="mesec" name="mesec[]" size="1">

                                                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>
                                                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php  $_smarty_tpl->tpl_vars['odnos'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['odnos']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['odnosi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['odnos']->key => $_smarty_tpl->tpl_vars['odnos']->value) {
$_smarty_tpl->tpl_vars['odnos']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['odnos']->key;
?> <?php if ($_smarty_tpl->tpl_vars['beba']->value['id']==$_smarty_tpl->tpl_vars['odnos']->value['idBebe']&&$_smarty_tpl->tpl_vars['odnos']->value['mesec']==$_smarty_tpl->tpl_vars['id']->value) {?>
                                                            selected=true<?php }
} ?>>

                                                            <?php echo $_smarty_tpl->tpl_vars['id']->value;?>


                                                        </option>
                                                    <?php } ?>

                                                </select> -

                                                <select NAME="godina[]">


                                                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>
                                                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php  $_smarty_tpl->tpl_vars['odnos'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['odnos']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['odnosi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['odnos']->key => $_smarty_tpl->tpl_vars['odnos']->value) {
$_smarty_tpl->tpl_vars['odnos']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['odnos']->key;
?> <?php if ($_smarty_tpl->tpl_vars['beba']->value['id']==$_smarty_tpl->tpl_vars['odnos']->value['idBebe']&&$_smarty_tpl->tpl_vars['odnos']->value['godina']==$_smarty_tpl->tpl_vars['id']->value) {?>
                                                            selected=true<?php }
} ?>>

                                                            <?php echo $_smarty_tpl->tpl_vars['id']->value;?>


                                                        </option>
                                                    <?php } ?>

                                                </select>

                                            </td>

                                            <td>

                                                <input type="text"
                                                       name="napomena[]" <?php  $_smarty_tpl->tpl_vars['odnos'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['odnos']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['odnosi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['odnos']->key => $_smarty_tpl->tpl_vars['odnos']->value) {
$_smarty_tpl->tpl_vars['odnos']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['odnos']->key;
?> <?php if ($_smarty_tpl->tpl_vars['beba']->value['id']==$_smarty_tpl->tpl_vars['odnos']->value['idBebe']) {?> value="<?php echo $_smarty_tpl->tpl_vars['odnos']->value['napomena'];?>
" <?php }
} ?>>

                                            </td>

                                        </tr>
                                    <?php } ?>


                                </table>


                                <input type="submit" name="submit1" value="Sačuvaj" style="margin: 40px 100px"
                                       class="formbutton">


                            </form>
                        <?php }?>


                    <?php }?> <?php }?>

            </center>


        </div>

    </div>

    <div id="sidebar">

        <ul>

            <li><a href="menu.php">Home</a></li>

            <li><a href="dodajClan.php">Dodaj Člana </a></li>

            <li><a href="editClan.php">Promeni Člana</a></li>

            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>

            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>

            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>

            <li><a href="projekti.php">Izmeni Projekat</a></li>

            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>

            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>

            <li><a href="dokumenta.php">Dokumenta</a></li>

            <li><a href="dodajVest.php">Dodaj vest</a></li>

            <li><a href="index.php?mode=logout">Odjavi Se</a></li>

        </ul>

    </div>

    <div class="clear"></div>

</div>


<div id="footer">

    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>

</div>

</div>


</body>

</html><?php }} ?>
