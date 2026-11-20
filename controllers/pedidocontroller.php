<?php
declare(strict_types=1);

/** Controlador de pedidos: formulario, comprobación de ofertas, finalización y factura. */
class PedidoController
{
    public function __construct(
        private Pedido $pedido,
        private Menu $menu,
        private Usuario $usuarios
    ) {
    }

    /** Página «Generar pedido». */
    public function mostrar(array $usuario): void
    {
        $errores = [];
        // Se recupera el pedido guardado en la sesión (si lo hay)
        $cantidades = $_SESSION['pedido']['cantidades'] ?? [];
        $resumen = $_SESSION['pedido']['resumen'] ?? null;

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $accion = postTexto('accion');
                if ($accion === 'comprobar') {
                    $entrada = is_array($_POST['cant'] ?? null) ? $_POST['cant'] : [];
                    $cantidades = $entrada; // para no perder lo escrito si hay errores
                    $resumen = null;
                    $errores = $this->pedido->validarCantidades($entrada);
                    if (!$errores && $this->pedido->estaVacio()) {
                        $errores[] = 'El pedido está vacío: selecciona al menos un producto.';
                    }
                    if (!$errores) {
                        $_SESSION['pedido'] = [
                            'cantidades' => $this->pedido->getCantidades(),
                            'resumen'    => $this->pedido->resumen(),
                        ];
                        $_SESSION['mensaje'] = 'Ofertas comprobadas. Revisa el resumen y finaliza el pedido.';
                        redirigir('index.php?pagina=pedido');
                    }
                } elseif ($accion === 'finalizar') {
                    $this->finalizar($usuario);
                }
            }
        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        $productos = [];
        try {
            foreach (array_keys(TIPOS_MENU) as $tipo) {
                $productos[$tipo] = $this->menu->obtenerPorTipo($tipo);
            }
        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        Vista::render('pedido', [
            'titulo'        => 'Generar pedido',
            'productos'     => $productos,
            'cantidades'    => $cantidades,
            'resumen'       => $resumen,
            'errores'       => $errores,
            'puedeFinalizar' => isset($_SESSION['pedido']),
        ]);
    }

    /** Finaliza el pedido con los últimos datos comprobados (sin volver a comprobar ofertas). */
    private function finalizar(array $usuario): void
    {
        $guardado = $_SESSION['pedido'] ?? null;
        if ($guardado === null) {
            throw new RuntimeException('Antes de finalizar debes comprobar las ofertas.');
        }
        // Se vuelve a comprobar en el fichero que el cliente tiene información de contacto
        if (!$this->usuarios->tieneContacto($usuario['username'])) {
            throw new RuntimeException('No se puede finalizar el pedido: completa tu información de contacto en Perfil.');
        }
        $fecha = date('Y-m-d H:i:s');
        $this->pedido->guardar([
            'usuario' => $usuario['username'],
            'fecha'   => $fecha,
            'total'   => $guardado['resumen']['total'],
        ]);
        $_SESSION['factura'] = [
            'usuario' => $usuario['username'],
            'nombre'  => $usuario['nombre'] ?? $usuario['username'],
            'fecha'   => $fecha,
            'resumen' => $guardado['resumen'],
        ];
        unset($_SESSION['pedido']); // ya no se puede recuperar el pedido
        redirigir('index.php?pagina=factura');
    }

    /** Muestra la factura del último pedido finalizado. */
    public function factura(): void
    {
        $factura = $_SESSION['factura'] ?? null;
        if ($factura === null) {
            Vista::render('error', ['titulo' => 'Error', 'mensaje' => 'No hay ninguna factura que mostrar.']);
            return;
        }
        Vista::render('factura', ['titulo' => 'Factura', 'factura' => $factura]);
    }
}