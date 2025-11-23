<?php
include("../inc/auth.php");
if ($_SESSION["role"] != "student") {
    header("Location: ../login.php");
    exit();
}
include("../inc/db_connect.php");

// Get enrolled courses for this student
$student_id = $_SESSION['user_id'];
$enrolled_courses = [];
$sql = "SELECT c.course_id, c.course_name, c.course_code, c.credits 
        FROM Enrollments e
        JOIN Courses c ON e.course_id = c.course_id
        WHERE e.student_id = ?
        ORDER BY c.course_name";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $enrolled_courses[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Materias | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <?php include("../inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-book-open"></i>
                Mis Materias
            </h1>
        </nav>
        
        <div class="page-content">
            <div class="alert alert-info mb-4" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-info-circle me-2"></i>Información
                </h5>
                <p class="mb-0">
                    Esta sección mostrará tus materias inscritas. 
                    El sistema requiere las tablas <code>Courses</code> y <code>Enrollments</code> 
                    para mostrar la funcionalidad completa de materias.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title m-0">
                                <i class="fas fa-graduation-cap me-2"></i>Materias Inscritas
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($enrolled_courses)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-book" style="font-size: 64px; color: rgba(0,0,0,0.1); margin-bottom: 20px;"></i>
                                    <h4 class="text-muted">Sin Materias Registradas</h4>
                                    <p class="text-muted mb-4">
                                        No hay materias inscritas en este momento. Contacta al administrador para que te matricule.
                                    </p>
                                    <a href="dashboard.php" class="btn btn-primary">
                                        <i class="fas fa-arrow-left me-2"></i>Volver al Panel
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead style="background-color: #f8f9fa;">
                                            <tr>
                                                <th>Código</th>
                                                <th>Materia</th>
                                                <th>Créditos</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($enrolled_courses as $course): ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);">
                                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                                        </span>
                                                    </td>
                                                    <td><strong><?php echo htmlspecialchars($course['course_name']); ?></strong></td>
                                                    <td><?php echo $course['credits']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title m-0">
                                <i class="fas fa-chart-line me-2"></i>Resumen Académico
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Total de Materias</small>
                                <h3 style="color: var(--primary-color); font-weight: 700;"><?php echo count($enrolled_courses); ?></h3>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Promedio GPA</small>
                                <h3 style="color: var(--warning-color); font-weight: 700;">-</h3>
                            </div>
                            <hr>
                            <div class="mb-0">
                                <small class="text-muted d-block mb-1">Estado</small>
                                <span class="badge bg-warning">Próximamente</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
