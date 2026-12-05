<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Se pasa la fecha y hora del cierre (timestamp) por el query string:
    // login-form.php?finalizada=1733380000
    $queryString = http_build_query(['finalizada' => time()]);
    header('Location: ./login-form.php?' . $queryString);
    exit;
}

http_response_code(400);
exit;
