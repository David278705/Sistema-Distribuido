// Script de inicialización para la base de datos de autenticación
db = db.getSiblingDB("auth_db");

// Crear colección de usuarios
db.createCollection("users");

// Crear índices
db.users.createIndex({ email: 1 }, { unique: true });
db.users.createIndex({ username: 1 }, { unique: true });

print("Base de datos de autenticación inicializada correctamente");
