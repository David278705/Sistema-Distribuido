#!/bin/bash

echo "========================================="
echo "   Iniciando Sistema Distribuido"
echo "========================================="
echo ""

echo "✓ Deteniendo contenedores anteriores..."
./vendor/bin/sail down

echo ""
echo "✓ Iniciando contenedores Docker..."
./vendor/bin/sail up -d

echo ""
echo "⏳ Esperando que MongoDB inicie (20 segundos)..."
sleep 20

echo ""
echo "✓ Dando permisos a storage..."
chmod -R 777 storage bootstrap/cache

echo ""
echo "✓ Instalando dependencias npm..."
./vendor/bin/sail npm install

echo ""
echo "✓ Compilando assets..."
./vendor/bin/sail npm run build

echo ""
echo "✓ Limpiando caché..."
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan view:clear

echo ""
echo "✓ Poblando base de datos con datos de ejemplo..."
./vendor/bin/sail artisan db:seed

echo ""
echo "========================================="
echo "   ✓ Sistema iniciado exitosamente!"
echo "========================================="
echo ""
echo "Accede a la aplicación en:"
echo "  👉 http://localhost:8000"
echo ""
echo "Usuarios de prueba:"
echo "  📧 Email: admin@example.com"
echo "  🔑 Password: password"
echo ""
echo "Bases de datos MongoDB:"
echo "  🔹 Auth:   localhost:27017"
echo "  🔹 Tasks1: localhost:27018"
echo "  🔹 Tasks2: localhost:27019"
echo ""
echo "Para ver logs:"
echo "  ./vendor/bin/sail logs -f"
echo ""
echo "Para detener:"
echo "  ./vendor/bin/sail down"
echo "========================================="
