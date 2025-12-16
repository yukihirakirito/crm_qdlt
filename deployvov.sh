cd /home/www/vov/qldt_vov || exit

echo "🔁 Pull latest code..."
git pull origin main

echo "🔧 Build & Restart Docker..."
#docker-compose down
docker-compose build --no-cache
docker-compose -f docker-compose.vov.yml up -d --build --no-cache
docker restart laravel_redis_vov2
docker exec -it qldt_vov
npm run prod

echo "🎉 Deployment completed."
