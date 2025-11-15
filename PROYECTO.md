# Sistema Distribuido con Laravel y MongoDB

Sistema distribuido implementado con Laravel 12, Docker Sail y 3 instancias de MongoDB para gestión de autenticación y datos fragmentados.

## Arquitectura

### Bases de Datos MongoDB

El sistema utiliza 3 bases de datos MongoDB independientes:

1. **mongodb_auth** (Puerto 27017)

    - Base de datos para autenticación de usuarios
    - Contiene la colección `users`
    - Gestiona login y registro

2. **mongodb_tasks1** (Puerto 27018)

    - Base de datos fragmentada 1
    - Almacena productos de categorías tecnológicas (electronics, computers, phones, technology)
    - Implementa fragmentación horizontal

3. **mongodb_tasks2** (Puerto 27019)
    - Base de datos fragmentada 2
    - Almacena productos de otras categorías
    - Implementa fragmentación horizontal

### Fragmentación de Datos

El sistema implementa **fragmentación horizontal** basada en categorías:

-   Productos de tecnología → `mongodb_tasks1`
-   Otros productos → `mongodb_tasks2`

Cada base de datos tiene su propia colección de réplica para tolerancia a fallos.

## Requisitos

-   Docker Desktop
-   Docker Compose
-   WSL2 (si estás en Windows)

## Instalación

### 1. Levantar los contenedores

```bash
cd /home/byloger/www/sistema-distribuido
./vendor/bin/sail up -d
```

### 2. Verificar que los contenedores estén corriendo

```bash
./vendor/bin/sail ps
```

Deberías ver:

-   laravel.test (aplicación Laravel)
-   mongodb_auth
-   mongodb_tasks1
-   mongodb_tasks2
-   redis

### 3. Instalar dependencias de Node.js

```bash
./vendor/bin/sail npm install
```

### 4. Compilar assets

```bash
./vendor/bin/sail npm run build
```

## Configuración

### Variables de Entorno

El archivo `.env` ya está configurado con las 3 conexiones MongoDB:

```env
# MongoDB Auth Database
MONGODB_AUTH_HOST=mongodb_auth
MONGODB_AUTH_PORT=27017
MONGODB_AUTH_DATABASE=auth_db
MONGODB_AUTH_USERNAME=sail
MONGODB_AUTH_PASSWORD=password

# MongoDB Tasks1 Database
MONGODB_TASKS1_HOST=mongodb_tasks1
MONGODB_TASKS1_PORT=27017
MONGODB_TASKS1_DATABASE=tasks1_db
MONGODB_TASKS1_USERNAME=sail
MONGODB_TASKS1_PASSWORD=password

# MongoDB Tasks2 Database
MONGODB_TASKS2_HOST=mongodb_tasks2
MONGODB_TASKS2_PORT=27017
MONGODB_TASKS2_DATABASE=tasks2_db
MONGODB_TASKS2_USERNAME=sail
MONGODB_TASKS2_PASSWORD=password
```

## Uso de las Conexiones

### Modelo User (Autenticación)

```php
use App\Models\User;

// Usa automáticamente la conexión 'mongodb_auth'
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password'),
    'username' => 'johndoe'
]);
```

### Modelo Product (Fragmentación)

```php
use App\Models\Product;

// Producto de tecnología (va a mongodb_tasks1)
$laptop = new Product();
$laptop->setConnectionByCategory('electronics');
$laptop->fill([
    'name' => 'Laptop Dell',
    'description' => 'Laptop Dell XPS 15',
    'price' => 1299.99,
    'category' => 'electronics',
    'stock' => 10
]);
$laptop->save();

// Producto no tecnológico (va a mongodb_tasks2)
$book = new Product();
$book->setConnectionByCategory('books');
$book->fill([
    'name' => 'Laravel Book',
    'description' => 'Learn Laravel',
    'price' => 49.99,
    'category' => 'books',
    'stock' => 50
]);
$book->save();
```

### Consultar datos de conexiones específicas

```php
// Consultar desde mongodb_tasks1
$techProducts = Product::on('mongodb_tasks1')->get();

// Consultar desde mongodb_tasks2
$otherProducts = Product::on('mongodb_tasks2')->get();

// Consultar usuarios
$users = User::on('mongodb_auth')->get();
```

## Comandos Útiles

### Sail

```bash
# Iniciar contenedores
./vendor/bin/sail up -d

# Detener contenedores
./vendor/bin/sail down

# Ver logs
./vendor/bin/sail logs

# Acceder a la shell del contenedor
./vendor/bin/sail shell

# Ejecutar comandos artisan
./vendor/bin/sail artisan [comando]

# Ejecutar composer
./vendor/bin/sail composer [comando]

# Ejecutar npm
./vendor/bin/sail npm [comando]
```

### Acceso a MongoDB

```bash
# Conectar a mongodb_auth
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin

# Conectar a mongodb_tasks1
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin

# Conectar a mongodb_tasks2
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin
```

## Estructura del Proyecto

```
sistema-distribuido/
├── app/
│   └── Models/
│       ├── User.php          # Modelo de usuario (mongodb_auth)
│       └── Product.php       # Modelo de producto (fragmentado)
├── config/
│   └── database.php          # Configuración de 3 conexiones MongoDB
├── docker/
│   ├── 8.4/                  # Dockerfile personalizado con extensión MongoDB
│   └── mongodb/
│       ├── init-auth.js      # Script de inicialización mongodb_auth
│       ├── init-tasks1.js    # Script de inicialización mongodb_tasks1
│       └── init-tasks2.js    # Script de inicialización mongodb_tasks2
├── docker-compose.yml        # Configuración de contenedores
└── .env                      # Variables de entorno
```

## Acceso a la Aplicación

-   **Aplicación Web**: http://localhost
-   **MongoDB Auth**: localhost:27017
-   **MongoDB Tasks1**: localhost:27018
-   **MongoDB Tasks2**: localhost:27019
-   **Redis**: localhost:6379

## Estrategia de Fragmentación

### Fragmentación Horizontal por Categoría

El sistema divide los productos según su categoría:

**MongoDB Tasks1** (Tecnología):

-   electronics
-   computers
-   phones
-   technology

**MongoDB Tasks2** (Otros):

-   books
-   clothing
-   food
-   sports
-   etc.

### Replicación

Cada base de datos de tareas tiene una colección `products_replica` configurada para implementar replicación de datos y garantizar disponibilidad.

## Desarrollo

### Crear Nuevos Modelos

Para crear modelos que usen MongoDB:

```php
<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class MiModelo extends Model
{
    protected $connection = 'mongodb_auth'; // o 'mongodb_tasks1' o 'mongodb_tasks2'
    protected $collection = 'mi_coleccion';

    protected $fillable = ['campo1', 'campo2'];
}
```

## Troubleshooting

### Error de permisos

```bash
sudo chmod -R 777 storage bootstrap/cache
```

### Reconstruir contenedores

```bash
./vendor/bin/sail down -v
./vendor/bin/sail build --no-cache
./vendor/bin/sail up -d
```

### Limpiar volúmenes de Docker

```bash
./vendor/bin/sail down -v
docker volume prune -f
```

## Notas Importantes

1. **Extensión MongoDB**: El Dockerfile personalizado en `docker/8.4/` incluye la extensión `php8.4-mongodb`
2. **Autenticación**: Todos los contenedores MongoDB usan usuario `sail` y contraseña `password`
3. **Red Docker**: Todos los servicios están en la red `sail` para comunicación interna
4. **Persistencia**: Los datos se persisten en volúmenes Docker nombrados

## Próximos Pasos

1. Implementar autenticación completa con registro y login
2. Crear CRUD de productos con fragmentación automática
3. Implementar dashboard con estadísticas
4. Configurar replicación síncrona entre bases de datos
5. Implementar balanceo de carga para consultas
