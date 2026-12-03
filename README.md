# Formulario Laravel · CRUD de libros

Aplicación sencilla en **Laravel** para practicar un **CRUD completo** (crear, consultar, editar y eliminar) de libros desde un panel de administración, con formularios en **Blade** y validación de datos.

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
