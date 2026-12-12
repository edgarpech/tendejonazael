# Tendejón Azael

Sitio de la tienda (Laravel 12): catálogo público, blog, panel de administración, sincronización con el punto de venta Eleventa y consulta de precios sin internet.

## Requisitos

- PHP 8.2 o superior con `pdo_pgsql`, `gd`, `exif`, `mbstring` y `curl`
- Composer
- PostgreSQL (es el único motor admitido: la sincronización con Eleventa usa SQL propio de PostgreSQL)
- Node 18 o superior y pnpm 9 (`npm install` está bloqueado)

## Instalación desde cero

1. Clonar el repositorio y crear una base de datos vacía en PostgreSQL.
2. Copiar `.env.example` a `.env` y poner los datos de conexión (`DB_*`).
3. Ejecutar:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
pnpm install
pnpm run build
```

Con `.env` ya configurado, `composer setup` hace todos los pasos anteriores.

`migrate --seed` crea las tablas, los roles, los permisos, las cuentas iniciales, los artículos y las reseñas. Si la base ya tiene roles, no vuelve a sembrar nada. Las cuentas iniciales están en `database/seeders/UsersSeeder.php`: cambie sus contraseñas al entrar por primera vez.

## Desarrollo

```bash
composer dev
```

Levanta el servidor, la cola, los registros y Vite. En XAMPP, la raíz del sitio es la carpeta `public/`.

## Actualizar un servidor

```bash
composer install --no-dev
php artisan migrate --force
pnpm install
pnpm run build
```

La carpeta `public/build` no está en el repositorio, así que hay que compilar en el servidor o subirla ya compilada.

## Tareas programadas

Agregar al cron del servidor:

```
* * * * * cd /ruta/del/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

Cada 15 minutos ejecuta `content:translate`.

## Comandos

| Comando | Qué hace |
|---|---|
| `php artisan content:translate` | Traduce al inglés lo que no tiene traducción. Opciones: `--only=`, `--limit=`, `--dry-run`. Requiere `MINIMAX_API_KEY`. |
| `php artisan eleventa:sync` | Importa desde una copia local de la base de Eleventa. Opción: `--dry-run`. |
| `php artisan images:optimize` | Convierte a WebP las imágenes existentes. Opción: `--dry-run`. |
| `php artisan images:thumbnails` | Genera las miniaturas. Opción: `--force`. |
| `php artisan seo:indexnow` | Avisa a los buscadores de las páginas públicas. Opción: `--dry-run`. |

Para `eleventa:sync`, colocar la base en `eleventa/pdvdata.fdb` (o indicar `ELEVENTA_DB_PATH`, `ELEVENTA_DB_USER` y `ELEVENTA_DB_PASSWORD` en `.env`). Necesita la extensión `pdo_firebird` y un servidor Firebird en el puerto 3050.

## Integraciones

| Variable en `.env` | Para qué |
|---|---|
| `ELEVENTA_SYNC_TOKEN` | Token de la PC del punto de venta (`POST /api/v1/eleventa/sync`). |
| `N8N_API_TOKEN` | Token de las automatizaciones (`/api/v1/stats` y `/api/v1/articles`). |

Con el token vacío, la ruta correspondiente queda cerrada.

## Agente del punto de venta

`pos-agent/agente.php` corre como tarea programada en la PC de la caja y envía al sitio los cambios de Eleventa. Trabaja sobre una copia de la base, nunca sobre la original.

Junto al archivo necesita:

- Una carpeta `php/` con PHP, `pdo_firebird` y el motor Firebird embebido.
- Un archivo `config.json`:

```json
{
	"url": "https://su-sitio/api/v1/eleventa/sync",
	"token": "el mismo valor de ELEVENTA_SYNC_TOKEN"
}
```

Borrar `state.json` fuerza un reenvío completo en la siguiente ejecución.

## Consulta de precios

En `/precios` hay una aplicación web para el personal que funciona sin internet. Muestra los mismos productos que el catálogo, sin el costo. Requiere HTTPS.

1. Abrir `https://su-sitio/precios` en el celular e instalarla: en Android, "Instalar app"; en iPhone, Compartir → "Agregar a inicio".
2. Abrirla desde el icono e iniciar sesión marcando "Recordarme".
3. Abrirla con internet de vez en cuando para actualizar los precios.

Si cambia la pantalla, subir el número de versión en `public/precios-sw.js`.
