<?php
/*
// test0.php
// Archivo de prueba: debe estar en la misma carpeta que base_mysql.php
// Este script conecta, consulta la tabla 'cursos', imprime el array resultante y cierra la conexión.

include('base_mysql.php'); // incluye la librería con las funciones definidas

// Consulta a ejecutar: asegúrate de que la tabla 'cursos' exista en la BD 'pit5'
$q = "SELECT * FROM alumnos";

conectar();                 // abrimos la conexión
$cursos = consultar($q);    // ejecutamos la consulta y guardamos el resultado en $cursos
print_r($cursos);           // mostramos el array resultante (útil para pruebas/depuración)
desconectar();              // cerramos la conexión
*/
//ingresamos un nuevo curso JAVA
include("base_mysql.php");

//cremao suna variable que alamcene la ejecucion
//insertamos el curso java
$w = "insert into cursos (cur_nombre) values ('java')";
$ex = ejecutar($w);

$q ="select * from cursos";
#llamamos a la funcion consultar
$cursos = consultar($q);
var_dump($cursos);