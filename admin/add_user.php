<?php
include("../inc/auth.php");
if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
include("../inc/db_connect.php");

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? 'DefaultPass123';
    $role = $_POST['role'] ?? 'student';

    if (empty($username)) {
        $message = 'El usuario es requerido.';
        $message_type = 'danger';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO Users (username, password, role) VALUES (?, ?, ?)');
        
        if ($stmt) {
            $stmt->bind_param('sss', $username, $hash, $role);
            if ($stmt->execute()) {
                $message = '✅ Usuario creado correctamente.';
                $message_type = 'success';
            } else {
                if ($conn->errno == 1062) {
                    $message = 'El usuario ya existe.';
                } else {
                    $message = 'Error: ' . $conn->error;
                }
                $message_type = 'danger';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Usuario | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <?php include("../inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-user-plus"></i>
                Agregar Nuevo Usuario
            </h1>
        </nav>
        
        <div class="page-content">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?> mb-4" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title m-0">
                                <i class="fas fa-info-circle me-2"></i>Información del Usuario
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user me-2"></i>Usuario
                                    </label>
                                    <input type="text" name="username" class="form-control" placeholder="Ej: juan_perez" required>
                                    <small class="text-muted">Identificador único para el acceso</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-lock me-2"></i>Contraseña (Opcional)
                                    </label>
                                    <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para usar contraseña default">
                                    <small class="text-muted">Si no especificas, usará: DefaultPass123</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-id-badge me-2"></i>Rol
                                    </label>
                                    <select name="role" class="form-select" required>
                                        <option value="">-- Selecciona un rol --</option>
                                        <option value="student">Estudiante</option>
                                        <option value="admin">Administrador</option>
                                    </select>
                                </div>

                                <div class="d-flex gap-3 mt-4">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="fas fa-save me-2"></i>Crear Usuario
                                    </button>
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Volver
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>