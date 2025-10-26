<?php
/* Smarty version 3.1.48, created on 2025-10-25 23:55:02
  from '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/layout.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_68fd63569244a0_72663878',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5dacc57e9aba7f33091eccf391650ea45d7bcefc' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-3-agenda3c/BENJAMIN_LOPEZ_PEREZ/templates/layout.html',
      1 => 1761436197,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68fd63569244a0_72663878 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/usr/share/php/Smarty/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</title>
    <style type="text/css">
        /* Variables de colores */
        :root {
            --azul-principal: #5272F2;
            --rojo-acento: #ED3F27;
            --amarillo-acento: #FEB21A;
            --fondo-claro: #FDF4E3;
            --texto-oscuro: #333333;
            --texto-claro: #FFFFFF;
        }

        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--texto-oscuro);
            background-color: var(--fondo-claro);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        header {
            background-color: var(--azul-principal);
            padding: 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            padding: 0.5rem 1rem;
        }

        nav a {
            color: var(--texto-claro);
            text-decoration: none;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-weight: 500;
            text-align: center;
            flex: 1;
            min-width: 120px;
            max-width: 200px;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        nav a.active {
            background-color: var(--amarillo-acento);
            color: var(--azul-principal);
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Contenido principal */
        main {
            flex: 1;
            padding: 2rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        /* Footer */
        footer {
            background-color: var(--azul-principal);
            color: var(--texto-claro);
            text-align: center;
            padding: 1rem;
            margin-top: auto;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 0.5rem;
            }
            
            nav a {
                width: 100%;
                max-width: none;
                margin: 0.125rem 0;
            }
            
            main {
                padding: 1rem 0.5rem;
            }
        }

        @media (max-width: 480px) {
            nav a {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            
            footer {
                padding: 0.75rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav>
        <?php
$__section_pos_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menu']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_pos_0_total = $__section_pos_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_pos'] = new Smarty_Variable(array());
if ($__section_pos_0_total !== 0) {
for ($__section_pos_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] = 0; $__section_pos_0_iteration <= $__section_pos_0_total; $__section_pos_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']++){
?>
            <?php if (basename($_SERVER['REQUEST_URI']) == basename($_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['url'])) {?>
                <a class='active' href="<?php echo $_smarty_tpl->tpl_vars['path']->value;
echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['url'];?>
"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['name'];?>
</a>
            <?php } else { ?>
                <a href="<?php echo $_smarty_tpl->tpl_vars['path']->value;
echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['url'];?>
"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['name'];?>
</a>
            <?php }?>
        <?php
}
}
?>
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_101648611468fd63569047c0_46034906', "usuario");
?>

    	</nav>
    </header>

    <main>
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_201153238068fd635690ed98_64517368', "cuerpo");
?>

    </main>

    <footer>
        Copyright &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>

    </footer>
</body>

</html><?php }
/* {block "usuario"} */
class Block_101648611468fd63569047c0_46034906 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'usuario' => 
  array (
    0 => 'Block_101648611468fd63569047c0_46034906',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
 <?php
}
}
/* {/block "usuario"} */
/* {block "cuerpo"} */
class Block_201153238068fd635690ed98_64517368 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_201153238068fd635690ed98_64517368',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "cuerpo"} */
}
