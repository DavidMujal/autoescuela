# AUTOESCUELA - Práctica PHP + SQL

Aplicación web desarrollada en PHP, MySQL y HTML para la gestión de una autoescuela.

---

## 📋 REQUISITOS

- XAMPP (Apache + MySQL)
- PHP 7 o superior
- Navegador web
- GitHub

---

## ⚙️ INSTALACIÓN EN WINDOWS

1. Instalar XAMPP.
2. Iniciar Apache y MySQL desde el panel de control.
3. Copiar la carpeta `autoescuela` dentro de:

   C:\xampp\htdocs

4. Crear la base de datos:

   - Entrar en http://localhost/phpmyadmin
   - Crear base de datos llamada `autoescuela`
   - Ejecutar el script SQL de creación de tablas
   - Ejecutar el script de inserción de datos (50 clientes, 10 profesores, 5 vehículos)

5. Acceder a la aplicación desde:

   http://localhost/autoescuela/index.php

O desde la IP del equipo:

   http://192.168.3.196/autoescuela/index.php

---

## 🗄️ ESTRUCTURA DE LA BASE DE DATOS

Tablas:

- clientes
- profesores
- vehiculos
- clases

Relaciones:

- Un cliente puede tener muchas clases
- Un profesor puede tener muchas clases
- Un vehículo puede tener muchas clases
- Un vehículo tiene asignado un profesor

---

## 👥 FUNCIONALIDADES

### Clientes
- Listar clientes
- Crear cliente
- Marcar como borrado

### Profesores
- Listar profesores
- Crear profesor
- Marcar como borrado

### Vehículos
- Listar vehículos
- Crear vehículo
- Asignar profesor
- Marcar como borrado

### Clases
- Crear clase
- Asignación automática de profesor y vehículo
- Máximo 1 clase por cliente al día
- Clases de lunes a viernes
- Horario entre 10:00 y 17:00
- Profesor máximo 4 horas al día
- No duplicar profesor ni vehículo a la misma hora

---

## 📁 ARCHIVOS PRINCIPALES

- index.php
- conexion.php
- clientes.php
- profesores.php
- vehiculos.php
- clases.php

---

## 👨‍💻 AUTOR

Alumno: David
Repositorio: autoescuela