<?php
session_start();
include_once '../inc/db_connect.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /UTEDE_ASCEND/login.php");
    exit();
}

$error = '';
$success = false;
$course = null;

// Get course id from URL
if (!isset($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$course_id = intval($_GET['id']);

// Get course details
$sql = "SELECT * FROM Courses WHERE course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

if (!$course) {
    header("Location: courses.php");
    exit();
}

// Handle update course
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["course_name"]);
    $code = trim($_POST["course_code"]);
    $credits = intval($_POST["credits"]);
    $description = trim($_POST["description"]);

    if (empty($name) || empty($code) || empty($credits)) {
        $error = "Los campos nombre, código y créditos son requeridos.";
    } else {
        $sql = "UPDATE Courses SET course_name = ?, course_code = ?, credits = ?, description = ? WHERE course_id = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $error = "Error en la base de datos: " . $conn->error;
        } else {
            $stmt->bind_param("sssii", $name, $code, $credits, $description, $course_id);
            if ($stmt->execute()) {
                $success = true;
                // Refresh course data
                $sql = "SELECT * FROM Courses WHERE course_id = ?";
                $stmt2 = $conn->prepare($sql);
                $stmt2->bind_param("i", $course_id);
                $stmt2->execute();
                $result = $stmt2->get_result();
                $course = $result->fetch_assoc();
                $stmt2->close();
            } else {
                if ($conn->errno == 1062) {
                    $error = "El código de curso ya existe.";
                } else {
                    $error = "Error al actualizar curso: " . $conn->error;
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
    <title>Editar Materia - Admin</title>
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
    </style>
</head>
<body>
    <?php include '../inc/sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            <div class="mb-30">
                <a href="courses.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>Volver
                </a>
            </div>

            <h1 class="mb-30">
                <i class="fas fa-edit" style="margin-right: 12px;"></i>Editar Materia
            </h1>

            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="fas fa-book" style="margin-right: 8px;"></i><?php echo htmlspecialchars($course['course_name']); ?>
                    </h5>
                </div>
                <div class="card-body">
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
                            <strong>¡Éxito!</strong> Materia actualizada correctamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-book" style="margin-right: 8px;"></i>Nombre de la Materia
                            </label>
                            <input type="text" name="course_name" class="form-control" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-barcode" style="margin-right: 8px;"></i>Código
                            </label>
                            <input type="text" name="course_code" class="form-control" value="<?php echo htmlspecialchars($course['course_code']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-calculator" style="margin-right: 8px;"></i>Créditos
                            </label>
                            <input type="number" name="credits" class="form-control" min="1" max="6" value="<?php echo $course['credits']; ?>" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-alt" style="margin-right: 8px;"></i>Descripción
                            </label>
                            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($course['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save" style="margin-right: 8px;"></i>Guardar Cambios
                            </button>
                            <a href="courses.php" class="btn btn-secondary">
                                <i class="fas fa-times" style="margin-right: 8px;"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
