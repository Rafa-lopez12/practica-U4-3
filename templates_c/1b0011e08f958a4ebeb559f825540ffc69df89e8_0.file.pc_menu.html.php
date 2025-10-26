<?php
/* Smarty version 3.1.48, created on 2025-10-26 00:16:14
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd684e3749a6_74575381',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1b0011e08f958a4ebeb559f825540ffc69df89e8' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_menu.html',
      1 => 1760222631,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd684e3749a6_74575381 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_89217771068fd684e35d4a5_68131686', "usuario");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_186943882568fd684e36d528_61610270', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "usuario"} */
class Block_89217771068fd684e35d4a5_68131686 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'usuario' => 
  array (
    0 => 'Block_89217771068fd684e35d4a5_68131686',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<?php echo $_smarty_tpl->tpl_vars['user']->value;?>

<?php
}
}
/* {/block "usuario"} */
/* {block "cuerpo"} */
class Block_186943882568fd684e36d528_61610270 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_186943882568fd684e36d528_61610270',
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
