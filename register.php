<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombrePaciente = $_POST['nombrePaciente'];
    $nacimiento = $_POST['nacimiento'];
    $sexo = $_POST['sexo'];
    $sangre = $_POST['sangre'];
    $peso = $_POST['peso'];
    $estatura = $_POST['estatura'];
    $dir = $_POST['dir'];
    $correo = $_POST['correo'];
    $contra = password_hash($_POST['contra'], PASSWORD_DEFAULT); // Pa "encriptar" contraseña
    $telefono = $_POST['telefono'];
    $celular = $_POST['celular'];
    $enfermedades = $_POST['enfermedades'];
    $alergias = $_POST['alergias'];
    $detalles = $_POST['detalles'];
    $inhabilitado = 0; 

    $query = "INSERT INTO Pacientes (nombrePaciente, nacimiento, sexo, sangre, peso, estatura, dir, correo, contra, telefono, celular, enfermedades, alergias, detalles, inhabilitado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssiiisssssssi", $nombrePaciente, $nacimiento, $sexo, $sangre, $peso, $estatura, $dir, $correo, $contra, $telefono, $celular, $enfermedades, $alergias, $detalles, $inhabilitado);

    if ($stmt->execute()) {
        echo "Registro exitoso. Ahora puedes iniciar sesión.";
    } else {
        echo "Error en el registro: " . $stmt->error;
    }
}
?>
