<?php /* Smarty version Smarty-3.1.21-dev, created on 2018-12-16 15:07:30
         compiled from "tpl/sidebar.tpl" */ ?>
<?php /*%%SmartyHeaderCode:112435992354e6370aeccb36-42931974%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '19f27d6cf714fb621882190f05a74441eeac7296' => 
    array (
      0 => 'tpl/sidebar.tpl',
      1 => 1544969232,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '112435992354e6370aeccb36-42931974',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e6370b08fdc0_29612985',
  'variables' => 
  array (
    'menuItem' => 0,
    'subMenuItem' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e6370b08fdc0_29612985')) {function content_54e6370b08fdc0_29612985($_smarty_tpl) {?><ul>
    <li><a href="menuClan.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="pocetna") {?> class="selected"<?php }?>>Početna</a></li>
    <li><a href="mojiPodaci.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="licniPodaci") {?> class="selected"<?php }?>>Lični podaci</a></li>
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
    <li><a href="changePassword.php" <?php if ($_smarty_tpl->tpl_vars['menuItem']->value=="lozinka") {?> class="selected"<?php }?>>Promeni lozinku</a></li>
    <!--<li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>-->
    <li><a href="frator_v2/index.php" class="frapp">FR aplikacija - v2</a></li>
    <li><a href="prator/index.php" class="frapp">PR aplikacija (BETA)</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
<?php }} ?>
