<?php

session_start();


function limpiar($texto) {
    return trim(htmlspecialchars($texto));
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificamos el token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['mensaje'] = "Error de seguridad, vuelve a intentarlo.";
        header("Location: index.php");
        exit;
    }

    
    $nombre = limpiar($_POST['nombre'] ?? '');
    $correo = limpiar($_POST['correo'] ?? '');
    $mensaje = limpiar($_POST['mensaje'] ?? '');

    $errores = [];

    
    if ($nombre === '' || strlen($nombre) < 2) {
        $errores[] = "El nombre es obligatorio y debe tener al menos 2 caracteres.";
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es válido.";
    }
    if ($mensaje === '' || strlen($mensaje) < 10) {
        $errores[] = "El mensaje debe tener al menos 10 caracteres.";
    }

    
    if (empty($errores)) {
        
        $linea = date("Y-m-d H:i:s") . " | Nombre: $nombre | Correo: $correo | Mensaje: $mensaje\n";
        file_put_contents("mensajes.txt", $linea, FILE_APPEND);

        $_SESSION['mensaje'] = "¡Gracias $nombre! Tu mensaje fue enviado correctamente.";
    } else {
       
        $_SESSION['mensaje'] = implode("<br>", $errores);
    }

    header("Location: index.php");
    exit;
} else {
   
    header("Location: index.php");
    exit;
}
