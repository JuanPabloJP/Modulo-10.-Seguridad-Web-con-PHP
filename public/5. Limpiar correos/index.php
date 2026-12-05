<?php
$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana (123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    "\u{FEFF}victoria@mail.com.mx",  // trae un carácter invisible (BOM) al inicio
    '@mail.com.mx',
    "felix_jk@mail.com.mx\n",        // comillas dobles: \n es un salto de línea real
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,',
];

$procesados = [];

foreach ($correos as $correo) {
    $revisado = [
        'original' => $correo,
        'limpio'   => null,
        'valido'   => null,
        'estatus'  => null,
    ];

    // FILTER_SANITIZE_EMAIL elimina todo lo que no puede ir en un correo:
    // espacios, paréntesis, comas, saltos de línea, caracteres invisibles, etc.
    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);
    $revisado['limpio'] = $limpio;

    // Se valida el original y, si no pasa, el limpio
    $originalValido = filter_var($correo, FILTER_VALIDATE_EMAIL);
    $limpioValido   = filter_var($limpio, FILTER_VALIDATE_EMAIL);

    if ($originalValido !== false) {
        $revisado['valido']  = $originalValido;
        $revisado['estatus'] = 'OK';          // válido sin necesidad de limpiarlo
    } elseif ($limpioValido !== false) {
        $revisado['valido']  = $limpioValido;
        $revisado['estatus'] = 'REVISAR';     // válido solo después de limpiarlo
    } else {
        $revisado['valido']  = false;
        $revisado['estatus'] = 'INVÁLIDO';    // inválido aun después de limpiarlo
    }

    $procesados[] = $revisado;
}

// Escapa para HTML y hace visibles los caracteres que no se ven en pantalla
function mostrar($texto): string
{
    $texto = htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    return str_replace(["\u{FEFF}", "\n"], ['<mark>[BOM]</mark>', '<mark>\n</mark>'], $texto);
}

$colores = ['OK' => 'green', 'REVISAR' => 'orange', 'INVÁLIDO' => 'red'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Limpiar correos</title>
</head>
<body>
    <h1>Limpiar correos</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Original</th>
                <th>Limpio</th>
                <th>Validado</th>
                <th>Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($procesados as $r): ?>
                <tr>
                    <td><?php echo mostrar($r['original']); ?></td>
                    <td><?php echo mostrar($r['limpio']); ?></td>
                    <td><?php echo $r['valido'] === false ? '<em>false</em>' : mostrar($r['valido']); ?></td>
                    <td style="color: <?php echo $colores[$r['estatus']]; ?>;">
                        <strong><?php echo $r['estatus']; ?></strong>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
