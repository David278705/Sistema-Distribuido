#!/bin/bash

echo "========================================="
echo "Sistema Distribuido - Script de Prueba"
echo "========================================="
echo ""

echo "1. Verificando contenedores Docker..."
./vendor/bin/sail ps
echo ""

echo "2. Verificando conexión a MongoDB Auth..."
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "3. Verificando conexión a MongoDB Tasks1..."
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "4. Verificando conexión a MongoDB Tasks2..."
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin --eval "db.adminCommand('ping')"
echo ""

echo "5. Verificando bases de datos creadas..."
echo "   - MongoDB Auth:"
./vendor/bin/sail exec mongodb_auth mongosh -u sail -p password --authenticationDatabase admin --eval "use auth_db; db.getCollectionNames()"
echo ""
echo "   - MongoDB Tasks1:"
./vendor/bin/sail exec mongodb_tasks1 mongosh -u sail -p password --authenticationDatabase admin --eval "use tasks1_db; db.getCollectionNames()"
echo ""
echo "   - MongoDB Tasks2:"
./vendor/bin/sail exec mongodb_tasks2 mongosh -u sail -p password --authenticationDatabase admin --eval "use tasks2_db; db.getCollectionNames()"
echo ""

echo "========================================="
echo "Prueba completada!"
echo "========================================="
