<?php
//incluimos la seeguridad 
include('seguridad.php');
//lamamos a la libreria de bd
include ('base_mysql.php');

$W = 'select * from alumnos order by idalumno desc';
$alumnos = consultar($W);
//var_dump($alumnos);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
</head>
<body>
    <h3>Alumnos</h3>
    <a href="alumno_form.php">Nuevo</a> <br><br>
<!--cramos la talba tabla grafica para alumnos-->
    <table border="1">
        <tr bgcolor = "orange">
            <td>id</td>
            <td>Paterno</td>
            <td>Materno</td>
            <td>Nombre</td>
            <td>Nro_documento</td>
            <td>Fecha_nacimiento</td>
            <td>editar</td>
            <td>borrar</td>
            <td>ASISTENCIA</td>
        </tr>
        <?php foreach($alumnos as $x) { ?>
        <tr>
            <td><?php echo $x['idalumno']?></td>
            <td><?= $x['paterno']?></td>
            <td><?= $x['materno']?></td>
            <td><?= $x['nombre']?></td>
            <td><?= $x['nro_documento']?></td>
            <td><?= $x['fec_nacimiento']?></td>
            <td><a href="alumnos_form2.php?elegido=<?php echo $x['idalumno']?>">editar</a></td>
            <td><a href="alumno_eliminar.php?elegido=<?php echo $x['idalumno']?>" onclick="return confirm('¿seguro de borrar?')" >borrar</a></td>
            <td><a href="asistencia.php?elegido=<?php echo $x['idalumno']?>">ASISTENCIA</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>