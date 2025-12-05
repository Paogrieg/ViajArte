<?php
session_start();
include "./php/conexion.php";

// 1. SEGURIDAD: Si no hay login, mandar al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$idUsuario = $_SESSION['user_id'];

// 2. Obtener datos del usuario para la tarjeta de presentación
$queryUser = $con->query("SELECT * FROM usuarios WHERE idUsuario = '$idUsuario'");
$userData = $queryUser->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mi Perfil - ViajArte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0fdf4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .profile-header {
            background: linear-gradient(135deg, #002b5c 0%, #001a35 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom: 5px solid #ffcc00;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: #ffcc00;
            color: #002b5c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            margin: 0 auto 1rem;
            border: 4px solid white;
        }

        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-custom thead {
            background-color: #105398;
            color: white;
        }

        .status-badge {
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <?php include "./php/navbar.php"; ?>
    <div class="profile-header text-center">
        <div class="container">
            <div class="user-avatar">
                <?php echo strtoupper(substr($userData['nombre'], 0, 1)); ?>
            </div>
            <h2 class="fw-bold"><?php echo $userData['nombre'] . " " . $userData['apellido']; ?></h2>
            <p class="mb-0"><i class="fa-solid fa-envelope"></i> <?php echo $userData['email']; ?> | <i
                    class="fa-solid fa-location-dot"></i> <?php echo $userData['pais_residencia']; ?></p>
        </div>
    </div>

    <div class="container mb-5">
        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'cancelado'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check"></i> <strong>¡Listo!</strong> La reserva ha sido cancelada y los cupos
                fueron liberados.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary"><i class="fa-solid fa-ticket"></i> Historial de
                            Reservaciones</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Fecha Reserva</th>
                                        <th>Viaje</th>
                                        <th>Personas</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT r.idreserva, r.fReseva, r.personas, r.total, r.estado_reserva, v.viaje 
                                            FROM reservaciones r
                                            INNER JOIN viaje v ON r.idviaje = v.idviaje
                                            WHERE r.idUsuario = '$idUsuario'
                                            ORDER BY r.fReseva DESC";

                                    $res = $con->query($sql);

                                    if ($res && $res->num_rows > 0):
                                        while ($row = $res->fetch_assoc()):
                                            // Lógica de colores para el estado
                                            $estadoClass = "bg-secondary";
                                            $icono = "fa-clock";

                                            if ($row['estado_reserva'] == 'Confirmada') {
                                                $estadoClass = "bg-success";
                                                $icono = "fa-check";
                                            }
                                            if ($row['estado_reserva'] == 'Pendiente') {
                                                $estadoClass = "bg-warning text-dark";
                                                $icono = "fa-hourglass-half";
                                            }
                                            if ($row['estado_reserva'] == 'Cancelada') {
                                                $estadoClass = "bg-danger";
                                                $icono = "fa-ban";
                                            }
                                            ?>
                                            <tr>
                                                <td class="ps-4"><?php echo date('d/m/Y', strtotime($row['fReseva'])); ?></td>
                                                <td class="fw-bold text-primary"><?php echo $row['viaje']; ?></td>
                                                <td><i class="fa-solid fa-users"></i> <?php echo $row['personas']; ?></td>
                                                <td class="fw-bold">$<?php echo number_format($row['total']); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $estadoClass; ?> status-badge">
                                                        <i class="fa-solid <?php echo $icono; ?>"></i>
                                                        <?php echo $row['estado_reserva']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($row['estado_reserva'] != 'Cancelada'): ?>

                                                        <a href="php/cancelar.php?id=<?php echo $row['idreserva']; ?>"
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('¿Estás seguro de que deseas cancelar esta reserva? Esta acción liberará tus lugares.');">
                                                            <i class="fa-solid fa-trash"></i> Cancelar
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">--</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php
                                        endwhile;
                                    else:
                                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'><h4>Aún no tienes viajes reservados.</h4><a href='index.php' class='btn btn-primary mt-2'>Ir al Catálogo</a></td></tr>";
                                    endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
</body>

</html>