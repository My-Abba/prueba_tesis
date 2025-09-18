<?php 
include 'base_mysql.php';
//recibimos el correo del formulario
$correo = $_POST['txtcorreo'];
//verificamos si el correo existe en la base de datos
$sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
//llamamos a la funcion consultar
$dato= consultar($sql);
//verificamos que haya un al menos un correo 
if(count($dato) > 0){
    //creamos un token de verificacion
    //bin2hex: convierte los datos binarios a hexadecimales
    $token = bin2hex(random_bytes(16));

    //lo guardamos en la base de datos 
    $sql12 = "UPDATE usuarios set token ='$token' WHERE correo = '$correo'";
    ejecutar($sql12);

    //Crear el link de recuperacion 
    $link = "http://localhost/mi_carpeta/resetear.php?token=$token";

    //Enviar correo usando mail de php 
    $asunto = "Recuperacion de contraseña";
    $mensaje = "Haz clic en el siguiente enlace para restablecer tu contraseña:\n\n$link";
    $cabeceras = "From: no-reply@tuservidor.com";

    if(mail($correo, $asunto, $mensaje, $cabeceras)){
        echo"se ha enviado un correo con el enlace de recuperacion";
    }else{
        echo"error al enviar el correo";
    }
}else {
    echo"el correo no esta registrado ";
}
?>