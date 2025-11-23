# UTEDE Ascend - Configuración Final de Base de Datos

## ✅ Cambios Implementados

### 1. **Restricción de Registro a Estudiantes (COMPLETADO)**
- `register_user.php` ahora solo permite registrar usuarios como "estudiantes"
- El rol se asigna automáticamente sin opción de selección
- Los administradores pueden cambiar roles desde el panel admin

### 2. **Sistema de Materias y Matrículas (COMPLETADO)**
Nuevas tablas creadas:
- **Courses**: Almacena información de materias
- **Enrollments**: Registra matrículas de estudiantes en materias

### 3. **Panel de Administración Expandido (COMPLETADO)**

#### Nuevas Páginas Admin:
- **`admin/courses.php`** - Gestión completa de materias (CRUD)
  - Ver listado de materias
  - Agregar nuevas materias
  - Editar materias existentes
  - Eliminar materias

- **`admin/edit_course.php`** - Editar detalles de materias
  - Actualizar nombre, código, créditos, profesor, descripción

- **`admin/enroll_students.php`** - Sistema de matrículas
  - Matricular estudiantes en materias
  - Ver listado de matrículas
  - Eliminar matrículas

- **`admin/view_users.php`** (Mejorado)
  - Cambiar rol de usuario (estudiante ↔ administrador)
  - Modal interactivo para cambios de rol
  - Eliminar usuarios (excepto el propio)

#### Cambios en Sidebar:
- Nueva sección "Gestión Académica" con enlaces a:
  - Materias
  - Matricular Estudiantes

### 4. **Panel de Estudiante Mejorado (COMPLETADO)**
- `student/dashboard.php` ahora muestra:
  - Contador de materias inscritas
  - Listado de materias en las que está inscrito
  - Información de cada materia (código, profesor, créditos, descripción)
  - Mensaje informativo si no hay matrículas

---

## 📊 Instrucciones para Completar la Configuración

### PASO 1: Ejecutar SQL de Creación de Tablas

1. Abre **phpMyAdmin** (http://localhost/phpmyadmin)
2. Selecciona la base de datos `utede_ascend`
3. Ve a la pestaña **SQL**
4. Copia y pega el contenido de `add_courses_table.sql`
5. Haz clic en **Ejecutar**

**Alternativa:** Ejecuta directamente en MySQL:
```sql
-- Create Courses table
CREATE TABLE IF NOT EXISTS Courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    credits INT NOT NULL,
    description TEXT,
    professor VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Enrollments table
CREATE TABLE IF NOT EXISTS Enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    grade VARCHAR(5),
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES Users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES Courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample courses
INSERT INTO Courses (name, code, credits, description, professor) VALUES
('Matemáticas Avanzadas', 'MAT101', 4, 'Estudio de cálculo y ecuaciones diferenciales', 'Dr. Carlos López'),
('Física General', 'FIS101', 4, 'Introducción a la física clásica y moderna', 'Dr. Juan García'),
('Programación en Python', 'PRG201', 3, 'Aprende Python desde lo básico hasta avanzado', 'Ing. María Rodríguez'),
('Bases de Datos', 'BDD201', 3, 'Diseño y administración de bases de datos relacionales', 'Ing. Roberto Martínez'),
('Historia Contemporánea', 'HIS101', 3, 'Historia del mundo moderno y contemporáneo', 'Dr. Felipe Sánchez'),
('Literatura Española', 'LIT101', 3, 'Análisis de obras maestras de la literatura española', 'Dra. Ana Fernández');
```

### PASO 2: Verificar la Estructura

Después de ejecutar el SQL, verifica que las tablas se crearon correctamente:

```sql
SHOW TABLES;
DESCRIBE Courses;
DESCRIBE Enrollments;
```

---

## 🔐 Flujo de Trabajo Recomendado

### Para Administradores:

1. **Crear Materias**
   - Panel Admin → Gestión Académica → Materias
   - Haz clic en "Añadir Nueva Materia"
   - Completa los datos y guarda

2. **Crear Usuarios**
   - Panel Admin → Administración → Nuevo Usuario
   - El nuevo usuario puede tener rol de administrador o estudiante

3. **Cambiar Roles**
   - Panel Admin → Administración → Usuarios
   - Haz clic en "Editar" junto al usuario
   - Cambia el rol en el modal y guarda

4. **Matricular Estudiantes**
   - Panel Admin → Gestión Académica → Matricular Estudiantes
   - Selecciona estudiante y materia
   - Haz clic en "Matricular"

### Para Estudiantes:

1. **Registrarse**
   - Accede a la página de registro
   - Se registrará automáticamente como estudiante
   - Inicia sesión en el panel

2. **Ver Materias Inscritas**
   - Panel del Estudiante
   - Ve el listado de materias en las que está inscrito
   - Ve información detallada de cada materia

---

## 📁 Archivos Creados/Modificados

### Nuevos Archivos:
- ✅ `add_courses_table.sql` - Script SQL para crear tablas
- ✅ `admin/courses.php` - Gestión de materias
- ✅ `admin/edit_course.php` - Editar materia
- ✅ `admin/enroll_students.php` - Matricular estudiantes

### Archivos Modificados:
- ✅ `register_user.php` - Restricción a estudiantes
- ✅ `admin/view_users.php` - Cambio de roles
- ✅ `inc/sidebar.php` - Enlaces a nuevas páginas
- ✅ `student/dashboard.php` - Mostrar materias inscritas

---

## 🔒 Características de Seguridad

✅ Todas las consultas usan **prepared statements**
✅ **Validación de entrada** en todos los formularios
✅ **Escapado de salida** con htmlspecialchars()
✅ **Control de acceso** basado en roles
✅ **Claves foráneas** en base de datos
✅ **Restricciones UNIQUE** para evitar duplicados

---

## 📱 Responsive Design

- ✅ Todos los formularios son responsive
- ✅ Tablas se adaptan a dispositivos móviles
- ✅ Barras laterales se colapsan en pantallas pequeñas
- ✅ Modales se ajustan al tamaño de pantalla

---

## 🎨 Esquema de Colores

**Gradiente Azul Principal:**
- Inicio: `#1e40af`
- Fin: `#1e3a8a`

Usado en:
- Encabezados de tarjetas
- Botones primarios
- Badges de código
- Barras de navegación

---

## ✨ Próximas Mejoras Sugeridas

- [ ] Sistema de calificaciones
- [ ] Página de horarios
- [ ] Seguimiento de asistencia
- [ ] Mensajería entre estudiantes y profesores
- [ ] Carga de tareas y trabajos
- [ ] Generación de reportes académicos

---

**Sistema completamente funcional y listo para usar** ✅
