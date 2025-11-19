# Servicio de Autenticación - Microservicio

API REST independiente para autenticación y gestión de usuarios del sistema distribuido.

## 🏗️ Arquitectura

Este microservicio está **separado del servidor web principal** y se comunica mediante API REST con tokens JWT.

## 🔌 Endpoints

### POST /api/auth/register

Registrar un nuevo usuario

**Request:**

```json
{
    "name": "John Doe",
    "username": "johndoe",
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**

```json
{
    "success": true,
    "message": "Usuario registrado exitosamente",
    "data": {
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
        "user": {
            "_id": "...",
            "name": "John Doe",
            "username": "johndoe",
            "email": "john@example.com"
        }
    }
}
```

### POST /api/auth/login

Iniciar sesión

**Request:**

```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**

```json
{
    "success": true,
    "message": "Login exitoso",
    "data": {
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
        "user": {
            "_id": "...",
            "name": "John Doe",
            "username": "johndoe",
            "email": "john@example.com"
        }
    }
}
```

### POST /api/auth/verify

Verificar token JWT

**Headers:**

```
Authorization: Bearer <token>
```

**Response:**

```json
{
    "success": true,
    "data": {
        "user": {
            "_id": "...",
            "name": "John Doe",
            "username": "johndoe",
            "email": "john@example.com"
        }
    }
}
```

### GET /api/auth/user/:id

Obtener información de usuario por ID

**Headers:**

```
Authorization: Bearer <token>
```

**Response:**

```json
{
    "success": true,
    "data": {
        "user": {
            "_id": "...",
            "name": "John Doe",
            "username": "johndoe",
            "email": "john@example.com"
        }
    }
}
```

### GET /health

Health check del servicio

**Response:**

```json
{
    "status": "ok",
    "service": "auth-service",
    "timestamp": "2025-11-18T10:30:00.000Z",
    "database": "connected"
}
```

## 🗄️ Base de Datos

Se conecta a MongoDB Auth (`mongodb_auth`) en el puerto 27017.

## 🔐 Seguridad

-   Contraseñas hasheadas con bcrypt
-   Tokens JWT con expiración de 24 horas
-   Validación de datos en todas las rutas
-   Manejo de errores centralizado

## 🚀 Desarrollo Local

```bash
# Instalar dependencias
npm install

# Iniciar en modo desarrollo
npm run dev

# Iniciar en producción
npm start
```

## 🐳 Docker

El servicio se levanta automáticamente con docker-compose:

```bash
./vendor/bin/sail up -d
```

Puerto expuesto: 3000
