<?php
include("conexion.php");

$sql = "SELECT * FROM clientes WHERE borrado = 0";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>
</head>
<body>

<h1>LISTADO DE CLIENTES</h1>

<a href="index.php">Volver al menú</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>DNI</th>
    <th>Telefono</th>
    <th>Email</th>
</tr>

<?php
while($fila = mysqli_fetch_assoc($resultado)){
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['nombre']."</td>";
    echo "<td>".$fila['dni']."</td>";
    echo "<td>".$fila['telefono']."</td>";
    echo "<td>".$fila['email']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>