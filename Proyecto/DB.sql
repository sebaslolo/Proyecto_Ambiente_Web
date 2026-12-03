-- AGLO: esquema y datos de demostracion para los modelos y pantallas MVC.
-- MySQL 8.0.16+ / MariaDB 10.2.1+, con InnoDB y CHECK habilitados.
-- Instalacion nueva: importar en una base AGLO sin tablas. No es una migracion.
-- No se elimina ninguna base existente; no continuar si CREATE TABLE falla.
-- Los permisos y las rutas se resuelven en PHP: no se necesita fide_ruta_tb.

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET time_zone = '-06:00';

CREATE DATABASE IF NOT EXISTS AGLO
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE AGLO;

-- Catalogos utilizados por State y Role.
CREATE TABLE fide_estado_tb (
    id_estado INT NOT NULL AUTO_INCREMENT,
    nombre_estado VARCHAR(50) NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_estado),
    CONSTRAINT uq_estado_nombre UNIQUE (nombre_estado)
) ENGINE = InnoDB;

CREATE TABLE fide_rol_tb (
    id_rol INT NOT NULL AUTO_INCREMENT,
    rol VARCHAR(20) NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_rol),
    CONSTRAINT uq_rol_nombre UNIQUE (rol)
) ENGINE = InnoDB;

-- El correo es opcional en administracion; el acceso usa correo y hash.
CREATE TABLE fide_usuario_tb (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    id_rol INT NOT NULL,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(512) NOT NULL,
    nombre VARCHAR(20) NOT NULL,
    apellido_paterno VARCHAR(30) NOT NULL,
    apellido_materno VARCHAR(30) NULL,
    correo VARCHAR(75) NULL,
    telefono VARCHAR(25) NULL,
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuario_username UNIQUE (username),
    CONSTRAINT uq_usuario_correo UNIQUE (correo),
    CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol) REFERENCES fide_rol_tb (id_rol),
    CONSTRAINT fk_usuario_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_usuario_correo CHECK (
        correo IS NULL OR correo REGEXP '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+[.][a-zA-Z]{2,}$'
    )
) ENGINE = InnoDB;

CREATE TABLE fide_tipo_actividad_tb (
    id_tipo_actividad INT NOT NULL AUTO_INCREMENT,
    nombre_tipo_actividad VARCHAR(100) NOT NULL,
    descripcion_tipo_actividad VARCHAR(255) NOT NULL,
    precio_base DECIMAL(10,2) NOT NULL,
    duracion_estimada VARCHAR(50) NOT NULL,
    imagen_tipo_actividad VARCHAR(500) NOT NULL DEFAULT '',
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_tipo_actividad),
    CONSTRAINT uq_tipo_actividad_nombre UNIQUE (nombre_tipo_actividad),
    CONSTRAINT fk_tipo_actividad_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_tipo_actividad_precio CHECK (precio_base >= 0)
) ENGINE = InnoDB;

CREATE TABLE fide_actividad_tb (
    id_actividad INT NOT NULL AUTO_INCREMENT,
    id_tipo_actividad INT NOT NULL,
    nombre_actividad VARCHAR(100) NOT NULL,
    fecha_hora_inicio DATETIME NOT NULL,
    fecha_hora_fin DATETIME NOT NULL,
    cupo_maximo INT NOT NULL,
    precio_actual DECIMAL(10,2) NOT NULL,
    imagen_actividad VARCHAR(500) NOT NULL DEFAULT '',
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_actividad),
    CONSTRAINT fk_actividad_tipo FOREIGN KEY (id_tipo_actividad) REFERENCES fide_tipo_actividad_tb (id_tipo_actividad),
    CONSTRAINT fk_actividad_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_actividad_horario CHECK (fecha_hora_fin > fecha_hora_inicio),
    CONSTRAINT chk_actividad_cupo CHECK (cupo_maximo > 0),
    CONSTRAINT chk_actividad_precio CHECK (precio_actual >= 0),
    INDEX ndx_actividad_estado_inicio (id_estado, fecha_hora_inicio)
) ENGINE = InnoDB;

-- La reserva guarda el total y sus lineas conservan el precio contratado.
-- Las FK restringen las bajas para proteger el historial, como esperan los modelos.
CREATE TABLE fide_reservacion_tb (
    id_reservacion INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    id_estado INT NOT NULL,
    fecha_reservacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    monto_total DECIMAL(10,2) NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reservacion),
    CONSTRAINT fk_reservacion_usuario FOREIGN KEY (id_usuario) REFERENCES fide_usuario_tb (id_usuario),
    CONSTRAINT fk_reservacion_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_reservacion_monto CHECK (monto_total >= 0),
    INDEX ndx_reservacion_usuario_fecha (id_usuario, fecha_reservacion),
    INDEX ndx_reservacion_fecha (fecha_reservacion)
) ENGINE = InnoDB;

CREATE TABLE fide_actividad_detalle_tb (
    id_reservacion INT NOT NULL,
    id_actividad INT NOT NULL,
    cantidad_personas INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reservacion, id_actividad),
    CONSTRAINT fk_detalle_reservacion FOREIGN KEY (id_reservacion) REFERENCES fide_reservacion_tb (id_reservacion),
    CONSTRAINT fk_detalle_actividad FOREIGN KEY (id_actividad) REFERENCES fide_actividad_tb (id_actividad),
    CONSTRAINT fk_detalle_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_detalle_cantidad CHECK (cantidad_personas > 0),
    CONSTRAINT chk_detalle_precio CHECK (precio_unitario >= 0),
    CONSTRAINT chk_detalle_subtotal CHECK (subtotal = cantidad_personas * precio_unitario),
    INDEX ndx_detalle_actividad (id_actividad)
) ENGINE = InnoDB;

-- Cada colaborador tiene una ficha de guia y puede tener varias asignaciones.
CREATE TABLE fide_guia_tb (
    id_guia INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    fecha_ingreso DATE NOT NULL,
    disponibilidad BOOLEAN NOT NULL DEFAULT TRUE,
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_guia),
    CONSTRAINT uq_guia_usuario UNIQUE (id_usuario),
    CONSTRAINT fk_guia_usuario FOREIGN KEY (id_usuario) REFERENCES fide_usuario_tb (id_usuario),
    CONSTRAINT fk_guia_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    CONSTRAINT chk_guia_disponibilidad CHECK (disponibilidad IN (0, 1))
) ENGINE = InnoDB;

CREATE TABLE fide_actividad_guia_tb (
    id_actividad INT NOT NULL,
    id_guia INT NOT NULL,
    fecha_asignacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_estado INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_actividad, id_guia),
    CONSTRAINT fk_asignacion_actividad FOREIGN KEY (id_actividad) REFERENCES fide_actividad_tb (id_actividad),
    CONSTRAINT fk_asignacion_guia FOREIGN KEY (id_guia) REFERENCES fide_guia_tb (id_guia),
    CONSTRAINT fk_asignacion_estado FOREIGN KEY (id_estado) REFERENCES fide_estado_tb (id_estado),
    INDEX ndx_asignacion_guia (id_guia)
) ENGINE = InnoDB;

-- Los nombres de roles y estados coinciden exactamente con PHP/JS.
START TRANSACTION;

INSERT INTO fide_estado_tb (id_estado, nombre_estado) VALUES
    (1, 'Activo'),
    (2, 'Inactivo'),
    (3, 'Pendiente'),
    (4, 'Confirmada'),
    (5, 'Cancelada');

INSERT INTO fide_rol_tb (id_rol, rol) VALUES
    (1, 'ADMIN'),
    (2, 'COLABORADOR'),
    (3, 'CLIENTE'),
    (4, 'SOPORTE'); -- Rol sin usuarios para probar edicion y eliminacion.

-- Cuentas demo del frontend; hashes bcrypt compatibles con password_verify.
-- admin@aglo.test             / DemoAdmin2026
-- cliente@aglo.test           / DemoCliente2026
-- colaborador@aglo.test       / DemoColab2026
-- luis.colaborador@aglo.test  / DemoColab2026 (guia disponible, sin asignaciones)
-- cliente.inactivo@aglo.test  / DemoCliente2026 (cuenta inactiva, sin historial)
INSERT INTO fide_usuario_tb
    (id_usuario, id_rol, username, password, nombre, apellido_paterno, apellido_materno, correo, telefono, id_estado)
VALUES
    (1, 1, 'admin.aglo', '$2y$10$O21EGgiqvM6uwBdYvs39RO4rd.U6u/I9VFbViYC2x3cTnKPm1eV42', 'Andrea', 'Rojas', '', 'admin@aglo.test', '70000001', 1),
    (2, 3, 'cliente.aglo', '$2y$10$evtVYBdLaWHEvsdffi0kr.6fUrWKY1qr.0aicVBQBGpJRQuJRmQXe', 'Carlos', 'Vargas', '', 'cliente@aglo.test', '70000002', 1),
    (3, 2, 'colaborador.aglo', '$2y$10$5Vju1i3K0g3Op.bPEhGZcOMuvo5tpupiO85dsOBuEX0yYj1Jyn1Uy', 'María', 'Solano', '', 'colaborador@aglo.test', '70000003', 1),
    (4, 2, 'colaborador.disponible', '$2y$10$5Vju1i3K0g3Op.bPEhGZcOMuvo5tpupiO85dsOBuEX0yYj1Jyn1Uy', 'Luis', 'Mora', '', 'luis.colaborador@aglo.test', '70000004', 1),
    (5, 3, 'cliente.inactivo', '$2y$10$evtVYBdLaWHEvsdffi0kr.6fUrWKY1qr.0aicVBQBGpJRQuJRmQXe', 'Ana', 'Castro', '', 'cliente.inactivo@aglo.test', '70000005', 2);

INSERT INTO fide_tipo_actividad_tb
    (id_tipo_actividad, nombre_tipo_actividad, descripcion_tipo_actividad, precio_base, duracion_estimada, imagen_tipo_actividad, id_estado)
VALUES
    (1, 'Liberación de tortugas', 'Acompañamiento guiado durante liberaciones controladas en Playa Ostional.', 12000.00, '2 horas', 'https://vivemar.com.mx/wp-content/uploads/2022/01/Vivemar_Liberacion-%E2%80%93-monitoreo-nocturno-new-3.jpg', 1),
    (2, 'Senderismo costero', 'Recorrido interpretativo por senderos y miradores cercanos a la comunidad.', 18000.00, '3 horas', 'https://wpapi.larepublica.net/wp-content/uploads/2018/09/20180926141859.trekking.jpg', 1),
    (3, 'Avistamiento nocturno', 'Observación responsable de fauna y actividad de anidación con colaborador local.', 20000.00, '2.5 horas', 'https://www.ucr.ac.cr/medios/fotos/2021/nin%CC%83os-y-tortugas-lora6125434704b16.jpeg', 1),
    (4, 'Voluntariado ambiental', 'Jornada comunitaria de limpieza, educación ambiental y conservación.', 5000.00, '4 horas', 'https://juventud.gob.do/wp-content/uploads/2023/03/Playita-con-bolsa-scaled.jpg', 1),
    (5, 'Taller ambiental de prueba', 'Tipo inactivo sin actividades para probar el mantenimiento del catálogo.', 0.00, '1 hora', '', 2);

-- Fechas relativas a la importacion: siempre habra actividades futuras y pasadas.
SET @hoy = CURRENT_DATE;

INSERT INTO fide_actividad_tb
    (id_actividad, id_tipo_actividad, nombre_actividad, fecha_hora_inicio, fecha_hora_fin, cupo_maximo, precio_actual, imagen_actividad, id_estado)
VALUES
    (1, 1, 'Liberación familiar de tortugas', TIMESTAMP(DATE_SUB(@hoy, INTERVAL 55 DAY), '16:30:00'), TIMESTAMP(DATE_SUB(@hoy, INTERVAL 55 DAY), '18:30:00'), 24, 12000.00, 'https://vivemar.com.mx/wp-content/uploads/2022/01/Vivemar_Liberacion-%E2%80%93-monitoreo-nocturno-new-3.jpg', 1),
    (2, 2, 'Sendero Mirador Ostional', TIMESTAMP(DATE_SUB(@hoy, INTERVAL 16 DAY), '07:00:00'), TIMESTAMP(DATE_SUB(@hoy, INTERVAL 16 DAY), '10:00:00'), 18, 18000.00, 'https://wpapi.larepublica.net/wp-content/uploads/2018/09/20180926141859.trekking.jpg', 1),
    (3, 3, 'Tour nocturno de anidación', TIMESTAMP(DATE_ADD(@hoy, INTERVAL 7 DAY), '19:00:00'), TIMESTAMP(DATE_ADD(@hoy, INTERVAL 7 DAY), '21:30:00'), 16, 20000.00, 'https://www.ucr.ac.cr/medios/fotos/2021/nin%CC%83os-y-tortugas-lora6125434704b16.jpeg', 1),
    (4, 4, 'Limpieza comunitaria de playa', TIMESTAMP(DATE_ADD(@hoy, INTERVAL 14 DAY), '08:00:00'), TIMESTAMP(DATE_ADD(@hoy, INTERVAL 14 DAY), '12:00:00'), 30, 5000.00, 'https://juventud.gob.do/wp-content/uploads/2023/03/Playita-con-bolsa-scaled.jpg', 1),
    (5, 1, 'Charla y liberación al atardecer', TIMESTAMP(DATE_ADD(@hoy, INTERVAL 22 DAY), '16:00:00'), TIMESTAMP(DATE_ADD(@hoy, INTERVAL 22 DAY), '18:00:00'), 20, 14000.00, '', 1),
    (6, 2, 'Sendero costero al amanecer', TIMESTAMP(DATE_ADD(@hoy, INTERVAL 3 DAY), '06:00:00'), TIMESTAMP(DATE_ADD(@hoy, INTERVAL 3 DAY), '09:00:00'), 18, 18000.00, 'https://wpapi.larepublica.net/wp-content/uploads/2018/09/20180926141859.trekking.jpg', 1),
    (7, 2, 'Caminata de prueba inactiva', TIMESTAMP(DATE_ADD(@hoy, INTERVAL 30 DAY), '09:00:00'), TIMESTAMP(DATE_ADD(@hoy, INTERVAL 30 DAY), '12:00:00'), 10, 15000.00, '', 2);

INSERT INTO fide_guia_tb (id_guia, id_usuario, fecha_ingreso, disponibilidad, id_estado) VALUES
    (1, 3, DATE_SUB(@hoy, INTERVAL 90 DAY), 1, 1),
    (2, 4, DATE_SUB(@hoy, INTERVAL 30 DAY), 1, 1);

INSERT INTO fide_actividad_guia_tb (id_actividad, id_guia, fecha_asignacion, id_estado) VALUES
    (1, 1, DATE_SUB(@hoy, INTERVAL 60 DAY), 1),
    (3, 1, DATE_SUB(@hoy, INTERVAL 4 DAY), 1),
    (4, 1, DATE_SUB(@hoy, INTERVAL 2 DAY), 1);

-- El cliente demo tiene historial, pagos pendientes y una reserva cancelada.
-- Las canceladas no consumen cupo; cabecera y detalle comparten estado.
INSERT INTO fide_reservacion_tb (id_reservacion, id_usuario, id_estado, fecha_reservacion, monto_total) VALUES
    (1, 2, 4, DATE_SUB(@hoy, INTERVAL 60 DAY), 24000.00),
    (2, 2, 5, DATE_SUB(@hoy, INTERVAL 20 DAY), 18000.00),
    (3, 2, 4, DATE_SUB(@hoy, INTERVAL 4 DAY), 40000.00),
    (4, 2, 3, DATE_SUB(@hoy, INTERVAL 2 DAY), 15000.00),
    (5, 2, 4, DATE_SUB(@hoy, INTERVAL 1 DAY), 14000.00),
    (6, 2, 3, NOW(), 36000.00);

INSERT INTO fide_actividad_detalle_tb
    (id_reservacion, id_actividad, cantidad_personas, precio_unitario, subtotal, id_estado)
VALUES
    (1, 1, 2, 12000.00, 24000.00, 4),
    (2, 2, 1, 18000.00, 18000.00, 5),
    (3, 3, 2, 20000.00, 40000.00, 4),
    (4, 4, 3, 5000.00, 15000.00, 3),
    (5, 5, 1, 14000.00, 14000.00, 4),
    (6, 6, 2, 18000.00, 36000.00, 3);

COMMIT;
