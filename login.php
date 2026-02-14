<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión - SIACSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f3f4f5fe, #192d64f7);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            border-radius: 50px;
            overflow: hidden;
        }

        .login-header {
            background: #043365;
            padding: 40px;
        }

        .login-header h4 {
            margin: 0;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-custom {
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #0d0d0e;
        }

        .logo {
            font-size: 50px;
        }
    </style>
</head>

<body>

<div class="col-md-4">
    <div class="card shadow-lg login-card">

        <div class="login-header text-center text-white">
            <div class="logo mb-2">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h4>Sistema SIACSS</h4>
            <small>Inicio de Sesión</small>
        </div>

        <div class="card-body p-4">

            <form action="validar_login.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Tipo de usuario</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-users"></i></span>
                        <select name="rol" class="form-control" required>
                            <option value="">-- Selecciona --</option>
                            <option value="Alumno">Alumno</option>
                            <option value="Asesor">Asesor</option>
                            <option value="Administrador">Administrador</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="correo" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-custom w-100">
                    <i class="fas fa-sign-in-alt"></i> Ingresar
                </button>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger mt-3 text-center">
                        Usuario o contraseña incorrectos
                    </div>
                <?php endif; ?>

            </form>

        </div>

    </div>
</div>

</body>
</html>
