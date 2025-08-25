<?php 
    //conexion a la base de datos
    require_once "../lib/conexionDB.php";
    $conexion = new ConexionDB();
    $conexion->conectar();
    $con = $conexion->conexion;

    //iniciar sesion
    session_start();

    //verificar que se ingreso por medio medio de post o get
    if(!isset($_GET['accion'])){
        echo "here";
        exit;
        header("Location: ../index.php");
        exit;
    }

function mandarJSON($data) {
    ob_end_clean(); // Limpia buffer de salida
    header("Content-Type: application/json; charset=utf-8");
    // Convertir a JSON
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    // Carpeta donde guardar
    if (!is_dir(SAVE_JSON)) { mkdir(SAVE_JSON, 0777, true); }
    // Nombre del archivo
    $nombreArchivo = 'json_created_in--' . date('H_i_s--d_m_Y') . '.json';
    // Guardar el archivo y comprobar si fue exitoso
    if (file_put_contents(SAVE_JSON . $nombreArchivo, $json) === false) {
        error_log("No se pudo guardar el archivo JSON en " . SAVE_JSON);
    }
    // Enviar respuesta al cliente
    echo $json;
    exit;
}


    //funcion para guardar images
    function guardarimagen(){
        if(!isset($_FILES['imagen']) && $_FILES['imagen']['error']!== 0){
            $_SESSION['estado'] = "error";
            $_SESSION['alerta'] = "imagen vacia o no valida";
            header("Location: ../index.php");
            exit;
        }
        //formatos aceptados
        $formatos = ["image/jpeg","image/png"];
        if(!in_array($_FILES['imagen']['type'],$formatos)){
            $_SESSION['estado'] = "error";
            $_SESSION['alerta'] = "Formato de imagen no valida";
            header("Location: ../index.php");
            exit;
        }
        $temp = $_FILES['imagen']['tmp_name'];
        $nombreimagen = basename($_FILES['imagen']['name']);
        $salidaimagen = "../images/".$nombreimagen;

        if(!move_uploaded_file($temp, $salidaimagen)){
            $_SESSION['estado'] = "error";
            $_SESSION['alerta'] = "No se pudo guardar la imagen en el servidor";
            header("Location: ../index.php");
            exit;
        }

        //finalizar retornando el nombre de la imagen guardada
        return $nombreimagen;
    }

    $accion = $_GET['accion'];
    //verificar accion del usuario
    switch($accion){
        case "agregar":
            $nombre = trim($_POST['nombre']);
            $tipo = trim($_POST['tipo']);
            $capacidad = trim($_POST['capacidad']);
            $imagen = guardarimagen();

            //comprobar si los campos numericos son numericos
            if(!is_numeric($capacidad)){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "Los campos numericos deben ser numericos";
                header("Location: ../index.php");
                exit;
            }

            //comporbar campos vacios
            if(empty($nombre) || empty($tipo) || empty($capacidad) || empty($imagen)){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "Ningun campo debe quedar vacio";
                header("Location: ../index.php");
                exit;
            }

            //agregar recinto a la base de datos
            $consulta = 'INSERT INTO recintos (nombre, tipo, capacidad, imagen) VALUES (?,?,?,?)';
            $declaracion = $con->prepare($consulta);
            $declaracion->bind_param("ssis",$nombre,$tipo,$capacidad,$imagen);
            if(!$declaracion->execute()){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "La consulta no se realizo correctamente";
                header("Location: ../index.php");
                exit;  
            }

            //se ejecuta agregar correctamente y se redirige al usuario
            $_SESSION['estado'] = "correcto";
            $_SESSION['alerta'] = "Se agrego la recinto correctamente";
            header("Location: ../index.php");
            exit;  
            break;
        case "editar":
            if(!isset($_GET['id'])){
                header("Location: ../index.php");
                exit;   
            }
            $id = $_GET['id'];
            $nombre = trim($_POST['nombre']);
            $tipo = trim($_POST['tipo']);
            $capacidad = trim($_POST['capacidad']);

            //comprobar si los campos numericos son numericos
            if(!is_numeric($capacidad) || !is_numeric($capacidad)){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "Los campos numericos deben ser numericos";
                header("Location: ../index.php");
                exit;
            }

            //comprobar campos vacios
            if(empty($nombre) || empty($tipo) || empty($capacidad)){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "Ningun campo debe quedar vacio";
                header("Location: ../index.php");
                exit;
            }

            $consulta = "UPDATE recintos SET nombre=?,tipo=?,capacidad=? WHERE id=?";
            $declaracion= $con->prepare($consulta);
            $declaracion->bind_param("ssii",$nombre,$tipo,$capacidad,$id);
            if(!$declaracion->execute()){
                $_SESSION['estado'] = "error";
                $_SESSION['alerta'] = "No se pudo realizar la actualizacion del recinto";
                header("Location: ../index.php");
                exit;
            }

            //comprobar si subio una imagen
            if(isset($_FILES['imagen']) && $_FILES['imagen']['size']>0 && getimagesize($_FILES['imagen']['tmp_name'])){
                $consulta = "SELECT imagen FROM recintos WHERE id=".$id;
                $resultado = $con->query($consulta);
                if($resultado && $resultado->num_rows > 0){
                    $fila = $resultado->fetch_assoc();
                    $antiguaimagen = $fila['imagen'];
                }

                $img = guardarimagen();

                $consulta = "UPDATE recintos SET imagen=? WHERE id=?";
                $declaracion = $con->prepare($consulta);
                $declaracion->bind_param("si",$img,$id);
                if($declaracion->execute()){
                    unlink("../images/".$antiguaimagen);
                }else{
                    $_SESSION['estado'] = "error";
                    $_SESSION['alerta'] = "No se pudo ejecutar la peticion en el servidor para almacenar la nueva imagen";
                    header("Location: ../index.php");
                    exit;
                }
                 
            }

            //se modifica correctamente y se redirige al usuario
            $_SESSION['estado'] = "correcto";
            $_SESSION['alerta'] = "Se edito el recinto correctamente";
            header("Location: ../index.php");
            exit;
            break;

        case 'conseguir':
        // Valida que se haya proporcionado un id
        if (!$id) {
            mandarJSON([
                'msg' => 'ID no proporcionada',
                'status' => 'error'
            ]); // no guarda archivo porque es error
        }
        // Obtiene el registro solicitado
        $registro = $conn->conseguir($id);
        
        // Si se encuentra, envía los datos en JSON con status success
        if ($registro) {
            mandarJSON([
                'rows' => 1,
                'data' => $registro,
                'msg' => 'Datos Obtenidos Correctamente',
                'status' => 'success',
            ]); // guarda archivo
        } else { // Si no se encuentra, envía mensaje de error
            mandarJSON([
                'rows' => 0,
                'msg' => 'Registro no encontrado',
                'status' => 'error',
            ]); // no guarda archivo
        }
        break;

    case 'conseguirTodo':
        // Obtiene todos los registros de la tabla
        $data = $conn->conseguirTodos();

        // Si hay datos, los envía en JSON con éxito
        if ($data) {    
            mandarJSON([
                'rows' => count($data),
                'data' => $data,
                'msg' => 'Registro encontrado',
                'status' => 'success',
            ]); // guarda archivo
        } else { // Si no hay datos, envía mensaje de error
            mandarJSON([
                'rows' => 0,
                'msg' => 'Registro no encontrado',
                'status' => 'error',
            ]); // no guarda archivo
        }
        break;

        case "eliminar":
            if(!isset($_GET['id'])){
                header("Location: ../index.php");
                exit;   
            }
            //obtener id 
            $id = $_GET['id'];
            
            //consulta para obtener la imagen del recinto
            $consulta = "SELECT imagen FROM recintos WHERE id=".$id;
            $resultado = $con->query($consulta);
            if($resultado && $resultado->num_rows > 0){
                $fila = $resultado->fetch_assoc();
                $img = $fila['imagen'];
            }

            //consulta a la BD para eliminar la recinto

            $consulta = "DELETE FROM recintos WHERE id=".$id;
            if($con->query($consulta)){
                unlink("../images/".$img);
                $_SESSION['estado'] = "correcto";
                $_SESSION['alerta'] = "Se elimino correctamente";
                header("Location: ../index.php");
                exit;
            }else{
                $_SESSION['estado'] = "correcto";
                $_SESSION['alerta'] = "No se pudo eliminar el recinto";
                header("Location: ../index.php");
                exit;
            }
    }
?>