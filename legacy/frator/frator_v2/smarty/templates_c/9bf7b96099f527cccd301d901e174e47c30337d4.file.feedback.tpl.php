<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:08:19
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:66850824254e62c8bce7956-65606250%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9bf7b96099f527cccd301d901e174e47c30337d4' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1426186104,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '66850824254e62c8bce7956-65606250',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e62c8bcfed82_95808506',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e62c8bcfed82_95808506')) {function content_54e62c8bcfed82_95808506($_smarty_tpl) {?><div class="fr-Feedback">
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
