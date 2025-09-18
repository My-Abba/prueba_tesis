<?php 
$w = $_GET['elegido'];
$q = "delete from alumnos where idalumno=$w";

include('base_mysql.php');
ejecutar($q);

header('location: alumnos.php');

?>