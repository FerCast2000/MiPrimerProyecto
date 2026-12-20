<?php
/**
 * Configuración general de la aplicación.
 * Centraliza los valores que pueden cambiar entre entornos.
 */

declare(strict_types=1);

define('APP_NAME', 'Mi Proyecto Base');
define('APP_ENV', 'local');
define('BASE_URL', ''); // Ejemplo: '/mi-proyecto-base' si se aloja en una subcarpeta.

date_default_timezone_set('America/Lima');

// En producción, configura los errores mediante el entorno del servidor.
if (APP_ENV === 'local') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
