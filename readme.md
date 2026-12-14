
# NAIKŌ SUSHI

## Aplicación web de ventas de un restaurante de sushi por encargo

Desarrollo Web en Entorno Servidor.
Unidades de trabajo 2, 3, 4 y 5.
2º Desarrollo de Aplicaciones Web.

## Descripción

NAIKŌ SUSHI es una aplicación web que permite consultar
la carta de un restaurante de sushi, gestionar usuarios,
realizar pedidos y aplicar ofertas automáticamente.

La aplicación está desarrollada en PHP mediante el patrón
Modelo-Vista-Controlador (MVC).

No se utiliza JavaScript, campos ocultos ni cookies propias.
El estado de la aplicación se mantiene mediante sesiones.

## Funcionalidades

- Página de inicio personalizada.
- Inicio y cierre de sesión.
- Creación y modificación de usuarios.
- Validación de datos del perfil.
- Selección y subida de avatares personalizados.
- Visualización de productos y alérgenos.
- Generación de pedidos.
- Selección de cantidades de una en una.
- Validación de las cantidades de sushi.
- Comprobación de ofertas.
- Finalización del pedido.
- Generación de facturas.
- Almacenamiento del histórico de pedidos.
- Gestión de carta exclusiva del administrador.
- Adición, modificación y eliminación de productos.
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

| Usuario  | Contraseña | Rol           |
|----------|------------|---------------|
| admin    | 1234       | administrador |
| nai      | 1234       | cliente       |
| usuario1 | 1234       | cliente       |
| usuario2 | 1234       | cliente       |

Cada usuario dispone de un avatar personalizado.

Los datos de contacto son ficticios.

Las contraseñas se almacenan en texto plano únicamente
con fines didácticos, tal y como requiere la práctica.
Este sistema no es adecuado para una aplicación real
en producción.

## Control de acceso

Sin iniciar sesión solo se puede acceder a Inicio
y Perfil.

Los usuarios conectados pueden generar pedidos,
modificar su perfil y consultar los mejores clientes.

La gestión de carta está disponible únicamente para
el administrador.

## Gestión de carta

El administrador puede modificar directamente los datos
de los productos en una tabla editable.

Cada fila dispone de un botón Eliminar.

Debajo de la tabla se encuentra el botón Añadir producto,
que permite incorporar una nueva fila.

Los cambios se almacenan definitivamente en menu.csv
al pulsar Guardar cambios.

## Pedidos y ofertas

Las cantidades pueden seleccionarse de una en una.

Los nigiris, makis y temakis deben pedirse en parejas,
con un máximo de 24 piezas por sabor.

El sashimi puede pedirse individualmente, con un máximo
de 24 piezas por sabor.

Las bandejas de nigiri y maki tienen un descuento
del 25 % cuando se cumplen las condiciones de la oferta.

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
- Control de versiones mediante Git y GitHub.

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
- Incorporación de cuatro nuevos avatares personalizados.

## Control de versiones

El registro de modificaciones se encuentra en CHANGELOG.md.
