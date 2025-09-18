<?php 
#llamamos a nuestra libreria de base de datos 
include 'base_mysql.php';
#recibimos el contendo del parametro get
$x = $_GET['elegido'];
#hacemos una prueba
//var_dump($x);
//establecemos la zona horaria en la que nos encontramos
date_default_timezone_set('America/Lima');
//obtenemos la hora actual
$fecha_actual =  date('Y-m-d');
$hora_actual = date('H:i:s');

var_dump($fecha_actual);
var_dump($hora_actual);

//obetenemos el nombre de la persona segun el id

$sql = "SELECT nombre, paterno, materno FROM alumnos where idalumno = '$x'";
$obtener = consultar($sql);
$nombre_completo = $obtener[0]['paterno'].' '.$obtener[0]['materno'].' '.$obtener[0]['nombre'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="">
        <tr>
            <td>fecha</td>
            <td>hora</td>
            <td>nombre</td>
        </tr>
        <tr>
            <td><?php echo "$fecha_actual" ?></td>
            <td><?php echo "$hora_actual" ?></td>
            <td><?php echo "$nombre_completo" ?></td>
        </tr>

    </table>
    
</body>
</html>
