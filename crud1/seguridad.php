<?php
//inciamos sesion para que sesion para que se encuentre en la sesion creada
session_start();
//recibimos el codigo para verificamos si el codigo es el correcto
if($_SESSION['codigo'] != 'abc123'){
    header('location: login.php');
}