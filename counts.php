<?php
include 'conexion.php';

// Obtener la cantidad de médicos
$query = "SELECT COUNT(*) AS count FROM Medicos";
$result = $conn->query($query);
$medicos = $result->fetch_assoc()['count'];

// Obtener la cantidad de pacientes
$query = "SELECT COUNT(*) AS count FROM Pacientes";
$result = $conn->query($query);
$pacientes = $result->fetch_assoc()['count'];

// Obtener la cantidad de citas
$query = "SELECT COUNT(*) AS count FROM Citas";
$result = $conn->query($query);
$citas = $result->fetch_assoc()['count'];

// Devolver los datos en formato JSON
echo json_encode([
    'medicos' => $medicos,
    'pacientes' => $pacientes,
    'citas' => $citas
]);
?>