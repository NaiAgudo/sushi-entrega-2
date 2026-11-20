<?php
declare(strict_types=1);

/**
 * Clase madre de todos los modelos. Cada modelo trabaja con un fichero de datos
 * y debe saber cargarlo y guardarlo (métodos abstractos que redefinen las hijas).
 */
abstract class Modelo
{
    protected string $archivo;

    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    /** Lee todos los datos del fichero del modelo. */
    abstract public function cargar(): array;

    /** Guarda datos en el fichero del modelo. */
    abstract public function guardar(array $datos): void;

    public function getArchivo(): string
    {
        return $this->archivo;
    }

    /** Lee el contenido completo del fichero o lanza una excepción. */
    protected function leerTexto(): string
    {
        $texto = @file_get_contents($this->archivo);
        if ($texto === false) {
            throw new RuntimeException('No se puede leer el fichero ' . basename($this->archivo) . '.');
        }
        return $texto;
    }

    /** Sustituye el contenido del fichero (con bloqueo) o lanza una excepción. */
    protected function escribirTexto(string $contenido): void
    {
        if (@file_put_contents($this->archivo, $contenido, LOCK_EX) === false) {
            throw new RuntimeException('No se puede escribir en el fichero ' . basename($this->archivo)
                . '. Revisa los permisos.');
        }
    }
}