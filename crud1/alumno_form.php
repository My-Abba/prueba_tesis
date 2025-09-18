<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo</title>
</head>
<body>
    <form action="alumno_agregar.php" method="post">
        paterno <br>
        <input type="text"  name="txtpaterno" require><br>
        materno <br>
        <input type="text" name="txtmaterno" require><br>
        nombre <br>
        <input type="text" name="txtnombre" require><br>
        numero documento <br>
        <input type="text" name="txtdocumento" maxlength="8" pattern="[0-9]{8,8}" require> <br>
        fecha nacimiento <br>
        <input type="date" name="txtnacimiento"> <br><br>

        <input type="submit" value="enviar"> <br><br>
        <input type="reset" value="limpiar">

        
    </form>
    
</body>
</html>