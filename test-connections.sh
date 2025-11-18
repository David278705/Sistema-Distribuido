#!/bin/bash

echo "========================================="
echo "Sistema Distribuido - Script de Prueba"
echo "========================================="
echo ""

echo "1. Verificando contenedores Docker..."
./vendor/bin/sail ps
echo ""

echo "2. Verificando Servicio de Autenticación..."
echo "   Health Check:"
curl -s http://localhost:3000/health | json_pp 2>/dev/null || curl -s http://localhost:3000/health
echo ""

echo "3. Verificando conexión a MongoDB Auth..."
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "4. Verificando conexión a MongoDB Tasks1..."
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "5. Verificando conexión a MongoDB Tasks2..."
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "6. Verificando bases de datos creadas..."
echo "   - MongoDB Auth:"
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin --eval "use auth_db; db.getCollectionNames()"
echo ""
echo "   - MongoDB Tasks1:"
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin --eval "use tasks1_db; db.getCollectionNames()"
echo ""
echo "   - MongoDB Tasks2:"
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin --eval "use tasks2_db; db.getCollectionNames()"
echo ""

echo "7. Verificando Aplicación Web..."
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000)
echo "   HTTP Status: $HTTP_STATUS"
echo ""

echo "========================================="
echo "Arquitectura del Sistema:"
echo "========================================="
echo ""
echo "📦 Contenedores Activos:"
echo "   • Servidor Web (Laravel)    → :8000"
echo "   • Auth Service (Node.js)    → :3000"
echo "   • MongoDB Auth              → :27017"
echo "   • MongoDB Tasks1            → :27018"
echo "   • MongoDB Tasks2            → :27019"
echo "   • Redis                     → :6379"
echo ""
echo "🔗 Flujo de Comunicación:"
echo "   Usuario → Servidor Web → Auth Service (JWT)"
echo "   Auth Service → MongoDB Auth"
echo "   Servidor Web → MongoDB Tasks1/Tasks2 (Fragmentación)"
echo ""
echo "========================================="
echo "Prueba completada!"
echo "========================================="
