# Aplicación web de ventas de un restaurante de sushi por encargo

DWES · UT2–UT5 · 2º DAW. Aplicación en PHP con patrón Modelo-Vista-Controlador, sin JavaScript y sin cookies propias (el estado se mantiene con sesiones).

## Despliegue

1. Copiar la carpeta `sushi/` dentro del directorio público del servidor (por ejemplo `/var/www/html/sushi`).
2. Al entrar en `http://localhost/sushi/` se carga automáticamente `index.php` (página de inicio).
3. Requisitos: PHP 8.1 o superior con la extensión `mbstring` (se usa `getimagesize` para validar avatares).
4. **Permisos de escritura** del servidor web sobre:
   - `usuarios.json`, `menu.csv` y `pedidos.csv`
   - la carpeta `avatares/` (avatares subidos por los usuarios)
5. Para subir avatares, `upload_max_filesize` y `post_max_size` en `php.ini` deben ser de al menos 2 MB.
6. Prueba rápida sin Apache: `cd sushi && php -S localhost:8000`.

## Usuarios de prueba

| Usuario | Contraseña | Rol           |
|---------|------------|---------------|
| admin   | 1234       | administrador |
| nai     | 1234       | cliente       |

> Las contraseñas están en texto plano **solo con fines didácticos**; no es un mecanismo adecuado para una aplicación real.

## Estructura

- `index.php`: controlador frontal (rutas, sesión y control de acceso).
- `config/config.php`: constantes y directivas (`display_errors`, zona horaria...).
- `models/`: `Modelo` (clase madre abstracta), `Usuario`, `Menu`, `Pedido`.
- `controllers/`: `UsuarioController`, `PedidoController`, `MenuController`, `ClienteController`.
- `views/`: plantillas PHP (`cabecera.php` y `pie.php` comunes a todas las páginas).
- `lib/`: biblioteca de vistas (`Vista`) y funciones de usuario (`formatoTicket`...).
- `img/`: imágenes de platos y alérgenos. `avatares/`: avatares del sistema y subidos.
- `usuarios.json`, `paises.csv`, `menu.csv` (separado por tabuladores, formato original), `pedidos.csv` (separado por comas).

## Cambios respecto a los recursos entregados

- Las imágenes de alérgenos con acento (`ale_sésamo`, `ale_lácteos`, `ale_crustáceos`, `ale_frutos_de_cáscara`) se han renombrado **sin acentos** (`ale_sesamo.png`, ...) para evitar problemas de codificación de nombres entre sistemas.
- En `menu.csv` el primer sashimi aparecía como «Salmón» con la imagen de atún; se ha corregido el nombre a «Atún».