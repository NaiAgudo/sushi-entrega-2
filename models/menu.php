<?php
declare(strict_types=1);

/** Modelo de la carta (fichero menu.csv: separador tabulador, 5 columnas). */
class Menu extends Modelo
{
    public function __construct(string $archivo = MENU_FILE)
    {
        parent::__construct($archivo);
    }

    /** Lee el menu.csv: tipo, nombre, precio, imagen, alérgenos. */
    public function cargar(): array
    {
        if (!is_file($this->archivo)) {
            throw new RuntimeException('No se encuentra el fichero menu.csv.');
        }
        $gestor = @fopen($this->archivo, 'rb');
        if ($gestor === false) {
            throw new RuntimeException('No se puede abrir el fichero menu.csv.');
        }
        $platos = [];
        while (($fila = fgetcsv($gestor, 0, "\t", '"', '')) !== false) {
            if ($fila === [null] || count($fila) < 4) {
                continue; // línea vacía o incompleta
            }
            $platos[] = [
                'tipo'      => trim((string)$fila[0]),
                'nombre'    => trim((string)$fila[1]),
                'precio'    => (float)str_replace(',', '.', (string)$fila[2]),
                'imagen'    => trim((string)$fila[3]),
                'alergenos' => trim((string)($fila[4] ?? '')),
            ];
        }
        fclose($gestor);
        return $platos;
    }

    /** Guarda la carta completa en el menu.csv manteniendo el formato original. */
    public function guardar(array $datos): void
    {
        $gestor = @fopen($this->archivo, 'cb');
        if ($gestor === false) {
            throw new RuntimeException('No se puede escribir en menu.csv. Revisa los permisos.');
        }
        flock($gestor, LOCK_EX);
        ftruncate($gestor, 0);
        foreach ($datos as $plato) {
            fputcsv($gestor, [
                $plato['tipo'],
                $plato['nombre'],
                number_format((float)str_replace(',', '.', (string)$plato['precio']), 2, '.', ''),
                $plato['imagen'],
                $plato['alergenos'],
            ], "\t", '"', '');
        }
        flock($gestor, LOCK_UN);
        fclose($gestor);
    }

    /** Todos los productos; la clave del array es el identificador del producto. */
    public function obtenerProductos(): array
    {
        $productos = [];
        foreach ($this->cargar() as $id => $plato) {
            $plato['id'] = $id;
            $plato['alergenos_lista'] = $this->alergenosCompletos($plato);
            $productos[$id] = $plato;
        }
        return $productos;
    }

    /** Productos de un tipo (Nigiri, Maki...), conservando su identificador. */
    public function obtenerPorTipo(string $tipo): array
    {
        return array_filter($this->obtenerProductos(), fn(array $p): bool => $p['tipo'] === $tipo);
    }

    /**
     * Alérgenos del csv + los implícitos: todo el sushi y sashimi lleva sulfitos,
     * salmón/atún/anguila llevan pescado y langostino/cangrejo llevan crustáceos.
     */
    public function alergenosCompletos(array $plato): array
    {
        $lista = [];
        foreach (explode(',', (string)$plato['alergenos']) as $alergeno) {
            $alergeno = mb_strtolower(trim($alergeno));
            if ($alergeno !== '') {
                $lista[] = $alergeno;
            }
        }
        if (in_array($plato['tipo'], [...TIPOS_SUSHI, 'Sashimi'], true)) {
            $lista[] = 'sulfitos';
            $nombre = quitarAcentos(mb_strtolower((string)$plato['nombre']));
            if (preg_match('/salmon|atun|anguila/', $nombre)) {
                $lista[] = 'pescado';
            }
            if (preg_match('/langostino|cangrejo/', $nombre)) {
                $lista[] = 'crustáceos';
            }
        }
        return array_values(array_unique($lista));
    }

    /** Valida que un plato esté completo. Devuelve los campos que faltan. */
    public function validarPlato(array $plato): array
    {
        $faltan = [];
        if (!array_key_exists($plato['tipo'] ?? '', TIPOS_MENU)) {
            $faltan[] = 'tipo';
        }
        if (trim((string)($plato['nombre'] ?? '')) === '') {
            $faltan[] = 'nombre';
        }
        $precio = str_replace(',', '.', trim((string)($plato['precio'] ?? '')));
        if (!is_numeric($precio) || (float)$precio <= 0) {
            $faltan[] = 'precio';
        }
        if (trim((string)($plato['imagen'] ?? '')) === '') {
            $faltan[] = 'imagen';
        }
        return $faltan;
    }

    /** Devuelve la carta con un plato más al final. */
    public function anadir(array $platos, array $nuevo): array
    {
        $platos[] = $nuevo;
        return $platos;
    }

    /** Devuelve la carta con el plato $indice sustituido. */
    public function modificar(array $platos, int $indice, array $nuevo): array
    {
        if (!isset($platos[$indice])) {
            throw new InvalidArgumentException('El plato que se quiere modificar no existe.');
        }
        $platos[$indice] = $nuevo;
        return $platos;
    }

    /** Devuelve la carta sin el plato $indice. */
    public function eliminar(array $platos, int $indice): array
    {
        if (!isset($platos[$indice])) {
            throw new InvalidArgumentException('El plato que se quiere eliminar no existe.');
        }
        unset($platos[$indice]);
        return array_values($platos);
    }
}