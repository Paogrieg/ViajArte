<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Alumni+Sans+SC:ital,wght@0,100..900;1,100..900&family=BBH+Sans+Bogle&family=Bebas+Neue&family=Doto:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">

<style>
    .navbar-viajarte {
        background-color: #f0fdf4;
        ç position: sticky;
    }

    img {
        width: 250px;
        height: 100px;
        margin-left: -50px;
        margin-top: -20px;
    }

    .nav-pill-btn {
        position: sticky;
        border-radius: 50px;
        padding: 10px 25px;
        margin-left: 10px;
        font-weight: 400;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        font-family: "BBH Sans Bogle", sans-serif;
    }

    .nav-pill-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        color: white;
    }

    .btn-blue {
        background-color: #105398;
        color: white !important;
    }

    .btn-blue:hover {
        background-color: #0d427a;
    }

    .btn-yellow {
        background-color: #facc15;
        color: white !important;
    }

    .btn-yellow:hover {
        background-color: #eab308;
    }

    .btn-red {
        background-color: #dc3545;
        color: white !important;
    }

    @media (max-width: 991px) {
        .nav-pill-btn {
            margin: 5px 0;
            width: 100%;
            justify-content: center;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-viajarte">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="./IMG/Viajarte_logo.webp" alt="Logo" class="card-img" loading="lazy">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-pill-btn btn-blue" href="index.php">
                        <i class="fa-solid fa-house"></i> Viajes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-pill-btn btn-yellow" href="admin.php?q=">
                        <i class="fa-solid fa-plane-departure"></i> Admin
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a class="nav-pill-btn btn-yellow" href="perfil.php">
                            <i class="fa-solid fa-user"></i> Mi Perfil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-pill-btn btn-red" href="php/logout.php">
                            <i class="fa-solid fa-right-from-bracket"></i> Salir
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-pill-btn btn-yellow" href="login.php">
                            <i class="fa-solid fa-key"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-pill-btn btn-yellow" href="registro.php">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign Up
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>