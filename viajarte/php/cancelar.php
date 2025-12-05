<?php
session_start();
include "conexion.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
if (isset($_GET['id'])) {
    $idReserva = $_GET['id'];
    $idUsuario = $_SESSION['user_id'];
    $sql = "UPDATE reservaciones SET estado_reserva = 'Cancelada' WHERE idreserva = '$idReserva' AND idUsuario = '$idUsuario'";
    if ($con->query($sql) === TRUE) {
        header("Location: ../perfil.php?mensaje=cancelado");
        exit();
    } else {
        echo "Error al cancelar: " . $con->error;
    }
} else {
    header("Location: ../perfil.php");
    exit();
}
?>
<td>
    <?php if($row['estado_reserva'] != 'Cancelada'): ?>
        <a href="php/cancelar.php?id=<?php echo $row['idreserva']; ?>" 
           class="btn btn-sm btn-outline-danger"
           onclick="return confirm('¿Estás seguro de que deseas cancelar esta reserva? Esta acción liberará tus lugares.');">
           <i class="fa-solid fa-trash"></i> Cancelar
        </a>
    <?php else: ?>
        <span class="text-muted" style="font-size: 0.8rem;">Cancelada el <?php echo date('d/m/Y', strtotime($row['fReseva'])); ?></span>
    <?php endif; ?>
</td>