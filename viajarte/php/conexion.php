<?php
$server = "localhost";
$port = "3306";
$user = "root";
$password = "";
$database = "viajarte1";
$con = new mysqli($server, $user, $password, $database);
if ($con->connect_error) {
    die("No se puede conectar a la base de datos" );
}
?>