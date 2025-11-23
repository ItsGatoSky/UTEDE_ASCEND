<?php
session_start();
include_once '../inc/db_connect.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /UTEDE_ASCEND/login.php");
    exit();
}

// Handle delete course
if (isset($_GET['delete'])) {
    $course_id = intval($_GET['delete']);
    $sql = "DELETE FROM Courses WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);
    if ($stmt->execute()) {
        $delete_success = true;
    }
    $stmt->close();
}

// Handle add course
$add_error = '';
$add_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $name = trim($_POST["course_name"]);
    $code = trim($_POST["course_code"]);
    $credits = intval($_POST["credits"]);
    $description = trim($_POST["description"]);
    $professor = trim($_POST["professor"]);

    if (empty($name) || empty($code) || empty($credits)) {
        $add_error = "Los campos nombre, código y créditos son requeridos.";
    } else {
        $sql = "INSERT INTO Courses (course_name, course_code, credits, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $add_error = "Error en la base de datos: " . $conn->error;
        } else {
            $stmt->bind_param("ssis", $name, $code, $credits, $description);
            if ($stmt->execute()) {
                $add_success = true;
            } else {
                if ($conn->errno == 1062) {
                    $add_error = "El código de curso ya existe.";
                } else {
                    $add_error = "Error al crear curso: " . $conn->error;
                }
            }
            $stmt->close();
        }
    }
}

// Get all courses
$courses = [];
$sql = "SELECT * FROM Courses ORDER BY course_code ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Materias - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/UTEDE_ASCEND/css/main.css">
    <style>
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
        .modal-header {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white;
        }
        .modal-header .btn-close {
            filter: invert(1);
        }
    </style>
</head>
<body>
    <?php include '../inc/sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            <h1 class="mb-30">
                <i class="fas fa-book" style="margin-right: 12px;"></i>Gestionar Materias
            </h1>

            <?php if (isset($delete_success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                    <strong>¡Éxito!</strong> Materia eliminada correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row mb-30">
                <div class="col-md-12">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                        <i class="fas fa-plus" style="margin-right: 8px;"></i>Añadir Nueva Materia
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="fas fa-list" style="margin-right: 8px;"></i>Listado de Materias
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($courses)): ?>
                        <p class="text-muted text-center">No hay materias registradas.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Créditos</th>
                                        <th>Profesor</th>
                                        <th>Descripción</th>
                                        <th style="width: 150px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($courses as $course): ?>
                                        <tr>
                                            <td>
                                                <span class="badge" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);">
                                                    <?php echo htmlspecialchars($course['course_code']); ?>
                                                </span>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($course['course_name']); ?></strong></td>
                                            <td><?php echo $course['credits']; ?></td>
                                            <td>N/A</td>
                                            <td><?php echo htmlspecialchars($course['description'] ?? '-'); ?></td>
                                            <td>
                                                <a href="edit_course.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para agregar materia -->
    <div class="modal fade" id="addCourseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle" style="margin-right: 8px;"></i>Añadir Nueva Materia
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <?php if (!empty($add_error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                                <?php echo htmlspecialchars($add_error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($add_success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                                <strong>¡Éxito!</strong> Materia agregada correctamente.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-book" style="margin-right: 8px;"></i>Nombre de la Materia
                            </label>
                            <input type="text" name="course_name" class="form-control" placeholder="Ej: Matemáticas Avanzadas" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-barcode" style="margin-right: 8px;"></i>Código
                            </label>
                            <input type="text" name="course_code" class="form-control" placeholder="Ej: MAT101" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-calculator" style="margin-right: 8px;"></i>Créditos
                            </label>
                            <input type="number" name="credits" class="form-control" min="1" max="6" placeholder="Ej: 4" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-user-tie" style="margin-right: 8px;"></i>Profesor
                            </label>
                            <input type="text" name="professor" class="form-control" placeholder="Nombre del profesor">
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-alt" style="margin-right: 8px;"></i>Descripción
                            </label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Descripción de la materia..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="add_course" class="btn btn-primary">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>Guardar Materia
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
