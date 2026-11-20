<?php
declare(strict_types=1);

/** Escapa un valor para imprimirlo de forma segura en HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

/**
 * Formato ticket: 2 decimales, símbolo €, alineado a la derecha y
 * relleno con # a la izquierda (la parte entera ocupa siempre 4 posiciones).
 * Ejemplo: 12.5 => "##12.50€"
 */
function formatoTicket(float $importe): string
{
    return sprintf("%'#7.2F€", $importe);
}

/** Quita acentos y la ñ de un texto (para comparar y para nombres de fichero). */
function quitarAcentos(string $texto): string
{
    return strtr($texto, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N',
    ]);
}

/** Nombre del fichero de imagen de un alérgeno: "frutos de cáscara" => "ale_frutos_de_cascara.png" */
function imagenAlergeno(string $alergeno): string
{
    $limpio = quitarAcentos(mb_strtolower(trim($alergeno)));
    return 'ale_' . str_replace(' ', '_', $limpio) . '.png';
}

/** URL del avatar de un usuario; si el fichero no existe se usa el de por defecto. */
function rutaAvatar(?string $avatar): string
{
    $nombre = basename($avatar ?? '');
    if ($nombre !== '' && is_file(AVATARES_DIR . $nombre)) {
        return AVATARES_URL . rawurlencode($nombre);
    }
    return AVATARES_URL . AVATAR_DEFECTO;
}

/** Devuelve un campo de $_POST como texto (o '' si no existe o no es texto). */
function postTexto(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? $valor : '';
}

/** Redirige a otra URL y termina la ejecución. */
function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}