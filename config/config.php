<?php
declare(strict_types=1);

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('session.use_strict_mode', '1');

date_default_timezone_set('Europe/Madrid');

if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

// Datos generales del restaurante
define('NOMBRE_RESTAURANTE', 'NAIKŌ SUSHI');
define('BASE_DIR', dirname(__DIR__));

// Ficheros de datos
define('USUARIOS_FILE', BASE_DIR . '/usuarios.json');
define('PAISES_FILE', BASE_DIR . '/paises.csv');
define('MENU_FILE', BASE_DIR . '/menu.csv');
define('PEDIDOS_FILE', BASE_DIR . '/pedidos.csv');

// Recursos
define('AVATARES_DIR', BASE_DIR . '/avatares/');
define('AVATARES_URL', 'avatares/');
define('IMG_URL', 'img/');
define('AVATAR_DEFECTO', 'avatar.svg');

// Límites
define('MAX_PIEZAS', 24);
define('MAX_UNIDADES', 99);
define('MAX_AVATAR_BYTES', 2097152);

// Avatares disponibles
const AVATARES_BASE = [
    'avatar.svg',
    'avatar1.svg',
    'avatar2.svg',
    'avatar3.svg',
    'avatar4.svg',
    'logo_admin.jpg',
    'logo_nai.jpg',
    'logo_usuario1.jpg',
    'logo_usuario2.jpg'
];

// Tipos de platos
const TIPOS_MENU = [
    'Nigiri'  => 'Nigiri',
    'Maki'    => 'Maki',
    'Temaki'  => 'Temaki',
    'Sashimi' => 'Sashimi',
    'Otros'   => 'Otros platos',
    'Bebida'  => 'Bebidas',
];

const TIPOS_SUSHI = ['Nigiri', 'Maki', 'Temaki'];
