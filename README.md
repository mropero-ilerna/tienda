# Obrador Navideño

Aplicación web de venta de dulces navideños desarrollada con **Laravel 13** y renderizado en servidor mediante **Blade**. Incluye catálogo, página de productos agotados, carrito de compra en sesión, cambio de tema claro/oscuro mediante cookie, autenticación manual y panel de administración con CRUD de productos.

El proyecto **no utiliza base de datos ni JavaScript/Node**: los productos se almacenan en `storage/app/productos.json`, los usuarios se definen en memoria y los estilos son CSS estático servido desde `public/css/app.css`.

## Requisitos

- PHP 8.3 o superior.
- Composer 2.x.
- Extensiones PHP habituales de Laravel (`mbstring`, `openssl`, `json`, `fileinfo`).
- No se necesita MySQL, SQLite, Node.js ni npm.

## Instalación

1. Instala las dependencias de PHP:

    ```bash
    composer install
    ```

2. Crea el archivo de entorno a partir del ejemplo:

    ```bash
    copy .env.example .env
    ```

    En Linux o macOS:

    ```bash
    cp .env.example .env
    ```

3. Genera la clave de la aplicación:

    ```bash
    php artisan key:generate
    ```

4. Arranca el servidor de desarrollo:

    ```bash
    php artisan serve
    ```

5. Abre `http://127.0.0.1:8000` en el navegador.

No hay migraciones ni seeders que ejecutar. `.env.example` ya incluye la configuración necesaria:

```dotenv
APP_NAME="Obrador Navideño"
APP_LOCALE=es
SESSION_DRIVER=file
CACHE_STORE=file
```

Los directorios `storage/` y `bootstrap/cache/` deben tener permisos de escritura. Nunca deben versionarse `.env` ni `vendor/`.

## Usuarios de prueba

| Rol           | Nombre        | Correo                 | Contraseña    |
| ------------- | ------------- | ---------------------- | ------------- |
| Administrador | Admin Obrador | `admin@obrador.test`   | `Admin123!`   |
| Cliente       | Lucía Cliente | `cliente@obrador.test` | `Cliente123!` |

Las contraseñas se guardan como hashes bcrypt y se verifican con `Hash::check` en `ArrayUsuarioRepositorio`. Son credenciales de demostración para el entorno de desarrollo.

## Estructura y arquitectura

El proyecto sigue el patrón **MVC** y separa el acceso a datos mediante el patrón **Repository**:

```text
app/
├── Enums/Rol.php
├── Http/
│   ├── Controllers/
│   │   ├── Admin/PanelController.php
│   │   ├── Admin/ProductoController.php
│   │   ├── CarritoController.php
│   │   ├── CatalogoController.php
│   │   ├── CuentaController.php
│   │   ├── LoginController.php
│   │   └── TemaController.php
│   ├── Middleware/ComprobarRol.php
│   └── Requests/
│       ├── ActualizarProductoRequest.php
│       └── ProductoRequest.php
├── Models/
│   ├── Producto.php
│   └── Usuario.php
├── Providers/AppServiceProvider.php
└── Repositories/
    ├── ProductoRepositorio.php
    ├── JsonProductoRepositorio.php
    ├── UsuarioRepositorio.php
    └── ArrayUsuarioRepositorio.php

resources/views/
├── layouts/app.blade.php
├── catalogo/
├── carrito/
├── auth/
├── cuenta/
└── admin/

routes/web.php
tests/Feature/
public/css/app.css
public/img/product-1.svg ... product-8.svg
storage/app/productos.json
```

Decisiones principales:

- **Repositorios e inyección de dependencias**: los controladores dependen de `ProductoRepositorio` y `UsuarioRepositorio`; los enlaces a las implementaciones concretas se registran en `AppServiceProvider`.
- **JSON como almacenamiento**: `JsonProductoRepositorio` lee y escribe con `JSON_THROW_ON_ERROR`, `JSON_PRETTY_PRINT`, `JSON_UNESCAPED_UNICODE` y `LOCK_EX` para evitar archivos truncados.
- **Modelos inmutables**: `Producto` y `Usuario` son clases `final` con propiedades `readonly`; cualquier cambio se persiste a través del repositorio.
- **Carrito en sesión**: se guarda como un array `id => cantidad`. Al añadir unidades se comprueba el stock y, al mostrar el carrito, se eliminan las líneas de productos que ya no existan.
- **Tema con cookie**: la ruta `/tema/{valor}` guarda `light` o `dark` durante 30 días, o elimina la cookie con `reset`. Laravel cifra la cookie automáticamente.
- **Autenticación manual**: las credenciales se validan contra los usuarios en memoria, se regenera la sesión al entrar y el middleware `role` protege las rutas de cuenta y administración.
- **Form Requests**: la creación de productos valida los cinco campos y la edición parcial valida solo precio y stock.

## Datos

El catálogo se genera automáticamente en `storage/app/productos.json` la primera vez que se consulta el repositorio. Contiene ocho productos iniciales con identificadores del 1 al 8, coincidentes con las imágenes de `public/img/`.

Para **restablecer los datos**, basta con borrar el archivo; la siguiente petición volverá a crear el catálogo inicial:

```powershell
Remove-Item storage\app\productos.json
```

En Linux o macOS:

```bash
rm storage/app/productos.json
```

El archivo está ignorado por Git mediante `storage/app/.gitignore`, por lo que cada entorno genera su propia copia. Las pruebas automáticas nunca modifican este archivo: enlazan un JSON temporal en `sys_get_temp_dir()` y lo eliminan al terminar.

## Pruebas

Ejecuta la suite completa con:

```bash
php artisan test
```

Las pruebas cubren:

- `CatalogoTest`: el catálogo muestra los productos iniciales y `/agotados` solo muestra los productos sin stock.
- `AccesoTest`: visitante redirigido al login, cliente con `403`, admin con `200`, login válido e incorrecto.
- `CarritoTest`: alta de cantidades en sesión y rechazo de peticiones que superan el stock.
- `AdminProductoTest`: creación válida, error de validación de precio, edición de precio/stock y eliminación de productos.

Todas las pruebas que usan `ProductoRepositorio` trabajan con un archivo temporal independiente. También puedes revisar las rutas registradas con:

```bash
php artisan route:list
```

## Rutas principales

| Método   | URI                | Nombre                  | Acceso              |
| -------- | ------------------ | ----------------------- | ------------------- |
| GET      | `/`                | `catalogo`              | Público             |
| GET      | `/agotados`        | `agotados`              | Público             |
| GET      | `/tema/{valor}`    | `tema`                  | Público             |
| GET      | `/carrito`         | `carrito`               | Público             |
| POST     | `/carrito/anadir`  | `carrito.anadir`        | Público             |
| POST     | `/carrito/vaciar`  | `carrito.vaciar`        | Público             |
| GET/POST | `/login`           | `login`, `login.entrar` | Público             |
| POST     | `/logout`          | `logout`                | Autenticado         |
| GET      | `/cuenta`          | `cuenta`                | `admin`, `customer` |
| GET      | `/admin`           | `admin.panel`           | `admin`             |
| Recurso  | `/admin/productos` | `admin.productos.*`     | `admin`             |

## Autoría

**Manuel Kui Ropero Porras**

2.º DAW — Curso 2026-2027

Proyecto 1.ª evaluación: Obrador Navideño
