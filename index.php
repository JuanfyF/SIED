<?php

require "conexion.php";
session_start();

if ($_POST) {
    $usuario = $_POST['user'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT `id`, `usuario`, `password`, `nombre`, `tipo_usuario` FROM `usuarios` WHERE usuario=?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $num = $resultado->num_rows;

    if ($num > 0) {
        $row = $resultado->fetch_assoc();
        $password_bd = $row['password'];

        if (password_verify($password, $password_bd)) {
            session_regenerate_id(true);
            $_SESSION['id'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['tipo_usuario'] = $row['tipo_usuario'];

            header("Location: principal.php");
            exit;
        } else {
            echo '<script>alert("No coincide la contraseña");</script>';
        }
    } else {
        echo '<script>alert("El usuario no existe");</script>';
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistema de Inventario - GAD Cantonal Guaranda" />
    <title>SIED — Iniciar Sesión</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>

    <!-- Styles -->
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/sied-design.css" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #1E3A5F 0%, #152A45 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 600px;
            height: 600px;
            background: #C75B39;
            opacity: 0.08;
            border-radius: 50%;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 500px;
            height: 500px;
            background: #E8B84B;
            opacity: 0.06;
            border-radius: 50%;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-brand h1 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 0.25rem;
        }

        .login-brand .subtitle {
            font-family: var(--font-body);
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.15em;
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .login-card .card-header {
            background: transparent;
            border-bottom: 3px solid #C75B39;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .login-card .card-header h3 {
            font-family: var(--font-display);
            font-weight: 600;
            color: #1E3A5F;
            margin: 0;
            font-size: 1.25rem;
        }

        .login-card .card-body {
            padding: 2rem;
        }

        .login-card .form-floating {
            margin-bottom: 1rem;
        }

        .login-card .form-control {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 1rem;
            font-size: 0.95rem;
        }

        .login-card .form-control:focus {
            border-color: #1E3A5F;
            box-shadow: 0 0 0 3px rgba(30, 58, 95, 0.15);
        }

        .login-card .btn-primary {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            background: #C75B39;
            border: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .login-card .btn-primary:hover {
            background: #A84A2D;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(199, 91, 57, 0.3);
        }

        .login-card .card-footer {
            background: #F5F3F0;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            text-align: center;
        }

        .login-card .card-footer a {
            color: #1E3A5F;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .login-card .card-footer a:hover {
            color: #C75B39;
        }

        .login-mountain {
            width: 100%;
            height: 50px;
            opacity: 0.15;
        }

        @media (max-width: 576px) {
            .login-brand h1 {
                font-size: 2rem;
            }
            .login-card .card-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-brand">
            <h1>SIED</h1>
            <div class="subtitle">Sistema de Inventario</div>
        </div>

        <div class="login-card">
            <div class="card-header">
                <h3>Inicio de Sesión</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-floating mb-3">
                        <input class="form-control" id="inputUser" type="text" placeholder="Usuario" name="user" autofocus />
                        <label for="inputUser"><i class="fas fa-user me-2"></i>Usuario</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input class="form-control" id="inputPassword" type="password" placeholder="Contraseña" name="password" />
                        <label for="inputPassword"><i class="fas fa-lock me-2"></i>Contraseña</label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Acceder
                    </button>
                </form>
            </div>
            <div class="card-footer">
                <a href="#" id="liveToastBtn">¿Olvidaste tu contraseña?</a>
            </div>
        </div>

        <!-- Mountain Silhouette -->
        <svg class="login-mountain" viewBox="0 0 400 50" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-top: 2rem;">
            <path d="M0 50 L50 20 L80 30 L120 8 L160 25 L200 5 L240 22 L280 12 L320 28 L360 15 L400 50 Z" fill="white"/>
        </svg>

        <div style="text-align: center; margin-top: 1rem; color: rgba(255,255,255,0.3); font-size: 0.75rem;">
            GAD Cantonal Guaranda &copy; 2022
        </div>
    </div>

    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">SIED</strong>
                <small>Ahora</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                La función aún no está disponible.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script>
        var toastTrigger = document.getElementById('liveToastBtn')
        var toastLiveExample = document.getElementById('liveToast')
        if (toastTrigger) {
            toastTrigger.addEventListener('click', function() {
                var toast = new bootstrap.Toast(toastLiveExample)
                toast.show()
            })
        }
    </script>
</body>

</html>
