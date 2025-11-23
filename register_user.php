<?php
include("inc/db_connect.php");

$success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = "student"; // Solo estudiantes pueden registrarse

    if (empty($username)) {
        $error = "El usuario es requerido.";
    } else {
        $sql = "INSERT INTO Users (username, password, role) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $error = "Error en la base de datos: " . $conn->error;
        } else {
            $stmt->bind_param("sss", $username, $password, $role);
            if ($stmt->execute()) {
                $success = true;
            } else {
                if ($conn->errno == 1062) {
                    $error = "El usuario ya existe.";
                } else {
                    $error = "Error al registrar usuario: " . $conn->error;
                }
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
    <title>Registro de Usuario | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/UTEDE_ASCEND/css/main.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2><i class="fas fa-user-plus" style="margin-right: 8px;"></i>Registro de Usuario</h2>
                <p>Crea tu cuenta en UTEDE Ascend</p>
            </div>

            <div class="auth-body">
                <?php if ($success): ?>
                    <div class="alert alert-success mb-15" role="alert">
                        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                        <strong>¡Éxito!</strong> Tu cuenta ha sido registrada.
                        <a href="login.php" class="alert-link fw-bold">Inicia sesión aquí</a>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger mb-15" role="alert">
                        <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (!$success): ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user" style="margin-right: 8px;"></i>Usuario
                        </label>
                        <input type="text" name="username" class="form-control" placeholder="Ej: juan_perez" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                        <small class="text-muted">Mínimo 3 caracteres, sin espacios</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock" style="margin-right: 8px;"></i>Contraseña
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="Ingresa una contraseña segura" required>
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-20">
                        <i class="fas fa-user-check" style="margin-right: 8px;"></i>Registrarse
                    </button>
                </form>

                <div class="auth-link">
                    ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
