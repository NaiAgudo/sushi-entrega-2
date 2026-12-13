<?php
declare(strict_types=1);

// Clase madre abstracta de todos los modelos
abstract class Modelo
{
    // Atributo protegido: accesible desde las clases hijas
    protected string $archivo;

    // Constructor
    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    // Métodos abstractos que deben implementar las clases hijas
    abstract public function cargar(): array;

    abstract public function guardar(array $datos): void;

    // Método getter
    public function getArchivo(): string
    {
        return $this->archivo;
    }

    // Lee el contenido de un fichero
    protected function leerTexto(): string
    {
        $gestor = @fopen($this->archivo, 'rb');

        if ($gestor === false) {
            throw new RuntimeException(
                'No se puede leer el fichero '
                . basename($this->archivo) . '.'
            );
        }

        try {
            // Bloqueo del fichero para lectura
            if (!flock($gestor, LOCK_SH)) {
                throw new RuntimeException(
                    'No se puede bloquear el fichero para leerlo.'
                );
            }

            $texto = stream_get_contents($gestor);

            if ($texto === false) {
                throw new RuntimeException(
                    'No se puede leer el contenido del fichero.'
                );
            }

            return $texto;

        } finally {
            // Cierra el fichero y libera el bloqueo
            fclose($gestor);
        }
    }

    // Escribe contenido en un fichero
    protected function escribirTexto(string $contenido): void
    {
        $escritos = @file_put_contents(
            $this->archivo,
            $contenido,
            LOCK_EX
        );

        if ($escritos === false ||
            $escritos !== strlen($contenido)) {

            throw new RuntimeException(
                'No se puede escribir en el fichero '
                . basename($this->archivo)
                . '. Revisa los permisos.'
            );
        }
    }
}
