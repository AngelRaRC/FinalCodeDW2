<?php 
    //conectar con la base de datos
    require_once "lib/conexionDB.php";
    $conexion = new ConexionDB();
    $conexion->conectar();
    $con = $conexion->conexion;

    session_start();

    $consulta = "SELECT * FROM recintos ORDER BY id DESC";
    $resultado = $con->query($consulta);


    
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de recintos</title>
    <link rel="stylesheet" href="ext/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href= "css/style.css">
</head>
<body>
    <!--Header-->
    <?php include "fragmentos/header.php";?>
    <!--Formulario para gestionar recintos-->
    <?php if(isset($_SESSION['estado'])):?>
        <?php if($_SESSION['estado'] == "error"):?>
            <script>alert("<?=$_SESSION['alerta'];?>")</script>
        <?php else:?>
            <script>alert("<?=$_SESSION['alerta'];?>")</script>
        <?php endif;?>
        <?php unset($_SESSION['estado']);?>
        <?php unset($_SESSION['alerta']);?>
        <?php endif;?>
        <?php
        require_once 'lib/Paginacion.php';
        require_once 'lib/utilidades.php';
        $paginacion = new Paginacion($con, 'recintos', isset($_GET['pagina']) ? $_GET['pagina'] : 1, 2);
        $rs = $paginacion->obtenerDatos();?>    
        <form class="p-4 mx-auto mt-4 border rounded-2 border-3 border-success  oculto formulario" action="recintos/gestionar_recintos.php?accion=agregar" method="POST" enctype="multipart/form-data">
        <label class="form-label text-success fw-bolder" for="nombre">Nombre</label>
        <input class="form-control" type="text" id="nombre" name="nombre" required>
        <label class="form-label text-success fw-bolder" for="tipo">Tipo</label>
        <input class="form-control" type="text" id="tipo" name="tipo" required>
        <label class="form-label text-success fw-bolder" for="capacidad">Capacidad</label>
        <input class="form-control" type="number" id="capacidad" name="capacidad" required>
        <label class="form-label text-success fw-bolder" for="imagen">Seleccione una imagen</label>
        <input class="form-control-file mb-4" type="file" id="imagen" name="imagen" required>
        <button class="btn btn-dark" type="submit" id="boton_enviar">Agregar Recinto</button>
        <button class="btn btn-outline-secondary" type="button" id="boton_cancelar" >Cancelar</button>
    </form>

    <!--Boton para mostrar/ocultar formulario-->
    <div class="text-center py-4">
        <button class="btn btn-outline-success fs-5" type="button" id="boton_nuevo">Nuevo</button>
    </div>
    <!--Tabla para mostrar todos los recintos-->
    <?php if($resultado && $resultado->num_rows > 0): ?>
    <div class="container">
        <table class="table table-bordered table-sm-responsive table-md-responsive table-lg-responsive table-xl-responsive table-striped table-sm text-center table-success">
            <thead>
                <tr>
                    <th>imagen</th>
                    <th>Nombre</th>
                    <th>tipo</th>
                    <th>capacidad</th>
                    <th style="width: 170px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = $resultado->fetch_assoc()):?>
                <tr>
                    <td><img class="imagen_recinto" src="images/<?=$fila['imagen']?>" alt="<?=htmlspecialchars($fila['nombre'])?>"></td>
                    <td class="id_container" data-id="<?=$fila['id']?>"><?=htmlspecialchars($fila['nombre'])?></td>
                    <td><?=htmlspecialchars($fila['tipo'])?></td>
                    <td><?=htmlspecialchars($fila['capacidad'])?></td>
                    <td>
                        <button class="btn btn-warning editar" type="button">Editar</button>
                        <a class="btn btn-danger" href="recintos/gestionar_recintos.php?accion=eliminar&id=<?=$fila['id'];?>">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile;?>
            </tbody>
        </table>
        <?php

    $totalPaginas = $paginacion->totalPaginas();
    if ($totalPaginas > 1) {
        echo $paginacion->mostrarBarrasNavegacion();
    }
    ?>
    <p>Total de registros: <?php echo $paginacion->totalRegistros; ?></p>

    </div>
    </div>
    
    <?php else:?>
        <p class="p-4 text-center fs-5 text-secondary">Aun no fueron registradas recintos</p>
    <?php endif;?>

    <!--Footer-->
    <?php include "fragmentos/footer.php";?>
    <!--Funcionalidades del lado del cliente-->
    <script src="js/index.js"></script>
</body>
</html>