# Documentación del backend base

Esta carpeta explica, pieza por pieza, el backend que se agregó en la rama `fase-0-base`. Está pensada para leerse en orden, con el código abierto al lado.

| # | Documento | De qué trata |
|---|---|---|
| 0 | [BACKEND-BASE.md](BACKEND-BASE.md) | Resumen general de todo lo que hay. Léelo primero. |
| 1 | [01-conceptos-laravel.md](01-conceptos-laravel.md) | Los conceptos de Laravel que se usan: petición, rutas, controladores, middleware, vistas, configuración, `.env` y Artisan. |
| 2 | [02-modelos-conceptos.md](02-modelos-conceptos.md) | Cómo funciona un modelo Eloquent y cada característica usada: `$table`, `$fillable`, `casts`, relaciones, accesores, mutadores y scopes. |
| 3 | [03-modelos-uno-por-uno.md](03-modelos-uno-por-uno.md) | Los 24 modelos, uno por uno: tabla, columnas, relaciones y métodos propios. |
| 4 | [04-usuario-y-autenticacion.md](04-usuario-y-autenticacion.md) | Cómo Laravel autentica, el modelo `Usuario` línea por línea y `config/auth.php`. |
| 5 | [05-login-controlador.md](05-login-controlador.md) | `LoginController` y la vista de login, paso a paso, con las razones de seguridad. |
| 6 | [06-middlewares-y-403.md](06-middlewares-y-403.md) | `AccesoSistema`, `VerificarRol`, el interruptor `LOGIN_ACTIVO` y el manejo del error 403. |
| 7 | [07-bitacora-y-observer.md](07-bitacora-y-observer.md) | El modelo `Bitacora` y el `AuditoriaObserver`. |
| 8 | [08-rutas-vistas-y-proveedor.md](08-rutas-vistas-y-proveedor.md) | `routes/web.php`, `AppServiceProvider`, y los cambios en menú, encabezado y layout. |
| 9 | [09-seeder-y-pruebas.md](09-seeder-y-pruebas.md) | El seeder del primer Super admin, `phpunit.xml` y cada prueba. |

## Cómo leerlos

- Si nunca has visto Laravel a fondo, empieza por el 1 y sigue en orden.
- Si ya lo conoces, ve al 2 y al 3 para los modelos, o directo al 5 para el login.
- En todos los documentos, el código citado es el real del proyecto. Si el código cambia y el documento no, confía en el código y avisa para actualizar el documento.

## Convención de nombres del proyecto

El código está en español porque la base de datos está en español. Los nombres de clases son sustantivos en singular (`Cliente`, `Prestamo`), las tablas van en plural (`clientes`, `prestamos`) y los métodos que responden preguntas empiezan con `es` (`esSuperAdmin()`).
