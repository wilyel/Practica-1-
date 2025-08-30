<?php

session_start();


$errores = [];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

 
    if (empty($_POST["nombre"])) {
        $errores["nombre"] = "El nombre es obligatorio";
    }

    if (empty($_POST["correo"])) {
        $errores["correo"] = "El correo es obligatorio";
    } elseif (!filter_var($_POST["correo"], FILTER_VALIDATE_EMAIL)) {
        $errores["correo"] = "El correo no es válido";
    }

   
  if (empty($_POST["mensaje"])) {
        $errores["mensaje"] = "El mensaje es obligatorio";
    }

   if (count($errores) == 0) {
        $_SESSION["form_data"] = $_POST;
        header("Location: procesar.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Contacto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Formulario de Contacto</h2>
        <form method="POST">
            
            <div class="campo">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>">
                <?php if (isset($errores["nombre"])) { ?>
                    <p class="error"><?php echo $errores["nombre"]; ?></p>
                <?php } ?>
            </div>

            <div class="campo">
                <label>Correo:</label>
                <input type="email" name="correo" value="<?php echo isset($_POST['correo']) ? $_POST['correo'] : ''; ?>">
                <?php if (isset($errores["correo"])) { ?>
                    <p class="error"><?php echo $errores["correo"]; ?></p>
                <?php } ?>
            </div>

            <div class="campo">
                <label>Mensaje:</label>
                <textarea name="mensaje"><?php echo isset($_POST['mensaje']) ? $_POST['mensaje'] : ''; ?></textarea>
                <?php if (isset($errores["mensaje"])) { ?>
                    <p class="error"><?php echo $errores["mensaje"]; ?></p>
                <?php } ?>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>
