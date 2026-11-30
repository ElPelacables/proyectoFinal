
-- BASE DE DATOS: Recordery (Gestor de Tareas y Recordatorios)


CREATE DATABASE IF NOT EXISTS proyecto_final;
USE proyecto_final;

-- Borrado ordenado para evitar conflictos de llaves foráneas
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS users;

-- ----------------------------------------------------------------------------
-- 1. TABLA: users (Usuarios registrados en el sistema)
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------------------------
-- 2. TABLA: password_reset_tokens (Tokens para recuperar contraseña)
-- ----------------------------------------------------------------------------
CREATE TABLE password_reset_tokens (
    email VARCHAR(150) PRIMARY KEY,
    user_id INT,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
-- 3. TABLA: tasks (Tareas y recordatorios de cada usuario)

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_id INT NULL,
    accion VARCHAR(50) NOT NULL,
    detalle VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE SET NULL
);


-- INSERCIÓN DE DATOS DE PRUEBA (INSERT)


INSERT INTO users (id, name, email, password) VALUES
(1, 'Juan Medina', 'juanzora1605@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO tasks (user_id, nombre, descripcion, fecha_inicio, fecha_fin, estado) VALUES
(1, 'Sustentacion Proyecto Final', 'Presentar arquitectura Laravel, cobertura 100% y validacion W3C.', '2026-11-30', '2026-11-30', 'En progreso'),
(1, 'Revision Base de Datos MySQL', 'Verificar integridad referencial entre users y tasks.', '2026-11-28', '2026-12-02', 'Completada'),
(1, 'Planificacion Sprint Diciembre', 'Definir nuevas categorias y alertas.', '2026-12-03', '2026-12-10', 'Pendiente');

-- CONSULTA RELACIONAL (INNER JOIN)
SELECT
    u.name AS usuario,
    u.email AS correo,
    t.nombre AS tarea,
    t.fecha_inicio,
    t.fecha_fin,
    t.estado
FROM tasks t
INNER JOIN users u ON t.user_id = u.id
ORDER BY t.fecha_inicio ASC;