<?php
declare(strict_types=1);

class UsuarioController
{
    public function __construct(private Usuario $usuarios)
    {
    }

    // Método común para iniciar una sesión
    private function iniciarSesion(string $username): void
    {
        // Si cambia el usuario, eliminamos sus datos anteriores
        if (($_SESSION['usuario'] ?? null) !== $username) {
            $_SESSION = [];
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = $username;
    }

    // Comprueba las credenciales de acceso
    public function login(): ?string
    {
        try {
            $username = trim(postTexto('login_user'));

            $usuario = $this->usuarios->comprobarCredenciales(
                $username,
                postTexto('login_pass')
            );

            if ($usuario === null) {
                return 'Usuario o contraseña incorrectos.';
            }

            $this->iniciarSesion($usuario['username']);

            return null;

        } catch (Throwable $ex) {
            return $ex->getMessage();
        }
    }

    // Cierra la sesión del usuario
    public function logout(): void
    {
        $_SESSION = [];

        session_destroy();
    }

    // Obtiene los datos del usuario conectado
    public function usuarioActual(): ?array
    {
        $username = $_SESSION['usuario'] ?? null;

        if (!is_string($username)) {
            return null;
        }

        $usuario = $this->usuarios->buscar($username);

        if ($usuario === null) {
            $_SESSION = [];
        }

        return $usuario;
    }

    // Controla la página de perfil
    public function perfil(): void
    {
        $actual = $this->usuarioActual();

        $esNuevo = $actual === null || isset($_GET['nuevo']);

        $errores = [];
        $paises = [];

        $datos = $esNuevo
            ? self::datosVacios()
            : $actual;

        try {
            $paises = $this->usuarios->obtenerPaises();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
                postTexto('accion') === 'guardar_perfil') {

                $datos = $this->recogerDatos(
                    $esNuevo,
                    $actual
                );

                $errores = $this->usuarios->validar(
                    $datos,
                    $paises,
                    $esNuevo
                );

                // Solo procesamos el avatar si los datos son correctos
                if (!$errores) {

                    try {
                        $datos['avatar'] = $this->procesarAvatar(
                            $datos['username'],
                            $datos['avatar']
                        );

                    } catch (RuntimeException $ex) {
                        $errores[] = $ex->getMessage();
                    }
                }

                // Guardamos el usuario si no hay errores
                if (!$errores) {

                    $this->usuarios->guardarUsuario($datos);

                    $this->iniciarSesion($datos['username']);

                    $_SESSION['mensaje'] = $esNuevo
                        ? 'Usuario creado y conectado correctamente.'
                        : 'Perfil actualizado correctamente.';

                    redirigir('index.php?pagina=perfil');
                }
            }

        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        // Enviamos los datos a la vista
        Vista::render('perfil', [
            'titulo' => 'Perfil',
            'datos' => $datos,
            'esNuevo' => $esNuevo,
            'paises' => $paises,
            'errores' => $errores,
            'avatares' => self::avataresDisponibles(
                $datos['avatar'] ?? AVATAR_DEFECTO
            ),
        ]);
    }

    // Datos iniciales de un usuario nuevo
    private static function datosVacios(): array
    {
        return [
            'username' => '',
            'password' => '',
            'nombre' => '',
            'pais' => '',
            'telefono' => '',
            'correo' => '',
            'avatar' => AVATAR_DEFECTO,
            'rol' => 'cliente'
        ];
    }

    // Obtiene los avatares disponibles
    private static function avataresDisponibles(
        string $actual
    ): array {

        $lista = AVATARES_BASE;

        if (!in_array($actual, $lista, true)) {
            $lista[] = $actual;
        }

        return $lista;
    }

    // Recoge los datos enviados mediante el formulario
    private function recogerDatos(
        bool $esNuevo,
        ?array $actual
    ): array {

        $avatarActual = $esNuevo
            ? AVATAR_DEFECTO
            : (string)($actual['avatar'] ?? AVATAR_DEFECTO);

        $elegido = postTexto('avatar');

        if (!in_array(
            $elegido,
            self::avataresDisponibles($avatarActual),
            true
        )) {

            $elegido = $avatarActual;
        }

        return [
            'username' => $esNuevo
                ? trim(postTexto('username'))
                : (string)$actual['username'],

            'password' => postTexto('password'),

            'nombre' => trim(postTexto('nombre')),

            'pais' => postTexto('pais'),

            'telefono' => trim(postTexto('telefono')),

            'correo' => trim(postTexto('correo')),

            'avatar' => $elegido,

            // El usuario no puede modificar su rol
            'rol' => $esNuevo
                ? 'cliente'
                : (string)($actual['rol'] ?? 'cliente'),
        ];
    }

    // Procesa la subida de un avatar personalizado
    private function procesarAvatar(
        string $username,
        string $avatarElegido
    ): string {

        $fichero = $_FILES['avatar_subido'] ?? null;

        // Si no se ha subido ninguna imagen
        if ($fichero === null ||
            $fichero['error'] === UPLOAD_ERR_NO_FILE) {

            return $avatarElegido;
        }

        // Comprobación de errores en la subida
        if ($fichero['error'] !== UPLOAD_ERR_OK) {

            throw new RuntimeException(
                'No se ha podido subir la imagen del avatar (código '
                . $fichero['error'] . ').'
            );
        }

        // Comprobación del tamaño máximo
        if ($fichero['size'] > MAX_AVATAR_BYTES) {

            throw new RuntimeException(
                'La imagen del avatar no puede superar 2 MB.'
            );
        }

        // Comprobación del tipo real de imagen
        $info = @getimagesize($fichero['tmp_name']);

        $extensiones = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp'
        ];

        if ($info === false ||
            !isset($extensiones[$info[2]])) {

            throw new RuntimeException(
                'El avatar debe ser una imagen JPG, PNG, GIF o WEBP.'
            );
        }

        // Crea la carpeta si no existe
        if (!is_dir(AVATARES_DIR) &&
            !@mkdir(AVATARES_DIR, 0775, true)) {

            throw new RuntimeException(
                'No se puede crear la carpeta de avatares.'
            );
        }

        // Genera el nombre del archivo
        $nombre = $username . '_'
            . time() . '.'
            . $extensiones[$info[2]];

        // Guarda definitivamente la imagen
        if (!move_uploaded_file(
            $fichero['tmp_name'],
            AVATARES_DIR . $nombre
        )) {

            throw new RuntimeException(
                'No se ha podido guardar la imagen del avatar.'
            );
        }

        return $nombre;
    }
}
