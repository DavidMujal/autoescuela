<?php
include("conexion.php");

$id = $_GET['id'];

mysqli_query($conexion, "UPDATE vehiculos SET borrado=1 WHERE id=$id");

header("Location: vehiculos.php");
?>