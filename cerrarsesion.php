<?php
session_start();
session_unset(); // Elimina variables de sesión
session_destroy(); // Destruye sesión
header("Location: index.php"); // Regreso a index pa
exit();
?>
