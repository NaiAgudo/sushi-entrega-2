<?php
declare(strict_types=1);

// DIRECTIVAS: los errores PHP nunca se muestran al usuario, solo se registran en el log.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Europe/Madrid');
mb_internal_encoding('UTF-8');

// Datos generales
define('NOMBRE_RESTAURANTE', 'Sushi Sakura');
define('BASE_DIR', dirname(__DIR__));

// Repositorios de datos (rutas absolutas para que funcionen desde cualquier directorio de trabajo)
define('USUARIOS_FILE', BASE_DIR . '/usuarios.json');
define('PAISES_FILE', BASE_DIR . '/paises.csv');
define('MENU_FILE', BASE_DIR . '/menu.csv');
define('PEDIDOS_FILE', BASE_DIR . '/pedidos.csv');

// Recursos
define('AVATARES_DIR', BASE_DIR . '/avatares/');
define('AVATARES_URL', 'avatares/');
define('IMG_URL', 'img/');
define('AVATAR_DEFECTO', 'avatar.svg');
define('MAX_PIEZAS', 24);          // máximo de piezas por sabor (sushi y sashimi)
define('MAX_UNIDADES', 99);        // máximo de unidades en otros platos y bebidas
define('MAX_AVATAR_BYTES', 2097152); // 2 MB

// Avatares incluidos en el sistema
const AVATARES_BASE = ['avatar.svg', 'avatar1.svg', 'avatar2.svg', 'avatar3.svg', 'avatar4.svg'];

// Tipos de plato del menu.csv => título de la sección en el pedido
const TIPOS_MENU = [
    'Nigiri'  => 'Nigiri',
    'Maki'    => 'Maki',
    'Temaki'  => 'Temaki',
    'Sashimi' => 'Sashimi',
    'Otros'   => 'Otros platos',
    'Bebida'  => 'Bebidas',
];
const TIPOS_SUSHI = ['Nigiri', 'Maki', 'Temaki'];