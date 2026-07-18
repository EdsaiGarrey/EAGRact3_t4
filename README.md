# EAGRact3_t4

Sistema CRUD de biblioteca desarrollado con Laravel 13, Eloquent y MySQL.

## Funcionalidades

- Registrar libros.
- Consultar libros con paginación.
- Modificar libros.
- Eliminar libros.
- Validación mediante Form Requests.
- Datos de prueba mediante Factories y Seeders.

## Modelo principal

La entidad principal es `Book`.

Campos:

- category_id
- title
- isbn
- publication_year
- stock
- price
- description

## Relaciones Eloquent

### Uno a muchos

Una categoría puede tener muchos libros y cada libro pertenece a una categoría.

```php
Category::hasMany(Book::class);
Book::belongsTo(Category::class);