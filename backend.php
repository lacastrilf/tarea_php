<?php
require_once 'conexion.php';

if (!$_POST) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["nombre"]) && !empty($_POST["nombre"])) {
    $nombre = $_POST["nombre"];

    // Insertar en la base de datos
    $sql = "INSERT INTO nombres (nombre) VALUES (?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $nombre);
    
    if ($stmt->execute()) {
        echo "Nombre guardado: $nombre <br>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>