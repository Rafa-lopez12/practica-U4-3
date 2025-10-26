<?php
/* Smarty version 3.1.48, created on 2025-10-26 00:16:29
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-editar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd685d941819_86575922',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c31d91cee618485d245fdd12ed6e8c30c1f27f7d' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-editar.html',
      1 => 1761434856,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd685d941819_86575922 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_161909888468fd685d8d63e0_67839956', "usuario");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7463999068fd685d8e1110_06208430', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "usuario"} */
class Block_161909888468fd685d8d63e0_67839956 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'usuario' => 
  array (
    0 => 'Block_161909888468fd685d8d63e0_67839956',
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
class Block_7463999068fd685d8e1110_06208430 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_7463999068fd685d8e1110_06208430',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="form-container">
    <div class="form-card">
        <h2>Editar Persona</h2>
        
        <form method="post" action="personas.php" enctype="multipart/form-data">
            <input type="hidden" name="opcion" value="20">
            <input type="hidden" name="cod" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cod'];?>
">
            
            <div class="current-photo">
                <label>Foto Actual:</label>
                <div class="photo-preview">
                    <?php if ($_smarty_tpl->tpl_vars['persona']->value['per_foto']) {?>
                        <img src="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_foto'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_nom'];?>
" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2UxZTVlOSIvPjx0ZXh0IHg9IjUwIiB5PSI1MCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iMC4zNWVtIj5TaW4gRm90bzwvdGV4dD48L3N2Zz4='">
                    <?php } else { ?>
                        <div class="no-photo">
                            <span><?php echo substr($_smarty_tpl->tpl_vars['persona']->value['per_nom'],0,1);
echo substr($_smarty_tpl->tpl_vars['persona']->value['per_appm'],0,1);?>
</span>
                        </div>
                    <?php }?>
                </div>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="cod" class="form-label">C.I. :</label>
                    <input type="text" id="cod" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cod'];?>
" class="form-input" disabled>
                    <small class="form-help">La C.I. no se puede modificar</small>
                </div>
                
                <div class="form-group">
                    <label for="nom" class="form-label">Nombre :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_nom'];?>
" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="appm" class="form-label">Apellidos :</label>
                    <input type="text" id="appm" name="appm" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_appm'];?>
" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="prof" class="form-label">Profesion :</label>
                    <input type="text" id="prof" name="prof" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_prof'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="telf" class="form-label">Telefono:</label>
                    <input type="text" id="telf" name="telf" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_telf'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="cel" class="form-label">Celular :</label>
                    <input type="text" id="cel" name="cel" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cel'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">E-Mail :</label>
                    <input type="email" id="email" name="email" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_email'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="dir" class="form-label">Direccion :</label>
                    <input type="text" id="dir" name="dir" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_dir'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="fnac" class="form-label">Fecha Nac. :</label>
                    <input type="date" id="fnac" name="fnac" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_fnac'];?>
" class="form-input">
                </div>
                
                <div class="form-group">
                    <label for="lnac" class="form-label">Lugar Nac. :</label>
                    <input type="text" id="lnac" name="lnac" value="<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_lnac'];?>
" class="form-input">
                </div>
                
                <div class="form-group full-width">
                    <label for="foto" class="form-label">Nueva Foto :</label>
                    <input type="file" id="foto" name="foto" class="form-input" accept="image/*">
                    <small class="form-help">Dejar vacio para mantener la foto actual. Formatos: JPG, PNG, GIF (Max. 2MB)</small>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="personas.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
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
    
    .current-photo {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .current-photo label {
        display: block;
        font-weight: 600;
        color: #134686;
        margin-bottom: 1rem;
    }
    
    .photo-preview img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #134686;
    }
    
    .no-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #e1e5e9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #134686;
    }
    
    .no-photo span {
        color: #134686;
        font-weight: bold;
        font-size: 1.2rem;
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
    
    .form-input:disabled {
        background-color: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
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
        border-radius: 6px;
        text-decoration: none;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        min-width: 140px;
        text-align: center;
    }
    
    .btn-primary {
        background-color: #134686;
        color: white;
        border: none;
        cursor: pointer;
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
