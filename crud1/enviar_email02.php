<?php 
include 'base_mysql.php';
//recibimos el valor del correo
$correo = $_POST['txtcorreo'];
//verificamos que existe el correo en la base de datos 
$sql = "SELECT * FROM usuarios where correo = '$correo'";
//ejecutamos 
$dato = ejecutar($sql);
//validamos si exite un correo 
if(isset($datos)>0){
    //creamos un token usamos la funcion bin2hex que convertira random_bytes a hexadecimal
    $token = bin2hex(random_bytes(16));
    //lo guaerdamos en una base de datos
    $sql12 = "UPDATE usuarios set token = 'token' WHERE correo = '$correo'";
    ejecutar($sql12);

    //crear el link de recuperacion
    $link = "http://localhost/mi_carpeta/resetear.php?token=$token";

    //Enviar correo usando mail de php 
    $asunto = "Recuperacion de contraseña";
    $mensaje = "Haz clic en el siguiente enlace para restablecer tu contraseña:\n\n$link";
    $cabeceras = "From: no-reply@tuservidor.com";

    if(mail($asunto, $mensaje, $cabeceras)){
        echo "se ha enviado un coorreo";
    }else{
        echo "error al enviar correo";
    }
}else{
    echo "error: correo no registrado den la base de datos";

}
?>