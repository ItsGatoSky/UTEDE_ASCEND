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
    <title>Mi Panel | UTEDE Ascend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <?php include("../inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-home"></i>
                Mi Panel de Estudiante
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
                    Aquí puedes consultar tus materias, calificaciones, horarios y más información académica.
                </p>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card">
                        <a href="subjects.php">
                            <i class="fas fa-book"></i>
                            <h3>Mis Materias</h3>
                            <p>Visualiza todas las materias en las que estás inscrito este semestre.</p>
                            <span class="btn btn-primary" style="font-size: 12px;">
                                Ver Materias
                            </span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card" style="opacity: 0.7; pointer-events: none;">
                        <i class="fas fa-chart-bar"></i>
                        <h3>Calificaciones</h3>
                        <p>Consulta tus calificaciones y desempeño académico detallado.</p>
                        <span class="btn btn-primary disabled" style="font-size: 12px;">
                            Próximamente
                        </span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="dashboard-card" style="opacity: 0.7; pointer-events: none;">
                        <i class="fas fa-calendar-alt"></i>
                        <h3>Mi Horario</h3>
                        <p>Revisa tu horario de clases y eventos académicos programados.</p>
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
                            <i class="fas fa-book-open" style="font-size: 32px; color: var(--primary-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Materias Cursando</h6>
                            <h3 style="color: var(--primary-color); font-weight: 700;"><?php echo count($enrolled_courses); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-star" style="font-size: 32px; color: var(--warning-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Promedio GPA</h6>
                            <h3 style="color: var(--warning-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle" style="font-size: 32px; color: var(--success-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Asistencia</h6>
                            <h3 style="color: var(--success-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks" style="font-size: 32px; color: var(--info-color); margin-bottom: 10px;"></i>
                            <h6 class="text-muted mb-2">Tareas Pendientes</h6>
                            <h3 style="color: var(--info-color); font-weight: 700;">-</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Courses -->
            <?php if (!empty($enrolled_courses)): ?>
                <div class="mt-5">
                    <h3 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-list" style="margin-right: 8px;"></i>Mis Materias Inscritas
                    </h3>
                    <div class="row g-4">
                        <?php foreach ($enrolled_courses as $course): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <div class="card-body">
                                        <span class="badge" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); margin-bottom: 10px;">
                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                        </span>
                                        <h5 class="card-title mt-2"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                                        <p class="card-text text-muted small">
                                            <i class="fas fa-calculator" style="margin-right: 4px;"></i>
                                            <?php echo $course['credits']; ?> Créditos
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-5">
                    <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                    Aún no estás inscrito en ninguna materia. Contacta con el administrador para que te matricule.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
