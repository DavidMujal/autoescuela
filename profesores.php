<?php
include("conexion.php");

$sql = "SELECT * FROM profesores WHERE borrado = 0";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profesores</title>
</head>
<body>

<h1>LISTADO DE PROFESORES</h1>
<a href="index.php">Volver al menú</a>

<h3>Nuevo Profesor</h3>
<form method="POST" action="guardar_profesor.php">
Nombre: <input type="text" name="nombre" required>
Telefono: <input type="text" name="telefono" required>
<input type="submit" value="Guardar">
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Telefono</th>
    <th>Acciones</th>
</tr>

<?php
while($fila = mysqli_fetch_assoc($resultado)){
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['nombre']."</td>";
    echo "<td>".$fila['telefono']."</td>";
    echo "<td><a href='borrar_profesor.php?id=".$fila['id']."'>Borrar</a></td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>