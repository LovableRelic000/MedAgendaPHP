<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $idMedico = $_POST['medico'];
    $idPaciente = $_SESSION['user_id'];

    $query = "INSERT INTO Citas (fecha, hora, idPaciente, idMedico) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssii", $fecha, $hora, $idPaciente, $idMedico);

    if ($stmt->execute()) {
        echo "Cita agendada exitosamente.";
        header("Location: perfil_paciente.php");
    } else {
        echo "Error al agendar la cita: " . $stmt->error;
    }
}
?>