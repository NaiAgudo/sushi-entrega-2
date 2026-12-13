<?php
declare(strict_types=1);

// Clase hija que hereda de Modelo
class Menu extends Modelo
{
    public function __construct(string $archivo = MENU_FILE)
    {
        parent::__construct($archivo);
    }

    // Lee el fichero menu.csv
    public function cargar(): array
    {
        if (!is_file($this->archivo)) {
            throw new RuntimeException(
                'No se encuentra el fichero menu.csv.'
            );
        }

        $gestor = @fopen($this->archivo, 'rb');

        if ($gestor === false) {
            throw new RuntimeException(
                'No se puede abrir el fichero menu.csv.'
            );
        }

        $platos = [];

        try {
            if (!flock($gestor, LOCK_SH)) {
                throw new RuntimeException(
                    'No se puede bloquear el CSV para leerlo.'
                );
            }

            // Lectura del CSV separado por tabuladores
            while (($fila = fgetcsv(
                $gestor, 0, "\t", '"', ''
            )) !== false) {

                if ($fila === [null] || count($fila) < 4) {
                    continue;
                }

                $platos[] = [
                    'tipo' => trim((string)$fila[0]),
                    'nombre' => trim((string)$fila[1]),
                    'precio' => (float)str_replace(
                        ',', '.', (string)$fila[2]
                    ),
                    'imagen' => trim((string)$fila[3]),
                    'alergenos' => trim(
                        (string)($fila[4] ?? '')
                    ),
                ];
            }

            if (!feof($gestor)) {
                throw new RuntimeException(
                    'Error al leer el CSV.'
                );
            }

        } finally {
            fclose($gestor);
        }

        return $platos;
    }

    // Guarda la carta completa en el CSV
    public function guardar(array $datos): void
    {
        // Se prepara el contenido antes de sustituir el CSV
        $gestor = fopen('php://temp', 'w+b');

        if ($gestor === false) {
            throw new RuntimeException(
                'No se puede preparar el fichero de la carta.'
            );
        }

        try {
            foreach ($datos as $plato) {

                if (fputcsv($gestor, [
                    $plato['tipo'],
                    $plato['nombre'],
                    number_format(
                        (float)str_replace(
                            ',', '.', (string)$plato['precio']
                        ),
                        2, '.', ''
                    ),
                    $plato['imagen'],
                    $plato['alergenos'],
                ], "\t", '"', '') === false) {

                    throw new RuntimeException(
                        'No se puede generar una fila de la carta.'
                    );
                }
            }

            rewind($gestor);

            $contenido = stream_get_contents($gestor);

            if ($contenido === false) {
                throw new RuntimeException(
                    'No se puede recuperar la carta preparada.'
                );
            }

            $this->escribirTexto($contenido);

        } finally {
            fclose($gestor);
        }
    }

    // Obtiene todos los productos
    public function obtenerProductos(): array
    {
        $productos = [];

        foreach ($this->cargar() as $id => $plato) {

            $plato['id'] = $id;

            $plato['alergenos_lista'] =
                $this->alergenosCompletos($plato);

            $productos[$id] = $plato;
        }

        return $productos;
    }

    // Obtiene los platos de una categoría
    public function obtenerPorTipo(string $tipo): array
    {
        return array_filter(
            $this->obtenerProductos(),
            fn(array $p): bool => $p['tipo'] === $tipo
        );
    }

    // Obtiene todos los alérgenos de un plato
    public function alergenosCompletos(array $plato): array
    {
        $lista = [];

        foreach (explode(
            ',', (string)$plato['alergenos']
        ) as $alergeno) {

            $alergeno = minusculas(trim($alergeno));

            if ($alergeno !== '') {
                $lista[] = $alergeno;
            }
        }

        // Alérgenos implícitos en sushi y sashimi
        if (in_array(
            $plato['tipo'],
            [...TIPOS_SUSHI, 'Sashimi'],
            true
        )) {

            $lista[] = 'sulfitos';

            $nombre = quitarAcentos(
                minusculas((string)$plato['nombre'])
            );

            if (preg_match('/salmon|atun|anguila/', $nombre)) {
                $lista[] = 'pescado';
            }

            if (preg_match('/langostino|cangrejo/', $nombre)) {
                $lista[] = 'crustáceos';
            }
        }

        // Elimina alérgenos repetidos
        return array_values(array_unique($lista));
    }

    // Valida los datos introducidos en la carta
    public function validarPlato(array $plato): array
    {
        $faltan = [];

        // Validar el tipo de plato
        if (!array_key_exists(
            $plato['tipo'] ?? '',
            TIPOS_MENU
        )) {
            $faltan[] = 'tipo';
        }

        // Validar el nombre
        if (trim((string)($plato['nombre'] ?? '')) === '') {
            $faltan[] = 'nombre';
        }

        // Validar el precio
        $precio = str_replace(
            ',', '.',
            trim((string)($plato['precio'] ?? ''))
        );

        if (!is_numeric($precio) ||
            !is_finite((float)$precio) ||
            round((float)$precio, 2) <= 0) {

            $faltan[] = 'precio';
        }

        // Validar que la imagen existe
        $imagen = trim((string)($plato['imagen'] ?? ''));

        if ($imagen === '' ||
            basename($imagen) !== $imagen ||
            !is_file(BASE_DIR . '/img/' . $imagen) ||
            @getimagesize(BASE_DIR . '/img/' . $imagen) === false) {

            $faltan[] = 'imagen válida de la carpeta img';
        }

        // Validar los alérgenos
        foreach (explode(
            ',', (string)($plato['alergenos'] ?? '')
        ) as $alergeno) {

            $alergeno = trim($alergeno);

            if ($alergeno !== '' &&
                !is_file(
                    BASE_DIR . '/img/' . imagenAlergeno($alergeno)
                )) {

                $faltan[] = 'alérgeno desconocido: ' . $alergeno;
            }
        }

        return $faltan;
    }

    // Añade un plato al array
    public function anadir(array $platos, array $nuevo): array
    {
        $platos[] = $nuevo;

        return $platos;
    }

    // Modifica un plato existente
    public function modificar(
        array $platos,
        int $indice,
        array $nuevo
    ): array {

        if (!isset($platos[$indice])) {
            throw new InvalidArgumentException(
                'El plato que se quiere modificar no existe.'
            );
        }

        $platos[$indice] = $nuevo;

        return $platos;
    }

    // Elimina un plato de la carta
    public function eliminar(array $platos, int $indice): array
    {
        if (!isset($platos[$indice])) {
            throw new InvalidArgumentException(
                'El plato que se quiere eliminar no existe.'
            );
        }

        unset($platos[$indice]);

        return array_values($platos);
    }
}
