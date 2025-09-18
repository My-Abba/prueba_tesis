<?php 
//var_dump($_POST);
include ('base_mysql.php');

//alamacenamos todos los datos actualizados en variables 
$a =($_POST['txtpaterno']);
$b =($_POST['txtmaterno']);
$c =($_POST['txtnombre']);
$d =($_POST['txtdocumento']);
$e =($_POST['txtnacimiento']);
$f =($_POST['txtid2']);

//creamos el script que que actualise el los datos
$q = "update alumnos set paterno = '$a', materno= '$b', nombre = '$c', ";
$q .= " nro_documento = '$d', fec_nacimiento = '$e'  where idalumno = '$f' ";

$ex =  ejecutar($q);    
header('location: alumnos.php');
?>
