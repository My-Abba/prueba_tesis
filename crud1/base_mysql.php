<?php

// base_mysql.php
// Librería: conexión y funciones básicas (sin llamadas de prueba aquí)
// NOTA: No modifiqué la lógica ni añadí validaciones, solo comentarios explicativos.

$cnx = ''; // variable global que guardará la conexión mysqli

/**
 * conectar()
 * Abre la conexión con la base de datos y asigna el objeto mysqli a $cnx.
 * Ajusta los parámetros ('host','usuario','password','basedatos', puerto) si es necesario.
 */
function conectar()
{
    global $cnx;
    $cnx = mysqli_connect('localhost', 'root', '1234567', 'pit5', 3306);
}

/**
 * desconectar()
 * Cierra la conexión almacenada en $cnx.
 * Llamar al finalizar las operaciones con la base de datos.
 */
function desconectar()
{
    global $cnx;
    $w = mysqli_close($cnx);
    return $w; 
}

/**
 * consultar($sql)
 * Ejecuta una consulta SELECT (u otra que devuelva filas) usando la conexión $cnx.
 * Recibe la sentencia SQL en $sql y devuelve un array asociativo con todas las filas.
 * IMPORTANTE: aquí no se realizan comprobaciones, se asume que $sql es válido y que conectar() fue llamado.
 */
function consultar($s)
{
    conectar();
    global $cnx;
    $bolsa = mysqli_query($cnx, $s);
    $datosx = mysqli_fetch_all($bolsa, MYSQLI_ASSOC);
    desconectar();
    return($datosx);
}

/**
 * ejecutar($sql)
 * Ejecuta una sentencia SQL (INSERT, UPDATE, DELETE, etc.).
 * Devuelve el resultado directo de mysqli_query (true/false o objeto según el tipo de consulta).
 */
function ejecutar($s)
{
    global $cnx;
    conectar();
    $exito = mysqli_query($cnx, $s);
    desconectar();
    return $exito;
}
