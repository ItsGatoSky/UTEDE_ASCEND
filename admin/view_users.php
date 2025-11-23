<?php
include("../inc/auth.php");
if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
include("../inc/db_connect.php");

$error = '';
$success = false;

// Handle role change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['new_role'];
    
    if (empty($user_id) || !in_array($new_role, ['admin', 'student'])) {
        $error = "Datos inválidos.";
    } else {
        $sql = "UPDATE Users SET role = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $new_role, $user_id);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Error al actualizar el rol: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    // Don't allow deleting current user
    if ($user_id != $_SESSION['user_id']) {
        $sql = "DELETE FROM Users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            header("Location: view_users.php");
            exit();
        }
        $stmt->close();
    } else {
        $error = "No puedes eliminar tu propia cuenta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <?php include("../inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-users"></i>
                Gestión de Usuarios
            </h1>
        </nav>
        
    <div class="page-content">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                    <strong>¡Éxito!</strong> Rol actualizado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="mb-4 d-flex gap-2">
                <a href="add_user.php" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Agregar Nuevo Usuario
                </a>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">
                        <i class="fas fa-list me-2"></i>Lista de Usuarios Registrados
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-id-card me-2"></i>ID</th>
                                    <th><i class="fas fa-user me-2"></i>Usuario</th>
                                    <th><i class="fas fa-badge me-2"></i>Rol</th>
                                    <th><i class="fas fa-calendar me-2"></i>Fecha Creación</th>
                                    <th><i class="fas fa-cog me-2"></i>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $conn->query("SELECT id, username, role, created_at FROM Users ORDER BY username ASC");
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = htmlspecialchars($row['id']);
                                        $username = htmlspecialchars($row['username']);
                                        $role = htmlspecialchars($row['role']);
                                        $created = htmlspecialchars($row['created_at'] ?? 'N/A');
                                        
                                        $role_badge = ($role === 'admin') ? 'bg-danger' : 'bg-info';
                                        $role_icon = ($role === 'admin') ? 'fa-user-tie' : 'fa-student';
                                        $role_text = ($role === 'admin') ? 'Administrador' : 'Estudiante';
                                        
                                        echo "<tr>
                                                <td><strong>#{$id}</strong></td>
                                                <td><i class='fas fa-user me-2' style='color: var(--primary-color);'></i>{$username}</td>
                                                <td><span class='badge {$role_badge}'><i class='fas {$role_icon} me-1'></i>{$role_text}</span></td>
                                                <td>{$created}</td>
                                                <td>
                                                    <button class='btn btn-sm btn-outline-warning' data-bs-toggle='modal' data-bs-target='#roleModal' onclick='setUserRole({$id}, \"{$username}\", \"{$role}\")' title='Cambiar rol'>
                                                        <i class='fas fa-edit'></i> Editar
                                                    </button>";
                                        if ($id != $_SESSION['user_id']) {
                                            echo "<a href='?delete={$id}' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('¿Estás seguro?')\" title='Eliminar usuario'>
                                                    <i class='fas fa-trash'></i> Eliminar
                                                </a>";
                                        }
                                        echo "</td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center text-muted py-4'><i class='fas fa-inbox me-2'></i>No hay usuarios registrados</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para cambiar rol -->
    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-user-cog" style="margin-right: 8px;"></i>Cambiar Rol
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="change_role" value="1">
                        <input type="hidden" id="user_id" name="user_id">
                        
                        <p class="mb-3">
                            <strong>Usuario:</strong> <span id="username_display"></span>
                        </p>
                        <p class="mb-3">
                            <strong>Rol Actual:</strong> <span id="current_role_display" class="badge"></span>
                        </p>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-id-badge" style="margin-right: 8px;"></i>Nuevo Rol
                            </label>
                            <select name="new_role" class="form-select" required>
                                <option value="">-- Selecciona el nuevo rol --</option>
                                <option value="student">Estudiante</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setUserRole(userId, username, currentRole) {
            document.getElementById('user_id').value = userId;
            document.getElementById('username_display').textContent = username;
            
            const roleBadge = document.getElementById('current_role_display');
            roleBadge.textContent = currentRole === 'admin' ? 'Administrador' : 'Estudiante';
            roleBadge.className = 'badge ' + (currentRole === 'admin' ? 'bg-danger' : 'bg-info');
        }
    </script>
</body>
</html>
