# Guía Rápida - Panel de Administrador

## 📊 Acceso al Panel

**URL:** `http://localhost/UTEDE_ASCEND/admin/dashboard.php`

Requiere:
- Usuario con rol: `admin`
- Sesión iniciada

---

## 🎯 Menú Principal - Administración

### 1. **Dashboard**
- Vista general del sistema
- Estadísticas rápidas
- Accesos directos a funciones principales

### 2. **Usuarios**
- Ver todos los usuarios registrados
- Cambiar rol (Estudiante ↔ Administrador)
- Eliminar usuarios

### 3. **Nuevo Usuario**
- Crear nuevos usuarios manualmente
- Asignar rol (Estudiante o Administrador)
- Generar contraseña

---

## 📚 Menú Académico - Gestión Académica

### 1. **Materias**
Gestión completa del catálogo de materias

#### Funciones:
- **Ver Listado**: Tabla con todas las materias
- **Agregar Materia**: Modal con formulario
- **Editar Materia**: Página dedicada
- **Eliminar Materia**: Confirmación requerida

#### Campos de Materia:
- **Nombre**: Nombre descriptivo
- **Código**: Identificador único (ej: MAT101)
- **Créditos**: Número de créditos (1-6)
- **Profesor**: Nombre del docente
- **Descripción**: Resumen del contenido

#### Ejemplo:
```
Nombre: Programación en Python
Código: PRG201
Créditos: 3
Profesor: Ing. María Rodríguez
Descripción: Aprende Python desde lo básico hasta avanzado
```

### 2. **Matricular Estudiantes**
Sistema de inscripción de estudiantes en materias

#### Funciones:
- **Seleccionar Estudiante**: Dropdown de todos los estudiantes
- **Seleccionar Materia**: Dropdown de todas las materias
- **Matricular**: Inscribir al estudiante
- **Ver Matrículas**: Listado de todas las inscripciones activas
- **Eliminar Matrícula**: Remover inscripción

#### Validaciones:
- ✅ No permite matricular sin estudiante seleccionado
- ✅ No permite matricular sin materia seleccionada
- ✅ Previene inscripciones duplicadas
- ✅ Mantiene historial de matrículas

---

## 👥 Gestión de Usuarios

### Cambiar Rol de Usuario

1. Ve a **Usuarios** en el menú
2. Localiza al usuario en la tabla
3. Haz clic en el botón **Editar**
4. Se abrirá un modal
5. Selecciona el nuevo rol
6. Haz clic en **Guardar Cambios**

**Roles Disponibles:**
- 🎓 **Estudiante**: Acceso a panel de estudiante
- 👔 **Administrador**: Acceso completo al panel admin

### Eliminar Usuario

1. Ve a **Usuarios** en el menú
2. Busca al usuario a eliminar
3. Haz clic en el botón **Eliminar** (rojo)
4. Confirma en la ventana emergente

⚠️ **Nota**: No puedes eliminar tu propia cuenta

---

## 📋 Flujos de Trabajo Completos

### Workflow 1: Crear Nueva Materia

```
Dashboard → Gestión Académica → Materias → Añadir Nueva Materia
↓
Completar formulario (nombre, código, créditos, profesor)
↓
Haz clic en "Guardar Materia"
↓
Materia disponible para matricular estudiantes
```

### Workflow 2: Matricular Estudiante

```
Dashboard → Gestión Académica → Matricular Estudiantes
↓
Selecciona Estudiante (dropdown)
↓
Selecciona Materia (dropdown)
↓
Haz clic en "Matricular"
↓
Matrícula activa - visible en listado
```

### Workflow 3: Cambiar Rol de Usuario

```
Dashboard → Administración → Usuarios
↓
Localiza usuario en tabla
↓
Haz clic en botón "Editar"
↓
Se abre modal con rol actual
↓
Selecciona nuevo rol
↓
Haz clic en "Guardar Cambios"
↓
Rol actualizado automáticamente
```

### Workflow 4: Crear Nuevo Administrador

```
Dashboard → Administración → Nuevo Usuario
↓
Completa datos (usuario, contraseña opcional)
↓
Selecciona rol "Administrador"
↓
Haz clic en "Crear Usuario"
↓
Usuario creado con acceso admin
```

---

## 🔍 Búsqueda y Filtrado

### Usuarios
- Tabla ordenada alfabéticamente por usuario
- Código de color en badge de rol:
  - 🔴 Rojo = Administrador
  - 🔵 Azul = Estudiante

### Materias
- Tabla ordenable por código
- Badge con código de materia
- Información completa visible en tabla

### Matrículas
- Ordenadas por fecha (más recientes primero)
- Información de estudiante y materia
- Fecha de inscripción visible

---

## ⚡ Atajos Rápidos

| Acción | Acceso Rápido |
|--------|---------------|
| Ir a Dashboard | Botón en barra superior |
| Crear Usuario | Admin → Nuevo Usuario |
| Ver Usuarios | Admin → Usuarios |
| Crear Materia | Gestión Académica → Materias → Añadir |
| Matricular | Gestión Académica → Matricular Estudiantes |

---

## 🎨 Interfaz Visual

### Colores Significativos:
- 🔵 **Azul**: Botones primarios, encabezados, información importante
- 🟠 **Naranja**: Acciones de edición
- 🔴 **Rojo**: Acciones peligrosas (eliminar)
- ⚪ **Blanco**: Tarjetas de contenido

### Iconos Usados:
- 📊 Dashboard
- 👥 Usuarios
- ➕ Agregar
- ✏️ Editar
- 🗑️ Eliminar
- 📚 Materias
- 🎓 Estudiantes
- 📋 Listados

---

## 🆘 Solución de Problemas

### "No puedo acceder al panel admin"
- ✅ Verifica que tu usuario tenga rol "admin"
- ✅ Asegúrate de haber iniciado sesión
- ✅ Limpia el caché del navegador

### "El estudiante ya está matriculado en esta materia"
- ✅ El error es intencional para evitar duplicados
- ✅ Verifica en el listado de matrículas
- ✅ Elimina la matrícula anterior si es necesario

### "No puedo eliminar mi usuario"
- ✅ Crea otro usuario administrador primero
- ✅ Inicia sesión con el nuevo admin
- ✅ Luego puedes eliminar tu cuenta anterior

### "Las materias no aparecen en el dropdown"
- ✅ Verifica que has ejecutado el SQL
- ✅ Asegúrate de haber creado materias primero
- ✅ Recarga la página (F5)

---

## 📱 Compatibilidad

✅ Desktop (Chrome, Firefox, Safari, Edge)
✅ Tablet (iPad, Android tablets)
✅ Mobile (Teléfonos Android e iOS)

Todos los formularios y tablas se adaptan al tamaño de pantalla.

---

**¿Preguntas o problemas? Contacta al equipo de soporte.** 📞
