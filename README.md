# Prácticas de PHP

Proyectos de curso en PHP y MySQL.

- **`naves`** y **`usuarios`:** aplicaciones con un MVC propio (`app/core`, controladores, modelos y vistas) y contraseñas con `password_hash`. Cada una trae su `database.sql`.
- **`estado-de-cuenta`:** script que calcula un estado de cuenta.

## Cómo ejecutarlos
1. Importar el `database.sql` del proyecto en MySQL.
2. Revisar los datos de conexión en la configuración. `naves` lee la contraseña de la variable de entorno `DB_PASS`.
3. Servir la carpeta `public` con Apache (XAMPP) o con `php -S localhost:8000 -t public`.
