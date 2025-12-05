<?php
session_start();
include "conexion.php";
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM viaje WHERE idviaje = '$id'";
    if ($con->query($sql) === TRUE) {
        header("Location: ../admin.php?mensaje=borrado");
    } else {
        echo "<script>alert('No se puede borrar este viaje porque tiene reservas asociadas.'); window.location.href='../admin.php';</script>";
    }
}
?>