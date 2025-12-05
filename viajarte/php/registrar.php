<?php
session_start();
include "conexion.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $pass = sha1($_POST['pass']); 
    $telefono = $_POST['telefono'];
    $pais = $_POST['pais'];
    $check = $con->query("SELECT idUsuario FROM usuarios WHERE email = '$email'");
    if($check->num_rows > 0){
        header("Location: ../registro.php?error=existe");
        exit();
    }
    $sql = "INSERT INTO usuarios (nombre, apellido, email, contraseña, telefono, pais_residencia) 
            VALUES ('$nombre', '$apellido', '$email', '$pass', '$telefono', '$pais')";
    if ($con->query($sql) === TRUE) {
        header("Location: ../login.php?mensaje=registrado");
        exit();
    } else {
        header("Location: ../registro.php?error=db");
        exit();
    }
} else {
    header("Location: ../registro.php");
    exit();
}
?>