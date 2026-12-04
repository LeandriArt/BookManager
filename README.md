# BookManager

Sistema para gestionar libros y tiendas con PHP 8, POO, MySQL y Bootstrap 5.

Permite crear, consultar, editar y eliminar registros. Los títulos se relacionan con una editorial. La conexión usa PDO y consultas preparadas.

## Instalación

1. Crear la base `dblibreria` e importar `database/dblibreria.sql`.
2. Copiar `config/local.example.php` como `config/local.php` y configurar la conexión, incluido el puerto de MySQL.
3. Desde la carpeta del proyecto, ejecutar:

```bash
php -S 127.0.0.1:8095
```

4. Abrir [http://127.0.0.1:8095](http://127.0.0.1:8095).

Requiere PHP con las extensiones `pdo_mysql` y `mbstring`. No subir `config/local.php` a GitHub.

## Organización

- `models/`: clases Tienda y Titulo con sus métodos CRUD.
- `views/`: listados y formularios.
- `config/`: conexión a la base de datos.
- `includes/`: plantilla y validaciones.

## Pruebas

Ejecutar sobre una base de desarrollo:

```bash
php tests/integration.php
```
