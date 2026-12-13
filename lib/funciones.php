<?php
declare(strict_types=1);

// Escapa valores para mostrarlos de forma segura en HTML
function e(mixed $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

// Formato de los precios de la factura
// Ejemplo: 12.5 => ##12.50€
function formatoTicket(float $importe): string
{
    return sprintf("%'#7.2F€", $importe);
}

// Elimina los acentos y la ñ
function quitarAcentos(string $texto): string
{
    return strtr($texto, [
        'á' => 'a',
        'é' => 'e',
        'í' => 'i',
        'ó' => 'o',
        'ú' => 'u',
        'ü' => 'u',
        'ñ' => 'n',
        'Á' => 'A',
        'É' => 'E',
        'Í' => 'I',
        'Ó' => 'O',
        'Ú' => 'U',
        'Ü' => 'U',
        'Ñ' => 'N',
    ]);
}

// Convierte un texto a minúsculas
function minusculas(string $texto): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($texto, 'UTF-8');
    }

    return strtr(strtolower($texto), [
        'Á' => 'á',
        'É' => 'é',
        'Í' => 'í',
        'Ó' => 'ó',
        'Ú' => 'ú',
        'Ü' => 'ü',
        'Ñ' => 'ñ',
    ]);
}

// Obtiene el nombre de la imagen de un alérgeno
function imagenAlergeno(string $alergeno): string
{
    $limpio = quitarAcentos(minusculas(trim($alergeno)));

    return 'ale_' . str_replace(' ', '_', $limpio) . '.png';
}

// Obtiene la ruta del avatar
function rutaAvatar(?string $avatar): string
{
    $nombre = basename($avatar ?? '');

    if ($nombre !== '' && is_file(AVATARES_DIR . $nombre)) {
        return AVATARES_URL . rawurlencode($nombre);
    }

    return AVATARES_URL . AVATAR_DEFECTO;
}

// Recupera los datos de un formulario mediante POST
function postTexto(string $campo): string
{
    $valor = $_POST[$campo] ?? '';

    return is_string($valor) ? $valor : '';
}

// Redirige a otra página
function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}
