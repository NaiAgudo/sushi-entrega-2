<?php
declare(strict_types=1);

class Usuario extends Modelo
{
    public function __construct(string $archivo = USUARIOS_FILE)
    {
        parent::__construct($archivo);
    }

    // Lee los usuarios del fichero JSON
    public function cargar(): array
    {
        if (!is_file($this->archivo)) {
            return [];
        }

        $json = $this->leerTexto();

        if (trim($json) === '') {
            return [];
        }

        $usuarios = json_decode($json, true);

        if (!is_array($usuarios)) {
            throw new RuntimeException(
                'El fichero usuarios.json no contiene un JSON válido.'
            );
        }

        return $usuarios;
    }

    // Guarda todos los usuarios en el JSON
    public function guardar(array $datos): void
    {
        $json = json_encode(
            array_values($datos),
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );

        if ($json === false) {
            throw new RuntimeException(
                'No se han podido codificar los usuarios en JSON.'
            );
        }

        $this->escribirTexto($json);
    }

    // Busca un usuario por su nombre de usuario
    public function buscar(string $username): ?array
    {
        foreach ($this->cargar() as $usuario) {

            if (($usuario['username'] ?? null) === $username) {
                return $usuario;
            }
        }

        return null;
    }

    // Comprueba el usuario y la contraseña
    public function comprobarCredenciales(
        string $username,
        string $password
    ): ?array {

        $usuario = $this->buscar($username);

        if ($usuario !== null &&
            hash_equals(
                (string)($usuario['password'] ?? ''),
                $password
            )) {

            return $usuario;
        }

        return null;
    }

    // Comprueba si es administrador
    public function esAdministrador(?array $usuario): bool
    {
        return $usuario !== null &&
            ($usuario['rol'] ?? '') === 'administrador';
    }

    // Comprueba que tiene información de contacto
    public function tieneContacto(string $username): bool
    {
        $usuario = $this->buscar($username);

        if ($usuario === null) {
            return false;
        }

        foreach (
            ['nombre', 'pais', 'telefono', 'correo'] as $campo
        ) {

            if (trim((string)($usuario[$campo] ?? '')) === '') {
                return false;
            }
        }

        return true;
    }

    // Obtiene los países del fichero CSV
    public function obtenerPaises(): array
    {
        if (!is_file(PAISES_FILE)) {
            throw new RuntimeException(
                'No se encuentra el fichero paises.csv.'
            );
        }

        $paises = [];

        $lineas = @file(
            PAISES_FILE,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if ($lineas === false) {
            throw new RuntimeException(
                'No se puede leer paises.csv.'
            );
        }

        foreach ($lineas as $linea) {

            $linea = trim(
                str_replace("\xEF\xBB\xBF", '', $linea)
            );

            if ($linea !== '') {
                $paises[] = trim(
                    (string)(str_getcsv(
                        $linea, ',', '"', ''
                    )[0])
                );
            }
        }

        return $paises;
    }

    // Valida los datos del formulario de perfil
    public function validar(
        array $datos,
        array $paises,
        bool $esNuevo
    ): array {

        $errores = [];

        // Validación del nombre de usuario
        if ($esNuevo) {

            $username = (string)($datos['username'] ?? '');

            if (!preg_match(
                '/^[A-Za-z0-9_]{3,20}$/',
                $username
            )) {

                $errores[] = 'El nombre de usuario debe tener de 3 a 20 caracteres: letras, números o guion bajo.';

            } elseif ($this->buscar($username) !== null) {

                $errores[] = 'Ya existe un usuario con ese nombre de usuario.';
            }
        }

        // Validación de contraseña
        if (trim((string)($datos['password'] ?? '')) === '') {
            $errores[] = 'La contraseña es obligatoria.';
        }

        // Validación del nombre completo
        $nombre = trim((string)($datos['nombre'] ?? ''));

        if ($nombre === '' ||
            preg_match('/^.{1,80}$/us', $nombre) !== 1) {

            $errores[] = 'El nombre completo es obligatorio (máximo 80 caracteres).';
        }

        // Validación del país
        if (!in_array($datos['pais'] ?? '', $paises, true)) {
            $errores[] = 'Debes seleccionar un país de la lista.';
        }

        // Teléfono de 9 cifras que empieza por 6, 7 o 9
        if (!preg_match(
            '/^[679][0-9]{8}$/',
            (string)($datos['telefono'] ?? '')
        )) {

            $errores[] = 'El teléfono debe tener 9 cifras y empezar por 6, 7 o 9.';
        }

        // Validación del correo electrónico
        if (!preg_match(
            '/^[A-Za-z0-9._]+@[A-Za-z0-9._]+\.[A-Za-z0-9._]+$/',
            (string)($datos['correo'] ?? '')
        )) {

            $errores[] = 'El correo debe tener la forma x@y.z (solo letras, números, puntos o guiones bajos).';
        }

        return $errores;
    }

    // Crea o modifica un usuario
    public function guardarUsuario(array $datos): void
    {
        $usuarios = $this->cargar();
        $encontrado = false;

        foreach ($usuarios as $i => $usuario) {

            if (($usuario['username'] ?? null) === $datos['username']) {

                $usuarios[$i] = $datos;
                $encontrado = true;
                break;
            }
        }

        // Si no existía, se añade al array
        if (!$encontrado) {
            $usuarios[] = $datos;
        }

        $this->guardar($usuarios);
    }
}
