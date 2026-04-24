Реализация HTTP API endpoint для получения списка товаров с фильтрацией, сортировкой и пагинацией.

```http
GET /api/products
```

- поиск по названию товара
- фильтрация по диапазону цены
- фильтрация по категории
- фильтрация по наличию на складе
- фильтрация по минимальному рейтингу
- сортировка
- пагинация
- JSON-валидация query-параметров

#### Фильтры

- `q` - поиск подстроки в названии товара
- `price_from` минимальная цена
- `price_to` - максимальная цена
- `category_id` идентификатор категории
- `in_stock` наличие товара
- `rating_from` - минимальный рейтинг

#### Сортировка

Параметр `sort` работает со значениями:

- `price_asc`
- `price_desc`
- `rating_desc`
- `newest`

#### Пагинация

- `page` номер страницы
- `per_page` количество элементов на странице

#### Примеры запросов

```http
GET /api/products
GET /api/products?q=товар 1
GET /api/products?price_from=100&price_to=500
GET /api/products?category_id=1
GET /api/products?in_stock=true
GET /api/products?rating_from=4
GET /api/products?sort=price_asc
GET /api/products?q=Товар 1&price_from=100&sort=price_desc&page=2
GET /api/products?per_page=6
```

#### Формат ответа

```json
{
  "data": [
    {
      "id": 1,
      "name": "Товар 1",
      "price": "499.00",
      "category_id": 1,
      "in_stock": true,
      "rating": 4.5,
      "created_at": "2026-04-23T10:00:00.000000Z",
      "updated_at": "2026-04-23T10:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://product-api/api/products?page=1",
    "last": "http://product-api/api/products?page=3",
    "prev": null,
    "next": "http://product-api/api/products?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 3,
    "path": "http://product-api/api/products",
    "per_page": 6,
    "to": 6,
    "total": 24
  }
}
```

Основные файлы:
- `app/Http/Controllers/Api/ProductController.php`
- `app/Http/Requests/ProductIndexRequest.php`
- `app/Http/Resources/ProductResource.php`
- `app/Queries/ProductQuery.php`
- `app/Models/Product.php`
- `app/Models/Category.php`
- `config/products.php`


#### Локальный запуск


```
git clone <repository-url>
```

```
composer install
```

#### Создать `.env` (если нет)

```
copy .env.example .env
```

```
php artisan key:generate
```

#### Настроить базу данных

Указать в `.env` параметры подключения:

```env
DB_DATABASE=<table name>
```

#### Выполнить миграции и сиды

```
php artisan migrate:fresh --seed
```

Значения пагинации вынесены в:

```text
config/products.php
```
