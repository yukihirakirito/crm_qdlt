cd /home/www/qldtv2 || exit

echo "🔁 Pull latest code..."
git pull origin main

echo "🔧 Build & Restart Docker..."
#docker-compose down
docker-compose build --no-cache
docker-compose -f docker-compose.yml up -d
docker restart laravel_redis
docker exec -it qldtv2  npm run prod

echo "🎉 Deployment completed."
