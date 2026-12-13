<?php /*%%SmartyHeaderCode:137461320854ef7485d43c00-03258089%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9bff9e11f93552780017faa24bfc1b757a4c9b7e' => 
    array (
      0 => 'tpl/index.tpl',
      1 => 1424373429,
      2 => 'file',
    ),
    '52ff55f5e001588dab7481bfb6b4e47da03394dd' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1424527242,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '137461320854ef7485d43c00-03258089',
  'variables' => 
  array (
    'nlogin' => 0,
    'error' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef7485e63264_18491443',
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef7485e63264_18491443')) {function content_54ef7485e63264_18491443($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div>
<div id="content">
    <div id="page">
        <div class="innerpage">
            <center>
                                <h3>Logovanje:</h3>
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
                <a href="http://www.best.eu.org/nis"><img id="cocacola" src="images/bestLogo.jpg"
                                                          title="BEST Niš - website !"/></a><br><br><br>

            </center>
            <br>
        </div>
    </div>
    <div id="sidebar">
        <ul>
            <li><a href="index.php" class="selected">Home</a></li>
            <li><a href="http://www.bestnis.org.rs">Best Niš</a></li>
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
