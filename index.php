<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/lib/funciones.php';
require_once __DIR__ . '/lib/vista.php';

require_once __DIR__ . '/models/modelo.php';
require_once __DIR__ . '/models/usuario.php';
require_once __DIR__ . '/models/menu.php';
require_once __DIR__ . '/models/pedido.php';

require_once __DIR__ . '/controllers/usuariocontroller.php';
require_once __DIR__ . '/controllers/pedidocontroller.php';
require_once __DIR__ . '/controllers/menucontroller.php';
require_once __DIR__ . '/controllers/clientecontroller.php';

// Valores por defecto para las plantillas
Vista::compartir(['usuario' => null, 'esAdmin' => false, 'pagina' => 'inicio', 'errorLogin' => null, 'mensaje' => null]);

try {
    $paginas = ['inicio', 'perfil', 'pedido', 'menu', 'clientes', 'factura', 'error'];
    $pagina = $_GET['pagina'] ?? 'inicio';
    if (!is_string($pagina) || !in_array($pagina, $paginas, true)) {
        $pagina = 'error';
    }

    $usuarios = new Usuario();
    $menu = new Menu();
    $pedido = new Pedido($menu);
    $usuarioCtl = new UsuarioController($usuarios);

    // Acciones globales (el formulario de conexión está en todas las páginas)
    $errorLogin = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = postTexto('accion');
        if ($accion === 'login') {
            $errorLogin = $usuarioCtl->login();
            if ($errorLogin === null) {
                redirigir('index.php' . ($pagina === 'error' ? '' : '?pagina=' . $pagina));
            }
        } elseif ($accion === 'logout') {
            $usuarioCtl->logout();
            redirigir('index.php');
        }
    }

    $usuario = $usuarioCtl->usuarioActual();
    $esAdmin = $usuarios->esAdministrador($usuario);

    // Mensaje de un solo uso (tras guardar algo)
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);

    Vista::compartir([
        'usuario'    => $usuario,
        'esAdmin'    => $esAdmin,
        'pagina'     => $pagina,
        'errorLogin' => $errorLogin,
        'mensaje'    => $mensaje,
    ]);

    // Control de acceso: solo Perfil e Inicio son públicos
    $denegado = null;
    if (in_array($pagina, ['pedido', 'clientes', 'factura'], true) && $usuario === null) {
        $denegado = 'Debes conectarte para acceder a esta opción.';
    } elseif ($pagina === 'menu' && !$esAdmin) {
        $denegado = 'La gestión de carta solo está disponible para el administrador.';
    }
    if ($denegado !== null) {
        http_response_code(403);
        Vista::render('error', ['titulo' => 'Acceso denegado', 'mensaje' => $denegado]);
        exit;
    }

    switch ($pagina) {
        case 'inicio':
            Vista::render('inicio', ['titulo' => 'Inicio']);
            break;
        case 'perfil':
            $usuarioCtl->perfil();
            break;
        case 'pedido':
            (new PedidoController($pedido, $menu, $usuarios))->mostrar($usuario);
            break;
        case 'factura':
            (new PedidoController($pedido, $menu, $usuarios))->factura();
            break;
        case 'menu':
            (new MenuController($menu))->gestionar();
            break;
        case 'clientes':
            (new ClienteController($pedido, $usuarios))->mejores();
            break;
        default:
            Vista::render('error', ['titulo' => 'Error', 'mensaje' => 'La página solicitada no existe.']);
    }
} catch (Throwable $ex) {
    // Último recurso: cualquier error no controlado se muestra en la página de error
    error_log($ex->getMessage());
    http_response_code(500);
    Vista::render('error', ['titulo' => 'Error', 'mensaje' => 'Error interno: ' . $ex->getMessage()]);
}