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
