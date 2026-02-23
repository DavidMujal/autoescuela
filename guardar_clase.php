<?php
include("conexion.php");

$cliente = $_POST['cliente'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];

$dia = date("N", strtotime($fecha));
if($dia > 5){
    die("Solo lunes a viernes");
}

if($hora < "10:00" || $hora > "17:00"){
    die("Horario permitido de 10:00 a 17:00");
}

$check = mysqli_query($conexion,"SELECT * FROM clases WHERE cliente_id=$cliente AND fecha='$fecha'");
if(mysqli_num_rows($check)>0){
    die("El cliente ya tiene clase ese día");
}

$profesor = mysqli_fetch_assoc(mysqli_query($conexion,"
SELECT p.id FROM profesores p
WHERE p.borrado=0
AND (SELECT COUNT(*) FROM clases c WHERE c.profesor_id=p.id AND c.fecha='$fecha') < 4
AND NOT EXISTS (SELECT 1 FROM clases c2 WHERE c2.profesor_id=p.id AND c2.fecha='$fecha' AND c2.hora='$hora')
ORDER BY (SELECT COUNT(*) FROM clases c3 WHERE c3.profesor_id=p.id) ASC
LIMIT 1
"));

if(!$profesor){
    die("No hay profesor disponible");
}

$vehiculo = mysqli_fetch_assoc(mysqli_query($conexion,"
SELECT v.id FROM vehiculos v
WHERE v.borrado=0
AND v.profesor_id=".$profesor['id']."
AND NOT EXISTS (SELECT 1 FROM clases c WHERE c.vehiculo_id=v.id AND c.fecha='$fecha' AND c.hora='$hora')
LIMIT 1
"));

if(!$vehiculo){
    die("No hay vehículo disponible");
}

mysqli_query($conexion,"
INSERT INTO clases (cliente_id,profesor_id,vehiculo_id,fecha,hora)
VALUES ($cliente,".$profesor['id'].",".$vehiculo['id'].",'$fecha','$hora')
");

header("Location: clases.php");
?>