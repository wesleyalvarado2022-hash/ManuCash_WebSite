<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir y sanitizar datos
    $nombre = htmlspecialchars(strip_tags($_POST['nombre']));
    $dni = htmlspecialchars(strip_tags($_POST['dni']));
    $telefono = htmlspecialchars(strip_tags($_POST['telefono']));
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $asunto = htmlspecialchars(strip_tags($_POST['asunto']));
    $mensaje = htmlspecialchars(strip_tags($_POST['mensaje']));

    // Configuración del correo
    $destinatario = "wesleyloyaga@gmail.com";
    $subject = "Nuevo Contacto ManúCash: $asunto";

    // Cuerpo del mensaje en HTML
    $cuerpo = "
    <html>
    <head>
        <title>Nuevo Mensaje de Contacto</title>
    </head>
    <body style='font-family: Arial, sans-serif;'>
        <h2 style='color: #0C0F50;'>Nuevo Mensaje desde la Web ManúCash</h2>
        <p><strong>Nombre:</strong> $nombre</p>
        <p><strong>DNI:</strong> $dni</p>
        <p><strong>Teléfono:</strong> $telefono</p>
        <p><strong>Correo:</strong> $correo</p>
        <p><strong>Asunto:</strong> $asunto</p>
        <hr>
        <h3>Mensaje:</h3>
        <p>$mensaje</p>
    </body>
    </html>
    ";

    // Cabeceras
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: webmaster@manucash.com" . "\r\n"; // Ajustar según servidor
    $headers .= "Reply-To: $correo" . "\r\n";

    // Enviar correo
    if (mail($destinatario, $subject, $cuerpo, $headers)) {
        echo "<script>
            alert('¡Mensaje enviado con éxito! Nos pondremos en contacto contigo pronto.');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
            alert('Hubo un error al enviar el mensaje. Por favor intenta nuevamente.');
            window.location.href = 'index.php';
        </script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
