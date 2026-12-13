<?php
declare(strict_types=1);

class PedidoController
{
    public function __construct(
        private Pedido $pedido,
        private Menu $menu,
        private Usuario $usuarios
    ) {
    }

    // Controla la página Generar pedido
    public function mostrar(array $usuario): void
    {
        $errores = [];

        // Recuperamos el pedido guardado en la sesión
        $cantidades = $_SESSION['pedido']['cantidades'] ?? [];

        $resumen = $_SESSION['pedido']['resumen'] ?? null;

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $accion = postTexto('accion');

                // Comprobar ofertas
                if ($accion === 'comprobar') {

                    $entrada = is_array($_POST['cant'] ?? null)
                        ? $_POST['cant']
                        : [];

                    // Conserva las cantidades introducidas
                    $cantidades = array_map(
                        fn(mixed $valor): string =>
                            is_string($valor) ? $valor : '',
                        $entrada
                    );

                    // Valida las cantidades
                    $errores = $this->pedido->validarCantidades(
                        $entrada
                    );

                    // No se permiten pedidos vacíos
                    if (!$errores && $this->pedido->estaVacio()) {

                        $errores[] = 'El pedido está vacío: selecciona al menos un producto.';
                    }

                    // Guarda el último pedido válido en sesión
                    if (!$errores) {

                        $_SESSION['pedido'] = [
                            'cantidades' => $this->pedido->getCantidades(),
                            'resumen' => $this->pedido->resumen(),
                        ];

                        $_SESSION['mensaje'] =
                            'Ofertas comprobadas. Revisa el resumen y finaliza el pedido.';

                        redirigir('index.php?pagina=pedido');
                    }

                    // Conservamos el pedido anterior si hay errores
                    if ($resumen !== null) {

                        $errores[] =
                            'Se conserva el último pedido comprobado correctamente.';
                    }

                } elseif ($accion === 'finalizar') {

                    $this->finalizar($usuario);
                }
            }

        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        // Obtenemos todos los productos por categorías
        $productos = [];

        try {
            foreach (array_keys(TIPOS_MENU) as $tipo) {

                $productos[$tipo] =
                    $this->menu->obtenerPorTipo($tipo);
            }

        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        // Enviamos los datos a la vista
        Vista::render('pedido', [
            'titulo' => 'Generar pedido',
            'productos' => $productos,
            'cantidades' => $cantidades,
            'resumen' => $resumen,
            'errores' => $errores,
            'puedeFinalizar' => isset($_SESSION['pedido']),
        ]);
    }

    // Finaliza el último pedido comprobado
    private function finalizar(array $usuario): void
    {
        $guardado = $_SESSION['pedido'] ?? null;

        if ($guardado === null) {

            throw new RuntimeException(
                'Antes de finalizar debes comprobar las ofertas.'
            );
        }

        // Comprobar los datos de contacto
        if (!$this->usuarios->tieneContacto(
            $usuario['username']
        )) {

            throw new RuntimeException(
                'No se puede finalizar el pedido: completa tu información de contacto en Perfil.'
            );
        }

        $fecha = date('Y-m-d H:i:s');

        // Guarda el pedido en pedidos.csv
        $this->pedido->guardar([
            'usuario' => $usuario['username'],
            'fecha' => $fecha,
            'total' => $guardado['resumen']['total'],
        ]);

        // Guarda la información de la factura
        $_SESSION['factura'] = [
            'usuario' => $usuario['username'],

            'nombre' => $usuario['nombre']
                ?? $usuario['username'],

            'fecha' => $fecha,

            'resumen' => $guardado['resumen'],
        ];

        // Elimina el pedido ya finalizado
        unset($_SESSION['pedido']);

        redirigir('index.php?pagina=factura');
    }

    // Muestra la factura
    public function factura(): void
    {
        $factura = $_SESSION['factura'] ?? null;

        if ($factura === null) {

            Vista::render('error', [
                'titulo' => 'Error',
                'mensaje' => 'No hay ninguna factura que mostrar.'
            ]);

            return;
        }

        Vista::render('factura', [
            'titulo' => 'Factura',
            'factura' => $factura
        ]);
    }
}
