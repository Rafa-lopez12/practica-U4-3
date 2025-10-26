<?php
include('env.php');

include('/usr/share/php/adodb/adodb-errorpear.inc.php');
include('/usr/share/php/adodb/tohtml.inc.php');
include("/usr/share/php/adodb/adodb.inc.php");
require '/usr/share/php/Smarty/Smarty.class.php';

// Iniciar sesión al principio del archivo
session_start();

switch ($_REQUEST['opcion']) {
    case 1: { // Nuevo - Formulario
        if ($_SESSION['nivel'] == 2) {
            $smarty = new Smarty;
            $smarty->compile_check = true;
            $smarty->debugging = false;
            $smarty->assign("titulo", "Agenda Personal - Nuevo Usuario");
            $menu = array(
                array('name' => 'Personas', 'url' => 'personas.php'),
                array('name' => 'Mensajes', 'url' => 'mensajes.php'),
                array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
                array('name' => 'Salir', 'url' => 'ps_logout.php')
            );
            $smarty->assign("menu", $menu);
            $smarty->assign("path", $path);
            $smarty->assign("user", $_SESSION['usuario']);
            $smarty->assign("ps", "personas.php");
            $smarty->display('personas-nuevo.html');
        }
        break;
    }
    
    case 2: { // Mostrar
        $cod = $_REQUEST['per_cod'];
        $db = ADONewConnection($dbdriver);
        $db->debug = false;
        $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
        $result = $db->Execute("SELECT * FROM persona WHERE per_cod='" . $cod . "';");
        $persona = $result->fields;
        $db->Close();
        
        $smarty = new Smarty;
        $smarty->compile_check = true;
        $smarty->debugging = false;
        $smarty->assign("titulo", "Ver Persona");
        $menu = array(
            array('name' => 'Personas', 'url' => 'personas.php'),
            array('name' => 'Mensajes', 'url' => 'mensajes.php'),
            array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
            array('name' => 'Salir', 'url' => 'ps_logout.php')
        );
        $smarty->assign("menu", $menu);
        $smarty->assign("path", $path);
        $smarty->assign("user", $_SESSION['usuario']);
        $smarty->assign("persona", $persona);
        $smarty->display('personas-mostrar.html');
        break;
    }
    
    case 3: { // Editar - Formulario
        if (($_SESSION['nivel'] == 2) || ($_SESSION['nivel'] == 1)) {
            $db = ADONewConnection($dbdriver);
            $db->debug = false;
            $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
            $cod = $_REQUEST['per_cod'];
            $result = $db->Execute("SELECT * FROM persona WHERE per_cod='" . $cod . "';");
            $persona = $result->fields;
            $db->Close();
            
            $smarty = new Smarty;
            $smarty->compile_check = true;
            $smarty->debugging = false;
            $smarty->assign("titulo", "Editar Persona");
            $menu = array(
                array('name' => 'Personas', 'url' => 'personas.php'),
                array('name' => 'Mensajes', 'url' => 'mensajes.php'),
                array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
                array('name' => 'Salir', 'url' => 'ps_logout.php')
            );
            $smarty->assign("menu", $menu);
            $smarty->assign("path", $path);
            $smarty->assign("user", $_SESSION['usuario']);
            $smarty->assign("ps", "personas.php");
            $smarty->assign("persona", $persona);
            $smarty->display('personas-editar.html');
        }
        break;
    }
    
    case 4: { // Eliminar - Formulario de confirmación
        $cod = $_REQUEST['per_cod'];
        $db = ADONewConnection($dbdriver);
        $db->debug = false;
        $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
        $result = $db->Execute("SELECT * FROM persona WHERE per_cod='" . $cod . "';");
        $persona = $result->fields;
        $db->Close();
        
        $smarty = new Smarty;
        $smarty->compile_check = true;
        $smarty->debugging = false;
        $smarty->assign("titulo", "Eliminar Persona");
        $menu = array(
            array('name' => 'Personas', 'url' => 'personas.php'),
            array('name' => 'Mensajes', 'url' => 'mensajes.php'),
            array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
            array('name' => 'Salir', 'url' => 'ps_logout.php')
        );
        $smarty->assign("menu", $menu);
        $smarty->assign("path", $path);
        $smarty->assign("user", $_SESSION['usuario']);
        $smarty->assign("persona", $persona);
        $smarty->display('personas-eliminar.html');
        break;
    }
    
    case 5: { // Eliminar - Procesar eliminación
        if ($_SESSION['nivel'] == 2) {
            $cod = $_POST['cod'];
            
            $db = ADONewConnection($dbdriver);
            $db->debug = false;
            $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
            
            // Primero eliminar de permiso (si existe constraint)
            $sqlperm = "DELETE FROM permiso WHERE per_cod='$cod'";
            $db->Execute($sqlperm);
            
            // Luego eliminar de persona
            $sqlper = "DELETE FROM persona WHERE per_cod='$cod'";
            $rs = $db->Execute($sqlper);
            $db->Close();
            
            if ($rs) {
                $content = "<h1>La persona fue eliminada con éxito.</h1>";
            } else {
                $content = "<h1>No se pudo eliminar la persona.</h1><h4>" . $db->ErrorMsg() . "</h4>";
            }
            
            $smarty = new Smarty;
            $smarty->compile_check = true;
            $smarty->debugging = false;
            $smarty->assign("titulo", "Agenda Personal (tres capas)");
            $menu = array(
                array('name' => 'Personas', 'url' => 'personas.php'),
                array('name' => 'Mensajes', 'url' => 'mensajes.php'),
                array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
                array('name' => 'Salir', 'url' => 'ps_logout.php')
            );
            $smarty->assign("menu", $menu);
            $smarty->assign("path", $path);
            $smarty->assign("user", $_SESSION['usuario']);
            $smarty->assign("body", $content);
            $smarty->display('bienvenido.html');
        }
        break;
    }
    
    case 10: { // Registrar nuevo usuario
        $cod = $_POST['cod'];
        $nom = $_POST['nom'];
        $appm = $_POST['appm'];
        $prof = $_POST['prof'];
        $tel = $_POST['tel'];
        $cel = $_POST['cel'];
        $email = $_POST['email'];
        $dir = $_POST['dir'];
        $fnac = $_POST['fnac'];
        $lnac = $_POST['lnac'];
        $pass = $_POST['pass'];
        
        // Manejar la subida de la foto
        $foto_path = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/fotos/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $filename = $cod . '_' . time() . '.' . $file_extension;
            $destination = $upload_dir . $filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $destination)) {
                    $foto_path = $path . $destination;
                }
            }
        }
        
        $db = ADONewConnection($dbdriver);
        $db->debug = false;
        $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
        
        // PRIMERO: Insertar en persona sin la foto
        $sqlper = "INSERT INTO persona (per_cod, per_nom, per_appm, per_prof, per_telf, per_cel,
        per_email, per_dir, per_fnac, per_lnac, per_est, per_create, per_update)
        VALUES ('$cod', '$nom', '$appm', '$prof', '$tel', '$cel',
        '$email', '$dir', '$fnac', '$lnac', true, now(), now())";
        
        $rs_per = $db->Execute($sqlper);
        
        // SEGUNDO: Si hay foto, actualizar el registro
        if ($rs_per && $foto_path) {
            $sql_update_foto = "UPDATE persona SET per_foto = '$foto_path' WHERE per_cod = '$cod'";
            $db->Execute($sql_update_foto);
        }
        
        // TERCERO: Insertar en permiso
        $rs_perm = false;
        if ($rs_per) {
            $sqlperm = "INSERT INTO permiso (per_cod, grup_cod, perm_pass, perm_fini, perm_ffin, perm_est, perm_create, perm_update)
            VALUES ('$cod', 1, '$pass', '" . date("Y-m-d") . "',
                        '" . date("Y-m-d", strtotime(date("Y-m-d") . "+ 365 days")) . "',
                        true, now(), now())";
            $rs_perm = $db->Execute($sqlperm);
        }
        
        if ($rs_per && $rs_perm) {
            $content = "<h1>La Operacion se realizo con Exito.</h1>";
        } else {
            $error_msg = $db->ErrorMsg();
            $content = "<h1>No se pudo realizar la Operacion.</h1>
                       <h4>Error: " . htmlspecialchars($error_msg) . "</h4>";
        }
        
        $db->Close();
        
        $smarty = new Smarty;
        $smarty->compile_check = true;
        $smarty->debugging = false;
        $smarty->assign("titulo", "Agenda Personal (tres capas)");
        $menu = array(
            array('name' => 'Personas', 'url' => 'personas.php'),
            array('name' => 'Mensajes', 'url' => 'mensajes.php'),
            array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
            array('name' => 'Salir', 'url' => 'ps_logout.php')
        );
        $smarty->assign("menu", $menu);
        $smarty->assign("path", $path);
        $smarty->assign("user", $_SESSION['usuario']);
        $smarty->assign("body", $content);
        $smarty->display('bienvenido.html');
        break;
    }
    
    case 20: { // Actualizar usuario
        $cod = $_POST['cod'];
        $nom = $_POST['nom'];
        $appm = $_POST['appm'];
        $prof = $_POST['prof'];
        $telf = $_POST['telf'];
        $cel = $_POST['cel'];
        $email = $_POST['email'];
        $dir = $_POST['dir'];
        $fnac = $_POST['fnac'];
        $lnac = $_POST['lnac'];
        
        // Manejar la subida de la foto
        $foto_update = "";
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/fotos/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $filename = $cod . '_' . time() . '.' . $file_extension;
            $destination = $upload_dir . $filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $destination)) {
                    $foto_path = $path . $destination;
                    $foto_update = ", per_foto = '$foto_path'";
                }
            }
        }
        
        // Conversión de fechas al formato Y-m-d o NULL
        if ($fnac !== '') {
            $fnac_date = date('Y-m-d', strtotime($fnac));
            $fnac_sql = "'" . $fnac_date . "'";
        } else {
            $fnac_sql = 'NULL';
        }
        
        $db = ADONewConnection($dbdriver);
        $db->debug = false;
        $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
        $sql = "UPDATE persona SET per_nom='$nom', per_appm='$appm', per_prof='$prof', per_telf='$telf', per_cel='$cel', per_email='$email', per_dir='$dir', per_fnac=$fnac_sql, per_lnac='$lnac' $foto_update, per_update=now() WHERE per_cod='$cod';";
        $rs = $db->Execute($sql);
        $db->Close();
        
        if ($rs) {
            $content = "<h1>La modificación se realizó con éxito.</h1>";
        } else {
            $content = "<h1>No se pudo modificar la persona.</h1> <h4>" . $db->ErrorMsg() . "</h4>";
        }
        
        $smarty = new Smarty;
        $smarty->compile_check = true;
        $smarty->debugging = false;
        $smarty->assign("titulo", "Agenda Personal (tres capas)");
        $menu = array(
            array('name' => 'Personas', 'url' => 'personas.php'),
            array('name' => 'Mensajes', 'url' => 'mensajes.php'),
            array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
            array('name' => 'Salir', 'url' => 'ps_logout.php')
        );
        $smarty->assign("menu", $menu);
        $smarty->assign("path", $path);
        $smarty->assign("user", $_SESSION['usuario']);
        $smarty->assign("body", $content);
        $smarty->display('bienvenido.html');
        break;
    }
    
    default: { // Listar personas
        if ($_SESSION['nivel'] == 2) { // Es el Propietario
            $db = ADONewConnection($dbdriver);
            $db->debug = false;
            $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
            $result = $db->Execute("SELECT * FROM persona;");
            $amigos = $result->GetArray();
            $titulo2 = "Listado de Amigos";
        } else { // Es el Amigo
            $db = ADONewConnection($dbdriver);
            $db->debug = false;
            $db->Connect($dbserver, $dbuser, $dbpassword, $dbname);
            $result = $db->Execute("SELECT * FROM persona WHERE per_cod='" . $_SESSION['ci'] . "';");
            $amigos = $result->GetArray();
            $titulo2 = "Mi Perfil";
        }
        
        $smarty = new Smarty;
        $smarty->compile_check = true;
        $smarty->debugging = false;
        $smarty->assign("titulo", "Agenda Personal (tres capas)");
        $menu = array(
            array('name' => 'Personas', 'url' => 'personas.php'),
            array('name' => 'Mensajes', 'url' => 'mensajes.php'),
            array('name' => 'Aniversarios', 'url' => 'aniversarios.php'),
            array('name' => 'Salir', 'url' => 'ps_logout.php')
        );
        $smarty->assign("menu", $menu);
        $smarty->assign("path", $path);
        $smarty->assign("user", $_SESSION['usuario']);
        $smarty->assign("titulo2", $titulo2);
        $smarty->assign("amigos", $amigos);
        $smarty->display('personas-listar.html');
        break;
    }
}
?>