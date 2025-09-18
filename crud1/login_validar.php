<?php
//recibimos los datos del login
//lo almacenamos en 2 variable
$a = $_POST['txtusuario'];
$b = $_POST['txtclave'];

//creamos la query para para contar cuantos usuarios hay con esos datos
$w = "select count(*) cantidad from  usuarios where usuario = '$a' and clave = '$b'";
//lamammos a la libreira de cone3xion a la bd
include ('base_mysql.php');
//ejecutamos la funcion ejecutar en una variable
$dato = consultar($w);
//accedemos al esa cantidad de la array
//echo "hallados $cantidad";  
$cantidad = $dato[0]['cantidad'];
//si exite almenos un usuario iniciamos sesion
if($cantidad == 1){
    //inciamos sesion
    session_start();
    //enviamos un codigo de confirmacion que la sesion a sido iniciada
    $_SESSION['codigo'] = 'abc123';
    //nos redirgimos a usuario.php
    header('location:alumnos.php');
}else{
    header('location:login.php');
}

if(isset($_POST['btnolvide'])){
    header('location: recuperar.php');
}