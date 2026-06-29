# News Aggregator API

A Laravel-based REST API that aggregates news articles from multiple external providers, stores them in a MySQL database, and exposes a searchable, filterable API for retrieving articles.

## Features

- Aggregate news from multiple providers
- Automatic scheduled news fetching
- RESTful API
- Search articles
- Filter by:
  - Source
  - Category
  - Author
  - Published Date
- Pagination
- Feature tests
- Dockerized environment

---

## Tech Stack

- Laravel
- PHP 8.3
- MySQL 8
- Docker
- Nginx

---

## Project Setup

### 1. Clone the repository

```bash
git clone https://github.com/reesav/news-aggregator-project.git
cd news-aggregator
```

### 2. Copy environment file

```bash
cp .env.example .env

Open your `.env` file and add your news provider API keys:

```env
NEWS_API_BASE_URL=https://newsapi.org/v2
NEWS_API_KEY=your_newsapi_key
NEWSAPI_COUNTRY=us

GUARDIAN_BASE_URL=https://content.guardianapis.com
GUARDIAN_API_KEY=your_guardian_api_key

NYTIMES_BASE_URL=https://api.nytimes.com/svc
NYTIMES_API_KEY=your_nytimes_api_key
```
```

Update the database credentials if necessary.
---

### **3. Build and Start Docker**

```bash
docker compose up -d --build
```

---

### 4. Install dependencies

```bash
docker exec -it news-app composer install
```

---

### 5. Generate application key

```bash
docker exec -it news-app php artisan key:generate
```

---

### 6. Run migrations

```bash
docker exec -it news-app php artisan migrate
```

---

### 7. Fetch news manually

```bash
docker exec -it news-app php artisan app:fetch-news-command
```

---

## Scheduled Fetching

A dedicated Docker scheduler container runs Laravel's scheduler automatically.

The scheduler executes the configured command according to the schedule defined in the application.

To monitor the scheduler:

```bash
docker logs -f news-scheduler
```

---

## Running Tests

```bash
docker exec -it news-app php artisan test
```

or

```bash
docker exec -it news-app php artisan test --filter=ArticleApiTest
```

---

# API

Base URL

```
http://localhost:8000/api
```

## Get Articles

```
GET /articles
```

### Query Parameters

| Parameter | Description |
|-----------|-------------|
| search | Search by title, description or content |
| source | Filter by source |
| category | Filter by category |
| author | Filter by author |
| date | Filter by published date (YYYY-MM-DD) |
| per_page | Number of records per page |

---

## Examples

Get all articles

```
GET /api/articles
```

Search

```
GET /api/articles?search=Laravel
```

Filter by source

```
GET /api/articles?source=BBC News
```

Filter by category

```
GET /api/articles?category=Technology
```

Filter by author

```
GET /api/articles?author=John Doe
```

Filter by date

```
GET /api/articles?date=2026-06-29
```

Pagination

```
GET /api/articles?per_page=10
```

Combined filters

```
GET /api/articles?search=AI&source=NewsAPI&category=Technology&per_page=10
```

---

## Project Structure

```
app/
├── Console/
├── Filters/
├── Http/
├── Models/
├── Services/
│   └── News/
├── Traits/

docker/
├── nginx/
├── php/

tests/
```

---

## Useful Commands

Run migrations

```bash
docker exec -it news-app php artisan migrate
```

Fetch news

```bash
docker exec -it news-app php artisan app:fetch-news-command
```

View scheduler logs

```bash
docker logs -f news-scheduler
```

Run tests

```bash
docker exec -it news-app php artisan test
```

Stop containers

```bash
docker compose down
```

Start containers

```bash
docker compose up -d
```
