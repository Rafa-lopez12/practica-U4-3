<?php
/* Smarty version 3.1.48, created on 2025-10-25 23:55:10
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_login.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd635ed57a56_85651633',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '45e3a53f0a09d1aef944ff2786a5b117795e62d6' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_login.html',
      1 => 1761431989,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd635ed57a56_85651633 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_50575805368fd635ed328d7_42182650', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_50575805368fd635ed328d7_42182650 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_50575805368fd635ed328d7_42182650',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h2>
            <p>Ingresa a tu agenda personal</p>
        </div>
        
        <form method="get" action="<?php echo $_smarty_tpl->tpl_vars['pslogin']->value;?>
" class="login-form">
            <div class="form-group">
                <label for="user" class="form-label">Usuario:</label>
                <input id="user" name="user" type="text" class="form-input" placeholder="Ingresa tu usuario" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Contrasenia:</label>
                <input id="password" name="password" type="password" class="form-input" placeholder="Ingresa tu contrasenia" required>
            </div>
            
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Limpiar</button>
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Estilos específicos para el login */
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        padding: 2rem 1rem;
    }
    
    .login-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        width: 100%;
        max-width: 420px;
        border: 1px solid rgba(19, 70, 134, 0.1);
    }
    
    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .login-header h2 {
        color: #134686;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
        font-weight: 600;
    }
    
    .login-header p {
        color: #666;
        font-size: 0.95rem;
    }
    
    .login-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-label {
        color: #134686;
        font-weight: 500;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .form-input {
        padding: 0.75rem 1rem;
        border: 2px solid #e1e5e9;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #134686;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(19, 70, 134, 0.1);
    }
    
    .form-input::placeholder {
        color: #999;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 1rem;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 120px;
    }
    
    .btn-primary {
        background-color: #134686;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #0d3568;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(19, 70, 134, 0.3);
    }
    
    .btn-secondary {
        background-color: #FDF4E3;
        color: #134686;
        border: 2px solid #134686;
    }
    
    .btn-secondary:hover {
        background-color: #FEB21A;
        transform: translateY(-2px);
    }
    
    /* Responsive */
    @media (max-width: 480px) {
        .login-card {
            padding: 2rem 1.5rem;
            margin: 1rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
    }
</style>
<?php
}
}
/* {/block "cuerpo"} */
}
