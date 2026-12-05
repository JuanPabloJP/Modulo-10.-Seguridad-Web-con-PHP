<?php
// CURP: 4 letras, fecha AAMMDD, sexo (H/M), entidad federativa (NE = nacido en el extranjero),
// 3 consonantes internas, diferenciador de siglo y dígito verificador.
$regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM]'
           . '(AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)'
           . '[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';

// RFC con o sin homoclave: 3 letras (persona moral) o 4 (persona física), fecha AAMMDD
// y homoclave opcional. El modificador /u es necesario para que la Ñ se reconozca como un solo carácter.
$regexRFC = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/iu';

$errores = [];
$exito   = false;
$curp    = '';
$rfc     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curp = filter_input(INPUT_POST, 'curp', FILTER_UNSAFE_RAW);
    $rfc  = filter_input(INPUT_POST, 'rfc', FILTER_UNSAFE_RAW);

    // Si no llegó el campo (null) o llegó como arreglo (false), se trata como vacío.
    // Se quitan espacios y se pasa a mayúsculas para guardar un formato uniforme.
    $curp = is_string($curp) ? mb_strtoupper(trim($curp), 'UTF-8') : '';
    $rfc  = is_string($rfc)  ? mb_strtoupper(trim($rfc), 'UTF-8')  : '';

    if ($curp === '') {
        $errores[] = 'La CURP es obligatoria.';
    } elseif (preg_match($regexCURP, $curp) !== 1) {
        $errores[] = 'La CURP no tiene un formato válido.';
    }

    if ($rfc === '') {
        $errores[] = 'El RFC es obligatorio.';
    } elseif (preg_match($regexRFC, $rfc) !== 1) {
        $errores[] = 'El RFC no tiene un formato válido.';
    }

    $exito = empty($errores);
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
    <title>Registro con CURP y RFC</title>
</head>
<body>
    <?php if ($exito): ?>
        <h1>Registro de CURP y RFC exitoso</h1>
        <p><strong>CURP:</strong> <?php echo e($curp); ?></p>
        <p><strong>RFC:</strong> <?php echo e($rfc); ?></p>
        <p><a href="index.php">Registrar otros datos</a></p>
    <?php else: ?>
        <h1>Formulario de registro con CURP y RFC</h1>

        <?php if (!empty($errores)): ?>
            <ul style="color: red;">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="index.php" method="post">
            <p>
                <label for="curp">CURP:</label>
                <input type="text" id="curp" name="curp" maxlength="18" value="<?php echo e($curp); ?>">
            </p>
            <p>
                <label for="rfc">RFC:</label>
                <input type="text" id="rfc" name="rfc" maxlength="13" value="<?php echo e($rfc); ?>">
            </p>
            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>
