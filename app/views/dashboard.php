<?php
// No iniciar sesión aquí, ya se inició en index.php
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .nav-link {
            color: white;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar p-3">
                <h4 class="text-center mb-4">
                    <i class="fas fa-user-circle"></i><br>
                    <?php echo $_SESSION['user_nombre']; ?>
                </h4>
                <hr>
                <div class="nav flex-column">
                    <a class="nav-link" href="#"><i class="fas fa-home"></i> Dashboard</a>
                    <a class="nav-link" href="#"><i class="fas fa-user"></i> Mi Perfil</a>
                    <?php if($_SESSION['user_rol'] == 'admin'): ?>
                        <a class="nav-link" href="#"><i class="fas fa-users"></i> Usuarios</a>
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Configuración</a>
                    <?php endif; ?>
                    <a class="nav-link" href="index.php?action=logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                </div>
            </div>
            
            <div class="col-md-9 col-lg-10 p-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5>Bienvenido, <?php echo $_SESSION['user_nombre']; ?></h5>
                    </div>
                    <div class="card-body">
                        <h6>Información del Usuario</h6>
                        <table class="table">
                            <tr>
                                <td><strong>Nombre:</strong></td>
                                <td><?php echo $_SESSION['user_nombre']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?php echo $_SESSION['user_email']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Rol:</strong></td>
                                <td>
                                    <span class="badge <?php echo $_SESSION['user_rol'] == 'admin' ? 'bg-danger' : 'bg-info'; ?>">
                                        <?php echo $_SESSION['user_rol']; ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>