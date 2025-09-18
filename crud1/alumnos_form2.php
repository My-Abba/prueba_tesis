<?php
include('base_mysql.php'); 
//var_dump($_GET);
$x = $_GET['elegido'];
$q = "select * from alumnos where idalumno = $x";
$respuesta = consultar($q);
#vemos que es un array de un solo objeto que conteien todos los datos por loq ue accedemos a ese unico objeto que seria el 0
$alumno = $respuesta[0];
#alamacenamos cada dato en una varaible
$a = $alumno['idalumno'];
$b = $alumno['paterno'];
$c = $alumno['materno'];
$d = $alumno['nombre'];
$e = $alumno['nro_documento'];
$f = $alumno['fec_nacimiento'];

var_dump($alumno);
?>  

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editar</title>
</head>
<body>
    <form action="alumnos_actualizar.php" method="post">
        id <br>
        <input type="hidden" name="txtid2" value="<?= $a ?>">
        <input type="text" name="txtid" value="<?= $a ?>" disabled> <br>
        paterno <br>
        <input type="text"  name="txtpaterno" value="<?= $b ?>" require><br>
        materno <br>
        <input type="text" name="txtmaterno" value="<?= $c ?>" require><br>
        nombre <br>
        <input type="text" name="txtnombre" value="<?= $d ?>" require><br>
        numero documento <br>
        <input type="text" name="txtdocumento" value="<?= $e ?>"  maxlength="8" pattern="[0-9]{8,8}" require> <br>
        fecha nacimiento <br>
        <input type="date" name="txtnacimiento" value="<?= $f ?>" > <br><br>

        <input type="submit" value="enviar"> <br><br>
        <input type="reset" value="limpiar">

        
    </form>
    
</body>
</html>