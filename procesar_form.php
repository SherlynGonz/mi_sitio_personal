<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    if (empty($name) || empty($email) || empty($message)) {
        echo '
        <link rel="stylesheet" href="style.css">
        <div class="confirmation-container">
            <div class="confirmation-box">
                <div class="icon-error">&#10060;</div>
                <h2 class="confirmation-title">Error al enviar</h2>
                <p class="confirmation-message">Por favor completa todos los campos antes de enviar el mensaje.</p>
                <a href="contacto.html" class="btn-secondary">Volver al formulario</a>
            </div>
        </div>';
        exit;
    }

    
    $conexion = new mysqli(
        "sql213.infinityfree.com",   
        "if0_40451105",             
        "SherlynG14", 
        "if0_40451105_contacto_db"  
    );

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $sql = "INSERT INTO mensajes (nombre, email, mensaje)
            VALUES ('$name', '$email', '$message')";

    if ($conexion->query($sql) === TRUE) {
        echo '
        <link rel="stylesheet" href="style.css">
        <div class="confirmation-container">
            <div class="confirmation-box">
                <div class="icon-success">&#10004;</div>
                <h2 class="confirmation-title">¡Mensaje enviado!</h2>
                <p class="confirmation-message">Gracias por contactarme, <strong>'.$name.'</strong>. Tu mensaje fue registrado correctamente.</p>
                <a href="index.php" class="btn-secondary">Volver al inicio</a>
            </div>
        </div>';
    } else {
        echo '
        <link rel="stylesheet" href="style.css">
        <div class="confirmation-container">
            <div class="confirmation-box">
                <div class="icon-error">&#10060;</div>
                <h2 class="confirmation-title">Error</h2>
                <p class="confirmation-message">Ocurrió un problema al guardar el mensaje.<br>'.$conexion->error.'</p>
                <a href="contacto.html" class="btn-secondary">Volver</a>
            </div>
        </div>';
    }

    $conexion->close();

} else {
    header("Location: contacto.html");
    exit;
}
?>