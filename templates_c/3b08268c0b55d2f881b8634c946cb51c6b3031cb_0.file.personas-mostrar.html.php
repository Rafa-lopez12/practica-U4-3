<?php
/* Smarty version 3.1.48, created on 2025-10-26 02:12:00
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-mostrar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd83700147c5_57278013',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3b08268c0b55d2f881b8634c946cb51c6b3031cb' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/personas-mostrar.html',
      1 => 1761434851,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd83700147c5_57278013 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_65311378968fd836fef6c88_24709195', "usuario");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9594262068fd836ff01325_28537197', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "usuario"} */
class Block_65311378968fd836fef6c88_24709195 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'usuario' => 
  array (
    0 => 'Block_65311378968fd836fef6c88_24709195',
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
class Block_9594262068fd836ff01325_28537197 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_9594262068fd836ff01325_28537197',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="container">
    <div class="page-header">
        <h1>Informacion de la Persona</h1>
        <a href="personas.php" class="btn btn-secondary">Volver a la Lista</a>
    </div>
    
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-photo">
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
            <div class="profile-info">
                <h2><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_appm'];?>
 <?php echo $_smarty_tpl->tpl_vars['persona']->value['per_nom'];?>
</h2>
                <p class="profile-ci">C.I.: <?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cod'];?>
</p>
            </div>
        </div>
        
        <div class="profile-details">
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Profesion:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_prof'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Telefono:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_telf'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Celular:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_cel'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Email:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_email'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Direccion:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_dir'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Fecha Nacimiento:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_fnac'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
                <div class="detail-item">
                    <label>Lugar Nacimiento:</label>
                    <span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['persona']->value['per_lnac'])===null||$tmp==='' ? 'No especificado' : $tmp);?>
</span>
                </div>
            </div>
        </div>
        
        <div class="profile-actions">
            <a href="personas.php?opcion=3&per_cod=<?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cod'];?>
" class="btn btn-primary">Editar</a>
            <a href="personas.php" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>

<style>
    .container {
        padding: 2rem 1rem;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .page-header h1 {
        color: #134686;
        margin: 0;
    }
    
    .profile-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        border: 1px solid rgba(19, 70, 134, 0.1);
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .profile-photo img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #134686;
    }
    
    .no-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #e1e5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid #134686;
    }
    
    .no-photo span {
        color: #134686;
        font-weight: bold;
        font-size: 1.5rem;
    }
    
    .profile-info h2 {
        color: #134686;
        margin: 0 0 0.5rem 0;
        font-size: 1.8rem;
    }
    
    .profile-ci {
        color: #666;
        font-size: 1.1rem;
        margin: 0;
    }
    
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .detail-item {
        display: flex;
        flex-direction: column;
    }
    
    .detail-item label {
        font-weight: 600;
        color: #134686;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .detail-item span {
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #e1e5e9;
    }
    
    .profile-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }
    
    .btn {
        padding: 0.75rem 2rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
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
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .profile-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
<?php
}
}
/* {/block "cuerpo"} */
}
