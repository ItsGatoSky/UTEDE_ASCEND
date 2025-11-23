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
$students = [];
$courses = [];

// Get all students
$sql = "SELECT id, username FROM Users WHERE role = 'student' ORDER BY username";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Get all courses
$sql = "SELECT course_id, course_name, course_code FROM Courses ORDER BY course_name";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Handle enrollment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = intval($_POST["student_id"]);
    $course_id = intval($_POST["course_id"]);

    if (empty($student_id) || empty($course_id)) {
        $error = "Debes seleccionar un estudiante y una materia.";
    } else {
        $sql = "INSERT INTO Enrollments (student_id, course_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $error = "Error en la base de datos: " . $conn->error;
        } else {
            $stmt->bind_param("ii", $student_id, $course_id);
            if ($stmt->execute()) {
                $success = true;
            } else {
                if ($conn->errno == 1062) {
                    $error = "El estudiante ya está matriculado en esta materia.";
                } else {
                    $error = "Error al matricular estudiante: " . $conn->error;
                }
            }
            $stmt->close();
        }
    }
}

// Get enrollments
$enrollments = [];
$sql = "SELECT e.enrollment_id, u.username, c.course_name, c.course_code, e.enrollment_date 
         FROM Enrollments e
         JOIN Users u ON e.student_id = u.id
         JOIN Courses c ON e.course_id = c.course_id
         ORDER BY e.enrollment_date DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $enrollments[] = $row;
    }
}

// Handle delete enrollment
if (isset($_GET['delete'])) {
    $enrollment_id = intval($_GET['delete']);
    $sql = "DELETE FROM Enrollments WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $enrollment_id);
    if ($stmt->execute()) {
        header("Location: enroll_students.php");
        exit();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matricular Estudiantes - Admin</title>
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
            <h1 class="mb-30">
                <i class="fas fa-user-graduate" style="margin-right: 12px;"></i>Matricular Estudiantes
            </h1>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-30">
                        <div class="card-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-plus-circle" style="margin-right: 8px;"></i>Nueva Matrícula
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
                                    <strong>¡Éxito!</strong> Estudiante matriculado correctamente.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-user-graduate" style="margin-right: 8px;"></i>Estudiante
                                    </label>
                                    <select name="student_id" class="form-select" required>
                                        <option value="">-- Selecciona un estudiante --</option>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?php echo $student['id']; ?>">
                                                <?php echo htmlspecialchars($student['username']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-book" style="margin-right: 8px;"></i>Materia
                                    </label>
                                    <select name="course_id" class="form-select" required>
                                        <option value="">-- Selecciona una materia --</option>
                                        <?php foreach ($courses as $course): ?>
                                            <option value="<?php echo $course['course_id']; ?>">
                                                <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-check" style="margin-right: 8px;"></i>Matricular
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>Información
                            </h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Total de Estudiantes:</strong> <?php echo count($students); ?></p>
                            <p><strong>Total de Materias:</strong> <?php echo count($courses); ?></p>
                            <p><strong>Matrículas Activas:</strong> <?php echo count($enrollments); ?></p>
                            <hr>
                            <p class="text-muted small mb-0">Usa el formulario de la izquierda para matricular un estudiante en una materia específica.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-30">
                <div class="card-header" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="fas fa-list" style="margin-right: 8px;"></i>Listado de Matrículas
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($enrollments)): ?>
                        <p class="text-muted text-center">No hay matrículas registradas.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Materia</th>
                                        <th>Código</th>
                                        <th>Fecha de Matrícula</th>
                                        <th style="width: 100px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($enrollments as $enrollment): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($enrollment['username']); ?></td>
                                            <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
                                            <td>
                                                <span class="badge" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);">
                                                    <?php echo htmlspecialchars($enrollment['course_code']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($enrollment['enrollment_date'])); ?></td>
                                            <td>
                                                <a href="?delete=<?php echo $enrollment['enrollment_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
