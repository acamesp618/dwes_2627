<?php
declare(strict_types=1);

// Carga automática de clases del framework y de los modelos.
// Los controladores los carga App (el nombre viene de la URL y se valida allí).

spl_autoload_register(function (string $clase): void {
    $nombre = strtolower($clase);

    $candidatos = [
        ROOT . 'libs/' . $nombre . '.php',
        ROOT . 'models/' . preg_replace('/model$/', '', $nombre) . '.model.php',
    ];

    foreach ($candidatos as $fichero) {
        if (is_file($fichero)) {
            require_once $fichero;
            return;
        }
    }
});
