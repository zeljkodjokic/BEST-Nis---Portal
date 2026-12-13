<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:18:07
         compiled from "tpl/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:110957714550593d52b5c08-17118843%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '75a0ba796316d60e3cd1214cef1b383fdbc1dc90' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1426436230,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '110957714550593d52b5c08-17118843',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593d53b9e57_73861657',
  'variables' => 
  array (
    'stranica' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593d53b9e57_73861657')) {function content_550593d53b9e57_73861657($_smarty_tpl) {?><html xmlns="http://www.w3.org/1999/xhtml">


<head>


    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <meta http-equiv='cache-control' content='no-cache'>

    <meta http-equiv='expires' content='0'>

    <meta http-equiv='pragma' content='no-cache'>

    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>


    <title>PRator - LBG Niš</title>

    <link rel="stylesheet" href="styles.css" type="text/css"/>

    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>

    <?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-2.1.3.min.js"><?php echo '</script'; ?>
>

    <?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-ui-1.8.24.min.js"><?php echo '</script'; ?>
>

    <?php echo '<script'; ?>
 type="text/javascript" src="jquery/plugins/watermark/jquery.watermark.min.js"><?php echo '</script'; ?>
>


    <?php echo '<script'; ?>
 type="text/javascript" src="prscript.js"><?php echo '</script'; ?>
>


</head>


<body>

<div id="wrap">

    <div class="header">

        <div class="title">

            <h1><a href="#">PRator</a></h1>

            <h2>by IT team, LBG Niš</h2>

        </div>

        <div class="topClear"></div>

        <div class="nav">

            <ul id="topMenu">

                <li name="menuVesti" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSEL"<?php }?>><a href="index.php"
                                                                                  <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSELtext"<?php }?>>Vesti</a>
                </li>

                <li name="menuKompanija" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSEL"<?php }?>><a href="kompanija.php"
                                                                                          <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSELtext"<?php }?>>Mediji</a>
                </li>

                <li name="menuDodaj" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSEL"<?php }?>><a href="kompanijaDodaj.php"
                                                                                  <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSELtext"<?php }?>>Dodaj</a>
                </li>

                <li name="menuFrovanje" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSEL"<?php }?>><a href="eventKompanije.php"
                                                                                        <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSELtext"<?php }?>>PRovanje</a>
                </li>

                <li name="menuUloge" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSEL"<?php }?>><a href="clanEvent.php"
                                                                                  <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSELtext"<?php }?>>Delegiranja</a>
                </li>

                <li><a href="../index.php">Portal</a></li>

            </ul>

        </div>

        <div class="clear"></div>

    </div>

    <div class="pagewrapper">

        <div class="innerpagewrapper">

            <div class="page">
<?php }} ?>
