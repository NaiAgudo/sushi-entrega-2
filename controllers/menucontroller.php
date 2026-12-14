<?php
declare(strict_types=1);

class MenuController
{
    // Constructor del controlador
    public function __construct(private Menu $menu)
    {
    }

    // Controla la gestión de carta
    public function gestionar(): void
    {
        $errores = [];
        $platos = [];

        try {

            // Cargamos los platos del CSV
            $platos = $this->menu->cargar();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Recogemos todos los datos de la tabla
                $platos = $this->recogerPlatos();

                $accion = postTexto('accion');

                // ==========================
                // AÑADIR PRODUCTO
                // ==========================

                if ($accion === 'anadir') {

                    $nuevo = [
                        'tipo' => 'Otros',
                        'nombre' => '',
                        'precio' => '',
                        'imagen' => '',
                        'alergenos' => ''
                    ];

                    $platos = $this->menu->anadir(
                        $platos,
                        $nuevo
                    );

                // ==========================
                // ELIMINAR PRODUCTO
                // ==========================

                } elseif (
                    str_starts_with($accion, 'eliminar:')
                ) {

                    // Obtenemos la posición del producto
                    $indice = (int)substr($accion, 9);

                    $platos = $this->menu->eliminar(
                        $platos,
                        $indice
                    );

                // ==========================
                // GUARDAR CAMBIOS
                // ==========================

                } elseif ($accion === 'guardar') {

                    // Validamos todos los platos
                    foreach ($platos as $i => $plato) {

                        $faltan = $this->menu->validarPlato(
                            $plato
                        );

                        if ($faltan) {

                            $nombre = $plato['nombre'] !== ''
                                ? $plato['nombre']
                                : 'Sin nombre';

                            $errores[] =
                                'Plato nº ' . ($i + 1)
                                . ' (' . $nombre . ')'
                                . ': revisa los campos '
                                . implode(', ', $faltan);
                        }
                    }

                    // Si todos son correctos, guardamos
                    if (!$errores) {

                        $this->menu->guardar($platos);

                        $_SESSION['mensaje'] =
                            'Carta guardada correctamente.';

                        redirigir('index.php?pagina=menu');
                    }
                }
            }

        } catch (Throwable $ex) {

            $errores[] = $ex->getMessage();
        }

        // Enviamos los datos a la vista
        Vista::render('menu', [
            'titulo' => 'Gestión de carta',
            'platos' => $platos,
            'tipos' => TIPOS_MENU,
            'errores' => $errores
        ]);
    }

    // Recoge los platos enviados por el formulario
    private function recogerPlatos(): array
    {
        $platos = [];

        $entrada = is_array($_POST['plato'] ?? null)
            ? $_POST['plato']
            : [];

        foreach ($entrada as $fila) {

            if (!is_array($fila)) {
                continue;
            }

            // Eliminamos tabuladores y saltos de línea
            $limpiar = fn(string $campo): string =>
                trim(
                    preg_replace(
                        '/[\t\r\n]+/',
                        ' ',
                        is_string($fila[$campo] ?? null)
                            ? $fila[$campo]
                            : ''
                    ) ?? ''
                );

            // Guardamos los campos del producto
            $platos[] = [
                'tipo' => $limpiar('tipo'),
                'nombre' => $limpiar('nombre'),
                'precio' => $limpiar('precio'),
                'imagen' => $limpiar('imagen'),
                'alergenos' => $limpiar('alergenos')
            ];
        }

        return $platos;
    }
}
