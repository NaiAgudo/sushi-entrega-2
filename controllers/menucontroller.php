<?php
declare(strict_types=1);

/** Controlador de la gestión de carta (solo administrador). */
class MenuController
{
    public function __construct(private Menu $menu)
    {
    }

    public function gestionar(): void
    {
        $errores = [];
        $platos = [];

        try {
            $platos = $this->menu->cargar();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // La tabla enviada es la copia de trabajo: añadir y eliminar la modifican sin guardar
                $platos = $this->recogerPlatos();
                $accion = postTexto('accion');

                if ($accion === 'anadir') {
                    $platos = $this->menu->anadir($platos, ['tipo' => 'Otros', 'nombre' => '', 'precio' => '', 'imagen' => '', 'alergenos' => '']);
                } elseif (str_starts_with($accion, 'eliminar:')) {
                    $platos = $this->menu->eliminar($platos, (int)substr($accion, 9));
                } elseif ($accion === 'guardar') {
                    foreach ($platos as $i => $plato) {
                        $faltan = $this->menu->validarPlato($plato);
                        if ($faltan) {
                            $nombre = $plato['nombre'] !== '' ? "«{$plato['nombre']}»" : '(sin nombre)';
                            $errores[] = 'Plato nº ' . ($i + 1) . " $nombre: falta información (" . implode(', ', $faltan) . ').';
                        }
                    }
                    if (!$errores) {
                        $this->menu->guardar($platos);
                        $_SESSION['mensaje'] = 'Carta guardada correctamente.';
                        redirigir('index.php?pagina=menu');
                    }
                }
            }
        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        Vista::render('menu', [
            'titulo'  => 'Gestión de carta',
            'platos'  => $platos,
            'tipos'   => TIPOS_MENU,
            'errores' => $errores,
        ]);
    }

    /** Lee la tabla enviada por el formulario, limpiando tabuladores y saltos de línea. */
    private function recogerPlatos(): array
    {
        $platos = [];
        $entrada = is_array($_POST['plato'] ?? null) ? $_POST['plato'] : [];
        foreach ($entrada as $fila) {
            if (!is_array($fila)) {
                continue;
            }
            $limpiar = fn(string $campo): string =>
                trim(preg_replace('/[\t\r\n]+/', ' ', is_string($fila[$campo] ?? null) ? $fila[$campo] : '') ?? '');
            $platos[] = [
                'tipo'      => $limpiar('tipo'),
                'nombre'    => $limpiar('nombre'),
                'precio'    => $limpiar('precio'),
                'imagen'    => $limpiar('imagen'),
                'alergenos' => $limpiar('alergenos'),
            ];
        }
        return $platos;
    }
}