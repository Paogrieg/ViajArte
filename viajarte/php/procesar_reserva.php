<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idUsuario = $_SESSION['user_id'];
    $idViaje = $_POST['id_viaje'];
    $personas = $_POST['personas'];
    if($personas < 1) {
        echo "<script>alert('Debes reservar al menos 1 persona'); window.history.back();</script>";
        exit();
    }
    $sql = "CALL InsertarReservacion($personas, $idUsuario, $idViaje)";
    if ($con->query($sql) === TRUE) {
        echo "<script>
            alert('¡Reserva Exitosa! Se ha registrado tu viaje.');
            window.location.href = '../perfil.php';
        </script>";
    } else {
        $error = $con->error;
        echo "<script>
            alert('Error al reservar: $error');
            window.history.back();
        </script>";
    }
}
?>