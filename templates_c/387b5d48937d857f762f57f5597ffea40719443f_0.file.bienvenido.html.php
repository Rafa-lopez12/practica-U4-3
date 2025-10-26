<?php
/* Smarty version 3.1.48, created on 2025-10-25 23:53:51
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/bienvenido.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd630f057cc8_48305874',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '387b5d48937d857f762f57f5597ffea40719443f' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/bienvenido.html',
      1 => 1760222630,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd630f057cc8_48305874 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_96999302268fd630f04d7f5_27612650', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_96999302268fd630f04d7f5_27612650 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_96999302268fd630f04d7f5_27612650',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<?php echo $_smarty_tpl->tpl_vars['body']->value;?>

<?php
}
}
/* {/block "cuerpo"} */
}
