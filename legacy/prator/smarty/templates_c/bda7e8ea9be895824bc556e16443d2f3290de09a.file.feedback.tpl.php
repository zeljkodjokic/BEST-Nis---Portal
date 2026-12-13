<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:07:52
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13887437425f87306872ab18-19008151%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bda7e8ea9be895824bc556e16443d2f3290de09a' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13887437425f87306872ab18-19008151',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f87306872aff4_47592930',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f87306872aff4_47592930')) {function content_5f87306872aff4_47592930($_smarty_tpl) {?><div class="fr-Feedback">
    <div id="fb-labelDiv"><label id="fb-title">F<br />E<br />E<br />D<br />B<br />A<br />C<br />K</label></div>
    <div id="fb-inputDiv"><table>
		<tr>
            <td>
				<span style="font-weight: bold; font-family: Arial;">Tip:</span>
                <select id="fb-select" name="feedback">
					<option value="Bug">Bug</option>
					<option value="Primedba">Primedba</option>
					<option value="Ideja">Ideja</option>
				</select>
            </td>
        </tr>
        <tr>
            <td>
                <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>
            </td>
        </tr>
        <tr>
            <td>
				<span id="fb-message"></span>
                <input role="button" id="fb-send" type="button" class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Posalji" />
            </td>
        </tr>
    </table></div>
</div><?php }} ?>
