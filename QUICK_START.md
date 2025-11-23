# 🚀 Guía Rápida de Inicio - UTEDE Ascend

## ¿Qué se implementó?

Según tu solicitud (Mensaje 5):

✅ **Solo se registran usuarios como estudiantes**
- El registro automático asigna rol "student"
- Se eliminó el selector de rol del formulario

✅ **Admin puede cambiar roles (Estudiante ↔ Administrador)**
- Acceso: Panel Admin → Usuarios → Editar
- Modal interactivo para cambiar roles

✅ **Sistema completo de materias**
- Crear, editar, ver y eliminar materias
- Campos: Nombre, código, créditos, profesor, descripción
- 6 materias de ejemplo incluidas

✅ **Admin puede matricular estudiantes en materias**
- Acceso: Panel Admin → Matricular Estudiantes
- Seleccionar estudiante + materia → Matricular
- Previene inscripciones duplicadas

✅ **Panel de estudiante muestra materias inscritas**
- Mostrados en dashboard con información completa

---

## 📋 Primeros Pasos (1 Minuto)

### 1️⃣ Ejecutar Script SQL

**Opción A: phpMyAdmin (Recomendado)**
1. Abre http://localhost/phpmyadmin
2. Selecciona base de datos `utede_ascend`
3. Ve a la pestaña **SQL**
4. Abre el archivo `add_courses_table.sql` desde tu carpeta del proyecto
5. Copia y pega el contenido
6. Haz clic en **Ejecutar**
7. ✅ Verás un mensaje de éxito

**Opción B: Línea de Comandos**
```bash
cd C:\xampp\mysql\bin
mysql -u root -p utede_ascend < "C:\xampp\htdocs\UTEDE_ASCEND\add_courses_table.sql"
```

### 2️⃣ Iniciar Sesión como Admin

1. Ve a http://localhost/UTEDE_ASCEND/login.php
2. Inicia sesión con tu usuario admin
3. Verás el Panel de Administrador

### 3️⃣ Ver Nuevas Opciones

En el menú lateral izquierdo, bajo **"Gestión Académica"**:
- 📚 **Materias** - Gestionar cursos
- 🎓 **Matricular Estudiantes** - Inscribir estudiantes

---

## 🎯 Tareas Comunes (2 Minutos)

### Crear una Nueva Materia
```
Panel Admin → Gestión Académica → Materias
→ Botón "Añadir Nueva Materia"
→ Completa: Nombre, Código, Créditos, Profesor
→ "Guardar Materia"
```

### Matricular Estudiante
```
Panel Admin → Gestión Académica → Matricular Estudiantes
→ Selecciona Estudiante (dropdown)
→ Selecciona Materia (dropdown)
→ Botón "Matricular"
```

### Cambiar Rol de Usuario
```
Panel Admin → Administración → Usuarios
→ Botón "Editar" (junto al usuario)
→ Selecciona nuevo rol
→ "Guardar Cambios"
```

### Ver Materias como Estudiante
```
Inicia sesión como estudiante
→ Mi Panel de Estudiante
→ Ve el listado de materias inscritas
```

---

## 📚 Documentación

En la carpeta del proyecto encontrarás:

1. **SETUP_GUIDE.md**
   - Instrucciones detalladas de configuración
   - Estructura de BD completa
   - Flujos de trabajo

2. **ADMIN_GUIDE.md**
   - Manual completo del panel admin
   - Descripción de todas las funciones
   - Solución de problemas

3. **IMPLEMENTATION_SUMMARY.md**
   - Resumen técnico de cambios
   - Archivos modificados
   - Características de seguridad

4. **IMPLEMENTATION_CHECKLIST.md**
   - Verificación de implementación
   - Lista de todas las funcionalidades

---

## 🔑 URLs Importantes

| Página | URL |
|--------|-----|
| Home | `http://localhost/UTEDE_ASCEND/` |
| Login | `http://localhost/UTEDE_ASCEND/login.php` |
| Registro | `http://localhost/UTEDE_ASCEND/register_user.php` |
| Admin Panel | `http://localhost/UTEDE_ASCEND/admin/dashboard.php` |
| Gestionar Materias | `http://localhost/UTEDE_ASCEND/admin/courses.php` |
| Matricular Estudiantes | `http://localhost/UTEDE_ASCEND/admin/enroll_students.php` |
| Ver Usuarios | `http://localhost/UTEDE_ASCEND/admin/view_users.php` |
| Panel Estudiante | `http://localhost/UTEDE_ASCEND/student/dashboard.php` |

---

## 🧪 Prueba Rápida

### Escenario de Prueba (5 Minutos)

1. **Crea un nuevo usuario**
   - Admin → Nuevo Usuario
   - Usuario: `maria_santos`
   - Contraseña: `Prueba123`
   - Rol: Administrador

2. **Crea una materia**
   - Panel Admin → Materias
   - Nombre: `Química Orgánica`
   - Código: `QUI301`
   - Créditos: 4
   - Profesor: `Dr. Rafael García`

3. **Matricula un estudiante**
   - Panel Admin → Matricular Estudiantes
   - Selecciona un estudiante existente
   - Selecciona la materia que creaste
   - Matricula

4. **Ver en panel de estudiante**
   - Cierra sesión
   - Inicia sesión como el estudiante
   - Ve a Mi Panel
   - ✅ Verás la materia en el listado

---

## ⚙️ Configuración (Si es Necesario)

### Base de Datos
- **Nombre**: `utede_ascend`
- **Usuario**: `root` (por defecto en XAMPP)
- **Contraseña**: (vacía por defecto)
- **Host**: `localhost`
- **Puerto**: `3306`

### Archivos de Configuración
- `inc/db_connect.php` - Conexión a BD
- `inc/auth.php` - Autenticación
- `css/main.css` - Estilos

---

## ❓ Preguntas Frecuentes

### P: ¿Por qué no puedo registrarme como admin?
**R:** Por diseño, el registro público solo crea estudiantes. Los admins deben ser creados por otros admins en el panel.

### P: ¿Qué pasa si intento matricular un estudiante dos veces?
**R:** El sistema previene duplicados. Obtendrás un error informando que ya está matriculado.

### P: ¿Puedo eliminar mi propia cuenta admin?
**R:** No, por seguridad. Debes crear otro admin primero, luego puedes eliminar tu cuenta con ese nuevo admin.

### P: ¿Dónde están mis datos de ejemplo?
**R:** 6 materias de ejemplo se cargan automáticamente al ejecutar el SQL.

### P: ¿Cómo hago backup de los datos?
**R:** En phpMyAdmin, selecciona la BD → Exportar → Elige formato (SQL) → Descarga.

---

## 🆘 Solución de Problemas

### "No veo las nuevas opciones en el menú"
```
✓ Recarga la página (F5)
✓ Limpia caché del navegador (Ctrl+Shift+Del)
✓ Verifica que seas admin (actualiza rol si es necesario)
```

### "Error: tabla no existe"
```
✓ Ejecuta el script SQL nuevamente
✓ Verifica en phpMyAdmin que las tablas existan
✓ Intenta hacer clic derecho en base de datos → Actualizar
```

### "Botones deshabilitados"
```
✓ Verifica tu rol en admin/view_users.php
✓ Cierra y abre sesión nuevamente
✓ Limpia caché del navegador
```

---

## 📞 Soporte

Si tienes problemas:

1. **Revisa los documentos** incluidos en la carpeta
2. **Verifica la consola** del navegador (F12 → Consola)
3. **Comprueba logs** de error de PHP en XAMPP
4. **Ejecuta nuevamente el SQL** si es necesario

---

## ✨ ¡Listo para Comenzar!

Tu sistema UTEDE Ascend está completamente funcional.

1. ✅ Ejecuta el SQL
2. ✅ Inicia sesión como admin
3. ✅ Crea materias
4. ✅ Matricula estudiantes
5. ✅ ¡Listo!

---

**¿Necesitas ayuda adicional? Revisa los archivos de documentación incluidos.** 📚
