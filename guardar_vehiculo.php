<?php
include("conexion.php");

$matricula = $_POST['matricula'];
$modelo = $_POST['modelo'];
$profesor_id = $_POST['profesor_id'];

mysqli_query($conexion, "INSERT INTO vehiculos (matricula,modelo,profesor_id) 
VALUES ('$matricula','$modelo',$profesor_id)");

header("Location: vehiculos.php");
?>