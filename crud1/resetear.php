<?php 
include 'base_mysql.php';
if(isset($_GET['token'])){
    $token = $_GET['token'];
    //buscar el usuario con el token y que no haya expirado 
    $sql = "SELECT * FROM usuarios WHERE token = '$token' and $token_expira > NOW()";
    $dato = consultar($sql);


    //verificamos que cexiste el token 
    if(count($dato)>0){
        //mostrar formulario de nueva contraseña
        ?>
        <form action="resetear.php" method="post">
            <input type="hidden" name="token" value="<?php echo $token ?>">
            nueva contraseña <br>
            <input type="password" name="nueva_clave"> <br><br>
            <input type="submit" value="cambiar contraseña">
        </form>
        <?php
    }else{
        echo"el enlace no es valido o a expirado. ";
    }
}else{
    echo "token no proporciando.";
}


?>