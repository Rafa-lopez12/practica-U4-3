<?php
/* Smarty version 3.1.48, created on 2025-10-26 02:10:41
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-nuevo.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd83217550b4_32396987',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dfa943eba61bc0d5b1b0dd5f63b54667820af701' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-nuevo.html',
      1 => 1761432587,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd83217550b4_32396987 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_171788789368fd8321721675_01194400', "usuario");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_43166191568fd8321730ff4_42841059', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "usuario"} */
class Block_171788789368fd8321721675_01194400 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'usuario' => 
  array (
    0 => 'Block_171788789368fd8321721675_01194400',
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
class Block_43166191568fd8321730ff4_42841059 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_43166191568fd8321730ff4_42841059',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="form-container">
    <div class="form-card">
        <h2><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h2>
        
        <form method="post" action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
" enctype="multipart/form-data">
            <input type="hidden" name="opcion" value="10">
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="cod" class="form-label">C.I. :</label>
                    <input type="text" id="cod" name="cod" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="pass" class="form-label">Contrasenia :</label>
                    <input type="password" id="pass" name="pass" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="nom" class="form-label">Nombre :</label>
                    <input type="text" id="nom" name="nom" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="appm" class="form-label">Apellidos :</label>
                    <input type="text" id="appm" name="appm" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="prof" class="form-label">Profesion :</label>
                    <input type="text" id="prof" name="prof" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="tel" class="form-label">Telefono:</label>
                    <input type="text" id="tel" name="tel" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="cel" class="form-label">Celular :</label>
                    <input type="text" id="cel" name="cel" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">E-Mail :</label>
                    <input type="email" id="email" name="email" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="dir" class="form-label">Direccion :</label>
                    <input type="text" id="dir" name="dir" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="fnac" class="form-label">Fecha Nac. :</label>
                    <input type="date" id="fnac" name="fnac" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="lnac" class="form-label">Lugar Nac. :</label>
                    <input type="text" id="lnac" name="lnac" class="form-input">
                </div>
                
                <div class="form-group full-width">
                    <label for="foto" class="form-label">Foto de Perfil :</label>
                    <input type="file" id="foto" name="foto" class="form-input" accept="image/*">
                    <small class="form-help">Formatos aceptados: JPG, PNG, GIF (Max. 2MB)</small>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Limpiar</button>
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-container {
        padding: 2rem 1rem;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        border: 1px solid rgba(19, 70, 134, 0.1);
    }
    
    .form-card h2 {
        color: #134686;
        text-align: center;
        margin-bottom: 2rem;
        font-size: 1.8rem;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .full-width {
        grid-column: 1 / -1;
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
    
    .form-help {
        color: #666;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 0.75rem 2rem;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 140px;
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
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-card {
            padding: 2rem 1.5rem;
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
