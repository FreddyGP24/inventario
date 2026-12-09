# README

## 1. ¿Qué hace el proyecto?

Es un sistema de inventario que permite registrar productos, guardar su cantidad y mostrar si están disponibles o sin existencia.

## 2. ¿Qué tecnologías utiliza?
El proyecto utiliza:
* PHP v 8.4.12
* HTML
* CSS
* MariaDB
* PHP con la base de datos.
* opcional Visual Studio code

## 3. ¿Qué se necesita instalar?

Para ejecutar el proyecto utilizo Laragon, ya que incluye PHP, Apache y MySQL. También utilizo Visual Studio Code para trabajar con el código.
también utilizo:

Visual Studio Code para modificar el código.
Un navegador como Google Chrome o Microsoft Edge.

Después de instalar Laragon, debo iniciar los servicios utilizando el botón iniciar.

## 4. ¿Cómo se configura y ejecuta?

coloco la carpeta del proyecto dentro de:

C:\laragon\www

y queddaría com o

C:\laragon\www\inventario

Después inicio Laragon, activo los servicios y creo o importo la base de datos con el archivo base_datos.sql.

Finalmente abro el proyecto desde el navegador con:

http://localhost/inventario

Desde ahí puedo visualizar el inventario y agregar nuevos productos.

## 5. Despliegue automático (preparado, pendiente de configurar hosting)

El workflow `.github/workflows/php-ci.yml` verifica sintaxis, ejecuta pruebas
unitarias, de observabilidad y de integración en una base MySQL aislada. Solo
publica después de pasar las pruebas, al recibir un push a `main`.
Los pull requests ejecutan pruebas y no publican.

1. Crear una cuenta en InfinityFree, verificar el correo y crear una cuenta de
   hosting con un subdominio gratuito.
2. En el panel, crear una base MySQL. Abrir phpMyAdmin, seleccionar esa base e
   importar `base_datos.sql` UNA VEZ sobre una base vacía. Este archivo elimina y
   recrea la tabla: no volver a importarlo sobre datos que se deban conservar.
3. Copiar `config/conexion.ejemplo.php` como `config/conexion.php` en el hosting,
   dentro de `htdocs/config/`, y completar host SQL, nombre de base, usuario y
   contraseña indicados por el proveedor. En InfinityFree el host SQL no es
   `localhost`. Este archivo es privado y está excluido de Git.
4. En GitHub: Settings > Secrets and variables > Actions > New repository secret.
   Crear `FTP_SERVER`, `FTP_USERNAME` y `FTP_PASSWORD` con los datos de FTP Details
   del hosting. No usar los datos de ejemplo del PDF.
5. Opcional: crear la variable de Actions `FTP_SERVER_DIR` si la carpeta del
   dominio difiere de `/htdocs/`; debe terminar en `/`.
6. Subir los cambios a una rama, abrir un pull request hacia `main`, esperar las
   pruebas y hacer merge. Verificar el job de publicación en Actions y el sitio.

La publicación incluye únicamente los PHP de la aplicación, `css/` y `src/`.
La configuración de conexión se coloca manualmente una vez y se conserva.
No se publican pruebas, SQL, logs ni archivos de Git.
El workflow `php-ci-versionpast.yml` queda como referencia de ejecución manual.

## 6. Logs y trazas

`guardar.php` registra recepción, validación, inicio y fin de inserción y
redirección. Cada solicitud tiene un identificador aleatorio, también enviado
en la cabecera HTTP `X-Request-ID`, y tiempos acumulados en milisegundos.
INFO indica un registro exitoso, WARNING un rechazo esperado y ERROR un fallo
de guardado. No se registran contraseñas ni el contenido del formulario.

Por defecto se escribe `inventario-logs/eventos.log` en el directorio temporal
del sistema, fuera del sitio público. Para elegir una ruta persistente y privada,
configurar la variable de entorno `INVENTARIO_LOG_DIR` en PHP. La ruta debe ser
escribible por PHP. Si el proveedor restringe la ruta, hay que ajustarla; un fallo
de escritura se informa al log de PHP sin impedir el registro del producto.
No se expone un visor público de registros.

Comprobación local: ejecutar `php test/test_validaciones.php` y
`php test/test_observabilidad.php`. Para integración, crear una base de pruebas,
importar `test/estructura_pruebas.sql`, configurar `DB_HOST`, `DB_NAME`, `DB_USER`
y `DB_PASSWORD` y ejecutar `php test/test_integracion_productos.php`.
La integración revierte su inserción mediante una transacción.

Para la evidencia: registrar dos productos válidos y enviar una cantidad negativa
desde Network o una herramienta HTTP (el formulario la bloquea). Comprobar los
INFO y WARNING y seguir las etapas con el mismo `solicitud=`.

## 7. Actividad de métricas: pendiente del sitio público

Las mediciones deben ser reales; no se han completado con datos de ejemplo.
Abrir el sitio publicado y DevTools > Network, activar Disable cache, elegir
No throttling, desactivar Preserve log/Keep log y filtrar Doc. Recargar cinco
veces, esperando el final de cada carga, y anotar estado y duración del documento
principal. Mantener DevTools abierto durante las mediciones.

| Medición | Estado HTTP | Duración (ms) |
| --- | --- | --- |
| 1 | Pendiente | Pendiente |
| 2 | Pendiente | Pendiente |
| 3 | Pendiente | Pendiente |
| 4 | Pendiente | Pendiente |
| 5 | Pendiente | Pendiente |

Promedio = suma de las cinco duraciones / 5. Menor = mínimo; mayor = máximo.
Interpretar la variación y los estados observados. HTTP 200 por sí solo no prueba
que el inventario funcione: confirmar que muestra productos y guarda uno nuevo.
Para el guardado, activar Preserve log, enviar un producto de prueba con cantidad
5 y comprobar POST a `guardar.php`, redirección 302 y aparición en el listado.
Las duraciones del navegador incluyen red y servidor; las trazas del PHP miden
solo el recorrido del guardado en el servidor.

Evidencias pendientes: pull request y merge, Actions correcto, cambio visible
publicado, producto registrado, rechazo negativo y trazas, cinco mediciones y
sus cálculos. No se ha realizado push, merge ni publicación desde esta revisión.
