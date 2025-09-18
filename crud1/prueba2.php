<?php

//LIBRERIA CRUD
#Creamos una variable local ára la conexion que usaemos en todas la fucniones
$cnx = "";
#creamos la funcion de conexion
function conection()
{
    global $cnx;
    $cnx = mysqli_connect('localhost', 'root', '1234567', 'pit5', 3306);
    //var_dump($cnx);
}
#llamamos a la funcion
conection();


#Funcion de desconexion
function desconeccion()
{
    global $cnx;
    mysqli_close($cnx);
}


#Funcion de consulta
function consultar()
{
    conectar();
    global $cnx;
    $bolsa = mysqli_query($cnx, "select * from alumnos");

    //Creamos un array que almacene las filas de la tabla alumnos
    $datos = array();
    #Creamos el bucle que recorra fila por fila
    #usamos la funcion mysqli_f
    while ($f = mysqli_fetch_assoc($bolsa)) {
        $datos[] = $f;
    }
    desconectar();
    return($datos);

    //var_dump($datos);
}

#Funcion de Ejecutar
#esta funcoin puede eliminar, actualizar o insertar datos
#por lo que se le pediran argmuentos de entrada que seria la script sql
function ejecutar($sql = '')
{
    conectar();
    global $cnx;
    #creamos un variable que lamacene el scrip
    #usamos la funcion mysqli_query: ejecuta el scrip en la base de datos
    #pidiendo la base de datos y el script
    $exito = mysqli_query($cnx, $sql);
    desconectar();
}


#llamamos a las funciones
consultar();
