# Registro de cambios

## Revisión final

- Gestión de carta: el botón «Guardar» pasa a ser el primer botón del
  formulario, de modo que al pulsar Intro en un campo ya no se elimina
  accidentalmente el primer plato de la tabla.
- Perfil: eliminados los atributos HTML «required» para que todas las
  validaciones se realicen únicamente en el servidor, como pide el enunciado.
- Control de versiones: añadido .gitattributes para unificar los finales de
  línea y creados los tags de cada entrega.

## Entrega final - correcciones

- Separación de los pedidos y facturas de cada usuario
  al cambiar de sesión.
- Visualización del rol en Perfil sin permitir modificarlo.
- Validación de imágenes y alérgenos de los platos.
- Conservación del último pedido válido y finalización
  sin recalcular ofertas.
- Corrección de la presentación de errores.
- Compatibilidad con instalaciones PHP sin mbstring.
- Comprobación de bloqueos y escrituras de archivos.
- Uso de try y finally para cerrar los ficheros CSV.
- Preparación de la carta antes de escribirla en el fichero.
- Mejora de los botones Añadir y Eliminar.
- Activación del modo estricto de sesiones.
- Respuesta HTTP 404 para rutas desconocidas.

## Entrega 2

- Implementación de las clases Usuario, Menu y Pedido.
- Creación de la clase madre abstracta Modelo.
- Uso de herencia y redefinición de métodos.
- Autenticación mediante usuarios.json.
- Gestión de sesiones.
- Creación y modificación del perfil de usuario.
- Validación de datos y subida de avatares.
- Generación de pedidos.
- Validación de cantidades de productos.
- Aplicación de ofertas en bandejas de nigiri y maki.
- Finalización del pedido.
- Generación de factura en formato ticket.
- Almacenamiento del histórico en pedidos.csv.
- Gestión de carta exclusiva del administrador.
- Clasificación de mejores clientes.
- Corrección de las rutas de los archivos.

## Entrega 1

- Creación de la estructura inicial MVC.
- Creación de las vistas estáticas.
- Creación de la cabecera y el pie de página comunes.
- Diseño inicial mediante una hoja de estilos CSS.
