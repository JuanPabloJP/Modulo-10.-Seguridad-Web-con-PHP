<?php
const EDAD_MINIMA = 18;
const EDAD_MAXIMA = 99;

$errores = [];
$enviado = false;

// Valores para volver a llenar el formulario si hay errores
$nombre = '';
$email  = '';
$edad   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // filter_input() lee directamente de la petición (INPUT_POST), no de $_POST.
    // Devuelve null si la variable no existe y false si no pasa el filtro.

    // Nombre: se recibe como texto y se escapa al mostrarlo (htmlspecialchars)
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW);
    $nombre = is_string($nombre) ? trim($nombre) : '';

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    // Edad: entero dentro del rango indicado en las opciones
    $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => EDAD_MINIMA,
            'max_range' => EDAD_MAXIMA,
        ],
    ]);

    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if ($email === null || $email === false) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }

    if ($edad === null || $edad === false) {
        $errores[] = 'Debe ser mayor de ' . EDAD_MINIMA . ' años y menor de ' . EDAD_MAXIMA . '.';
    }

    if (empty($errores)) {
        $enviado = true;
    } else {
        // Para volver a llenar los campos se usa lo que escribió el usuario
        $email = (string) filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW);
        $edad  = (string) filter_input(INPUT_POST, 'edad', FILTER_UNSAFE_RAW);
    }
}

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro al boletín</title>
</head>
<body>
    <h1>Formulario de registro al boletín</h1>

    <?php if ($enviado): ?>
        <p>¡Gracias, <?php echo e($nombre); ?>! Te registraste con el correo
           <strong><?php echo e($email); ?></strong>.</p>
        <p><a href="index.php">Registrar a otra persona</a></p>
    <?php else: ?>
        <p>Solo para mayores de <?php echo EDAD_MINIMA; ?> años</p>

        <?php if (!empty($errores)): ?>
            <ul style="color: red;">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="index.php" method="post" novalidate>
            <p>
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo e($nombre); ?>">
            </p>
            <p>
                <label for="email">Dirección de correo electrónico:</label>
                <input type="email" id="email" name="email" value="<?php echo e($email); ?>">
            </p>
            <p>
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad"
                       min="<?php echo EDAD_MINIMA; ?>" max="<?php echo EDAD_MAXIMA; ?>"
                       value="<?php echo e($edad); ?>">
            </p>
            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>
