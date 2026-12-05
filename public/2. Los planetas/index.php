<?php
$planetas = [
    [
        'nombre'      => 'Mercurio',
        'descripcion' => 'Es el planeta más cercano al Sol y el más pequeño del sistema solar. No tiene lunas y su superficie, llena de cráteres, pasa de más de 400 °C de día a −180 °C de noche.',
    ],
    [
        'nombre'      => 'Venus',
        'descripcion' => 'Es el segundo planeta desde el Sol y similar a la Tierra en tamaño. Su densa atmósfera de dióxido de carbono provoca un efecto invernadero que lo convierte en el planeta más caliente.',
    ],
    [
        'nombre'      => 'Tierra',
        'descripcion' => 'Es el tercer planeta desde el Sol y el único conocido con vida. Cerca del 71 % de su superficie está cubierta de agua y tiene un satélite natural: la Luna.',
    ],
    [
        'nombre'      => 'Marte',
        'descripcion' => 'Es el cuarto planeta desde el Sol, conocido como el planeta rojo por el óxido de hierro de su superficie. Alberga el Monte Olimpo, el volcán más grande del sistema solar.',
    ],
    [
        'nombre'      => 'Júpiter',
        'descripcion' => 'Es el quinto planeta desde el Sol y el más grande del sistema solar. Es un gigante gaseoso famoso por la Gran Mancha Roja, una tormenta más grande que la Tierra.',
    ],
    [
        'nombre'      => 'Saturno',
        'descripcion' => 'Es el sexto planeta desde el Sol, célebre por su sistema de anillos formado por hielo y roca. Es tan poco denso que flotaría en el agua.',
    ],
    [
        'nombre'      => 'Urano',
        'descripcion' => 'Es el séptimo planeta desde el Sol, un gigante helado que gira prácticamente acostado, con su eje inclinado unos 98 grados.',
    ],
    [
        'nombre'      => 'Neptuno',
        'descripcion' => 'Es el octavo y más lejano planeta desde el Sol. Es un gigante helado de color azul intenso con los vientos más rápidos registrados en el sistema solar.',
    ],
];

$planetaElegido = $_GET['planeta'] ?? NULL;

// Validación estricta: solo enteros dentro del rango de índices del arreglo.
// filter_var rechaza arreglos (?planeta[]=1), decimales y texto como "1abc".
$indice = filter_var($planetaElegido, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => count($planetas) - 1],
]);

$valido = !is_null($planetaElegido) && $indice !== false && array_key_exists($indice, $planetas);

if ($valido) {
    $nombre      = $planetas[$indice]['nombre'];
    $descripcion = $planetas[$indice]['descripcion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>

    <?php if ($valido): ?>
        <h2><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p><?php echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al <?php echo count($planetas) - 1; ?>) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>
