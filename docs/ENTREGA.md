# Entrega del proyecto

## Estado y evidencias

- [x] Estructura POO y conexión PDO.
- [x] CRUD de tiendas y títulos con los campos del SQL original.
- [x] Select de editoriales desde publicadores.
- [x] Dashboard Bootstrap y menú responsive.
- [x] Validaciones, CSRF y confirmación de eliminación.
- [ ] Capturas finales del funcionamiento local.
- [ ] Repositorio remoto GitHub.
- [ ] Cuenta y sitio InfinityFree.
- [ ] Importación remota de base de datos.
- [ ] URL pública verificada con operaciones CRUD.
- [ ] PDF final de 2–3 páginas con evidencias reales.

## Publicación

1. Crear el sitio en el hosting gratuito y anotar su URL y los parámetros MySQL proporcionados por el panel.
2. Crear una base vacía y, desde phpMyAdmin, importar `database/dblibreria.sql`. No cambiar el nombre de la base asignada por el hosting. El dump no contiene CREATE DATABASE ni USE.
3. Crear `config/local.php` en el hosting con los parámetros reales. Usar el host MySQL asignado, que puede ser distinto de localhost.
4. En `htdocs`, subir `index.php`, `assets`, `config`, `models`, `views`, `includes` y el `.htaccess` de raíz. Conservar los `.htaccess` internos.
5. No subir `database`, `tests`, `docs`, `.git` ni archivos de trabajo. El SQL se importa mediante phpMyAdmin, no se publica como descarga.
6. Probar Inicio, listado, crear, editar, confirmación y eliminación de una tienda y un libro nuevos. Comprobar que el select de editoriales conserva sus códigos. Verificar también una validación de precio negativo.
7. Guardar capturas del panel, phpMyAdmin, dashboard y los CRUD; ocultar contraseñas o tokens en las evidencias.

## GitHub

Inicializar el repositorio dentro de bookmanager y comprobar que config/local.php está ignorado antes de subirlo. Publicar el código con config/local.example.php, nunca la configuración real. Incluir este README y el SQL de clase solo si está permitido para la entrega.

## Contenido previsto del PDF final

1. Presentación, nombre del estudiante, URL pública, enlace al repositorio y captura del dashboard.
2. Explicación breve de Database, Tienda, Titulo, Validation y Web; consultas preparadas y relación editorial. Evidencia de un CRUD.
3. Capturas reales del panel del hosting y phpMyAdmin con la base importada; verificación de conexión y conclusión.

Este archivo es una guía de entrega, no certifica que el despliegue remoto esté completado.
