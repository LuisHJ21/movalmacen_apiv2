
<?php

class HttpLogMiddleware
{
    public static function handle(callable $next): mixed
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $next();
        }

        $inicio = microtime(true);
        $body = file_get_contents('php://input');

        $respuesta = null;
        $error = null;

        try {
            $respuesta = $next();
            return $respuesta;
        } catch (Throwable $e) {
            $error = $e->getMessage();
            throw $e;
        } finally {
            $duracion = round(
                (microtime(true) - $inicio) * 1000,
                2
            );

            $datos = json_decode($body, true);

            $datos = is_array($datos)
                ? self::ocultarSensibles($datos)
                : ['body_omitido' => true];

            $log = [
                'fecha' => date('Y-m-d H:i:s'),
                'metodo' => 'POST',
                'url' => $_SERVER['REQUEST_URI'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'request' => $datos,
                'status' => http_response_code(),
                'duracion_ms' => $duracion,
                'error' => $error
            ];

            self::guardar($log);
        }
    }

    private static function ocultarSensibles(array $datos): array
    {
        foreach ($datos as $clave => &$valor) {
            if (preg_match(
                '/password|token|secret|authorization|clave|cookie/i',
                (string) $clave
            )) {
                $valor = '***';
            } elseif (is_array($valor)) {
                $valor = self::ocultarSensibles($valor);
            }
        }

        return $datos;
    }

    private static function guardar(array $log): void
{
    $directorio = dirname(__DIR__, 2) . '/logs/requests';

    if (!is_dir($directorio)) {
        mkdir($directorio, 0750, true);
    }

    $archivo = $directorio . '/http-' . date('Y-m-d') . '.log';

    // Formatear JSON con indentación
    $json = json_encode(
        $log,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($json === false) {
        error_log('No se pudo serializar el log HTTP');
        return;
    }

    // Separador entre peticiones
    $contenido = str_repeat('=', 70) . PHP_EOL;
    $contenido .= $json . PHP_EOL;
    $contenido .= str_repeat('=', 70) . PHP_EOL;
    $contenido .= PHP_EOL;

    file_put_contents(
        $archivo,
        $contenido,
        FILE_APPEND | LOCK_EX
    );
}
}
