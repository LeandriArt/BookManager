# Validación local

Fecha: 3 de diciembre de 2026.

Entorno comprobado: PHP 8.3.36, extensión PDO MySQL y MariaDB 11.4.5 como servidor compatible con MySQL. Se importó el archivo completo del profesor, sin modificarlo: 11 tablas, 7 tiendas, 18 títulos y 3 publicadores.

La instalación MySQL 8.4 de Laragon carece de componentes requeridos para arrancar; por eso la verificación se realizó en un servidor MariaDB independiente dentro del entorno de trabajo, usando puerto 3307. No se modificó la instalación existente de Laragon. La configuración de prueba no se incluye en el ZIP de entrega.

## Resultados

- Archivos PHP de la aplicación revisados con `php -l`: sin errores de sintaxis.
- 26 comprobaciones del modelo mediante PDO: aprobadas.
- 28 comprobaciones HTTP con cookies de sesión y formularios POST: aprobadas.

Se verificaron los dos CRUD completos, editorial con código `0736`, actualización de formularios precargados, valores NULL, duplicados, precio negativo, fechas imposibles, longitud de campos, ventas enteras, contrato, escape de HTML y texto con apariencia de SQL. Se rechazaron solicitudes sin CSRF e identificadores inválidos. GET de eliminación no borra; POST con token elimina únicamente los registros de prueba. Se bloqueó la eliminación de un título y una tienda con relaciones.

Los datos originales permanecieron después de las pruebas. La comprobación HTTP incluyó las diez rutas principales y los recursos CSS/JS.

## Pendientes de verificación

El navegador disponible para revisión no pudo conectarse al servidor local; la revisión visual y las capturas quedan pendientes. Esto no se presenta como prueba visual aprobada.

No se ha publicado en InfinityFree ni creado un repositorio remoto. La conexión, versión de MySQL y operaciones CRUD del hosting se deben volver a verificar después del despliegue. El PDF final requiere capturas reales del panel y la URL pública.
