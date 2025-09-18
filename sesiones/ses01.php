<?php

//crear una sesion
session_start();
//muestra en pantalla el nombre de esa sesion
echo session_id();
//guardar datos dentro de la sesion
$_SESSION['curso'] = 'php fundamentos';
$_SESSION['turno'] = 'Noche';
$_SESSION['clase'] = 5;
?>
<br>
<a href="ses02.php">Siguiente2</a>
<br>
<a href="ses03.php">siguiente3</a>
<br>
<a href="ses04.php">siguietne4</a>
<br>
<a href="ses05.php">seguiente5</a>