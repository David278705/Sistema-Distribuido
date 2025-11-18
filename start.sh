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
echo "⏳ Esperando que MongoDB inicie (30 segundos)..."
sleep 30

echo ""
echo "✓ Instalando dependencias del servicio de autenticación..."
docker exec $(docker ps -qf "name=auth-service") npm install

echo ""
echo "✓ Reiniciando servicio de autenticación..."
./vendor/bin/sail restart auth-service

echo ""
echo "⏳ Esperando que el servicio de autenticación inicie (10 segundos)..."
sleep 10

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
echo "========================================="
echo "   ✓ Sistema iniciado exitosamente!"
echo "========================================="
echo ""
echo "Accede a la aplicación en:"
echo "  👉 Aplicación Web: http://localhost:8000"
echo "  👉 Servicio Auth: http://localhost:3000"
echo ""
echo "Bases de datos MongoDB:"
echo "  🔹 Auth:   localhost:27017"
echo "  🔹 Tasks1: localhost:27018"
echo "  🔹 Tasks2: localhost:27019"
echo ""
echo "NOTA: Los usuarios deben registrarse nuevamente"
echo "      (El servicio de auth ahora es independiente)"
echo ""
echo "Para ver logs:"
echo "  ./vendor/bin/sail logs -f"
echo "  ./vendor/bin/sail logs auth-service -f"
echo ""
echo "Para detener:"
echo "  ./vendor/bin/sail down"
echo "========================================="
