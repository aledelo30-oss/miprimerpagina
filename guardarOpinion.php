<?php
$conexion = new mysqli("localhost","root","3306","movimientoyestabilidad");
$correo = $_POST['correo'];
$opinion = $_POST['opinion'];

$sql = "INSERT INTO opiniones (correo, opinion) VALUES ('$correo', '$opinion')";
if($conexion->query($sql) === TRUE){
    echo "Opinión enviada correctamente";
} else {
    echo "Error: " . $conexion->error;
}
?>
