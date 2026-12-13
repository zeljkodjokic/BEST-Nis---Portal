<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-04 00:57:01
         compiled from "tpl/feedback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20099262365f7901bd721ee0-67884232%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd1d7109d0880277af8d91d696f0486cb45ae2758' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1601473264,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20099262365f7901bd721ee0-67884232',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f7901bd7231a7_89047454',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f7901bd7231a7_89047454')) {function content_5f7901bd7231a7_89047454($_smarty_tpl) {?><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
