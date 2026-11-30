
# Sistema de Gestión Farmacéutica

## Descripción

Sistema web desarrollado en Laravel para gestionar medicamentos
y recetas médicas mediante operaciones CRUD.

Proyecto integrador de Dinámico.

## Integrantes

- Agustín Caron
- Gabriel Britos

## Tecnologías utilizadas

- PHP
- Laravel 12
- SQLite
- Eloquent ORM
- Blade
- Bootstrap 5
- Git y GitHub

## Funcionalidades

- Registro, visualización, edición y eliminación de medicamentos.
- Registro, visualización, edición y eliminación de recetas.
- Relación entre medicamentos y recetas.
- Validación de datos mediante Form Requests.
- Búsqueda de medicamentos y recetas.
- Ordenamiento ascendente y descendente.
- Paginación de registros.
- Protección de la integridad referencial.
- Interfaz adaptable mediante Bootstrap.

## Base de datos

El sistema utiliza SQLite y contiene dos entidades principales:

- Medicamento.
- Receta.

La relación entre ambas entidades es de uno a muchos (1:N).

Un medicamento puede estar asociado a múltiples recetas,
mientras que cada receta pertenece a un medicamento.

## Instalación

1. Clonar el repositorio.
2. Ingresar a la carpeta integrador-de-dinamico.
3. Ejecutar composer install.
4. Copiar el archivo .env.example como .env.
5. Ejecutar php artisan key:generate.
6. Configurar SQLite y crear database/database.sqlite.
7. Ejecutar php artisan migrate.
8. Ejecutar php artisan serve.

## Ejecución

Ingresar desde el navegador a:

http://127.0.0.1:8000

## Institución

Escuela Secundaria Técnica N°6 Chacabuco - Morón.

## Finalidad

Proyecto educativo desarrollado para aplicar los conocimientos
adquiridos sobre programación web, bases de datos, arquitectura MVC
y desarrollo de aplicaciones con Laravel.
