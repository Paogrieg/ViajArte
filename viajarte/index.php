<?php
session_start();
include "./php/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ViajArte - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./CSS/styles.css">

    <style>
        body {
            background-color: #f0fdf4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .hero-section {
            position: relative;
            width: 100%;
            min-height: 60vh;
            border-radius: 30px;
            overflow: hidden;
            background: url('https://images.unsplash.com/photo-1544144433-d50aff500b91?q=80&w=1600&auto=format&fit=crop') center center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 3rem;
            padding: 20px;
        }

        /* --- TÍTULO PRINCIPAL --- */
        .main-title {
            text-align: center;
            font-weight: 900;
            font-size: clamp(1.8rem, 4vw, 3rem);
            margin-bottom: 3rem;
            text-transform: uppercase;
            padding: 0 15px;
        }

        .title-yellow {
            color: #facc15;
        }

        .title-blue {
            color: #105398;
        }

        /* --- TARJETAS DE VIAJE --- */
        .destination-card {
            padding: 0 !important;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border: none;
            transition: transform 0.3s ease;
            height: 100%;
            background: white;
            display: flex;
            flex-direction: column;
        }

        .destination-card:hover {
            transform: translateY(-5px);
        }

        .card-img-wrapper {
            width: 100%;
            height: 250px;
            position: relative;
            margin-left: 50px;
            padding: 0;
            /* Sin relleno */
        }

        /* La imagen debe cubrir todo el espacio disponible */
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            /* Elimina espacios fantasma debajo de la imagen */
        }

        .location-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 5px 12px;
            font-weight: 700;
            color: #105398;
            font-size: 0.85rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }

        .stars {
            color: #ffcc00;
            font-size: 0.8rem;
            margin: 3px 0;
        }

        .card-info-overlay {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 15px;
            margin: -50px 10px 15px 10px;
            position: relative;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 3;
        }
        #viajes{
            margin-left: 55px;
        }
    </style>
</head>

<body>
    <?php include "./php/navbar.php"; ?>

    <div class="container-fluid px-lg-5">

        <header class="principal-section text-white text-center py-5">
            <div class="container">
                <h1>Descubre tu próxima aventura</h1>
                <p class="lead">Explora destinos increíbles alrededor del mundo</p>

                <form action="index.php" method="GET" class="d-flex justify-content-center mt-4">
                    <input type="text" name="q" class="form-control w-50 me-2"
                        placeholder="Buscar destino, país o categoría..."
                        value="<?php echo isset($_GET['q']) ? $_GET['q'] : ''; ?>">
                    <button type="submit" class="btn btn-warning">Buscar</button>
                </form>
            </div>
        </header>

        <h1 class="main-title mt-5">
            <span class="title-yellow">LA MEJOR EXPERIENCIA DE VIAJE</span>
            <span class="title-blue">CON NOSOTROS</span>
        </h1>

        <div id="viajes" class="row mb-6 justify-content-center">
            <?php
            if (isset($_GET['q']) && !empty($_GET['q'])) {
                $busqueda = $con->real_escape_string($_GET['q']);
                $sql = "CALL BuscarViajes('$busqueda')";
            } else {
                // CONSULTA PRINCIPAL
                $sql = "SELECT v.idviaje, v.viaje, v.descripcion, v.precio, v.cupoDis, 
                               d.nombre as destino, d.pais, 
                               l.url_foto as imagen 
                        FROM viaje v 
                        INNER JOIN destino d ON v.iddestino = d.iddestino
                        LEFT JOIN lugares l ON d.nombre = l.nombre";
            }

            $res = $con->query($sql);

            if ($res && $res->num_rows > 0):
                while ($row = $res->fetch_assoc()):
                    $nombreArchivo = $row['imagen'] ?? '';
                    $rutaLocal = $nombreArchivo;
                    if (!empty($nombreArchivo) && file_exists($rutaLocal)) {
                        $imagenFinal = $rutaLocal;
                    } else {
                        $imagenFinal = "https://source.unsplash.com/400x500/?travel," . urlencode($row['pais']);
                    }
                    ?>
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">
                        <div class="destination-card card h-100">
                            <div class="card-img-wrapper">
                                <div class="location-badge">
                                    <i class="fa-solid fa-location-dot"></i> <?php echo $row['pais']; ?>
                                </div>
                                <img src="<?php echo $imagenFinal; ?>" class="card-img-top"
                                    alt="<?php echo $row['destino']; ?>">
                            </div>
                            <div class="card-info-overlay">
                                <h5 class="fw-bold text-dark mb-1 text-truncate"><?php echo $row['destino']; ?></h5>
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                    <span class="text-primary fw-bold"
                                        style="font-size: 1.1rem;">$<?php echo number_format($row['precio']); ?></span>
                                    <small class="text-muted" style="font-size: 0.8rem;">Cupos:
                                        <?php echo $row['cupoDis']; ?></small>
                                </div>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <form action="php/procesar_reserva.php" method="POST">
                                        <input type="hidden" name="id_viaje" value="<?php echo $row['idviaje']; ?>">
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="personas" class="form-control" placeholder="Pers." min="1"
                                                max="<?php echo $row['cupoDis']; ?>" required style="text-align: center;">
                                            <button class="btn btn-primary fw-bold" type="submit">Reservar</button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold">
                                        Inicia sesión para reservar
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                echo "<div class='alert alert-warning w-100 text-center'>No se encontraron viajes.</div>";
            endif;
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>