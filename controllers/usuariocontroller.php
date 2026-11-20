<?php
declare(strict_types=1);

/** Controlador de usuarios: conexión, desconexión y perfil. */
class UsuarioController
{
    public function __construct(private Usuario $usuarios)
    {
    }

    /** Procesa el formulario de conexión. Devuelve null si va bien o el mensaje de error. */
    public function login(): ?string
    {
        try {
            $username = trim(postTexto('login_user'));
            $usuario = $this->usuarios->comprobarCredenciales($username, postTexto('login_pass'));
            if ($usuario === null) {
                return 'Usuario o contraseña incorrectos.';
            }
            session_regenerate_id(true);
            $_SESSION['usuario'] = $usuario['username'];
            return null;
        } catch (Throwable $ex) {
            return $ex->getMessage();
        }
    }

    /** Desconecta: destruye toda la información de la sesión. */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /** Datos del usuario conectado (null si nadie está conectado). */
    public function usuarioActual(): ?array
    {
        $username = $_SESSION['usuario'] ?? null;
        if (!is_string($username)) {
            return null;
        }
        $usuario = $this->usuarios->buscar($username);
        if ($usuario === null) {
            unset($_SESSION['usuario']);
        }
        return $usuario;
    }

    /** Página de perfil: edita al usuario conectado o crea y conecta uno nuevo. */
    public function perfil(): void
    {
        $actual = $this->usuarioActual();
        $esNuevo = $actual === null || isset($_GET['nuevo']);
        $errores = [];
        $paises = [];
        $datos = $esNuevo ? self::datosVacios() : $actual;

        try {
            $paises = $this->usuarios->obtenerPaises();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && postTexto('accion') === 'guardar_perfil') {
                $datos = $this->recogerDatos($esNuevo, $actual);
                $errores = $this->usuarios->validar($datos, $paises, $esNuevo);

                if (!$errores) {
                    // Primero se valida todo; solo entonces se guarda la imagen subida
                    try {
                        $datos['avatar'] = $this->procesarAvatar($datos['username'], $datos['avatar']);
                    } catch (RuntimeException $ex) {
                        $errores[] = $ex->getMessage();
                    }
                }
                if (!$errores) {
                    $this->usuarios->guardarUsuario($datos);
                    $_SESSION['usuario'] = $datos['username'];
                    $_SESSION['mensaje'] = $esNuevo
                        ? 'Usuario creado y conectado correctamente.'
                        : 'Perfil actualizado correctamente.';
                    redirigir('index.php?pagina=perfil');
                }
            }
        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }

        Vista::render('perfil', [
            'titulo'  => 'Perfil',
            'datos'   => $datos,
            'esNuevo' => $esNuevo,
            'paises'  => $paises,
            'errores' => $errores,
            'avatares' => self::avataresDisponibles($datos['avatar'] ?? AVATAR_DEFECTO),
        ]);
    }

    private static function datosVacios(): array
    {
        return ['username' => '', 'password' => '', 'nombre' => '', 'pais' => '', 'telefono' => '',
                'correo' => '', 'avatar' => AVATAR_DEFECTO, 'rol' => 'cliente'];
    }

    /** Avatares entre los que se puede elegir: los del sistema y el actual del usuario. */
    private static function avataresDisponibles(string $actual): array
    {
        $lista = AVATARES_BASE;
        if (!in_array($actual, $lista, true)) {
            $lista[] = $actual;
        }
        return $lista;
    }

    /** Recoge los datos del formulario. El username y el rol de un usuario existente no cambian. */
    private function recogerDatos(bool $esNuevo, ?array $actual): array
    {
        $avatarActual = $esNuevo ? AVATAR_DEFECTO : (string)($actual['avatar'] ?? AVATAR_DEFECTO);
        $elegido = postTexto('avatar');
        if (!in_array($elegido, self::avataresDisponibles($avatarActual), true)) {
            $elegido = $avatarActual;
        }
        return [
            'username' => $esNuevo ? trim(postTexto('username')) : (string)$actual['username'],
            'password' => postTexto('password'),
            'nombre'   => trim(postTexto('nombre')),
            'pais'     => postTexto('pais'),
            'telefono' => trim(postTexto('telefono')),
            'correo'   => trim(postTexto('correo')),
            'avatar'   => $elegido,
            'rol'      => $esNuevo ? 'cliente' : (string)($actual['rol'] ?? 'cliente'),
        ];
    }

    /** Si el usuario ha subido una imagen, la guarda de forma permanente y devuelve su nombre. */
    private function procesarAvatar(string $username, string $avatarElegido): string
    {
        $fichero = $_FILES['avatar_subido'] ?? null;
        if ($fichero === null || $fichero['error'] === UPLOAD_ERR_NO_FILE) {
            return $avatarElegido;
        }
        if ($fichero['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No se ha podido subir la imagen del avatar (código ' . $fichero['error'] . ').');
        }
        if ($fichero['size'] > MAX_AVATAR_BYTES) {
            throw new RuntimeException('La imagen del avatar no puede superar 2 MB.');
        }
        $info = @getimagesize($fichero['tmp_name']);
        $extensiones = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($extensiones[$info[2]])) {
            throw new RuntimeException('El avatar debe ser una imagen JPG, PNG, GIF o WEBP.');
        }
        if (!is_dir(AVATARES_DIR) && !@mkdir(AVATARES_DIR, 0775, true)) {
            throw new RuntimeException('No se puede crear la carpeta de avatares.');
        }
        $nombre = $username . '_' . time() . '.' . $extensiones[$info[2]];
        if (!move_uploaded_file($fichero['tmp_name'], AVATARES_DIR . $nombre)) {
            throw new RuntimeException('No se ha podido guardar la imagen del avatar.');
        }
        return $nombre;
    }
}