<?php
session_start();
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = sha1($_POST['pass']); 

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND contraseña = '$pass'";
    $res = $con->query($sql);

    if ($res && $res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        $_SESSION['user_id'] = $fila['idUsuario'];
        $_SESSION['user_name'] = $fila['nombre'];
        header("Location: ../index.php");
        exit();
    } else {
        header("Location: ../login.php?error=invalid");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>