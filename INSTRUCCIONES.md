# Instrucciones de Inicio Rápido

## 🚀 Inicio Automático (Recomendado)

```bash
cd /home/byloger/www/sistema-distribuido
./start.sh
```

Este script hace todo automáticamente:

-   Inicia los contenedores Docker
-   Espera que MongoDB esté listo
-   Instala dependencias npm
-   Compila assets
-   Puebla las bases de datos

## 📝 Inicio Manual

### 1. Levantar el Sistema

```bash
cd /home/byloger/www/sistema-distribuido
./vendor/bin/sail up -d
```

Espera unos 20 segundos para que MongoDB inicie completamente.

### 2. Dar permisos

```bash
chmod -R 777 storage bootstrap/cache
```

### 3. Instalar dependencias frontend

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### 4. Poblar las bases de datos con datos de ejemplo

```bash
./vendor/bin/sail artisan db:seed
```

Esto creará:

-   2 usuarios en `mongodb_auth`
-   3 productos tecnológicos en `mongodb_tasks1`
-   3 productos de otras categorías en `mongodb_tasks2`

## 🌐 Acceso a la Aplicación

**URL**: http://localhost:8000

**Usuarios de prueba:**

-   Email: `admin@example.com`
-   Password: `password`

O

-   Email: `john@example.com`
-   Password: `password`

## ✨ Funcionalidades Implementadas

### ✅ Autenticación (MongoDB Auth)

-   ✓ Registro de usuarios
-   ✓ Login funcional
-   ✓ Logout
-   ✓ Sesiones persistentes
-   ✓ Protección de rutas

### ✅ Dashboard

-   ✓ Estadísticas en tiempo real
-   ✓ Contador de productos por BD
-   ✓ Módulos del sistema
-   ✓ Información de arquitectura

### ✅ CRUD de Productos (Fragmentación Horizontal)

-   ✓ Listar todos los productos (de ambas BDs)
-   ✓ Crear productos con fragmentación automática
-   ✓ Ver detalles de productos
-   ✓ Editar productos (con cambio de BD si cambia categoría)
-   ✓ Eliminar productos
-   ✓ Indicador visual de en qué BD está cada producto

### ✅ Fragmentación de Datos

**MongoDB Tasks1** (Tecnología):

-   electronics, computers, phones, technology

**MongoDB Tasks2** (Otros):

-   books, sports, food, clothing, home, toys

## 🎨 Interfaz

-   ✅ Diseño moderno con TailwindCSS
-   ✅ Iconos Font Awesome
-   ✅ Responsive design
-   ✅ Notificaciones de éxito/error
-   ✅ Colores diferenciados por base de datos

## Comandos Útiles

### Ver logs en tiempo real

```bash
./vendor/bin/sail logs -f
```

### Acceder a la shell del contenedor

```bash
./vendor/bin/sail shell
```

### Ejecutar comandos artisan

```bash
./vendor/bin/sail artisan [comando]
```

### Detener el sistema

```bash
./vendor/bin/sail down
```

### Reconstruir contenedores (si hay problemas)

```bash
./vendor/bin/sail down -v
./vendor/bin/sail build --no-cache
./vendor/bin/sail up -d
```

## Conexiones a MongoDB

### MongoDB Auth (usuarios)

```bash
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin
> use auth_db
> db.users.find()
```

### MongoDB Tasks1 (productos tecnológicos)

```bash
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin
> use tasks1_db
> db.products.find()
```

### MongoDB Tasks2 (otros productos)

```bash
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin
> use tasks2_db
> db.products.find()
```

## Archivos Importantes

-   `docker-compose.yml` - Configuración de contenedores
-   `config/database.php` - Configuración de las 3 conexiones MongoDB
-   `.env` - Variables de entorno
-   `app/Models/User.php` - Modelo de usuario (usa mongodb_auth)
-   `app/Models/Product.php` - Modelo de producto con fragmentación
-   `docker/mongodb/init-*.js` - Scripts de inicialización de MongoDB

## Próximos Pasos

Lee el archivo `PROYECTO.md` para información detallada sobre:

-   Arquitectura del sistema
-   Estrategia de fragmentación
-   Ejemplos de código
-   Desarrollo de nuevas funcionalidades
