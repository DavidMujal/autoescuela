DROP DATABASE IF EXISTS autoescuela;
CREATE DATABASE autoescuela;
USE autoescuela;

-- =========================
-- TABLA CLIENTES
-- =========================
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    dni VARCHAR(20) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    borrado TINYINT DEFAULT 0
);

-- =========================
-- TABLA PROFESORES
-- =========================
CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    borrado TINYINT DEFAULT 0
);

-- =========================
-- TABLA VEHICULOS
-- =========================
CREATE TABLE vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20) NOT NULL,
    modelo VARCHAR(100),
    profesor_id INT,
    borrado TINYINT DEFAULT 0,
    FOREIGN KEY (profesor_id) REFERENCES profesores(id)
);

-- =========================
-- TABLA CLASES
-- =========================
CREATE TABLE clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    profesor_id INT,
    vehiculo_id INT,
    fecha DATE,
    hora TIME,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (profesor_id) REFERENCES profesores(id),
    FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id)
);

-- =========================
-- INSERTAR 50 CLIENTES
-- =========================
INSERT INTO clientes (nombre,dni,telefono,email) VALUES
('Cliente1','00000001A','600000001','cliente1@mail.com'),
('Cliente2','00000002A','600000002','cliente2@mail.com'),
('Cliente3','00000003A','600000003','cliente3@mail.com'),
('Cliente4','00000004A','600000004','cliente4@mail.com'),
('Cliente5','00000005A','600000005','cliente5@mail.com'),
('Cliente6','00000006A','600000006','cliente6@mail.com'),
('Cliente7','00000007A','600000007','cliente7@mail.com'),
('Cliente8','00000008A','600000008','cliente8@mail.com'),
('Cliente9','00000009A','600000009','cliente9@mail.com'),
('Cliente10','00000010A','600000010','cliente10@mail.com'),
('Cliente11','00000011A','600000011','cliente11@mail.com'),
('Cliente12','00000012A','600000012','cliente12@mail.com'),
('Cliente13','00000013A','600000013','cliente13@mail.com'),
('Cliente14','00000014A','600000014','cliente14@mail.com'),
('Cliente15','00000015A','600000015','cliente15@mail.com'),
('Cliente16','00000016A','600000016','cliente16@mail.com'),
('Cliente17','00000017A','600000017','cliente17@mail.com'),
('Cliente18','00000018A','600000018','cliente18@mail.com'),
('Cliente19','00000019A','600000019','cliente19@mail.com'),
('Cliente20','00000020A','600000020','cliente20@mail.com'),
('Cliente21','00000021A','600000021','cliente21@mail.com'),
('Cliente22','00000022A','600000022','cliente22@mail.com'),
('Cliente23','00000023A','600000023','cliente23@mail.com'),
('Cliente24','00000024A','600000024','cliente24@mail.com'),
('Cliente25','00000025A','600000025','cliente25@mail.com'),
('Cliente26','00000026A','600000026','cliente26@mail.com'),
('Cliente27','00000027A','600000027','cliente27@mail.com'),
('Cliente28','00000028A','600000028','cliente28@mail.com'),
('Cliente29','00000029A','600000029','cliente29@mail.com'),
('Cliente30','00000030A','600000030','cliente30@mail.com'),
('Cliente31','00000031A','600000031','cliente31@mail.com'),
('Cliente32','00000032A','600000032','cliente32@mail.com'),
('Cliente33','00000033A','600000033','cliente33@mail.com'),
('Cliente34','00000034A','600000034','cliente34@mail.com'),
('Cliente35','00000035A','600000035','cliente35@mail.com'),
('Cliente36','00000036A','600000036','cliente36@mail.com'),
('Cliente37','00000037A','600000037','cliente37@mail.com'),
('Cliente38','00000038A','600000038','cliente38@mail.com'),
('Cliente39','00000039A','600000039','cliente39@mail.com'),
('Cliente40','00000040A','600000040','cliente40@mail.com'),
('Cliente41','00000041A','600000041','cliente41@mail.com'),
('Cliente42','00000042A','600000042','cliente42@mail.com'),
('Cliente43','00000043A','600000043','cliente43@mail.com'),
('Cliente44','00000044A','600000044','cliente44@mail.com'),
('Cliente45','00000045A','600000045','cliente45@mail.com'),
('Cliente46','00000046A','600000046','cliente46@mail.com'),
('Cliente47','00000047A','600000047','cliente47@mail.com'),
('Cliente48','00000048A','600000048','cliente48@mail.com'),
('Cliente49','00000049A','600000049','cliente49@mail.com'),
('Cliente50','00000050A','600000050','cliente50@mail.com');

-- =========================
-- INSERTAR 10 PROFESORES
-- =========================
INSERT INTO profesores (nombre,telefono) VALUES
('Profesor1','600111111'),
('Profesor2','600111112'),
('Profesor3','600111113'),
('Profesor4','600111114'),
('Profesor5','600111115'),
('Profesor6','600111116'),
('Profesor7','600111117'),
('Profesor8','600111118'),
('Profesor9','600111119'),
('Profesor10','600111120');

-- =========================
-- INSERTAR 5 VEHICULOS
-- =========================
INSERT INTO vehiculos (matricula,modelo,profesor_id) VALUES
('1111AAA','Seat Ibiza',1),
('2222BBB','Ford Fiesta',2),
('3333CCC','Toyota Yaris',3),
('4444DDD','Opel Corsa',4),
('5555EEE','Renault Clio',5);