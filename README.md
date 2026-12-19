# StockControl

Aplicación de inventario para portafolio, desarrollada con PHP 8.3+, Laravel 13 y MySQL. La interfaz se adapta a móviles y utiliza la paleta azul, celeste y rosa de OsMaick Solutions.

## Funcionalidades

- Crear, editar y buscar productos por nombre o SKU.
- Registrar entradas y salidas con historial.
- Consultar existencias, valor estimado y alertas de reposición.
- Datos de ejemplo mediante un seeder.

## Inicio con MySQL

1. Instala PHP 8.3+, Composer y MySQL. Crea una base de datos llamada `stock_control`.
2. Ejecuta `composer install` y copia `.env.example` a `.env`.
3. Configura en `.env` `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=stock_control` y tus credenciales.
4. Ejecuta `php artisan key:generate`, `php artisan migrate --seed` y `php artisan serve`.
5. Abre http://127.0.0.1:8000.

## Inicio rápido con SQLite

También puedes crear `database/database.sqlite` y definir `DB_CONNECTION=sqlite` y `DB_DATABASE` con la ruta absoluta del archivo en `.env`. Luego ejecuta las migraciones y el servidor como arriba.

## Pruebas

Ejecuta `php artisan test`. Las pruebas utilizan SQLite en memoria según `phpunit.xml`.

Los productos incluidos son ficticios. El proyecto está pensado como demostración local.

## Demo en GitHub Pages

https://osmaick.github.io/stock-control/

La demo se ejecuta en el navegador. Los cambios se guardan localmente en ese navegador. El código del servidor se ejecuta siguiendo las instrucciones anteriores.
