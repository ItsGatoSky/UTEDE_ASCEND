-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-11-2025 a las 17:04:24
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `utede_ascend`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Users`
--

CREATE TABLE `Users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') DEFAULT 'student',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `assignments`
--

CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `due_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `assignments`
--

INSERT INTO `assignments` (`assignment_id`, `course_id`, `title`, `due_date`) VALUES
(1, 1, 'Proyecto HTML/CSS', '2025-02-15'),
(2, 2, 'Optimización SQL', '2025-02-20'),
(3, 3, 'Plan de Negocios', '2025-02-25'),
(4, 4, 'Diseño de Aula Virtual', '2025-03-01'),
(5, 5, 'Modelo de IA Supervisado', '2025-03-10'),
(6, 6, 'Balance General', '2025-03-12'),
(7, 7, 'Ejercicios Lógicos', '2025-03-14'),
(8, 8, 'Diagrama de Arquitectura', '2025-03-15'),
(9, 9, 'Prototipo Figma', '2025-03-18'),
(10, 10, 'Campaña Publicitaria', '2025-03-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `credits` int(11) DEFAULT 3,
  `instructor_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `course_code`, `credits`, `instructor_id`, `department_id`) VALUES
(1, 'Programación Web', 'CSW101', 4, 1, 1),
(2, 'Bases de Datos Avanzadas', 'CSD202', 4, 2, 2),
(3, 'Gestión Empresarial', 'ADM301', 3, 3, 3),
(4, 'Pedagogía Digital', 'EDU205', 3, 4, 4),
(5, 'Aprendizaje Automático', 'IA401', 4, 5, 5),
(6, 'Contabilidad Financiera', 'FIN101', 3, 6, 6),
(7, 'Matemáticas Discretas', 'MAT102', 3, 7, 7),
(8, 'Arquitectura de Software', 'SIS304', 4, 8, 8),
(9, 'Diseño de Interfaces', 'UX210', 3, 9, 9),
(10, 'Estrategias de Marketing', 'MKT201', 3, 10, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `head_instructor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `head_instructor_id`) VALUES
(1, 'Ingeniería de Software', 1),
(2, 'Ciencias de Datos', 2),
(3, 'Administración y Negocios', 3),
(4, 'Educación Virtual', 4),
(5, 'Inteligencia Artificial', 5),
(6, 'Finanzas y Contabilidad', 6),
(7, 'Ciencias Básicas', 7),
(8, 'Sistemas Distribuidos', 8),
(9, 'Diseño y UX', 9),
(10, 'Marketing Digital', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_date` date DEFAULT curdate(),
  `grade` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `student_id`, `course_id`, `enrollment_date`, `grade`) VALUES
(1, 'STU001', 1, '2025-01-10', 4.50),
(2, 'STU002', 2, '2025-01-10', 4.20),
(3, 'STU003', 3, '2025-01-11', 3.80),
(4, 'STU004', 4, '2025-01-12', 4.90),
(5, 'STU005', 5, '2025-01-13', 4.10),
(6, 'STU006', 6, '2025-01-13', 3.70),
(7, 'STU007', 7, '2025-01-14', 4.30),
(8, 'STU008', 8, '2025-01-15', 4.00),
(9, 'STU009', 9, '2025-01-16', 4.60),
(10, 'STU010', 10, '2025-01-17', 3.90);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grades`
--

CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `grade` decimal(3,2) NOT NULL CHECK (`grade` between 0 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grades`
--

INSERT INTO `grades` (`grade_id`, `enrollment_id`, `assignment_id`, `grade`) VALUES
(1, 1, 1, 4.60),
(2, 2, 2, 4.30),
(3, 3, 3, 3.90),
(4, 4, 4, 4.80),
(5, 5, 5, 4.00),
(6, 6, 6, 3.60),
(7, 7, 7, 4.40),
(8, 8, 8, 4.20),
(9, 9, 9, 4.70),
(10, 10, 10, 3.80);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `instructors`
--

INSERT INTO `instructors` (`instructor_id`, `first_name`, `last_name`, `email`, `department_id`) VALUES
(1, 'Laura', 'González', 'laura.gonzalez@utede.edu', 1),
(2, 'Carlos', 'Pérez', 'carlos.perez@utede.edu', 2),
(3, 'María', 'Torres', 'maria.torres@utede.edu', 3),
(4, 'Andrés', 'Jiménez', 'andres.jimenez@utede.edu', 4),
(5, 'Julián', 'Castro', 'julian.castro@utede.edu', 5),
(6, 'Natalia', 'Rojas', 'natalia.rojas@utede.edu', 6),
(7, 'Santiago', 'Ruiz', 'santiago.ruiz@utede.edu', 7),
(8, 'Daniela', 'Vargas', 'daniela.vargas@utede.edu', 8),
(9, 'Felipe', 'López', 'felipe.lopez@utede.edu', 9),
(10, 'Camila', 'Restrepo', 'camila.restrepo@utede.edu', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `students`
--

CREATE TABLE `students` (
  `student_id` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `students`
--

INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `email`) VALUES
('STU001', 'Juan', 'Martínez', 'juan.martinez@utede.edu'),
('STU002', 'Ana', 'Ramírez', 'ana.ramirez@utede.edu'),
('STU003', 'Luis', 'Fernández', 'luis.fernandez@utede.edu'),
('STU004', 'Paola', 'García', 'paola.garcia@utede.edu'),
('STU005', 'Jorge', 'Sánchez', 'jorge.sanchez@utede.edu'),
('STU006', 'Carolina', 'Moreno', 'carolina.moreno@utede.edu'),
('STU007', 'Ricardo', 'Suárez', 'ricardo.suarez@utede.edu'),
('STU008', 'Valentina', 'López', 'valentina.lopez@utede.edu'),
('STU009', 'Esteban', 'Rincón', 'esteban.rincon@utede.edu'),
('STU010', 'Mariana', 'Cárdenas', 'mariana.cardenas@utede.edu');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `idx_assignments_course` (`course_id`);

--
-- Indices de la tabla `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD UNIQUE KEY `idx_courses_code` (`course_code`),
  ADD KEY `fk_course_instructor` (`instructor_id`),
  ADD KEY `idx_courses_dept_instructor` (`department_id`,`instructor_id`);

--
-- Indices de la tabla `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`),
  ADD UNIQUE KEY `idx_departments_name` (`department_name`),
  ADD KEY `fk_head_instructor` (`head_instructor_id`);

--
-- Indices de la tabla `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `uq_student_course` (`student_id`,`course_id`),
  ADD UNIQUE KEY `idx_enrollments_student_course` (`student_id`,`course_id`),
  ADD KEY `idx_enrollments_course` (`course_id`);

--
-- Indices de la tabla `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`grade_id`),
  ADD UNIQUE KEY `uq_enrollment_assignment` (`enrollment_id`,`assignment_id`),
  ADD UNIQUE KEY `idx_grades_enrollment_assignment` (`enrollment_id`,`assignment_id`),
  ADD KEY `idx_grades_assignment` (`assignment_id`);

--
-- Indices de la tabla `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_instructor_department` (`department_id`),
  ADD KEY `idx_instructors_email` (`email`),
  ADD KEY `idx_instructors_name` (`last_name`,`first_name`);

--
-- Indices de la tabla `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_students_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `Users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT de la tabla `assignments`
--
ALTER TABLE `assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `grades`
--
ALTER TABLE `grades`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `fk_assignment_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_course_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `fk_head_instructor` FOREIGN KEY (`head_instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enrollment_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enrollment_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `fk_grade_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_grade_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`enrollment_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `fk_instructor_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
