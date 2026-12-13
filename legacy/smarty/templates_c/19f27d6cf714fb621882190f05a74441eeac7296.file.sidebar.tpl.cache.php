<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:31:27
         compiled from "tpl/sidebar.tpl" */ ?>
<?php /*%%SmartyHeaderCode:104394995754ef748fe8d268-75492654%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '19f27d6cf714fb621882190f05a74441eeac7296' => 
    array (
      0 => 'tpl/sidebar.tpl',
      1 => 1424373436,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '104394995754ef748fe8d268-75492654',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'menuItem' => 0,
    'subMenuItem' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef7490052ae8_29253949',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef7490052ae8_29253949')) {function content_54ef7490052ae8_29253949($_smarty_tpl) {?><ul>
    <li><a href="menuClan.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="pocetna") {?> class="selected"<?php }?>>Početna</a></li>
    <li><a href="podaciClan.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="licniPodaci") {?> class="selected"<?php }?>>Lični podaci</a></li>
    <li><a href="listaClanova.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="listaClanova") {?> class="selected"<?php }?>>Lista Članova</a></li>
    <li><a href="glasanje.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="glasanja") {?> class="selected"<?php }?>>Glasanja</a></li>
    <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="glasanja") {?>
        <ul style="margin: 7px 0px 7px 15px">
            <li><a href="glasanje.php" <?php if ($_smarty_tpl->tpl_vars['subMenuItem']->value=="glasanja") {?> class="selected"<?php }?>>Aktivna glasanja</a></li>
            <li><a href="rezultatiGlasanja.php" <?php if ($_smarty_tpl->tpl_vars['subMenuItem']->value=="rezultati") {?> class="selected"<?php }?>>Rezultati
                    glasanja</a></li>
        </ul>
    <?php }?>
    <li><a href="pogledPoruke.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="poruke") {?> class="selected"<?php }?>>Poruke</a></li>
    <li><a href="opisZaduzenja.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="opisZad") {?> class="selected"<?php }?>>Opis zadataka</a></li>
    <li><a href="odobriOpise.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="odobri") {?> class="selected"<?php }?>>Odobravanje opisa zadataka</a>
    </li>
    <li><a href="dodajIzvestaj.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="mpOdnos") {?> class="selected"<?php }?>>Napiši (M/P) izveštaj</a></li>
    <li><a href="clandogadjaji.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="pogledD") {?> class="selected"<?php }?>>Pogledaj događaje</a></li>
    <li><a href="clanprojekti.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="pogledP") {?> class="selected"<?php }?>>Pogledaj projekte</a></li>
    <li><a href="dokumenta.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="dokumenta") {?> class="selected"<?php }?>>Dokumenta</a></li>
    <li><a href="promenaLozinke.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="lozinka") {?> class="selected"<?php }?>>Promeni lozinku</a></li>
    <li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
<?php }} ?>
