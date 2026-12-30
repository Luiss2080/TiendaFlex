<?php

/**
 * Carga de variables de entorno desde .env (o el archivo indicado).
 * Las variables reales del sistema tienen prioridad sobre el archivo.
 */
class Env
{
    public static function load($file = null)
    {
        $file = $file ?: dirname(__DIR__, 2) . '/.env';
        if (!is_file($file)) {
            return;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, " \t\"'");
            $real = getenv($name);
            $_ENV[$name] = $real !== false ? $real : $value;
        }
    }
}
