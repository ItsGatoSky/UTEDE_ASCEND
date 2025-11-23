<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTEDE Ascend | Bienvenido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/UTEDE_ASCEND/css/main.css">
</head>
<body>
    <?php include("inc/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <nav class="navbar-top">
            <h1>
                <i class="fas fa-graduation-cap"></i>
                UTEDE Ascend
            </h1>
            <div class="user-info">
                <a href="login.php" class="btn btn-outline" style="border-color: var(--white); color: var(--white);">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        </nav>
        
        <div class="page-content">
            <!-- Hero Section -->
            <div class="row align-items-center mb-5 mb-lg-0 py-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 style="font-size: 3.5rem; font-weight: 800; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 20px;">
                        Bienvenido a UTEDE Ascend
                    </h2>
                    <p class="lead text-muted mb-4">
                        Una plataforma académica moderna y revolucionaria diseñada para integrar todos los servicios 
                        de la universidad en un solo lugar: gestión de estudiantes, aulas virtuales, 
                        inteligencia artificial educativa y automatización administrativa.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="login.php" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; font-weight: 600;">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </a>
                        <a href="register_user.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; font-weight: 600; border: 2px solid var(--primary-color); color: var(--primary-color);">
                            <i class="fas fa-user-plus me-2"></i>Registrarse
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div style="font-size: 120px; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
            </div>

            <hr class="my-5" style="border-color: rgba(0,0,0,0.1);">

            <!-- Features Section -->
            <section class="py-5">
                <h3 style="text-align: center; font-weight: 800; margin-bottom: 50px; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem;">
                    Características Destacadas
                </h3>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-mobile-alt"></i>
                            <h3>Plataforma Unificada</h3>
                            <p>
                                Combina sistemas académicos y administrativos en un único entorno integrado y fácil de usar.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Seguridad de Datos</h3>
                            <p>
                                Autenticación segura y cifrado avanzado para proteger toda tu información académica.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-cogs"></i>
                            <h3>Automatización Inteligente</h3>
                            <p>
                                Procesos académicos automatizados para reducir carga administrativa y mejorar eficiencia.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-chart-line"></i>
                            <h3>Análisis en Tiempo Real</h3>
                            <p>
                                Dashboards y reportes dinámicos para monitorear el desempeño académico en tiempo real.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-users"></i>
                            <h3>Colaboración Integrada</h3>
                            <p>
                                Herramientas colaborativas para estudiantes, profesores y personal administrativo.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <i class="fas fa-brain"></i>
                            <h3>IA Educativa</h3>
                            <p>
                                Inteligencia artificial integrada para personalizar la experiencia de aprendizaje.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <hr class="my-5" style="border-color: rgba(0,0,0,0.1);">

            <!-- CTA Section -->
            <section style="background: var(--primary-gradient); border-radius: 15px; padding: 50px 30px; text-align: center; color: var(--white); margin-bottom: 40px;">
                <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 20px;">¿Listo para Comenzar?</h3>
                <p style="font-size: 18px; margin-bottom: 30px; opacity: 0.95;">
                    Únete a miles de estudiantes y educadores usando UTEDE Ascend
                </p>
                <a href="register_user.php" class="btn" style="background: var(--white); color: var(--primary-color); padding: 12px 35px; font-weight: 700; font-size: 16px;">
                    <i class="fas fa-arrow-right me-2"></i>Registrate Ahora
                </a>
            </section>

            <!-- Footer -->
            <footer style="text-align: center; padding: 30px 0; border-top: 1px solid rgba(0,0,0,0.1); color: var(--text-secondary);">
                <p style="margin-bottom: 10px;">
                    <strong style="color: var(--text-primary);">© 2025 UTEDE Ascend</strong> — Innovación Educativa Digital
                </p>
                <p style="margin: 0; font-size: 13px;">
                    Transformando la educación a través de la tecnología
                </p>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
