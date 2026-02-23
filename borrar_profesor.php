<?php
include("conexion.php");

$id = $_GET['id'];

mysqli_query($conexion, "UPDATE profesores SET borrado=1 WHERE id=$id");

header("Location: profesores.php");
?>