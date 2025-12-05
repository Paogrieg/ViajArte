<?php
session_start();
include "conexion.php";

// Verificar admin
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $viaje = $_POST['viaje'];
    $iddestino = $_POST['iddestino'];
    $precio = $_POST['precio'];
    $cupo = $_POST['cupo'];
    $desc = $_POST['descripcion'];
    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];
    $img = $_POST['imagen'];
    $sqlViaje = "INSERT INTO viaje (viaje, descripcion, precio, inicio, fin, cupoDis, iddestino) 
                 VALUES ('$viaje', '$desc', '$precio', '$inicio', '$fin', '$cupo', '$iddestino')";

    try {
        if ($con->query($sqlViaje) === TRUE) {
            if (!empty($img)) {
                $sqlDestino = "UPDATE destino SET imagen = '$img' WHERE iddestino = '$iddestino'";
                
                try {
                    $con->query($sqlDestino);
                } catch (mysqli_sql_exception $e) {
                    if (strpos($e->getMessage(), "Unknown column 'imagen'") !== false) {
                        $con->query("ALTER TABLE destino ADD imagen VARCHAR(255)");
                        $con->query($sqlDestino); // Reintentamos
                    }
                }
            }

            header("Location: ../admin.php?mensaje=agregado");
            exit();
        }
    } catch (mysqli_sql_exception $e) {
        echo "Error al guardar el viaje: " . $e->getMessage();
    }
}
?>