// Script de inicialización para la base de datos de tareas 1 (fragmento 1)
db = db.getSiblingDB("tasks1_db");

// Crear colección de productos/tareas
db.createCollection("products");

// Crear índices
db.products.createIndex({ category: 1 });
db.products.createIndex({ created_at: -1 });
db.products.createIndex({ name: 1 });

// Crear colección de réplica
db.createCollection("products_replica");

print("Base de datos de tareas 1 (fragmento 1) inicializada correctamente");
