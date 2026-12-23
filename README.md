# Prácticas de PHP

Tres proyectos de curso en PHP. Dos de ellos usan un MVC propio, escrito sin frameworks.

## Tecnologías
PHP, MySQL, HTML, CSS y JavaScript.

## Proyectos

| Carpeta | Qué hace |
|---|---|
| `naves` | Inicio de sesión, gestión de usuarios, y búsqueda y asignación de naves |
| `usuarios` | Gestión de usuarios mediante una API que responde en JSON |
| `estado-de-cuenta` | Script que calcula un estado de cuenta con intereses y cashback |

`naves` y `usuarios` separan controladores, modelos y vistas, y guardan las contraseñas con `password_hash`.

## Cómo ejecutar `naves` y `usuarios`
1. Importar en MySQL el `database.sql` del proyecto.
2. Revisar los datos de conexión en la configuración. `naves` lee la contraseña de la variable de entorno `DB_PASS`.
3. Desde la carpeta del proyecto, ejecutar `php -S localhost:8000 -t public`. También funciona con Apache (XAMPP).

## Alcance
Son prácticas para entender cómo funciona un MVC por dentro. No están pensadas para producción.
