<?php
include("../inc/auth.php");
if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <?php include("../inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-sliders-h"></i>
                Panel de Administrador
            </h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo substr(htmlspecialchars($_SESSION['username']), 0, 1); ?>
                </div>
                <span style="color: var(--white);">
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
            </div>
        </nav>
        
        <div class="page-content">
            <div class="mb-4">
                <h2 style="font-size: 2.5rem; font-weight: 800; color: var(--text-primary); margin-bottom: 10px;">
                    <i class="fas fa-hand-peace"></i> Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </h2>
                <p class="text-muted" style="font-size: 16px;">
                    Desde tu panel puedes gestionar usuarios y realizar tareas administrativas del sistema.
                </p>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card">
                        <a href="add_user.php">
                            <i class="fas fa-user-plus"></i>
                            <h3>Agregar Usuario</h3>
                            <p>Registra nuevos usuarios en el sistema con roles específicos.</p>
                            <span class="btn btn-primary" style="font-size: 12px;">
                                Crear Nuevo
                            </span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card">
                        <a href="view_users.php">
                            <i class="fas fa-users-cog"></i>
                            <h3>Gestionar Usuarios</h3>
                            <p>Visualiza, edita o elimina usuarios registrados en el sistema.</p>
                            <span class="btn btn-primary" style="font-size: 12px;">
                                Ver Usuarios
                            </span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card" style="opacity: 0.7; pointer-events: none;">
                        <i class="fas fa-chart-pie"></i>
                        <h3>Estadísticas</h3>
                        <p>Consulta reportes y estadísticas detalladas del sistema.</p>
                        <span class="btn btn-primary disabled" style="font-size: 12px;">
                            Próximamente
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row g-4 mt-5">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-users" style="font-size: 32px; color: var(--primary-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Total de Usuarios</h6>
                            <h3 style="color: var(--primary-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-user-tie" style="font-size: 32px; color: var(--danger-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Administradores</h6>
                            <h3 style="color: var(--danger-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-student" style="font-size: 32px; color: var(--info-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Estudiantes</h6>
                            <h3 style="color: var(--info-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-clock" style="font-size: 32px; color: var(--warning-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">En Línea</h6>
                            <h3 style="color: var(--warning-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
