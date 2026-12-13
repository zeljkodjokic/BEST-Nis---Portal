<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:18:07
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1270789333550593d573d590-85725017%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9e9aa38aa14f4b952408a1371d66aa77f854a694' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1426436230,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1270789333550593d573d590-85725017',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593d5759a91_03462338',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593d5759a91_03462338')) {function content_550593d5759a91_03462338($_smarty_tpl) {?><div class="fr-Feedback">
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
