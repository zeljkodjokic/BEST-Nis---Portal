<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-05-10 20:32:51
         compiled from "tpl/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15614146225628be3c2ddf96-62423914%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ea32bbe1789a9b12f62d9cd53140ec46eba6e55b' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1462905149,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '15614146225628be3c2ddf96-62423914',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628be3c351ee1_67104769',
  'variables' => 
  array (
    'stranica' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628be3c351ee1_67104769')) {function content_5628be3c351ee1_67104769($_smarty_tpl) {?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
		
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv='cache-control' content='no-cache'>
	<meta http-equiv='expires' content='0'>
	<meta http-equiv='pragma' content='no-cache'>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>

	<title>FRator - LBG Niš</title>

	<!--<link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet" />-->
	<!-- najnoviji jquery i css za fratormenu -->
	<?php echo '<script'; ?>
 src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"><?php echo '</script'; ?>
>
	<link type="text/css" href="fratormenu/styles.css" rel="stylesheet" />
	<?php echo '<script'; ?>
 type="text/javascript" src="fratormenu/script.js"><?php echo '</script'; ?>
>
	<!-- ako zatreba, prebaci na ovaj -->
	<!--<?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-2.1.3.min.js"><?php echo '</script'; ?>
>-->
	<!--<?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"><?php echo '</script'; ?>
>-->
	<link type="text/css" href="jquery/css/jquery-ui-1.11.4/ui-lightness/jquery-ui.css" rel="Stylesheet" />
	<?php echo '<script'; ?>
 type="text/javascript" src="jquery/js/jquery-ui-1.11.4.min.js">
	<?php echo '<script'; ?>
 type="text/javascript" src="jquery/plugins/watermark/jquery.watermark.min.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 type="text/javascript" src="frscript.js"><?php echo '</script'; ?>
>

	<!-- Da bi se override-ovao CSS jQuery UI-a mora se ovaj css staviti posle jQuery UI CSS-a -->
	<link rel="stylesheet" href="styles.css" type="text/css" />

</head>

<body>
	<div id="wrap">
		<div class="header">
			<div id='fratormenu'>
				<ul>
					<li><a href='../index.php'><span>Portal</span></a></li>
					<li><a href='index.php'><span>Vesti<span></a></li>
                    <li><a href='adminPanel.php'>Admin panel</a></li>
					<li class='active has-sub'><a href='#'><span>Kompanije</span></a>
						<ul>
							<li class='has-sub'><a href='#'><span>FR</span></a>
								<ul>
									<li><a href='kompanijaDodaj.php'><span>Dodaj kompaniju</span></a></li>
									<li><a href='kompanija.php'><span>Lista kompanija</span></a></li>
									<li class='last'><a href='eventKompanije.php'><span>FRovanje</span></a></li>
								</ul>
							</li>
							<li class='has-sub'><a href='clanEvent.php'><span>Delegiranja</span></a></li>
						</ul>
					</li>
				</ul>
			</div>
			<!--
			<div class="nav">
				<ul id="topMenu">
					<li name="menuVesti" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSEL"<?php }?>><a href="index.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="vesti") {?>id="navSELtext"<?php }?>>Vesti</a></li>
					<li name="menuKompanija" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSEL"<?php }?>><a href="kompanija.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="kompanija") {?>id="navSELtext"<?php }?>>Kompanije</a></li>
					<li name="menuDodaj" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSEL"<?php }?>><a href="kompanijaDodaj.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="dodaj") {?>id="navSELtext"<?php }?>>Dodaj</a></li>
					<li name="menuFrovanje" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSEL"<?php }?>><a href="eventKompanije.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="frovanje") {?>id="navSELtext"<?php }?>>FRovanje</a></li>
					<li name="menuUloge" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSEL"<?php }?>><a href="clanEvent.php" <?php if ($_smarty_tpl->tpl_vars['stranica']->value=="uloge") {?>id="navSELtext"<?php }?>>Delegiranja</a></li>
					<li><a href="../index.php">Portal</a></li> 
				</ul>
			</div>-->
		</div>
		<div class="pagewrapper">
			<div class="innerpagewrapper">
				<div class="page"><?php }} ?>
