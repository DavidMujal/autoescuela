<?php
include("conexion.php");

$clientes = mysqli_query($conexion,"SELECT * FROM clientes WHERE borrado=0");

$sql = "SELECT c.*, cl.nombre as cliente, p.nombre as profesor, v.matricula
        FROM clases c
        JOIN clientes cl ON c.cliente_id = cl.id
        JOIN profesores p ON c.profesor_id = p.id
        JOIN vehiculos v ON c.vehiculo_id = v.id
        ORDER BY fecha, hora";

$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clases</title>
</head>
<body>

<h1>AGENDA DE CLASES</h1>
<a href="index.php">Volver al menú</a>

<h3>Nueva Clase</h3>
<form method="POST" action="guardar_clase.php">

Cliente:
<select name="cliente">
<?php
while($c = mysqli_fetch_assoc($clientes)){
    echo "<option value='".$c['id']."'>".$c['nombre']."</option>";
}
?>
</select>

Fecha: <input type="date" name="fecha" required>
Hora: <input type="time" name="hora" required>

<input type="submit" value="Crear Clase">

</form>

<br>

<table border="1">
<tr>
    <th>Fecha</th>
    <th>Hora</th>
    <th>Cliente</th>
    <th>Profesor</th>
    <th>Vehiculo</th>
</tr>

<?php
while($fila = mysqli_fetch_assoc($resultado)){
    echo "<tr>";
    echo "<td>".$fila['fecha']."</td>";
    echo "<td>".$fila['hora']."</td>";
    echo "<td>".$fila['cliente']."</td>";
    echo "<td>".$fila['profesor']."</td>";
    echo "<td>".$fila['matricula']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>