<?php
session_start();

// Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$errores = [];

// Valores tal como llegaron, para saber si vienen vacíos y para volver a llenar el formulario
$emailCrudo = filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW);
$claveCruda = filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW);
$emailCrudo = is_string($emailCrudo) ? trim($emailCrudo) : '';
$claveCruda = is_string($claveCruda) ? trim($claveCruda) : '';

// Validación con filter_input(): devuelve null si no llegó y false si no pasa el filtro
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$clave = filter_input(INPUT_POST, 'clave', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 999999], // entero positivo de hasta 6 cifras
]);

if ($emailCrudo === '') {
    $errores[] = 'El correo electrónico es obligatorio.';
} elseif ($email === null || $email === false) {
    $errores[] = 'El correo electrónico no es válido.';
}

if ($claveCruda === '') {
    $errores[] = 'La clave numérica es obligatoria.';
} elseif ($clave === null || $clave === false) {
    $errores[] = 'La clave debe ser un número entero positivo de hasta 6 cifras.';
}

if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['previo']  = ['email' => $emailCrudo, 'clave' => $claveCruda];
    header('Location: form.php');
    exit;
}

// Se guardan los datos ya validados; la transformación se hace al presentarlos
$_SESSION['resultado'] = ['email' => $email, 'clave' => $clave];
header('Location: resultado.php');
exit;
