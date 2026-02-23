<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Autoescuela</title>
</head>
<body>

<h1>GESTIÓN AUTOESCUELA</h1>

<hr>

<h2>Menú principal</h2>

<ul>
    <li><a href="clientes.php">Gestión de Clientes</a></li>
    <li><a href="profesores.php">Gestión de Profesores</a></li>
    <li><a href="vehiculos.php">Gestión de Vehículos</a></li>
    <li><a href="clases.php">Agenda de Clases</a></li>
</ul>

<hr>

<h3>Estado del sistema</h3>

<?php
if($conexion){
    echo "✔ Conectado correctamente a la base de datos";
}else{
    echo "❌ Error de conexión";
}
?>

</body>
</html>