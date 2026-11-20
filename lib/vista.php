<?php
declare(strict_types=1);

/**
 * Biblioteca de vistas: carga una plantilla PHP con los datos que le pasa el controlador.
 * Los datos "compartidos" (usuario conectado, página actual...) llegan a todas las plantillas.
 */
class Vista
{
    private static array $compartidos = [];

    /** Registra datos que estarán disponibles en todas las plantillas. */
    public static function compartir(array $datos): void
    {
        self::$compartidos = array_merge(self::$compartidos, $datos);
    }

    /** Muestra la plantilla views/<plantilla>.php con los datos indicados. */
    public static function render(string $plantilla, array $datos = []): void
    {
        $ruta = BASE_DIR . '/views/' . $plantilla . '.php';
        if (!is_file($ruta)) {
            throw new RuntimeException("No existe la plantilla «$plantilla».");
        }
        // Función anónima para que las variables de la plantilla no choquen con las de la clase
        (static function (string $__ruta, array $__datos): void {
            extract($__datos);
            include $__ruta;
        })($ruta, array_merge(self::$compartidos, $datos));
    }
}