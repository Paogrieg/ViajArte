<<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$error_msg = "";
if (isset($_GET['error']) && $_GET['error'] == 'invalid') {
    $error_msg = "Correo o contraseña incorrectos.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - ViajArte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #002b5c 0%, #001a35 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: #F4FFF8;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-top: 6px solid #ffcc00;
            text-align: center;
        }

        .brand-icon {
            font-size: 4rem;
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
            font-size: 0.9rem;
        }

        .custom-input {
            background-color: #f8f9fa;
            border: 2px solid #145C9E;
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            margin-bottom: 20px;
        }
        
        .custom-input:focus {
            background-color: #fff;
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            margin-bottom: 25px;
        }

        .forgot-link {
            color: #003366;
            text-decoration: none;
            font-weight: 700;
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
        }

        .btn-custom:hover {
            background-color: #e6b800;
            transform: translateY(-2px);
        }

        .login-footer {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .login-footer a {
            color: #003366;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-icon">
            <img src="./IMG/Viajarte_logo.webp" alt="Logo" class="card-img" loading="lazy">
        </div>
        <p class="brand-subtitle">Tu próxima aventura comienza aquí.</p>

        <?php if($error_msg != ""): ?>
            <div class="alert alert-danger p-2 mb-3" role="alert" style="font-size: 0.9rem;">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="php/auth.php" method="POST">
            
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control custom-input" placeholder="ej. viajero@correo.com" required>

            <label class="form-label">Contraseña</label>
            <input type="password" name="pass" class="form-control custom-input" placeholder="••••••••" required>

            <div class="options-row">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label text-muted" for="rememberMe">
                        Recuérdame
                    </label>
                </div>
                <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn btn-custom">Comenzar el Viaje</button>

        </form>

        <div class="login-footer">
            ¿Aún no tienes cuenta? <a href="registro.php">Regístrate ahora</a>
        </div>
    </div>

</body>
</html>