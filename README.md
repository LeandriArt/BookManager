# Bookmanager

Aplicación académica PHP 8.x + MySQL con clases POO, PDO y un dashboard Bootstrap 5. Gestiona tiendas y títulos del esquema **real** entregado en `Base Datos Libreria.sql`.

## Ejecutar localmente

1. Inicia MySQL en Laragon, XAMPP o un servidor compatible.
2. Crea una base vacía llamada `dblibreria` en phpMyAdmin. Selecciónala e importa `database/dblibreria.sql` (copia sin modificaciones del archivo del profesor). El dump no crea ni selecciona la base.
3. Copia `config/local.example.php` como `config/local.php` y completa host, puerto, nombre de base, usuario y contraseña.
4. Coloca el proyecto en la carpeta web de tu servidor o ejecuta, desde esta carpeta: `php -S 127.0.0.1:8095`.
5. Abre http://127.0.0.1:8095. Si usas Apache dentro de una subcarpeta, por ejemplo `/bookmanager`, las rutas se adaptan automáticamente.

Extensiones necesarias: `pdo_mysql`, `mbstring` y `session`. No requiere Composer ni Node para ejecutarse. Bootstrap está incluido en `assets/vendor`.

## Estructura y POO

- `config/database.php`: clase `Database`, conexión PDO reutilizada por instancia, UTF-8, excepciones y consultas preparadas nativas.
- `models/Tienda.php`: propiedades privadas, validación y métodos `getAll`, `getById`, `create`, `update`, `delete`.
- `models/Titulo.php`: mismo CRUD, relación editorial y método `getPublicadores` para el select.
- `includes/Validation.php`: clase que centraliza reglas del esquema, números, fechas y longitudes.
- `includes/Web.php`: sesión, CSRF, escape HTML, rutas y redirecciones.
- `includes/bootstrap.php`: inicio de aplicación y carga de clases.
- `views/tiendas` y `views/titulos`: listados, crear, editar y confirmar eliminación; formularios POST, mensajes y patrón POST/Redirect/GET.
- `includes/header.php`, `footer.php`: dashboard compartido; navegación Inicio/Tiendas/Títulos y menú móvil.

## Particularidades de la base del profesor

Los identificadores son VARCHAR, no autoincrementos: tienda hasta 4 caracteres, título hasta 6 y editorial hasta 4. `0736` debe conservar sus ceros. Al editar, los códigos permanecen fijos para proteger las relaciones.

Tienda utiliza `direcc_tienda`, `estado`, `pais`, `cod_postal` y `terminos`; no existe un teléfono de tienda en el esquema. Título incluye `tipo`, `precio`, `avance`, `total_ventas`, `notas`, `fecha_pub` y `contrato`. Precio, avance y ventas pueden ser NULL; los campos vacíos conservan esa condición.

Se conserva el SQL original completo (11 tablas), incluidos los datos de muestra. El dump usa MyISAM y no declara claves foráneas. Antes de eliminar se comprueban relaciones con ventas, detalles, descuentos, autores y derechos, para no dejar datos huérfanos al usar esta aplicación. Los registros nuevos sin relaciones se pueden eliminar. Las escrituras externas a la aplicación no quedan protegidas por estas comprobaciones.

El esquema no contiene un campo de existencias por tienda: esta entrega implementa la gestión del catálogo y las tiendas indicada en la rúbrica; no inventa cantidades de stock. El dump tampoco identifica moneda: los precios se muestran sin símbolo.

## Seguridad

Todas las consultas de la aplicación usan `prepare()` + `execute()`, incluso los SELECT. No se concatenan datos del usuario en SQL. Los formularios verifican token CSRF; las eliminaciones solo ocurren por POST después de confirmación. Se escapa el contenido al renderizar HTML y se validan longitudes según el esquema. Los detalles internos de conexión no se muestran al visitante.

`config/local.php` está excluido de Git. Los archivos `.htaccess` impiden listar carpetas o acceder por HTTP a configuración, modelos, includes, SQL y tests cuando se usa Apache 2.4 con AllowOverride habilitado. No subir archivos de trabajo, pruebas ni documentación al hosting; subir únicamente la aplicación y sus assets. Esta versión académica no incluye inicio de sesión: un despliegue público permite a los visitantes usar los CRUD.

## Verificar

En una copia local de la base original, ejecutar `php tests/integration.php`. Crea registros de prueba con códigos aleatorios, verifica CRUD, validaciones, editoriales y protección de relaciones, y elimina únicamente esos registros. La configuración debe apuntar a una base de desarrollo.

## Próximos entregables

Código preparado para GitHub y despliegue. La URL remota y el informe PDF final con capturas de InfinityFree solo se pueden completar después de publicar el sitio y comprobar su conexión real. Consulta `docs/ENTREGA.md` para el procedimiento y evidencias pendientes.

## Referencias

- PHP PDO: https://www.php.net/manual/es/book.pdo.php
- Sentencias preparadas: https://www.php.net/manual/es/pdo.prepare.php
- Dashboard Bootstrap: https://getbootstrap.com/docs/5.3/examples/dashboard/
- Bootstrap 5: https://getbootstrap.com/docs/5.3/

Interfaz propia organizada según el patrón Dashboard de Bootstrap; utiliza los componentes Bootstrap 5 incluidos. Bootstrap se distribuye con licencia MIT (aviso conservado en los archivos vendor).
