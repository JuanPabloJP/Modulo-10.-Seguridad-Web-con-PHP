<?php
$errores = [];
$new_password_ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword     = filter_input(INPUT_POST, 'new_password', FILTER_UNSAFE_RAW);
    $confirmPassword = filter_input(INPUT_POST, 'confirm_password', FILTER_UNSAFE_RAW);

    // Si el campo no llegó (null) o llegó como arreglo (false), se trata como vacío
    $newPassword     = is_string($newPassword) ? $newPassword : '';
    $confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

    // Al menos: 1 minúscula, 1 mayúscula, 1 número y 1 carácter especial;
    // sin espacios ni saltos de línea; de 8 a 24 caracteres.
    // \z (en lugar de $) evita que se acepte un salto de línea al final.
    // /u cuenta caracteres como ñ o á como uno solo.
    $regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,24}\z/u';

    if ($newPassword === '') {
        $errores[] = 'La nueva contraseña es obligatoria.';
    } elseif (preg_match($regexNewPassword, $newPassword) !== 1) {
        $errores[] = 'La contraseña no cumple con los requisitos.';
    }

    if ($newPassword !== '' && $newPassword !== $confirmPassword) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    $new_password_ok = empty($errores);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseñas</title>
</head>
<body>
    <h1>Formulario para crear contraseñas</h1>

    <?php if ($new_password_ok): ?>
        <p>¡Contraseña creada correctamente!</p>
        <p><a href="index.php">Crear otra contraseña</a></p>
    <?php else: ?>

        <?php if (!empty($errores)): ?>
            <ul style="color: red;">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- Por seguridad, los campos de contraseña nunca se vuelven a llenar -->
        <form action="index.php" method="post">
            <p>
                <label for="new_password">Crea tu contraseña:</label>
                <input type="password" id="new_password" name="new_password">
            </p>
            <p>
                <label for="confirm_password">Confirma tu contraseña:</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </p>
            <button type="submit">Enviar</button>
        </form>

        <p>La contraseña debe tener:</p>
        <ul>
            <li>Al menos una letra minúscula</li>
            <li>Al menos una letra mayúscula</li>
            <li>Al menos un número</li>
            <li>Al menos un carácter especial</li>
            <li>No puede contener espacios en blanco ni saltos de línea</li>
            <li>Debe tener una longitud entre 8 a 24 caracteres</li>
        </ul>
    <?php endif; ?>
</body>
</html>
