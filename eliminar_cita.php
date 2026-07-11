<?php
session_start();
include 'conexion.php'; 

if ($_SESSION['tipo_cuenta'] != 'paciente') {
    header("Location: login.php");
    exit();
}

$idCita = $_GET['id'];

// Cambiar el estado de la cita a 'Cancelada'
$query = "UPDATE citas SET estado = 'Cancelada' WHERE idCita = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $idCita);

if ($stmt->execute()) {
    header("Location: perfil_paciente.php");
} else {
    echo "Error al cancelar la cita: " . $stmt->error;
}
?>