<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? 'guest';
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-graduation-cap"></i></h2>
        <p>UTEDE Ascend</p>
    </div>

    <nav class="sidebar-nav">
        <?php if ($role === 'guest'): ?>
            <div class="nav-section">
                <div class="nav-section-title">Menú Principal</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/index.php">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/login.php">
                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/register_user.php">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </a>
                    </li>
                </ul>
            </div>

        <?php elseif ($role === 'admin'): ?>
            <div class="nav-section">
                <div class="nav-section-title">Administración</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/admin/dashboard.php">
                            <i class="fas fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/admin/view_users.php">
                            <i class="fas fa-users"></i> Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/admin/add_user.php">
                            <i class="fas fa-user-plus"></i> Nuevo Usuario
                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Gestión Académica</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/admin/courses.php">
                            <i class="fas fa-book"></i> Materias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/admin/enroll_students.php">
                            <i class="fas fa-user-graduate"></i> Matricular Estudiantes
                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Configuración</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/index.php">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                </ul>
            </div>

        <?php elseif ($role === 'student'): ?>
            <div class="nav-section">
                <div class="nav-section-title">Mi Acceso</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/student/dashboard.php">
                            <i class="fas fa-home"></i> Mi Panel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/student/subjects.php">
                            <i class="fas fa-book"></i> Materias
                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Otras Opciones</div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="nav-item">
                        <a href="/UTEDE_ASCEND/index.php">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <?php if ($role !== 'guest'): ?>
            <a href="/UTEDE_ASCEND/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
            </a>
        <?php endif; ?>
    </div>
</aside>
