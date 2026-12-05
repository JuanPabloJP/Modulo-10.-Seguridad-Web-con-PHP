<?php
session_start();

// Errores y valores previos que dejó procesar.php (se leen una sola vez)
$errores = $_SESSION['errores'] ?? [];
$previo  = $_SESSION['previo']  ?? ['email' => '', 'clave' => ''];
unset($_SESSION['errores'], $_SESSION['previo']);

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
    <h1>Formulario</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="procesar.php" method="post" novalidate>
        <p>
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" value="<?php echo e($previo['email']); ?>">
        </p>
        <p>
            <label for="clave">Clave numérica:</label>
            <input type="number" id="clave" name="clave" min="1" max="999999" value="<?php echo e($previo['clave']); ?>">
        </p>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
