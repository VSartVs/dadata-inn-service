# API проверки ИНН

Symfony REST API для получения данных об организации по ИНН через DaData.

## Стек
- PHP 8.4
- Symfony 8
- MySQL 8.2

## Развертывание
1. Создать файл .env.local и добавить в него переменные:
   - DATABASE_URL - подключение к бд
   - DADATA_TOKEN - API-ключ DaData
2. Установка зависимостей: composer i
3. Запуск миграций: php bin/console doctrine:migrations:migrate
4. Запуск сервера: symfony server:start

## Эндпоинт
POST /api/check/inn
### Тело запроса
```json
{
  "inn": "12345678901"
}

