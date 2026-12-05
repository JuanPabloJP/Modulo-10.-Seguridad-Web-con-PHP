<?php
$errores    = [];
$comentario = '';
$enviado    = false;

// Etiquetas permitidas, en el formato que pide strip_tags()
$permitidas = '<b><i><p><br><ul><ol><li>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comentario = filter_input(INPUT_POST, 'comentario', FILTER_UNSAFE_RAW);
    $comentario = is_string($comentario) ? trim($comentario) : '';

    if ($comentario === '') {
        $errores[] = 'El comentario es obligatorio.';
    } else {
        // 1) strip_tags() quita todas las etiquetas menos las permitidas.
        //    Si el resultado cambia, el comentario traía alguna etiqueta no permitida.
        $traeOtrasEtiquetas = strip_tags($comentario, $permitidas) !== $comentario;

        // 2) strip_tags() deja pasar los atributos de las etiquetas permitidas,
        //    por ejemplo <b onmouseover="alert(1)">. Por eso, con preg_replace() se
        //    quitan las permitidas "limpias" (sin atributos) y se revisa que no quede
        //    ninguna otra etiqueta.
        $sinPermitidas  = preg_replace('/<\/?(b|i|p|br|ul|ol|li)\s*\/?>/i', '', $comentario);
        $traeAtributos  = preg_match('/<[a-z\/!?]/i', $sinPermitidas) === 1;

        if ($traeOtrasEtiquetas || $traeAtributos) {
            $errores[] = 'Solo se permiten las etiquetas enlistadas.';
        } else {
            $enviado = true;
        }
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
    <title>Comentarios</title>
</head>
<body>
    <h1>Comentarios</h1>

    <?php if ($enviado): ?>
        <p>¡Gracias! Tu comentario se publicó así:</p>
        <!-- Ya se verificó que solo trae etiquetas permitidas y sin atributos -->
        <div style="border: 1px solid #ccc; padding: 10px;">
            <?php echo $comentario; ?>
        </div>
        <p><a href="index.php">Escribir otro comentario</a></p>
    <?php else: ?>

        <?php if (!empty($errores)): ?>
            <ul style="color: red;">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="index.php" method="post">
            <p>
                <label for="comentario">Ingresa un comentario:</label><br>
                <!-- El texto se escapa para que el HTML se vea como texto dentro de la caja -->
                <textarea id="comentario" name="comentario" rows="8" cols="60"><?php echo e($comentario); ?></textarea>
            </p>
            <p>Se permiten las etiquetas <?php echo e('<b> <i> <p> <br> <ul> <ol> <li>'); ?> (sin atributos)</p>
            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>
