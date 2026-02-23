<?php
include("conexion.php");

$sql = "SELECT v.*, p.nombre as profesor 
        FROM vehiculos v
        LEFT JOIN profesores p ON v.profesor_id = p.id
        WHERE v.borrado = 0";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehiculos</title>
</head>
<body>

<h1>LISTADO DE VEHICULOS</h1>
<a href="index.php">Volver al menú</a>

<h3>Nuevo Vehículo</h3>
<form method="POST" action="guardar_vehiculo.php">
Matricula: <input type="text" name="matricula" required>
Modelo: <input type="text" name="modelo" required>

Profesor:
<select name="profesor_id">
<?php
$profesores = mysqli_query($conexion,"SELECT * FROM profesores WHERE borrado=0");
while($p = mysqli_fetch_assoc($profesores)){
    echo "<option value='".$p['id']."'>".$p['nombre']."</option>";
}
?>
</select>

<input type="submit" value="Guardar">
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Matricula</th>
    <th>Modelo</th>
    <th>Profesor</th>
    <th>Acciones</th>
</tr>

<?php
while($fila = mysqli_fetch_assoc($resultado)){
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['matricula']."</td>";
    echo "<td>".$fila['modelo']."</td>";
    echo "<td>".$fila['profesor']."</td>";
    echo "<td><a href='borrar_vehiculo.php?id=".$fila['id']."'>Borrar</a></td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>