<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-13 12:23:34
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9752359595628be3c556bb4-99844683%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '671ea1ae7ded582172e0a11f14cc9bb00f97edce' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1447413769,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9752359595628be3c556bb4-99844683',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628be3c561751_22947071',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628be3c561751_22947071')) {function content_5628be3c561751_22947071($_smarty_tpl) {?><div class="fr-Feedback">
    <div id="fb-labelDiv"><label id="fb-title">F<br />E<br />E<br />D<br />B<br />A<br />C<br />K</label></div>
    <div id="fb-inputDiv"><table>
		<tr>
            <td>
				<span style="font-weight: bold; font-family: Arial;">Tip:</span>
                <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" id="fb-select" name="feedback">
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
