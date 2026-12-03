# Formulario Laravel · CRUD de libros

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white) ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white) ![Blade](https://img.shields.io/badge/Blade-F05340?style=flat&logo=laravel&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)

Aplicación sencilla en **Laravel** para practicar un **CRUD completo** (crear, consultar, editar y eliminar) de libros desde un panel de administración, con formularios en **Blade** y validación de datos.

## Cómo funciona

```mermaid
flowchart LR
  N["Navegador"] --> R["Route::resource<br/>/admin/libros"]
  R --> C["Controlador"]
  C -->|"valida los datos"| M["Modelo Eloquent"]
  M --> D[("MySQL")]
  C --> V["Vistas Blade<br/>listado · alta · edición"]
```

## Funciones

- Listado de libros
- Formulario para registrar un libro
- Edición y eliminación de registros
- Rutas de recurso (`Route::resource`) bajo `/admin/libros`

## Tecnologías

- PHP + Laravel (MVC, Eloquent, migraciones)
- Blade
- MySQL

## Cómo ejecutarlo

```bash
composer install
cp .env.example .env        # configura la base de datos
php artisan key:generate
php artisan migrate
php artisan serve
```

## Autor

**José Francisco Torres Blanquel** · Estudiante de Ingeniería en TI (UPVT) · [Portafolio](https://wiberhase.github.io) · [LinkedIn](https://www.linkedin.com/in/josefranciscotorresblanquel/)
