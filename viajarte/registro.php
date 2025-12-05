<?php
session_start();

$mensaje = "";
$tipo_alerta = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'existe') {
        $mensaje = "Error: Ese correo electrónico ya está registrado.";
        $tipo_alerta = "warning";
    } elseif ($_GET['error'] == 'db') {
        $mensaje = "Error en el sistema. Intenta más tarde.";
        $tipo_alerta = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro - ViajArte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #002b5c 0%, #001a35 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }

        .register-card {
            background: #F4FFF8;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border-top: 6px solid #ffcc00;
            text-align: center;
        }

        .brand-icon {
            font-size: 3rem;
            color: #ffcc00;
            display: inline-block;
        }

        .brand-subtitle {
            color: #464646ff;
            font-size: 1rem;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 700;
            color: #333;
            text-align: left;
            display: block;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }

        .custom-input {
            background-color: #f8f9fa;
            border: 2px solid #145C9E;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .custom-input:focus {
            background-color: #fff;
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
        }

        .btn-custom {
            background-color: #ffcc00;
            color: #002b5c;
            font-weight: 800;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 1.1rem;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-custom:hover {
            background-color: #e6b800;
            transform: translateY(-2px);
        }

        .register-footer {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #666;
        }

        .register-footer a {
            color: #003366;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="register-card">
        <div class="brand-icon">
            <img src="./IMG/Viajarte_logo.webp" alt="Logo" class="card-img" loading="lazy">
        </div>
        <p class="brand-subtitle">Crea tu cuenta y empieza a explorar.</p>

        <?php if ($mensaje != ""): ?>
            <div class="alert alert-<?php echo $tipo_alerta; ?>" role="alert">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <form action="php/registrar.php" method="POST">

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control custom-input" placeholder="Tu nombre" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Apellido</label>
                    <input type="text" name="apellido" class="form-control custom-input" placeholder="Tus apellidos"
                        required>
                </div>
            </div>

            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control custom-input" placeholder="ej. viajero@correo.com"
                required>

            <label class="form-label">Contraseña</label>
            <input type="password" name="pass" class="form-control custom-input"
                placeholder="Crea una contraseña segura" required>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="number" name="telefono" class="form-control custom-input" placeholder="10 dígitos">
                </div>
                <div class="col-md-6">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control custom-input" placeholder="México, Perú...">
                </div>
            </div>

            <button type="submit" class="btn btn-custom">Registrarme</button>
        </form>

        <div class="register-footer">
            ¿Ya tienes una cuenta? <a href="login.php">Inicia Sesión</a>
        </div>
    </div>

</body>

</html>