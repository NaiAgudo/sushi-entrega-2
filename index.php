<?php
declare(strict_types=1);

// Cargamos la configuración
require_once __DIR__ . '/config/config.php';

// Iniciamos la sesión
session_start();

// Cargamos las funciones y las vistas
require_once __DIR__ . '/lib/funciones.php';
require_once __DIR__ . '/lib/vista.php';

// Cargamos los modelos
require_once __DIR__ . '/models/modelo.php';
require_once __DIR__ . '/models/usuario.php';
require_once __DIR__ . '/models/menu.php';
require_once __DIR__ . '/models/pedido.php';

// Cargamos los controladores
require_once __DIR__ . '/controllers/usuariocontroller.php';
require_once __DIR__ . '/controllers/pedidocontroller.php';
require_once __DIR__ . '/controllers/menucontroller.php';
require_once __DIR__ . '/controllers/clientecontroller.php';

// Valores iniciales para las vistas
Vista::compartir([
    'usuario' => null,
    'esAdmin' => false,
    'pagina' => 'inicio',
    'errorLogin' => null,
    'mensaje' => null
]);

try {

    // Páginas permitidas en la aplicación
    $paginas = [
        'inicio',
        'perfil',
        'pedido',
        'menu',
        'clientes',
        'factura',
        'error'
    ];

    // Obtenemos la página solicitada
    $pagina = $_GET['pagina'] ?? 'inicio';

    // Comprobamos que la página existe
    if (!is_string($pagina) ||
        !in_array($pagina, $paginas, true)) {

        $pagina = 'error';
    }

    // Creamos los objetos de los modelos
    $usuarios = new Usuario();
    $menu = new Menu();
    $pedido = new Pedido($menu);

    // Creamos el controlador de usuarios
    $usuarioCtl = new UsuarioController($usuarios);

    $errorLogin = null;

    // Control de conexión y desconexión
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $accion = postTexto('accion');

        // INICIO DE SESIÓN

        if ($accion === 'login') {

            $errorLogin = $usuarioCtl->login();

            if ($errorLogin === null) {

                redirigir(
                    'index.php' .
                    ($pagina === 'error'
                        ? ''
                        : '?pagina=' . $pagina)
                );
            }

        // CIERRE DE SESIÓN

        } elseif ($accion === 'logout') {

            $usuarioCtl->logout();

            redirigir('index.php');
        }
    }

    // Obtenemos el usuario conectado
    $usuario = $usuarioCtl->usuarioActual();

    // Comprobamos si es administrador
    $esAdmin = $usuarios->esAdministrador($usuario);

    // Recuperamos los mensajes
    $mensaje = $_SESSION['mensaje'] ?? null;

    unset($_SESSION['mensaje']);

    // Compartimos los datos con las vistas
    Vista::compartir([
        'usuario' => $usuario,
        'esAdmin' => $esAdmin,
        'pagina' => $pagina,
        'errorLogin' => $errorLogin,
        'mensaje' => $mensaje
    ]);

    // =====================================
    // CONTROL DE ACCESO
    // =====================================

    $denegado = null;

    // Páginas que requieren iniciar sesión
    if (in_array(
        $pagina,
        ['pedido', 'menu', 'clientes', 'factura'],
        true
    ) && $usuario === null) {

        $denegado =
            'Debes iniciar sesión para acceder a esta opción.';

    // Gestión de carta exclusiva del administrador
    } elseif ($pagina === 'menu' && !$esAdmin) {

        $denegado =
            'Solo el administrador puede gestionar la carta.';
    }

    // Mostramos un error si no tiene permiso
    if ($denegado !== null) {

        http_response_code(403);

        Vista::render('error', [
            'titulo' => 'Acceso denegado',
            'mensaje' => $denegado
        ]);

        exit;
    }

    // =====================================
    // SELECCIÓN DE LA PÁGINA MEDIANTE SWITCH
    // =====================================

    switch ($pagina) {

        // INICIO
        case 'inicio':

            Vista::render('inicio', [
                'titulo' => 'Inicio'
            ]);

            break;

        // PERFIL
        case 'perfil':

            $usuarioCtl->perfil();

            break;

        // GENERAR PEDIDO
        case 'pedido':

            (new PedidoController(
                $pedido,
                $menu,
                $usuarios
            ))->mostrar($usuario);

            break;

        // FACTURA
        case 'factura':

            (new PedidoController(
                $pedido,
                $menu,
                $usuarios
            ))->factura();

            break;

        // GESTIÓN DE CARTA
        case 'menu':

            (new MenuController(
                $menu
            ))->gestionar();

            break;

        // MEJORES CLIENTES
        case 'clientes':

            (new ClienteController(
                $pedido,
                $usuarios
            ))->mejores();

            break;

        // PÁGINA NO ENCONTRADA
        default:

            http_response_code(404);

            Vista::render('error', [
                'titulo' => 'Error',
                'mensaje' => 'La página solicitada no existe.'
            ]);
    }

} catch (Throwable $ex) {

    // Registramos los errores internos
    error_log($ex->getMessage());

    http_response_code(500);

    Vista::render('error', [
        'titulo' => 'Error',
        'mensaje' => 'Se ha producido un error interno. Revisa el registro del servidor.'
    ]);
}
