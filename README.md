# ws-php · Web service de ComandAS Burger

API REST en PHP (Controller → Model → Service) con autenticación JWT.

## Instalación

```bash
composer install
```

## Base de datos

El repositorio incluye el esquema reconstruido y datos de ejemplo:

```bash
mysql -u root -p < database/db_restaurant.sql   # crea db_restaurant y sus tablas
mysql -u root -p < database/seed.sql            # menú, usuarios y órdenes de ejemplo
```

Usuarios de ejemplo (contraseña `1234`): `Administrador`, `Cajero`, `Cocinero`, `Ana López` (cliente).
La conexión se configura en `config/database/Connection.php` o con las variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Ejecución

- XAMPP: copia la carpeta a `htdocs` → `http://localhost/ws-php/public/`
- Servidor embebido: `php -S localhost:8000` desde la raíz → `http://localhost:8000/public/`

## Roles

| rol | descripción |
|---|---|
| 0 | Administrador |
| 1 | Cajero |
| 2 | Cocinero |
| 3 | Cliente (se registra desde el login) |
| 4 | Usuario dado de baja |

## Rutas

| Método | Ruta | Roles |
|---|---|---|
| POST | auth/signin, auth/signup | público (header `simple`) |
| GET | menu/viewIngredients, order/viewOrder, user/profile | todos |
| GET | order/viewOrders | admin, cajero, cocinero |
| GET | order/lastOrder | cocinero |
| GET | order/myOrders, graphics/myTopProducts | cliente |
| GET | graphics/totalSales, bestSeller, bestClient, sales, avgTime, clientsTopProducts | admin |
| GET | user/viewUsers, user/viewUser | admin |
| POST | order/createOrder | admin, cajero, cliente |
| POST | user/createUser | admin |
| PUT | order/updateStatus | admin, cajero, cocinero |
| PUT | user/updateUser | admin |
| PUT | user/updateProfile | todos |
| DELETE | user/deleteUser | admin |

Los parámetros de GET/PUT/DELETE viajan en el query `params` como JSON; los de POST en el cuerpo.
