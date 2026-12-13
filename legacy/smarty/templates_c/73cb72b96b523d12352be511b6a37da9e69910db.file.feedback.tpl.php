<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-11-30 18:54:43
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14732428176b0dc6735810d9-26931402%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '73cb72b96b523d12352be511b6a37da9e69910db' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1796048801,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14732428176b0dc6735810d9-26931402',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6b0dc673581718_66338468',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6b0dc673581718_66338468')) {function content_6b0dc673581718_66338468($_smarty_tpl) {?><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
