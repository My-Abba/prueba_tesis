<?php 
//recogemos lo datos del formulario
//Creamos una variable para cada dato
$a =($_POST['txtpaterno']);
$b =($_POST['txtmaterno']);
$c =($_POST['txtnombre']);
$d =($_POST['txtdocumento']);
$e =($_POST['txtnacimiento']);

#creamos un query de inserte los datos  a la base de datos
$q = "insert into alumnos(paterno, materno, nombre, nro_documento, fec_nacimiento) ";
$q .= " values ('$a','$b','$c','$d','$e') ";
//los datos recibidos lo insertamos a la base de datos
//llamamos a nuestra libreria y ala funcion ejecutar
include('base_mysql.php');
//lamamos a la funcion ejecutar que insertara la query
ejecutar($q);
//una ves realisamos nos tenemos que dirigir a alumnos para ver el resultado
header('location: alumnos.php');
?>

