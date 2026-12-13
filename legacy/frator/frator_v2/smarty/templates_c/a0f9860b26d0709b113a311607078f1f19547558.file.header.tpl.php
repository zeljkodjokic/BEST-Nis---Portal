<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-10-20 20:33:37
         compiled from "tpl/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:60302825354e62c8b8abcc0-53311772%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a0f9860b26d0709b113a311607078f1f19547558' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1445366011,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '60302825354e62c8b8abcc0-53311772',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e62c8b9cc1e5_35990479',
  'variables' => 
  array (
    'stranica' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e62c8b9cc1e5_35990479')) {function content_54e62c8b9cc1e5_35990479($_smarty_tpl) {?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
		
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv='cache-control' content='no-cache'>
	<meta http-equiv='expires' content='0'>
	<meta http-equiv='pragma' content='no-cache'>
	<link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>

	<title>FRator - LBG Niš</title>

	<link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet" />	
	<?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-2.1.3.min.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 type="text/javascript" src="jquery/plugins/watermark/jquery.watermark.min.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 type="text/javascript" src="frscript.js"><?php echo '</script'; ?>
>

	<link rel="stylesheet" href="styles.css" type="text/css" />
	
</head>

<body>
	<div id="wrap">
		<div class="header">
			<div class="title">
				<h1><a href="#">FRator</a></h1>
				<h2>by IT team, LBG Niš</h2>
			</div>
			<div class="topClear"></div>
			<div class="nav">
				<ul id="topMenu">
					<li name="menuVesti" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSEL"<?php }?>><a href="index.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSELtext"<?php }?>>Vesti</a></li>
					<li name="menuKompanija" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSEL"<?php }?>><a href="kompanija.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSELtext"<?php }?>>Kompanije</a></li>
					<li name="menuDodaj" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSEL"<?php }?>><a href="kompanijaDodaj.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSELtext"<?php }?>>Dodaj</a></li>
					<li name="menuFrovanje" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSEL"<?php }?>><a href="eventKompanije.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSELtext"<?php }?>>FRovanje</a></li>
					<li name="menuUloge" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSEL"<?php }?>><a href="clanEvent.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSELtext"<?php }?>>Delegiranja</a></li>
					<li><a href="../index.php">Portal</a></li> 
				</ul>
			</div>
			<div class="clear"></div>
		</div>
		<div class="pagewrapper">
			<div class="innerpagewrapper">
				<div class="page"><?php }} ?>
