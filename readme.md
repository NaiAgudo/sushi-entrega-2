# Sushi Sakura

## Aplicación web de ventas de un restaurante de sushi por encargo

Desarrollo Web en Entorno Servidor.
Unidades de trabajo 2, 3, 4 y 5.
2º Desarrollo de Aplicaciones Web.

## Descripción

Sushi Sakura es una aplicación web que permite consultar
la carta de un restaurante de sushi, gestionar usuarios,
realizar pedidos y aplicar ofertas automáticamente.

La aplicación está desarrollada en PHP mediante el patrón
Modelo-Vista-Controlador (MVC).

No se utiliza JavaScript, campos ocultos ni cookies propias.
El estado de la aplicación se mantiene mediante sesiones.

## Funcionalidades

- Página de inicio.
- Inicio y cierre de sesión.
- Creación y modificación de usuarios.
- Validación de datos del perfil.
- Selección y subida de avatares.
- Visualización de productos y alérgenos.
- Generación de pedidos.
- Comprobación de ofertas.
- Finalización del pedido.
- Generación de facturas.
- Almacenamiento del histórico de pedidos.
- Gestión de carta mediante un usuario administrador.
- Clasificación de mejores clientes.

## Requisitos

- Servidor web Apache o servidor PHP.
- PHP 8.1 o superior.
- Permisos de escritura en los ficheros de datos.
- Permisos de escritura en la carpeta avatares.
- La extensión mbstring es opcional.

## Instalación y ejecución

1. Copiar la carpeta sushi dentro del directorio público
   del servidor web.

2. Iniciar el servidor Apache.

3. Acceder desde el navegador a:

   http://localhost/sushi/

4. Si Apache está configurado mediante Docker
   en el puerto 8080, acceder a:

   http://localhost:8080/sushi/

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---------|------------|-----|
| nai     | 1234       | cliente |
| admin   | 1234       | administrador |

Las contraseñas se almacenan en texto plano únicamente
con fines didácticos. Este sistema no sería adecuado
para una aplicación real en producción.

## Estructura del proyecto

- index.php: controlador frontal de la aplicación.
- config: configuración y constantes.
- controllers: controladores de la aplicación.
- models: clases correspondientes a los modelos.
- views: vistas y plantillas PHP.
- lib: funciones auxiliares y biblioteca de vistas.
- css: hoja de estilos.
- img: imágenes de productos y alérgenos.
- avatares: imágenes de perfil.
- usuarios.json: datos de los usuarios.
- menu.csv: datos de los productos.
- paises.csv: listado de países.
- pedidos.csv: histórico de pedidos.

## Contenidos aplicados

### UT2 - Ejecución de código en servidor

- Código PHP insertado en HTML.
- Variables y constantes.
- Directivas de configuración.
- Operadores.
- Inclusión de ficheros.

### UT3 - Estructuras de programación web

- Estructuras condicionales.
- Bucles while y foreach.
- Estructura switch.
- Arrays simples y asociativos.
- Funciones de usuario.
- Funciones predefinidas.
- Expresiones regulares.
- Formularios GET y POST.
- Lectura y escritura de ficheros.
- Ficheros CSV y JSON.
- Subida de archivos.

### UT4 - Aplicaciones web con estado

- Creación y destrucción de sesiones.
- Variables de sesión.
- Autenticación de usuarios.
- Control de acceso.
- Mantenimiento del estado.
- Control de versiones.

### UT5 - Diseño de backend

- Programación orientada a objetos.
- Clases y objetos.
- Atributos y métodos.
- Constructores.
- Herencia.
- Clases y métodos abstractos.
- Redefinición de métodos.
- Encapsulación.
- Métodos estáticos.
- Métodos getter y setter.
- Sugerencias de tipos.
- Tratamiento de excepciones.
- Arquitectura MVC.

## Permisos de escritura

El servidor debe tener permisos de escritura sobre:

- usuarios.json
- menu.csv
- pedidos.csv
- avatares/

## Cambios realizados en los recursos originales

- Renombrado de las imágenes de alérgenos eliminando
  los acentos para evitar problemas de codificación.
- Corrección del nombre de sashimi de atún que figuraba
  como salmón con la imagen de atún.

## Control de versiones

El registro de modificaciones se encuentra en CHANGELOG.md.
