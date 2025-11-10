

<?php
// Esto es como CONECTARSE 
$conexion = new mysqli("localhost", "root", "", "JamesBond");

// Obtener los datos que escribiste en el formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$mensaje = $_POST['mensaje'];

// Así agregas registros a la base de datos, hazlo desde html
$sql = "INSERT INTO usuarios (nombre, email, mensaje)
        VALUES ('$nombre', '$email', '$mensaje')";
// OPCIONAL verifica si se conecta
if ($conexion->query($sql) === TRUE) {
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}
?>