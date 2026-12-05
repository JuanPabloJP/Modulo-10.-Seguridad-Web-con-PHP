<?php
session_start();

// Sin datos en sesión (acceso directo): regresar al formulario
if (empty($_SESSION['resultado'])) {
    header('Location: form.php');
    exit;
}

$datos = $_SESSION['resultado'];

// a) Correo solo en minúsculas (mb_ respeta acentos y ñ)
$email = mb_strtolower($datos['email'], 'UTF-8');

// b) Clave de 6 cifras, rellenando con ceros a la izquierda: 123 -> 000123
$clave = str_pad((string) $datos['clave'], 6, '0', STR_PAD_LEFT);

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado</h1>
    <p><strong>Correo electrónico:</strong> <?php echo e($email); ?></p>
    <p><strong>Clave numérica:</strong> <?php echo e($clave); ?></p>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
