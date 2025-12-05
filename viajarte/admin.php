<?php
session_start();
include "./php/conexion.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Verificacion
$id = $_SESSION['user_id'];
$checkAdmin = $con->query("SELECT rol FROM usuarios WHERE idUsuario = '$id'");
$userData = $checkAdmin->fetch_assoc();

if ($userData['rol'] != 'admin') {
    echo "<script>alert('Acceso denegado. No eres administrador.'); window.location.href='index.php';</script>";
    exit();
}

//CONSULTAS 
$totalUsuarios = $con->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$totalViajes = $con->query("SELECT COUNT(*) as total FROM viaje")->fetch_assoc()['total'];
$totalIngresos = $con->query("SELECT SUM(total) as total FROM reservaciones WHERE estado_reserva != 'Cancelada'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ViajArte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f0fdf4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-header {
            background: #105398; color: white; padding: 20px;
            border-bottom: 5px solid #facc15; margin-bottom: 30px;
        }
        .stat-card {
            border: none; border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            font-size: 2.5rem; opacity: 0.3; position: absolute; right: 20px; top: 20px;
        }
        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table-custom thead { background-color: #105398; color: white; }
        .btn-add-float {
            position: fixed; bottom: 30px; right: 30px;
            width: 60px; height: 60px; border-radius: 50%;
            background-color: #facc15; color: #105398;
            font-size: 24px; border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.3s;
            z-index: 1000;
        }
        .btn-add-float:hover { transform: scale(1.1); background-color: #eab308; }

    </style>
</head>
<body>
    <div class="admin-header d-flex justify-content-between align-items-center">
        <h2 class="m-0 fw-bold"><i class="fa-solid fa-gauge-high"></i> Dashboard</h2>
        <div>
            <span class="me-3">Hola, Admin</span>
            <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill">Ver Sitio Web</a>
            <a href="php/logout.php" class="btn btn-danger btn-sm rounded-pill ms-2">Salir</a>
        </div>
    </div>
    <div class="container pb-5">
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-white p-4">
                    <i class="fa-solid fa-users stat-icon text-primary"></i>
                    <h5 class="text-muted">Usuarios Totales</h5>
                    <h2 class="fw-bold text-primary"><?php echo $totalUsuarios; ?></h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-white p-4">
                    <i class="fa-solid fa-plane-departure stat-icon text-warning"></i>
                    <h5 class="text-muted">Viajes Activos</h5>
                    <h2 class="fw-bold text-warning"><?php echo $totalViajes; ?></h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-white p-4">
                    <i class="fa-solid fa-sack-dollar stat-icon text-success"></i>
                    <h5 class="text-muted">Ingresos Totales</h5>
                    <h2 class="fw-bold text-success">$<?php echo number_format($totalIngresos ?? 0); ?></h2>
                </div>
            </div>
        </div>
        <h4 class="mb-3 fw-bold text-primary">Gestionar Viajes</h4>
        <div class="table-responsive table-custom">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Viaje</th>
                        <th>Destino</th>
                        <th>Precio</th>
                        <th>Cupos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT v.*, d.nombre as destinoNombre FROM viaje v INNER JOIN destino d ON v.iddestino = d.iddestino";
                    $res = $con->query($sql);
                    while($row = $res->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $row['idviaje']; ?></td>
                        <td class="fw-bold"><?php echo $row['viaje']; ?></td>
                        <td><?php echo $row['destinoNombre']; ?></td>
                        <td>$<?php echo number_format($row['precio']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo ($row['cupoDis'] > 5) ? 'success' : 'danger'; ?>">
                                <?php echo $row['cupoDis']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="php/borrar_viaje.php?id=<?php echo $row['idviaje']; ?>" 
                               onclick="return confirm('¿Seguro que deseas eliminar este viaje?')"
                               class="btn btn-sm btn-outline-danger rounded-pill">
                               <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
    <button class="btn-add-float" data-bs-toggle="modal" data-bs-target="#addViajeModal">
        <i class="fa-solid fa-plus"></i>
    </button>
    <div class="modal fade" id="addViajeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Nuevo Viaje</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="php/agregar_viaje.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nombre del Viaje</label>
                            <input type="text" name="viaje" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Destino (ID)</label>
                            <select name="iddestino" class="form-select">
                                <?php
                                $destinos = $con->query("SELECT * FROM destino");
                                while($d = $destinos->fetch_assoc()){
                                    echo "<option value='".$d['iddestino']."'>".$d['nombre'].", ".$d['pais']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label>Precio</label>
                                <input type="number" name="precio" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label>Cupos</label>
                                <input type="number" name="cupo" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label>Inicio</label>
                                <input type="date" name="inicio" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label>Fin</label>
                                <input type="date" name="fin" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning fw-bold">Guardar Viaje</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>