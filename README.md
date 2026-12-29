# Docker Compose: MySQL и PostgreSQL

Учебный проект: PHP-приложение выводит данные из MySQL и PostgreSQL. phpMyAdmin используется для работы с MySQL.

## Запуск

Установите и запустите Docker Desktop, затем в папке проекта выполните:

```powershell
docker compose up -d
```

Приложение: http://localhost:8001  
phpMyAdmin: http://localhost:8000 (сервер `db`, пользователь `user`, пароль `test`).

## Сборка и публикация образа PostgreSQL

```powershell
docker login
docker compose build postgresql
docker compose push postgresql
```

Образ `blnkknm/training-postgresql:1.0` должен быть опубликован на Docker Hub и доступен преподавателю.

Остановка: `docker compose down`. Данные сохраняются в Docker volumes. SQL-файлы выполняются только при первоначальном создании пустых хранилищ. Для полного удаления учебных данных выполните `docker compose down -v`.

Пароли в проекте предназначены только для локального учебного примера.